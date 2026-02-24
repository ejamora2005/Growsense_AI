<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Throwable;

class GeminiController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'model' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9._-]+$/'],
            'system_prompt' => ['nullable', 'string', 'max:4000'],
            'prompt' => ['required', 'string', 'max:12000'],
        ]);

        $apiKey = config('services.gemini.api_key');

        if (! $apiKey) {
            return response()->json([
                'message' => 'Gemini API key is not configured. Set GEMINI_API_KEY in .env.',
            ], 500);
        }

        $model = $data['model'] ?: config('services.gemini.default_model', 'gemini-2.5-flash');
        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $data['prompt']],
                    ],
                ],
            ],
        ];

        if (! empty($data['system_prompt'])) {
            $payload['systemInstruction'] = [
                'role' => 'system',
                'parts' => [
                    ['text' => $data['system_prompt']],
                ],
            ];
        }

        try {
            $response = Http::acceptJson()
                ->timeout((int) config('services.gemini.timeout', 30))
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->post("{$baseUrl}/models/{$model}:generateContent", $payload);

            $body = $response->json();

            if (! $response->successful()) {
                return response()->json([
                    'message' => data_get($body, 'error.message', 'Gemini request failed.'),
                    'status' => $response->status(),
                    'details' => $body,
                ], $response->status());
            }

            $parts = data_get($body, 'candidates.0.content.parts', []);
            $text = collect($parts)
                ->pluck('text')
                ->filter(fn ($part) => is_string($part) && trim($part) !== '')
                ->implode("\n\n");

            if ($text === '') {
                return response()->json([
                    'message' => 'Gemini returned no text output.',
                    'raw' => $body,
                ], 422);
            }

            return response()->json([
                'text' => $text,
                'model' => $model,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Unable to contact Gemini API.',
            ], 500);
        }
    }
}
