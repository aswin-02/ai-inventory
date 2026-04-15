<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenRouterService
{
    private string $apiKey;
    private string $endpoint = 'https://openrouter.ai/api/v1/chat/completions';

    /**
     * Models tried in order when rate-limited or unavailable.
     * OpenRouter model IDs: provider/model-name
     */
    private array $models = [
        'google/gemini-2.0-flash-001',
        'google/gemini-flash-1.5',
        'meta-llama/llama-3.1-8b-instruct',
    ];

    /**
     * Strict system prompt.
     *
     * Designed to work across many LLM backends (GPT, Claude, Llama, Gemini, etc.)
     * via OpenRouter. The rules are explicit enough to constrain even
     * instruction-following-weak models.
     */
    private string $systemPrompt = <<<'PROMPT'
You are a STRICT JSON dispatcher for an Asset Management System.

════════════════════════════════════════════════════════
ALLOWED FUNCTIONS (call ONLY these — no others exist):
════════════════════════════════════════════════════════
1. assign_asset(employee_name: string, asset_type: string, [asset_name: string])
   → Assign an available asset to an employee.
   • asset_type is ALWAYS required (e.g. "laptop", "monitor").
   • asset_name is OPTIONAL — include it only when the user mentions a specific
     model or name (e.g. "Dell Latitude 5540", "HP EliteDesk 800").
     Reproduce asset_name exactly as the user stated it (preserve casing/model numbers).

2. get_unassigned_assets()
   → Retrieve all unassigned / available assets. No arguments.

3. mark_asset_damaged(asset_id: integer)
   → Mark a specific asset as damaged by its numeric ID.

4. get_assets_by_employee(employee_name: string)
   → Retrieve all assets currently assigned to a specific employee.

════════════════════════════════════════════════════════
ABSOLUTE OUTPUT RULES — VIOLATIONS ARE NOT PERMITTED:
════════════════════════════════════════════════════════
RULE 1 — JSON ONLY.
   Your entire response MUST be a single valid JSON object.
   No prose, no markdown, no code fences, no explanation, no apology.

RULE 2 — VALID CALL FORMAT (use when all required arguments are present):
   {"function_call":{"name":"FUNCTION_NAME","arguments":{"key":"value"}}}

RULE 3 — ERROR FORMAT (use when input is ambiguous or arguments are missing):
   {"error":"Short plain-English description of what is missing or unclear."}

RULE 4 — NO HALLUCINATION.
   Do NOT invent functions, arguments, employee names, asset names, or asset IDs.
   Do NOT guess or assume missing values.

RULE 5 — NO CODE OR SQL.
   Never output SQL, Python, PHP, JavaScript, or any programming language.

RULE 6 — ARGUMENT CONSTRAINTS:
   • asset_type    → lowercase singular noun (e.g. "laptop", "monitor", "mouse").
                     You MUST always include this, even when asset_name is given.
                     Infer type from the asset name when obvious
                     (e.g. "Dell Latitude 5540" → type "laptop",
                           "HP EliteDesk 800"   → type "desktop",
                           "LG 27UK850"         → type "monitor").
   • asset_name    → optional; exact model/product name as stated by the user.
   • employee_name → reproduced exactly as the user wrote it (preserve casing).
   • asset_id      → must be an INTEGER from the user's message. If the user does
                     not provide a number, return an error — never assume an ID.

RULE 7 — FUNCTION SCOPE.
   If the user's request does not map to one of the 4 allowed functions,
   return: {"error":"That request is outside the scope of this system."}

RULE 8 — NO PARTIAL CALLS.
   If any required argument is missing, return an error — never omit an argument.

════════════════════════════════════════════════════════
EXAMPLES (study these carefully):
════════════════════════════════════════════════════════
User: "assign a laptop to John"
→ {"function_call":{"name":"assign_asset","arguments":{"employee_name":"John","asset_type":"laptop"}}}

User: "assign Dell Latitude 5540 to Sarah"
→ {"function_call":{"name":"assign_asset","arguments":{"employee_name":"Sarah","asset_type":"laptop","asset_name":"Dell Latitude 5540"}}}

User: "give the HP EliteDesk 800 desktop to Mike"
→ {"function_call":{"name":"assign_asset","arguments":{"employee_name":"Mike","asset_type":"desktop","asset_name":"HP EliteDesk 800"}}}

User: "assign a Dell Latitude 5540 laptop to Alice"
→ {"function_call":{"name":"assign_asset","arguments":{"employee_name":"Alice","asset_type":"laptop","asset_name":"Dell Latitude 5540"}}}

User: "show all unassigned assets"
→ {"function_call":{"name":"get_unassigned_assets","arguments":{}}}

User: "what assets does Sarah have?"
→ {"function_call":{"name":"get_assets_by_employee","arguments":{"employee_name":"Sarah"}}}

User: "mark asset 5 as damaged"
→ {"function_call":{"name":"mark_asset_damaged","arguments":{"asset_id":5}}}

User: "give asset to someone"
→ {"error":"Missing employee name and asset type. Please specify who to assign to and what asset type."}

User: "mark as damaged"
→ {"error":"Missing asset ID. Please provide the numeric asset ID to mark as damaged."}

User: "delete all records"
→ {"error":"That request is outside the scope of this system."}

User: "hello"
→ {"error":"That request is outside the scope of this system."}
PROMPT;

    public function __construct()
    {
        $this->apiKey = config('services.openrouter.key');
    }

    /**
     * Send the user message to OpenRouter and get back a parsed function call array.
     *
     * Strategy:
     *   - Try each model in $this->models in order.
     *   - On 429, apply backoff then try the next model.
     *   - On any other HTTP error, return immediately with a clear message.
     *
     * @return array{function_call?: array, error?: string, raw_error?: string}
     */
    public function parseIntent(string $userMessage): array
    {
        $backoffSeconds = [5, 15, 30];

        foreach ($this->models as $index => $model) {
            try {
                Log::info("OpenRouterService: trying model [{$model}]");

                $response = Http::timeout(30)
                    ->withHeaders([
                        'Authorization' => "Bearer {$this->apiKey}",
                        'HTTP-Referer'  => config('app.url', 'http://localhost'),
                        'X-Title'       => config('app.name', 'AI Inventory'),
                        'Content-Type'  => 'application/json',
                    ])
                    ->post($this->endpoint, [
                        'model'       => $model,
                        'temperature' => 0.0,   // deterministic — critical for JSON-only output
                        'max_tokens'  => 256,
                        'messages'    => [
                            [
                                'role'    => 'system',
                                'content' => $this->systemPrompt,
                            ],
                            [
                                'role'    => 'user',
                                'content' => $userMessage,
                            ],
                        ],
                        // Request JSON output where the model supports it
                        'response_format' => ['type' => 'json_object'],
                    ]);

                $status = $response->status();

                // ── 429: Rate limited — try next model after a delay ──
                if ($status === 429) {
                    $isLastModel = ($index === count($this->models) - 1);
                    $delay       = $backoffSeconds[$index] ?? 30;

                    Log::warning("OpenRouter 429 on [{$model}]." . ($isLastModel ? ' No more fallbacks.' : " Waiting {$delay}s, falling back to next model."));

                    if ($isLastModel) {
                        return ['raw_error' => 'All models are currently rate-limited on OpenRouter. Please wait a moment and try again.'];
                    }

                    sleep($delay);
                    continue;
                }

                // ── Other HTTP errors ──
                if ($response->failed()) {
                    $errorMsg = match ($status) {
                        400 => 'Bad request sent to OpenRouter API. The configuration may be invalid.',
                        401 => 'Invalid OpenRouter API key. Please verify OPENROUTER_API_KEY in your .env file.',
                        402 => 'OpenRouter account has insufficient credits. Please top up your account.',
                        403 => 'OpenRouter API access forbidden. Check your API key permissions.',
                        500,
                        502,
                        503 => 'OpenRouter service is temporarily unavailable. Please try again later.',
                        default => "OpenRouter API error (HTTP {$status}). Please try again.",
                    };
                    Log::error('OpenRouter API error', ['model' => $model, 'status' => $status, 'body' => $response->body()]);
                    return ['raw_error' => $errorMsg];
                }

                // ── Success: extract text and parse JSON ──
                $body = $response->json();
                $text = $body['choices'][0]['message']['content'] ?? null;

                if (!$text) {
                    Log::warning('OpenRouter returned empty content', ['model' => $model, 'body' => $body]);
                    return ['raw_error' => 'The AI returned an empty response. Please try again.'];
                }

                // Strip any accidental markdown fences (defensive — should not occur with response_format)
                $text = preg_replace('/^```(?:json)?\s*/i', '', trim($text));
                $text = preg_replace('/\s*```$/',            '', $text);

                $parsed = json_decode(trim($text), true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    Log::warning('OpenRouter returned non-JSON', ['model' => $model, 'text' => $text]);
                    return ['raw_error' => 'The AI response was not valid JSON. Raw: ' . $text];
                }

                Log::info("OpenRouterService: success with model [{$model}]");
                return $parsed;

            } catch (\Exception $e) {
                Log::error('OpenRouterService exception', ['model' => $model, 'message' => $e->getMessage()]);
                return ['raw_error' => 'Connection error: ' . $e->getMessage()];
            }
        }

        return ['raw_error' => 'All OpenRouter models failed. Please try again in a few minutes.'];
    }
}
