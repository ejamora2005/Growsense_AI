<?php

use App\Http\Controllers\AI\GeminiController;
use App\Http\Controllers\AI\LettucePredictionController;
use App\Http\Controllers\HydroponicsMonitorController;
use App\Models\MonitorPlantSet;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function (): View|RedirectResponse {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('landing');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('ai', 'ai')
    ->middleware(['auth', 'verified'])
    ->name('ai');

Route::get('monitor', [HydroponicsMonitorController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('monitor');

Route::post('monitor/enroll', [HydroponicsMonitorController::class, 'enroll'])
    ->middleware(['auth', 'verified', 'throttle:30,1'])
    ->name('monitor.enroll');

Route::post('monitor/activate', [HydroponicsMonitorController::class, 'activate'])
    ->middleware(['auth', 'verified', 'throttle:30,1'])
    ->name('monitor.activate');

Route::post('monitor/remove', [HydroponicsMonitorController::class, 'remove'])
    ->middleware(['auth', 'verified', 'throttle:30,1'])
    ->name('monitor.remove');

Route::post('ai/generate', [GeminiController::class, 'generate'])
    ->middleware(['auth', 'verified', 'throttle:30,1'])
    ->name('ai.generate');

Route::post('ai/predict-lettuce', [LettucePredictionController::class, 'predict'])
    ->middleware(['auth', 'verified', 'throttle:60,1'])
    ->name('ai.predict.lettuce');

Route::get('profile', function (): View {
    /** @var \App\Models\User $user */
    $user = auth()->user();

    $plantRecords = MonitorPlantSet::query()
        ->where('user_id', $user->id)
        ->get();

    $plantAges = $plantRecords->map(function (MonitorPlantSet $record): int {
        if ($record->planted_on) {
            return max(0, $record->planted_on->copy()->startOfDay()->diffInDays(now()->startOfDay()));
        }

        return max(0, (int) $record->days_planted);
    });

    $totalPlantSets = $plantRecords->count();
    $activePlantSets = $plantRecords->where('is_active', true)->count();
    $harvestWindowSets = $plantAges->filter(fn (int $age): bool => $age >= 32)->count();
    $avgPlantAge = $plantAges->isNotEmpty() ? (int) round((float) $plantAges->avg()) : 0;
    $daysToHarvest = $plantAges->map(fn (int $age): int => max(0, 35 - $age));
    $nearestHarvestIn = $daysToHarvest->isNotEmpty() ? (int) $daysToHarvest->min() : null;

    if ($totalPlantSets === 0) {
        $plantInsight = 'No planted sets yet. Add your first set in the Monitor page.';
    } elseif ($nearestHarvestIn === 0) {
        $plantInsight = $harvestWindowSets.' set(s) are currently within harvest window.';
    } else {
        $plantInsight = 'Nearest harvest target in '.$nearestHarvestIn.' day(s).';
    }

    return view('profile', [
        'totalPlantSets' => $totalPlantSets,
        'activePlantSets' => $activePlantSets,
        'harvestWindowSets' => $harvestWindowSets,
        'avgPlantAge' => $avgPlantAge,
        'nearestHarvestIn' => $nearestHarvestIn,
        'plantInsight' => $plantInsight,
    ]);
})
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
