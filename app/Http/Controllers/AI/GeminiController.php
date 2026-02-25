<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class GeminiController extends Controller
{
    private const OFF_TOPIC_MESSAGE = 'I can only assist with GrowSense AI project topics (hydroponic lettuce monitoring, prediction, datasets, sensors, and app features). Please ask a project-related question.';

    private const PROJECT_SCOPE_HINTS = [
        'growsense',
        'hydroponic',
        'hydroponics',
        'lettuce',
        'crop',
        'growth',
        'predict',
        'prediction',
        'dataset',
        'model',
        'training',
        'sensor',
        'temperature',
        'humidity',
        'ph',
        'tds',
        'ec',
        'nutrient',
        'harvest',
        'dashboard',
        'ai lab',
        'monitor',
        'profile',
    ];

    public function generate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'model' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9._-]+$/'],
            'system_prompt' => ['nullable', 'string', 'max:4000'],
            'prompt' => ['required', 'string', 'max:12000'],
        ]);

        if (! $this->isProjectRelatedPrompt($data['prompt'])) {
            return response()->json([
                'text' => self::OFF_TOPIC_MESSAGE,
                'restricted' => true,
            ]);
        }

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
            'systemInstruction' => [
                'role' => 'system',
                'parts' => [
                    ['text' => $this->buildSystemInstruction($data['system_prompt'] ?? null)],
                ],
            ],
        ];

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

    private function buildSystemInstruction(?string $userSystemPrompt): string
    {
        $policy = <<<'TEXT'
You are the GrowSense AI assistant for a hydroponic lettuce growth prediction project.
Only answer questions directly related to this project, including:
- hydroponic lettuce operations
- sensor readings (temperature, humidity, pH, TDS, EC) and interpretation
- growth prediction, model training, datasets, and outputs
- GrowSense app features and workflows (Dashboard, AI Lab, Monitor, Profile)
- troubleshooting and implementation related to this project

If the user asks anything outside this scope, refuse briefly and ask for a project-related question.
Do not provide unrelated answers.
TEXT;

        if (! is_string($userSystemPrompt) || trim($userSystemPrompt) === '') {
            return $policy;
        }

        return $policy."\n\nProject context from user (must stay within scope):\n".trim($userSystemPrompt);
    }

    private function isProjectRelatedPrompt(string $prompt): bool
    {
        $normalizedPrompt = Str::lower(trim($prompt));

        foreach (self::PROJECT_SCOPE_HINTS as $hint) {
            if (str_contains($normalizedPrompt, $hint)) {
                return true;
            }
        }

        return false;
    }
}
