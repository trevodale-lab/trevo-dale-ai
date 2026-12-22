<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:10000'],
        ]);

        $apiKey = config('services.gemini.api_key');
        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json(['message' => 'The AI service is not configured. Please try again later.'], 503);
        }

        $model = config('services.gemini.model', 'gemini-3.6-flash');

        try {
            $response = Http::acceptJson()
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->timeout(60)
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                    'contents' => [[
                        'parts' => [[
                            'text' => 'You are TREVO AI, built by Trevo Dale from Tanzania. Keep answers concise, use plain text, and answer in the same language as the user. User says: '.$data['message'],
                        ]],
                    ]],
                ]);
        } catch (ConnectionException $exception) {
            $error = $exception->getMessage();

            Log::error('Gemini API connection failed.', ['error' => $error]);
            error_log('Gemini API connection failed: '.$error);

            return response()->json(['message' => 'The AI service could not be reached. Please try again.'], 502);
        }

        if (! $response->successful()) {
            Log::warning('Gemini API returned an unsuccessful response.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json(['message' => 'The AI service could not complete your request. Please try again.'], 502);
        }

        $reply = $response->json('candidates.0.content.parts.0.text');
        if (! is_string($reply) || trim($reply) === '') {
            Log::warning('Gemini API response did not contain a reply.', ['body' => $response->body()]);

            return response()->json(['message' => 'The AI service returned an empty reply. Please try again.'], 502);
        }

        $chat = $request->user()->chats()->create([
            'message' => $data['message'],
            'reply' => $reply,
        ]);

        return response()->json([
            'id' => $chat->id,
            'message' => $chat->message,
            'reply' => $chat->reply,
            'created_at' => $chat->created_at,
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->chats()
                ->latest()
                ->limit(20)
                ->get(['id', 'message', 'reply', 'created_at'])
        );
    }

    public function destroy(Request $request, int $chat): JsonResponse
    {
        $request->user()->chats()->findOrFail($chat)->delete();

        return response()->json(['ok' => true]);
    }
}
