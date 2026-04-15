<?php

namespace App\Http\Controllers;

use App\Services\AssetService;
use App\Services\OpenRouterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(
        private readonly OpenRouterService $gemini,
        private readonly AssetService  $assets,
    ) {}

    /**
     * Render the chat interface.
     */
    public function index()
    {
        return view('chat.index');
    }

    /**
     * Process a natural language message and return a structured JSON response.
     *
     * Flow:
     *  1. Validate user input
     *  2. Send to Gemini → get intent JSON
     *  3. Dispatch intent to AssetService
     *  4. Return result to frontend
     */
    public function message(Request $request): JsonResponse
    {
        $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $userMessage = trim($request->input('message'));

        // ── Step 1: Parse intent via OpenRouter ──
        $intent = $this->gemini->parseIntent($userMessage);

        // ── Step 2: Execute via AssetService ──
        $result = $this->assets->dispatch($intent);

        // ── Step 3: Build full response ──
        return response()->json([
            'input'         => $userMessage,
            'function_call' => $intent['function_call'] ?? null,
            'ai_error'      => $intent['error']      ?? null,
            'raw_error'     => $intent['raw_error']  ?? null,
            'status'        => $result['status'],
            'message'       => $result['message'],
            'data'          => $result['data'] ?? [],
        ]);
    }
}
