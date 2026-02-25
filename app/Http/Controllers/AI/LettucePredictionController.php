<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Throwable;

class LettucePredictionController extends Controller
{
    public function predict(Request $request): JsonResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'temperature_c' => ['required', 'numeric'],
            'humidity_percent' => ['required', 'numeric'],
            'tds_ppm' => ['required', 'numeric'],
            'ph_level' => ['required', 'numeric'],
        ]);

        $pythonBin = (string) config('services.ml.python_bin', 'python');
        $scriptPath = (string) config('services.ml.predict_script_path', base_path('scripts/predict_lettuce.py'));
        $modelPath = (string) config('services.ml.model_path', storage_path('app/ml/models/lettuce_svr_model.pkl'));
        $tempDir = (string) config('services.ml.temp_dir', storage_path('app/tmp/python'));

        if (! is_dir($tempDir)) {
            @mkdir($tempDir, 0775, true);
        }

        if (! is_writable($tempDir)) {
            $tempDir = sys_get_temp_dir();
        }

        $systemRoot = getenv('SYSTEMROOT') ?: getenv('SystemRoot') ?: 'C:\\Windows';
        $windowsDir = getenv('WINDIR') ?: $systemRoot;

        if (! file_exists($scriptPath)) {
            return response()->json([
                'message' => 'Prediction script was not found.',
            ], 500);
        }

        if (! file_exists($modelPath)) {
            return response()->json([
                'message' => 'Trained model file was not found. Run python scripts/train_lettuce_model.py first.',
            ], 500);
        }

        $payload = [
            'model_path' => $modelPath,
            'date' => (string) $data['date'],
            'temperature_c' => (float) $data['temperature_c'],
            'humidity_percent' => (float) $data['humidity_percent'],
            'tds_ppm' => (float) $data['tds_ppm'],
            'ph_level' => (float) $data['ph_level'],
        ];

        try {
            $processEnv = [
                'PYTHONHASHSEED' => (string) config('services.ml.python_hash_seed', '1'),
                'PYTHONIOENCODING' => 'utf-8',
                'SYSTEMROOT' => $systemRoot,
                'WINDIR' => $windowsDir,
                'TEMP' => $tempDir,
                'TMP' => $tempDir,
            ];

            $process = new Process([$pythonBin, $scriptPath], base_path(), $processEnv);
            $process->setInput(json_encode($payload, JSON_UNESCAPED_SLASHES));
            $process->setTimeout((int) config('services.ml.timeout', 20));
            $process->run();

            if (! $process->isSuccessful()) {
                $stderr = trim($process->getErrorOutput());
                $stdout = trim($process->getOutput());

                return response()->json([
                    'message' => 'Python prediction process failed.',
                    'error' => $stderr !== '' ? $stderr : ($stdout !== '' ? $stdout : 'No process output captured.'),
                    'exit_code' => $process->getExitCode(),
                ], 500);
            }

            $decoded = json_decode($process->getOutput(), true);

            if (! is_array($decoded) || ! array_key_exists('prediction', $decoded)) {
                return response()->json([
                    'message' => 'Prediction script returned invalid output.',
                ], 500);
            }

            return response()->json([
                'prediction_growth_days' => $decoded['prediction'],
                'model_path' => $modelPath,
                'input' => $decoded['input'] ?? $payload,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Unable to generate prediction right now.',
            ], 500);
        }
    }
}
