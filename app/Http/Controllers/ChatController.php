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

        $apiKey = config('services.groq.api_key');
        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json(['message' => 'The AI service is not configured. Please try again later.'], 503);
        }

        $model = config('services.groq.model', 'openai/gpt-oss-20b');

        try {
            $response = Http::acceptJson()
                ->withToken($apiKey)
                ->timeout(60)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are TREVO AI, built by Trevo Dale from Tanzania. Keep answers concise, use readable plain text, and answer in the same language as the user. Avoid Markdown headings and emphasis; use short paragraphs and simple lists.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $data['message'],
                        ],
                    ],
                ]);
        } catch (ConnectionException $exception) {
            $error = $exception->getMessage();

            Log::error('Groq API connection failed.', ['error' => $error]);
            error_log('Groq API connection failed: '.$error);

            return response()->json(['message' => 'The AI service could not be reached. Please try again.'], 502);
        }

        if (! $response->successful()) {
            Log::warning('Groq API returned an unsuccessful response.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json(['message' => 'The AI service could not complete your request. Please try again.'], 502);
        }

        $reply = $response->json('choices.0.message.content');
        if (! is_string($reply) || trim($reply) === '') {
            Log::warning('Groq API response did not contain a reply.', ['body' => $response->body()]);

            return response()->json(['message' => 'The AI service returned an empty reply. Please try again.'], 502);
        }

        $reply = $this->formatReply($reply);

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

    private function formatReply(string $reply): string
    {
        $reply = str_replace(["\r\n", "\r"], "\n", $reply);
        $reply = preg_replace('/^[ \t]*```[^\r\n]*(?:\n|$)/m', '', $reply) ?? $reply;
        $reply = preg_replace('/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/', '$1 ($2)', $reply) ?? $reply;
        $reply = preg_replace('/^[ \t]{0,3}#{1,6}[ \t]*/m', '', $reply) ?? $reply;
        $reply = preg_replace('/^[ \t]*>[ \t]?/m', '', $reply) ?? $reply;
        $reply = preg_replace('/^([ \t]*)[*+-][ \t]+/m', '$1• ', $reply) ?? $reply;
        $reply = preg_replace('/^[ \t]*(?:-{3,}|_{3,}|\*{3,})[ \t]*$/m', '', $reply) ?? $reply;
        $reply = str_replace(['**', '__', '`'], '', $reply);
        $reply = preg_replace('/(?<!\w)_([^_\r\n]+)_(?!\w)|(?<!\*)\*([^*\r\n]+)\*(?!\*)/u', '$1$2', $reply) ?? $reply;
        $reply = preg_replace('/\n{3,}/', "\n\n", $reply) ?? $reply;

        return trim(preg_replace('/[ \t]+$/m', '', $reply) ?? $reply);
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
