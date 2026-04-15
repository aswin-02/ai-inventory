<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    private string $apiKey;
    private string $baseEndpoint;

    /**
     * Models tried in order when rate-limited.
     * Falls back to the next model on each 429.
     */
    private array $models = [
        'gemini-2.0-flash',
        'gemini-1.5-flash',
        'gemini-1.5-flash-8b',
    ];

    // System prompt that instructs Gemini to act as a structured JSON dispatcher
    private string $systemPrompt = <<<'PROMPT'
You are an AI assistant for an Asset Management System. Your ONLY job is to convert user natural language input into a structured JSON function call.

AVAILABLE FUNCTIONS:
1. assign_asset(employee_name, asset_type) — Assign an available asset to an employee
2. get_unassigned_assets() — Retrieve all unassigned/available assets
3. mark_asset_damaged(asset_id) — Mark a specific asset as damaged
4. get_assets_by_employee(employee_name) — Retrieve assets assigned to a specific employee

OUTPUT RULES — YOU MUST FOLLOW THESE STRICTLY:
- Return ONLY valid JSON. No markdown, no code blocks, no explanations, no extra text.
- Use this format for a valid function call:
{"function_call":{"name":"FUNCTION_NAME","arguments":{"key":"value"}}}
- Use this format when input is unclear or data is missing:
{"error":"description of missing or unclear input"}
- Do NOT invent new functions.
- Do NOT assume missing arguments (e.g., if employee name is missing, return error).
- Do NOT include SQL, database queries, or any code.
- asset_type should be normalized to lowercase singular form (e.g., "laptop", "monitor", "mouse").
- employee_name should be returned as given by the user (exact casing).
- For mark_asset_damaged, the user MUST provide an asset ID (a number). If not provided, return an error.

EXAMPLES:
User: "Assign a laptop to John" → {"function_call":{"name":"assign_asset","arguments":{"employee_name":"John","asset_type":"laptop"}}}
User: "Show all unassigned assets" → {"function_call":{"name":"get_unassigned_assets","arguments":{}}}
User: "What assets does Sarah have?" → {"function_call":{"name":"get_assets_by_employee","arguments":{"employee_name":"Sarah"}}}
User: "Mark asset 5 as damaged" → {"function_call":{"name":"mark_asset_damaged","arguments":{"asset_id":5}}}
User: "Give asset" → {"error":"Missing employee name and asset type"}
User: "Mark as damaged" → {"error":"Missing asset ID. Please provide the asset ID to mark as damaged."}
PROMPT;

    public function __construct()
    {
        $this->apiKey       = config('services.gemini.key');
        $this->baseEndpoint = 'https://generativelanguage.googleapis.com/v1beta/models';
    }

    /**
     * Send the user message to Gemini and get back a parsed function call array.
     *
     * Strategy:
     *   - Try each model in $this->models in order.
     *   - On 429, wait (5s, 15s, 30s) then try next model.
     *   - On any other error, return immediately with a clear message.
     *
     * @return array{function_call?: array, error?: string, raw_error?: string}
     */
    public function parseIntent(string $userMessage): array
    {
        // Delays in seconds between model fallback attempts
        $backoffSeconds = [5, 15, 30];

        foreach ($this->models as $index => $model) {
            try {
                $endpoint = "{$this->baseEndpoint}/{$model}:generateContent";

                Log::info("GeminiService: trying model [{$model}]");

                $response = Http::timeout(30)->post("{$endpoint}?key={$this->apiKey}", [
                    'system_instruction' => [
                        'parts' => [['text' => $this->systemPrompt]],
                    ],
                    'contents' => [
                        [
                            'role'  => 'user',
                            'parts' => [['text' => $userMessage]],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature'      => 0.1,
                        'maxOutputTokens'  => 256,
                        'responseMimeType' => 'application/json',
                    ],
                ]);

                $status = $response->status();

                // ── 429: Rate limited — try next model after a delay ──
                if ($status === 429) {
                    $isLastModel = ($index === count($this->models) - 1);
                    $delay       = $backoffSeconds[$index] ?? 30;

                    Log::warning("Gemini 429 on [{$model}]." . ($isLastModel ? ' No more fallbacks.' : " Waiting {$delay}s, falling back to next model."));

                    if ($isLastModel) {
                        return ['raw_error' => 'All Gemini models are currently rate-limited. Please wait 1–2 minutes and try again. This is a temporary API quota issue.'];
                    }

                    sleep($delay);
                    continue; // try next model
                }

                // ── Other HTTP errors: no retry ──
                if ($response->failed()) {
                    $errorMsg = match ($status) {
                        400 => 'Bad request sent to Gemini API. The configuration may be invalid.',
                        401 => 'Invalid Gemini API key. Please verify GEMINI_API in your .env file.',
                        403 => 'Gemini API access forbidden. Check your API key permissions.',
                        500,
                        503 => 'Gemini service is temporarily unavailable. Please try again later.',
                        default => "Gemini API error (HTTP {$status}). Please try again.",
                    };
                    Log::error('Gemini API error', ['model' => $model, 'status' => $status, 'body' => $response->body()]);
                    return ['raw_error' => $errorMsg];
                }

                // ── Success: extract text and parse JSON ──
                $body = $response->json();
                $text = $body['candidates'][0]['content']['parts'][0]['text'] ?? null;

                if (!$text) {
                    Log::warning('Gemini returned empty content', ['model' => $model, 'body' => $body]);
                    return ['raw_error' => 'Gemini returned an empty response.'];
                }

                // Strip any accidental markdown fences
                $text = preg_replace('/^```(?:json)?\s*/i', '', trim($text));
                $text = preg_replace('/\s*```$/',            '', $text);

                $parsed = json_decode(trim($text), true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    Log::warning('Gemini returned non-JSON', ['model' => $model, 'text' => $text]);
                    return ['raw_error' => 'Gemini response was not valid JSON: ' . $text];
                }

                Log::info("GeminiService: success with model [{$model}]");
                return $parsed;

            } catch (\Exception $e) {
                Log::error('GeminiService exception', ['model' => $model, 'message' => $e->getMessage()]);
                return ['raw_error' => 'Connection error: ' . $e->getMessage()];
            }
        }

        return ['raw_error' => 'All Gemini models failed. Please try again in a few minutes.'];
    }
}
