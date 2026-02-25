<?php

namespace App\Http\Controllers;

use App\Models\MonitorPlantSet;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HydroponicsMonitorController extends Controller
{
    public function index(): View
    {
        $datasetPath = storage_path('app/ml/datasets/lettuce_dataset.csv');
        $predictionPath = storage_path('app/ml/datasets/unseen_predictions.csv');
        $userId = (int) auth()->id();

        $records = $this->loadMonitoringRecords($datasetPath);
        $predictions = $this->loadPredictionRecords($predictionPath);
        $enrolledPlants = $this->loadEnrolledPlants($userId);
        $activePlant = collect($enrolledPlants)->first(fn (array $plant) => ($plant['is_active'] ?? false) === true);

        if (! $activePlant && $enrolledPlants !== []) {
            $activePlant = $enrolledPlants[0];
        }

        $latest = $records[count($records) - 1] ?? null;
        $recent24 = array_slice($records, -24);
        $trend7 = array_slice($records, -7);

        $averages = [
            'temperature' => $this->average($recent24, 'temperature'),
            'humidity' => $this->average($recent24, 'humidity'),
            'tds' => $this->average($recent24, 'tds'),
            'ph' => $this->average($recent24, 'ph'),
        ];

        $latestPrediction = $predictions[count($predictions) - 1] ?? null;
        $alerts = $this->buildAlerts($latest, $averages);
        $stageCounts = $this->buildStageCounts($enrolledPlants);
        $criticalAlertCount = count(array_filter($alerts, fn (array $alert): bool => ($alert['type'] ?? '') === 'warn'));
        $infoAlertCount = count(array_filter($alerts, fn (array $alert): bool => ($alert['type'] ?? '') === 'info'));
        $recommendedTasks = $this->buildRecommendedTasks($latest, $activePlant, $averages);
        $harvestDate = null;

        if ($activePlant) {
            $latest = $latest ?? [];
            $latest['plant_id'] = $activePlant['plant_label'];
            $latest['growth_days'] = $activePlant['age_days'];

            if (is_numeric($activePlant['days_to_harvest'] ?? null)) {
                $harvestDate = now()->copy()->startOfDay()->addDays((int) $activePlant['days_to_harvest'])->format('M d, Y');
            }
        }

        return view('monitor', [
            'latest' => $latest,
            'averages' => $averages,
            'trend7' => $trend7,
            'alerts' => $alerts,
            'healthScore' => $this->healthScore($latest),
            'latestPrediction' => $latestPrediction,
            'lastUpdated' => $latest['date_display'] ?? 'No data',
            'recordCount' => count($records),
            'enrolledPlants' => $enrolledPlants,
            'activePlant' => $activePlant,
            'stageCounts' => $stageCounts,
            'criticalAlertCount' => $criticalAlertCount,
            'infoAlertCount' => $infoAlertCount,
            'recommendedTasks' => $recommendedTasks,
            'harvestDate' => $harvestDate,
        ]);
    }

    public function enroll(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plant_label' => ['required', 'string', 'max:100'],
            'days_planted' => ['required', 'integer', 'min:0', 'max:120'],
        ]);

        $daysPlanted = (int) $data['days_planted'];
        $userId = (int) auth()->id();

        DB::transaction(function () use ($userId, $data, $daysPlanted): void {
            MonitorPlantSet::query()
                ->where('user_id', $userId)
                ->update(['is_active' => false]);

            MonitorPlantSet::query()->create([
                'user_id' => $userId,
                'plant_label' => trim($data['plant_label']),
                'days_planted' => $daysPlanted,
                'planted_on' => now()->copy()->subDays($daysPlanted)->toDateString(),
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('monitor')
            ->with('status', 'New plant set enrolled from database and now actively monitored.');
    }

    public function activate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plant_id' => ['required', 'integer'],
        ]);

        $userId = (int) auth()->id();
        $target = MonitorPlantSet::query()
            ->where('id', (int) $data['plant_id'])
            ->where('user_id', $userId)
            ->first();

        if (! $target) {
            return redirect()->route('monitor')->withErrors([
                'plant_id' => 'The selected plant set was not found.',
            ]);
        }

        DB::transaction(function () use ($userId, $target): void {
            MonitorPlantSet::query()
                ->where('user_id', $userId)
                ->update(['is_active' => false]);

            $target->is_active = true;
            $target->save();
        });

        return redirect()
            ->route('monitor')
            ->with('status', 'Active monitor set updated.');
    }

    public function remove(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plant_id' => ['required', 'integer'],
        ]);

        $userId = (int) auth()->id();
        $target = MonitorPlantSet::query()
            ->where('id', (int) $data['plant_id'])
            ->where('user_id', $userId)
            ->first();

        if (! $target) {
            return redirect()->route('monitor')->withErrors([
                'plant_id' => 'The selected plant set was not found.',
            ]);
        }

        DB::transaction(function () use ($userId, $target): void {
            $wasActive = (bool) $target->is_active;
            $target->delete();

            if ($wasActive) {
                $replacement = MonitorPlantSet::query()
                    ->where('user_id', $userId)
                    ->orderByDesc('created_at')
                    ->first();

                if ($replacement) {
                    $replacement->is_active = true;
                    $replacement->save();
                }
            }
        });

        return redirect()
            ->route('monitor')
            ->with('status', 'Plant set removed from monitor.');
    }

    private function loadMonitoringRecords(string $path): array
    {
        $rows = $this->readCsvRows($path);
        $records = [];

        foreach ($rows as $row) {
            $dateRaw = $this->findByKeyword($row, ['date']);
            $date = $this->parseDate($dateRaw);

            $records[] = [
                'plant_id' => $this->findByKeyword($row, ['plant', 'id']) ?? '-',
                'date' => $date,
                'date_display' => $date ? $date->format('M d, Y') : (string) ($dateRaw ?? '-'),
                'temperature' => $this->toFloat($this->findByKeyword($row, ['temperature'])),
                'humidity' => $this->toFloat($this->findByKeyword($row, ['humidity'])),
                'tds' => $this->toFloat($this->findByKeyword($row, ['tds'])),
                'ph' => $this->toFloat($this->findByKeyword($row, ['ph'])),
                'growth_days' => $this->toFloat($this->findByKeyword($row, ['growth', 'days'])),
            ];
        }

        usort($records, function (array $left, array $right): int {
            $leftDate = $left['date'];
            $rightDate = $right['date'];

            if (! $leftDate && ! $rightDate) {
                return 0;
            }

            if (! $leftDate) {
                return -1;
            }

            if (! $rightDate) {
                return 1;
            }

            return $leftDate->getTimestamp() <=> $rightDate->getTimestamp();
        });

        return $records;
    }

    private function loadPredictionRecords(string $path): array
    {
        $rows = $this->readCsvRows($path);
        $predictions = [];

        foreach ($rows as $row) {
            $dateRaw = $this->findByKeyword($row, ['date']);
            $date = $this->parseDate($dateRaw);

            $predictions[] = [
                'date' => $date,
                'date_display' => $date ? $date->format('M d, Y') : (string) ($dateRaw ?? '-'),
                'predicted_growth_days' => $this->toFloat($this->findByKeyword($row, ['predicted', 'growth', 'days'])),
            ];
        }

        usort($predictions, function (array $left, array $right): int {
            $leftDate = $left['date'];
            $rightDate = $right['date'];

            if (! $leftDate && ! $rightDate) {
                return 0;
            }

            if (! $leftDate) {
                return -1;
            }

            if (! $rightDate) {
                return 1;
            }

            return $leftDate->getTimestamp() <=> $rightDate->getTimestamp();
        });

        return $predictions;
    }

    private function readCsvRows(string $path): array
    {
        if (! file_exists($path)) {
            return [];
        }

        $handle = @fopen($path, 'r');
        if (! $handle) {
            return [];
        }

        $headers = fgetcsv($handle, 0, ',', '"', '\\');
        if (! is_array($headers) || $headers === []) {
            fclose($handle);

            return [];
        }

        $headers = array_map(function ($header): string {
            $value = (string) $header;
            $value = preg_replace('/^\xEF\xBB\xBF/', '', $value) ?? $value;

            return trim($value);
        }, $headers);

        $rows = [];
        while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
            if (! is_array($line)) {
                continue;
            }

            if (count(array_filter($line, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $row = [];
            foreach ($headers as $index => $header) {
                $row[$header] = isset($line[$index]) ? trim((string) $line[$index]) : null;
            }

            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }

    private function loadEnrolledPlants(int $userId): array
    {
        $records = MonitorPlantSet::query()
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        if ($records->isEmpty()) {
            $this->importLegacyEnrollments($userId);

            $records = MonitorPlantSet::query()
                ->where('user_id', $userId)
                ->orderByDesc('created_at')
                ->get();
        }

        return $records->map(function (MonitorPlantSet $record): array {
            $plantedOn = $record->planted_on instanceof Carbon
                ? $record->planted_on
                : $this->parseDate((string) $record->planted_on);
            $createdAt = $record->created_at instanceof Carbon
                ? $record->created_at
                : $this->parseDate((string) $record->created_at);

            $fallbackDays = (int) ($record->days_planted ?? 0);
            $ageDays = $plantedOn
                ? max(0, $plantedOn->copy()->startOfDay()->diffInDays(now()->startOfDay()))
                : max(0, $fallbackDays);

            $harvestTargetDays = 35;
            return [
                'id' => (string) $record->id,
                'plant_label' => (string) ($record->plant_label ?? 'Unnamed Plant Set'),
                'planted_on_display' => $plantedOn ? $plantedOn->format('M d, Y') : '-',
                'age_days' => $ageDays,
                'days_to_harvest' => max(0, $harvestTargetDays - $ageDays),
                'status' => $this->growthStage($ageDays),
                'created_at' => $createdAt,
                'is_active' => (bool) $record->is_active,
            ];
        })->values()->all();
    }

    private function importLegacyEnrollments(int $userId): void
    {
        $legacyPath = storage_path('app/ml/monitor_enrollments.json');

        if (! file_exists($legacyPath)) {
            return;
        }

        $json = @file_get_contents($legacyPath);
        if (! is_string($json) || trim($json) === '') {
            return;
        }

        $decoded = json_decode($json, true);
        if (! is_array($decoded) || $decoded === []) {
            return;
        }

        $rows = array_values(array_filter($decoded, fn ($row) => is_array($row)));
        if ($rows === []) {
            return;
        }

        DB::transaction(function () use ($rows, $userId): void {
            $lastIndex = count($rows) - 1;

            foreach ($rows as $index => $row) {
                $daysPlanted = max(0, (int) ($row['days_planted'] ?? 0));
                $plantLabel = trim((string) ($row['plant_label'] ?? 'Unnamed Plant Set'));
                $plantedOn = $this->parseDate((string) ($row['planted_on'] ?? ''));
                $plantedDate = $plantedOn
                    ? $plantedOn->toDateString()
                    : now()->copy()->subDays($daysPlanted)->toDateString();

                $entry = MonitorPlantSet::query()->firstOrCreate(
                    [
                        'user_id' => $userId,
                        'plant_label' => $plantLabel,
                        'planted_on' => $plantedDate,
                    ],
                    [
                        'days_planted' => $daysPlanted,
                        'is_active' => false,
                    ]
                );

                $entry->days_planted = $daysPlanted;
                $entry->is_active = $index === $lastIndex;
                $entry->save();
            }
        });
    }

    private function growthStage(int $ageDays): string
    {
        if ($ageDays <= 7) {
            return 'Seedling';
        }

        if ($ageDays <= 21) {
            return 'Vegetative';
        }

        if ($ageDays <= 31) {
            return 'Maturing';
        }

        return 'Harvest Window';
    }

    private function buildStageCounts(array $enrolledPlants): array
    {
        $stages = [
            'Seedling' => 0,
            'Vegetative' => 0,
            'Maturing' => 0,
            'Harvest Window' => 0,
        ];

        foreach ($enrolledPlants as $plant) {
            $stage = (string) ($plant['status'] ?? '');
            if (array_key_exists($stage, $stages)) {
                $stages[$stage]++;
            }
        }

        return $stages;
    }

    private function buildRecommendedTasks(?array $latest, ?array $activePlant, array $averages): array
    {
        $tasks = [];

        if (! $activePlant) {
            return [
                'Enroll a plant set to start cycle-specific monitoring and harvest planning.',
                'Run a fresh sensor capture so dashboard analytics and alerts can sync.',
            ];
        }

        if (is_numeric($latest['ph'] ?? null) && ((float) $latest['ph'] < 5.7 || (float) $latest['ph'] > 6.6)) {
            $tasks[] = 'Adjust pH gradually back to 5.7 - 6.6 and recheck in 20 minutes.';
        }

        if (is_numeric($latest['temperature'] ?? null) && (float) $latest['temperature'] > 33.0) {
            $tasks[] = 'Increase cooling or airflow around the reservoir to reduce heat stress.';
        }

        if (is_numeric($latest['tds'] ?? null) && ((float) $latest['tds'] < 450 || (float) $latest['tds'] > 950)) {
            $tasks[] = 'Review nutrient concentration and calibrate dosing pumps before next cycle.';
        }

        if (is_numeric($averages['humidity'] ?? null) && (float) $averages['humidity'] < 50.0) {
            $tasks[] = 'Raise humidity band or reduce fan intensity to limit water loss.';
        }

        if (is_numeric($activePlant['days_to_harvest'] ?? null) && (int) $activePlant['days_to_harvest'] <= 7) {
            $tasks[] = 'Prepare harvest tools and sanitize trays for the next 7-day harvest window.';
        }

        if ($tasks === []) {
            $tasks[] = 'Maintain current nutrient schedule and log sensor readings every 4 hours.';
            $tasks[] = 'Inspect roots and leaf color for early stress indicators during rounds.';
            $tasks[] = 'Validate pH and TDS calibration once per shift to keep forecasts accurate.';
        }

        return array_slice($tasks, 0, 4);
    }

    private function findByKeyword(array $row, array $keywords): ?string
    {
        foreach ($row as $key => $value) {
            $normalizedKey = strtolower(preg_replace('/[^a-z0-9]+/', '', (string) $key) ?? '');

            $matches = true;
            foreach ($keywords as $keyword) {
                if (! str_contains($normalizedKey, strtolower($keyword))) {
                    $matches = false;
                    break;
                }
            }

            if ($matches) {
                return $value !== null ? (string) $value : null;
            }
        }

        return null;
    }

    private function parseDate(?string $value): ?Carbon
    {
        if (! $value) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private function toFloat(?string $value): ?float
    {
        if ($value === null) {
            return null;
        }

        $clean = preg_replace('/[^0-9\.\-]/', '', $value);

        if ($clean === null || $clean === '' || ! is_numeric($clean)) {
            return null;
        }

        return (float) $clean;
    }

    private function average(array $records, string $field): ?float
    {
        $values = array_values(array_filter(
            array_map(fn (array $record) => $record[$field] ?? null, $records),
            fn ($value) => is_numeric($value)
        ));

        if ($values === []) {
            return null;
        }

        return array_sum($values) / count($values);
    }

    private function healthScore(?array $latest): int
    {
        if (! $latest) {
            return 0;
        }

        $score = 100;

        $temperature = $latest['temperature'];
        $humidity = $latest['humidity'];
        $ph = $latest['ph'];
        $tds = $latest['tds'];

        if (is_numeric($temperature)) {
            $score -= (int) min(18, abs((float) $temperature - 28.0) * 2.8);
        }

        if (is_numeric($humidity)) {
            $score -= (int) min(12, abs((float) $humidity - 60.0) * 0.5);
        }

        if (is_numeric($ph)) {
            $score -= (int) min(14, abs((float) $ph - 6.2) * 16.0);
        }

        if (is_numeric($tds)) {
            $score -= (int) min(16, abs((float) $tds - 650.0) / 26.0);
        }

        return max(0, min(100, $score));
    }

    private function buildAlerts(?array $latest, array $averages): array
    {
        $alerts = [];

        if (! $latest) {
            return [
                ['type' => 'warn', 'text' => 'No monitoring records found in dataset.'],
            ];
        }

        if (is_numeric($latest['ph']) && ((float) $latest['ph'] < 5.7 || (float) $latest['ph'] > 6.6)) {
            $alerts[] = ['type' => 'warn', 'text' => 'pH is outside ideal lettuce band (5.7 - 6.6).'];
        }

        if (is_numeric($latest['temperature']) && (float) $latest['temperature'] > 33.0) {
            $alerts[] = ['type' => 'warn', 'text' => 'Ambient temperature is high. Consider extra cooling.'];
        }

        if (is_numeric($latest['tds']) && ((float) $latest['tds'] < 450 || (float) $latest['tds'] > 950)) {
            $alerts[] = ['type' => 'warn', 'text' => 'TDS value may require nutrient adjustment.'];
        }

        if ($alerts === []) {
            $alerts[] = ['type' => 'ok', 'text' => 'All key parameters are within acceptable range.'];
        }

        if (is_numeric($averages['humidity']) && (float) $averages['humidity'] < 50.0) {
            $alerts[] = ['type' => 'info', 'text' => '24h humidity average is low; monitor water loss.'];
        }

        return $alerts;
    }
}
