<x-app-layout>
    @php
        $latestDateLabel = $latest['date_display'] ?? 'No data';
        $enrolledCount = count($enrolledPlants ?? []);
        $activeAge = is_numeric($activePlant['age_days'] ?? null) ? (int) $activePlant['age_days'].' day(s)' : 'N/A';
        $harvestEta = $harvestDate ?? 'N/A';

        $fmt = function ($value, $suffix = '') {
            if (! is_numeric($value)) {
                return 'N/A';
            }

            return number_format((float) $value, 1).$suffix;
        };
    @endphp

    <x-slot name="header">
        <div class="mon-head">
            <div>
                <p class="mon-kicker">Hydroponics Monitoring</p>
                <h2 class="mon-title font-head">Lettuce Monitor Station</h2>
                <p class="mon-sub">Track active batches, sensor trends, and harvest readiness in one workspace.</p>
            </div>

            <div class="mon-head-meta">
                <span class="mon-chip">Records: {{ $recordCount }}</span>
                <span class="mon-chip">Last Update: {{ $lastUpdated }}</span>
                @if (! empty($activePlant))
                    <span class="mon-chip mon-chip-active">Active: {{ $activePlant['plant_label'] }}</span>
                @endif
            </div>
        </div>
    </x-slot>

    @if (session('status'))
        <section class="mon-feedback mon-feedback-ok">{{ session('status') }}</section>
    @endif

    @if ($errors->any())
        <section class="mon-feedback mon-feedback-err">{{ $errors->first() }}</section>
    @endif

    <section class="mon-top-grid">
        <article class="mon-kpi">
            <p class="label">Active Set Age</p>
            <p class="value">{{ $activeAge }}</p>
            <p class="note">Current monitored crop cycle</p>
        </article>
        <article class="mon-kpi">
            <p class="label">Estimated Harvest</p>
            <p class="value">{{ $harvestEta }}</p>
            <p class="note">Based on active set growth age</p>
        </article>
        <article class="mon-kpi">
            <p class="label">Enrolled Sets</p>
            <p class="value">{{ $enrolledCount }}</p>
            <p class="note">Plant sets tracked in monitor</p>
        </article>
        <article class="mon-kpi">
            <p class="label">Alert Summary</p>
            <p class="value">{{ $criticalAlertCount }} Critical</p>
            <p class="note">{{ $infoAlertCount }} info notifications</p>
        </article>
    </section>

    <section class="mon-main-grid">
        <article class="mon-panel mon-panel-wide">
            <div class="mon-panel-head">
                <div>
                    <p class="mini">Environment Trend</p>
                    <h3 class="font-head">Live Lettuce Condition</h3>
                </div>
                <span class="badge">Plant ID: {{ $latest['plant_id'] ?? '-' }}</span>
            </div>

            <section class="mon-metrics">
                <article class="mon-metric">
                    <p class="label">Temperature</p>
                    <p class="value">{{ $fmt($latest['temperature'] ?? null, ' &deg;C') }}</p>
                    <p class="note">24h avg: {{ $fmt($averages['temperature'] ?? null, ' &deg;C') }}</p>
                </article>
                <article class="mon-metric">
                    <p class="label">Humidity</p>
                    <p class="value">{{ $fmt($latest['humidity'] ?? null, '%') }}</p>
                    <p class="note">24h avg: {{ $fmt($averages['humidity'] ?? null, '%') }}</p>
                </article>
                <article class="mon-metric">
                    <p class="label">pH Level</p>
                    <p class="value">{{ $fmt($latest['ph'] ?? null) }}</p>
                    <p class="note">24h avg: {{ $fmt($averages['ph'] ?? null) }}</p>
                </article>
                <article class="mon-metric">
                    <p class="label">TDS</p>
                    <p class="value">{{ $fmt($latest['tds'] ?? null, ' ppm') }}</p>
                    <p class="note">24h avg: {{ $fmt($averages['tds'] ?? null, ' ppm') }}</p>
                </article>
            </section>

            <div class="mon-bars">
                @foreach ($trend7 as $trend)
                    @php
                        $tempValue = (float) ($trend['temperature'] ?? 0);
                        $barHeight = max(18, min(95, ($tempValue / 40) * 100));
                    @endphp
                    <div class="bar-wrap">
                        <div class="bar" style="--h: {{ number_format($barHeight, 2, '.', '') }}%"></div>
                        <span>{{ $trend['date'] ? $trend['date']->format('M d') : '-' }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mon-health-row">
                <div class="score-ring" style="--score: {{ $healthScore }}">
                    <strong>{{ $healthScore }}%</strong>
                </div>

                <div class="mon-health-copy">
                    <p class="health-title">System Health Score</p>
                    <p class="health-note">Computed from temperature, humidity, pH, and TDS deviation bands.</p>

                    @if ($latestPrediction && is_numeric($latestPrediction['predicted_growth_days']))
                        <p class="health-prediction">
                            Predicted growth days: <strong>{{ number_format((float) $latestPrediction['predicted_growth_days'], 2) }}</strong>
                            <span>({{ $latestPrediction['date_display'] }})</span>
                        </p>
                    @else
                        <p class="health-prediction">Predicted growth days: <strong>N/A</strong></p>
                    @endif

                    <div class="snapshot">
                        <p><span>Date</span><strong>{{ $latestDateLabel }}</strong></p>
                        <p><span>Growth Day</span><strong>{{ $fmt($latest['growth_days'] ?? null) }}</strong></p>
                        <p><span>Plant ID</span><strong>{{ $latest['plant_id'] ?? '-' }}</strong></p>
                    </div>
                </div>
            </div>
        </article>

        <article class="mon-panel">
            <p class="mini">Alerts</p>
            <h3 class="font-head">Active Notifications</h3>

            <div class="alerts">
                @foreach ($alerts as $alert)
                    <p class="alert {{ $alert['type'] }}">
                        <span class="dot"></span>
                        {{ $alert['text'] }}
                    </p>
                @endforeach
            </div>

            <div class="stage-box">
                <p class="stage-title">Crop Stage Breakdown</p>
                <div class="stage-list">
                    @foreach ($stageCounts as $stage => $count)
                        @php
                            $ratio = $enrolledCount > 0 ? ($count / $enrolledCount) * 100 : 0;
                        @endphp
                        <div class="stage-item">
                            <p><span>{{ $stage }}</span><strong>{{ $count }}</strong></p>
                            <div class="stage-track">
                                <span style="width: {{ number_format($ratio, 2, '.', '') }}%"></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </article>

        <article class="mon-panel">
            <p class="mini">AI Guidance</p>
            <h3 class="font-head">Suggested Tasks</h3>

            <div class="task-list">
                @foreach ($recommendedTasks as $task)
                    <p>{{ $task }}</p>
                @endforeach
            </div>

            <div class="actions">
                <a href="{{ route('ai') }}" wire:navigate class="action-btn">Open AI Lab</a>
                <a href="{{ route('dashboard') }}" wire:navigate class="action-btn">Back to Dashboard</a>
            </div>
        </article>
    </section>

    <section class="mon-bottom-grid">
        <article class="mon-panel mon-panel-soft">
            <p class="mini">Enrollment</p>
            <h3 class="font-head">Enroll New Plant Set</h3>
            <p class="mon-note">Input the planted age in days so this set can be tracked and compared with active telemetry.</p>

            <form method="POST" action="{{ route('monitor.enroll') }}" class="mon-form">
                @csrf

                <label class="mon-field">
                    <span>Plant Set Label</span>
                    <input
                        id="plant_label"
                        name="plant_label"
                        type="text"
                        value="{{ old('plant_label') }}"
                        placeholder="Example: Greenhouse A - Batch 03"
                        required
                    >
                </label>
                @error('plant_label')
                    <p class="mon-error">{{ $message }}</p>
                @enderror

                <label class="mon-field">
                    <span>Days Planted</span>
                    <input
                        id="days_planted"
                        name="days_planted"
                        type="number"
                        min="0"
                        max="120"
                        value="{{ old('days_planted') }}"
                        placeholder="Example: 12"
                        required
                    >
                </label>
                @error('days_planted')
                    <p class="mon-error">{{ $message }}</p>
                @enderror

                <button type="submit" class="mon-btn mon-btn-primary">Enroll Plant Set</button>
            </form>
        </article>

        <article class="mon-panel mon-panel-soft">
            <p class="mini">Tracking</p>
            <h3 class="font-head">Enrolled Plant Sets</h3>

            @if (($enrolledPlants ?? []) === [])
                <p class="mon-empty">No enrolled plant sets yet.</p>
            @else
                <div class="mon-set-list">
                    @foreach ($enrolledPlants as $set)
                        @php
                            $isActiveSet = ! empty($activePlant) && ($activePlant['id'] ?? '') === ($set['id'] ?? '');
                        @endphp

                        <div class="mon-set-item{{ $isActiveSet ? ' is-active' : '' }}">
                            <div class="mon-set-head">
                                <p class="mon-set-name">{{ $set['plant_label'] }}</p>
                                <div class="mon-set-badges">
                                    @if ($isActiveSet)
                                        <span class="mon-set-active">Currently Monitored</span>
                                    @endif
                                    <span class="mon-set-stage">{{ $set['status'] }}</span>
                                </div>
                            </div>

                            <p class="mon-set-meta"><span>Planted On</span><strong>{{ $set['planted_on_display'] }}</strong></p>
                            <p class="mon-set-meta"><span>Current Age</span><strong>{{ $set['age_days'] }} day(s)</strong></p>
                            <p class="mon-set-meta"><span>Estimated Days To Harvest</span><strong>{{ $set['days_to_harvest'] }} day(s)</strong></p>

                            <div class="mon-set-actions">
                                @if (! $isActiveSet)
                                    <form method="POST" action="{{ route('monitor.activate') }}">
                                        @csrf
                                        <input type="hidden" name="plant_id" value="{{ $set['id'] }}">
                                        <button type="submit" class="mon-btn mon-btn-ghost">Set Active</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('monitor.remove') }}" onsubmit="return confirm('Remove this plant set from monitor?');">
                                    @csrf
                                    <input type="hidden" name="plant_id" value="{{ $set['id'] }}">
                                    <button type="submit" class="mon-btn mon-btn-danger">Remove</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </article>
    </section>

    <style>
        .mon-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .mon-kicker {
            margin: 0;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #567b67;
        }

        .mon-title {
            margin: 0.24rem 0 0;
            color: #103422;
            font-size: 1.34rem;
            font-weight: 800;
        }

        .mon-sub {
            margin: 0.38rem 0 0;
            color: #527764;
            font-size: 0.8rem;
            line-height: 1.45;
        }

        .mon-head-meta {
            display: inline-flex;
            align-items: center;
            gap: 0.44rem;
            flex-wrap: wrap;
        }

        .mon-chip {
            border-radius: 999px;
            border: 1px solid rgba(15, 42, 28, 0.15);
            background: rgba(255, 255, 255, 0.58);
            padding: 0.32rem 0.6rem;
            font-size: 0.72rem;
            font-weight: 700;
            color: #29523f;
        }

        .mon-chip-active {
            border-color: rgba(21, 128, 61, 0.42);
            background: rgba(22, 163, 74, 0.16);
            color: #166534;
            font-weight: 800;
        }

        .mon-feedback {
            margin-top: 0.84rem;
            border-radius: 12px;
            padding: 0.6rem 0.72rem;
            font-size: 0.79rem;
            font-weight: 700;
            line-height: 1.4;
        }

        .mon-feedback-ok {
            border: 1px solid rgba(21, 128, 61, 0.3);
            background: rgba(22, 163, 74, 0.12);
            color: #166534;
        }

        .mon-feedback-err {
            border: 1px solid rgba(185, 28, 28, 0.28);
            background: rgba(254, 226, 226, 0.72);
            color: #b91c1c;
        }

        .mon-top-grid {
            margin-top: 0.88rem;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.72rem;
        }

        .mon-kpi,
        .mon-panel {
            border: 1px solid rgba(15, 42, 28, 0.12);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 18px 34px -30px rgba(13, 30, 19, 0.52);
        }

        .mon-kpi {
            padding: 0.74rem 0.76rem;
        }

        .mon-kpi .label {
            margin: 0;
            font-size: 0.67rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #5e816d;
        }

        .mon-kpi .value {
            margin: 0.44rem 0 0;
            font-size: 1.2rem;
            font-weight: 900;
            color: #11462f;
            line-height: 1.08;
        }

        .mon-kpi .note {
            margin: 0.28rem 0 0;
            color: #5c7c68;
            font-size: 0.73rem;
        }

        .mon-main-grid {
            margin-top: 0.86rem;
            display: grid;
            grid-template-columns: 1.24fr 0.88fr 0.88fr;
            gap: 0.78rem;
        }

        .mon-bottom-grid {
            margin-top: 0.86rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.78rem;
        }

        .mon-panel {
            padding: 0.86rem 0.84rem;
        }

        .mon-panel-soft {
            background: linear-gradient(165deg, rgba(255, 255, 255, 0.96), rgba(240, 253, 244, 0.84));
        }

        .mon-panel-wide {
            min-width: 0;
        }

        .mon-panel-head {
            display: flex;
            justify-content: space-between;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .mini {
            margin: 0;
            font-size: 0.67rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #5e806d;
            font-weight: 800;
        }

        .mon-panel h3 {
            margin: 0.3rem 0 0;
            font-size: 1rem;
            color: #133726;
            font-weight: 800;
        }

        .badge {
            border-radius: 999px;
            border: 1px solid rgba(21, 128, 61, 0.35);
            background: rgba(22, 163, 74, 0.1);
            color: #166534;
            padding: 0.28rem 0.56rem;
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            height: fit-content;
        }

        .mon-metrics {
            margin-top: 0.8rem;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.58rem;
        }

        .mon-metric {
            border-radius: 12px;
            border: 1px solid rgba(15, 42, 28, 0.12);
            background: rgba(255, 255, 255, 0.94);
            padding: 0.52rem 0.56rem;
        }

        .mon-metric .label {
            margin: 0;
            font-size: 0.66rem;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: #5a7e69;
            font-weight: 800;
        }

        .mon-metric .value {
            margin: 0.38rem 0 0;
            font-size: 1.1rem;
            color: #12452e;
            font-weight: 900;
            line-height: 1.08;
        }

        .mon-metric .note {
            margin: 0.24rem 0 0;
            color: #5c7c68;
            font-size: 0.72rem;
        }

        .mon-bars {
            margin-top: 0.78rem;
            min-height: 136px;
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            align-items: end;
            gap: 0.34rem;
        }

        .bar-wrap {
            display: grid;
            justify-items: center;
            gap: 0.3rem;
        }

        .bar {
            width: 100%;
            height: var(--h);
            min-height: 18px;
            border-radius: 9px;
            background: linear-gradient(180deg, #22c55e, #15803d);
            box-shadow: 0 8px 16px -12px rgba(21, 128, 61, 0.82);
        }

        .bar-wrap span {
            font-size: 0.62rem;
            color: #5e7d6b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .mon-health-row {
            margin-top: 0.82rem;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 0.72rem;
            align-items: start;
        }

        .score-ring {
            --score: 40;
            width: 112px;
            height: 112px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            position: relative;
            background: conic-gradient(#16a34a calc(var(--score) * 1%), rgba(15, 42, 28, 0.12) 0);
        }

        .score-ring::before {
            content: '';
            width: 82px;
            height: 82px;
            border-radius: 50%;
            background: rgba(239, 252, 243, 0.96);
            border: 1px dashed rgba(15, 42, 28, 0.16);
        }

        .score-ring strong {
            position: absolute;
            font-size: 1.08rem;
            font-weight: 900;
            color: #14532d;
        }

        .health-title {
            margin: 0;
            font-size: 0.83rem;
            font-weight: 800;
            color: #194a33;
        }

        .health-note {
            margin: 0.32rem 0 0;
            font-size: 0.74rem;
            color: #587966;
            line-height: 1.42;
        }

        .health-prediction {
            margin: 0.42rem 0 0;
            font-size: 0.75rem;
            color: #355d48;
        }

        .health-prediction strong {
            color: #14532d;
        }

        .health-prediction span {
            color: #5b7e6a;
            font-size: 0.69rem;
        }

        .snapshot {
            margin-top: 0.56rem;
            display: grid;
            gap: 0.3rem;
        }

        .snapshot p {
            margin: 0;
            padding: 0.32rem 0;
            border-bottom: 1px dashed rgba(15, 42, 28, 0.18);
            display: flex;
            justify-content: space-between;
            gap: 0.56rem;
            font-size: 0.73rem;
            color: #5a7d69;
            font-weight: 700;
        }

        .snapshot strong {
            color: #1a4e36;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .alerts {
            margin-top: 0.7rem;
            display: grid;
            gap: 0.42rem;
        }

        .alert {
            margin: 0;
            display: inline-flex;
            align-items: flex-start;
            gap: 0.45rem;
            font-size: 0.76rem;
            line-height: 1.42;
            color: #496a58;
        }

        .alert .dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #6b7280;
            flex-shrink: 0;
            margin-top: 0.18rem;
        }

        .alert.warn .dot { background: #d97706; }
        .alert.ok .dot { background: #16a34a; }
        .alert.info .dot { background: #0ea5e9; }

        .stage-box {
            margin-top: 0.78rem;
            border-radius: 12px;
            border: 1px solid rgba(15, 42, 28, 0.12);
            background: rgba(255, 255, 255, 0.94);
            padding: 0.6rem;
        }

        .stage-title {
            margin: 0;
            color: #204f39;
            font-size: 0.75rem;
            font-weight: 800;
        }

        .stage-list {
            margin-top: 0.48rem;
            display: grid;
            gap: 0.42rem;
        }

        .stage-item p {
            margin: 0;
            display: flex;
            justify-content: space-between;
            gap: 0.5rem;
            color: #4a6f5b;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .stage-track {
            margin-top: 0.22rem;
            height: 6px;
            border-radius: 999px;
            background: rgba(15, 42, 28, 0.09);
            overflow: hidden;
        }

        .stage-track span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #22c55e, #15803d);
        }

        .task-list {
            margin-top: 0.72rem;
            display: grid;
            gap: 0.45rem;
        }

        .task-list p {
            margin: 0;
            border-radius: 11px;
            border: 1px solid rgba(15, 42, 28, 0.11);
            background: rgba(255, 255, 255, 0.94);
            padding: 0.52rem 0.6rem;
            font-size: 0.76rem;
            color: #4d705d;
            line-height: 1.42;
        }

        .actions {
            margin-top: 0.76rem;
            display: grid;
            gap: 0.4rem;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            border-bottom: 1px dashed rgba(15, 42, 28, 0.24);
            padding: 0.34rem 0;
            color: #1b543b;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 800;
        }

        .action-btn:hover {
            color: #166534;
            border-color: rgba(22, 163, 74, 0.65);
        }

        .mon-note {
            margin: 0.42rem 0 0;
            color: #567966;
            font-size: 0.75rem;
            line-height: 1.44;
        }

        .mon-form {
            margin-top: 0.68rem;
            display: grid;
            gap: 0.52rem;
        }

        .mon-field {
            display: grid;
            gap: 0.28rem;
        }

        .mon-field span {
            font-size: 0.73rem;
            font-weight: 800;
            color: #29523f;
        }

        .mon-field input {
            width: 100%;
            border-radius: 11px;
            border: 1px solid rgba(15, 42, 28, 0.16);
            background: rgba(255, 255, 255, 0.96);
            color: #0f2a1c;
            font-size: 0.82rem;
            font-family: inherit;
            line-height: 1.35;
            padding: 0.52rem 0.62rem;
        }

        .mon-field input:focus {
            outline: 0;
            border-color: rgba(21, 128, 61, 0.55);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.14);
        }

        .mon-error {
            margin: 0;
            color: #b91c1c;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .mon-empty {
            margin: 0.62rem 0 0;
            color: #5a7d69;
            font-size: 0.78rem;
            line-height: 1.42;
        }

        .mon-set-list {
            margin-top: 0.66rem;
            display: grid;
            gap: 0.5rem;
            max-height: 530px;
            overflow-y: auto;
            padding-right: 0.1rem;
        }

        .mon-set-item {
            border-radius: 13px;
            border: 1px solid rgba(15, 42, 28, 0.12);
            background: rgba(255, 255, 255, 0.95);
            padding: 0.6rem;
        }

        .mon-set-item.is-active {
            border-color: rgba(21, 128, 61, 0.4);
            box-shadow: 0 14px 22px -20px rgba(21, 128, 61, 0.9);
            background: rgba(239, 252, 243, 0.9);
        }

        .mon-set-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.48rem;
            flex-wrap: wrap;
        }

        .mon-set-name {
            margin: 0;
            color: #153b28;
            font-size: 0.8rem;
            font-weight: 800;
            line-height: 1.35;
        }

        .mon-set-badges {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .mon-set-active,
        .mon-set-stage {
            border-radius: 999px;
            line-height: 1;
            padding: 0.31rem 0.48rem;
            font-size: 0.62rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .mon-set-active {
            border: 1px solid rgba(21, 128, 61, 0.36);
            background: rgba(22, 163, 74, 0.15);
            color: #166534;
        }

        .mon-set-stage {
            border: 1px solid rgba(21, 128, 61, 0.26);
            background: rgba(22, 163, 74, 0.11);
            color: #166534;
        }

        .mon-set-meta {
            margin: 0.34rem 0 0;
            color: #5a7d69;
            font-size: 0.73rem;
            line-height: 1.38;
            display: flex;
            justify-content: space-between;
            gap: 0.56rem;
        }

        .mon-set-meta strong {
            color: #174530;
        }

        .mon-set-actions {
            margin-top: 0.52rem;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.42rem;
            flex-wrap: wrap;
        }

        .mon-set-actions form {
            margin: 0;
        }

        .mon-btn {
            border-radius: 10px;
            font-size: 0.74rem;
            font-weight: 800;
            line-height: 1;
            padding: 0.5rem 0.62rem;
            transition: all .18s ease;
        }

        .mon-btn-primary {
            border: 1px solid rgba(21, 128, 61, 0.8);
            background: linear-gradient(100deg, #15803d, #16a34a);
            color: #fff;
            box-shadow: 0 12px 20px -16px rgba(21, 128, 61, 0.9);
        }

        .mon-btn-primary:hover { transform: translateY(-1px); }

        .mon-btn-ghost {
            border: 1px solid rgba(21, 128, 61, 0.28);
            background: rgba(236, 253, 245, 0.78);
            color: #166534;
        }

        .mon-btn-ghost:hover {
            border-color: rgba(21, 128, 61, 0.5);
        }

        .mon-btn-danger {
            border: 1px solid rgba(185, 28, 28, 0.28);
            background: rgba(254, 242, 242, 0.86);
            color: #b91c1c;
        }

        .mon-btn-danger:hover {
            border-color: rgba(185, 28, 28, 0.55);
        }

        @media (max-width: 1240px) {
            .mon-top-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .mon-main-grid,
            .mon-bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .mon-metrics {
                grid-template-columns: 1fr;
            }

            .mon-health-row {
                grid-template-columns: 1fr;
            }

            .mon-set-meta {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 560px) {
            .mon-title {
                font-size: 1.14rem;
            }

            .mon-head-meta {
                width: 100%;
            }

            .mon-top-grid {
                grid-template-columns: 1fr;
            }

            .mon-bars {
                display: flex;
                gap: 0.42rem;
                min-height: 118px;
                overflow-x: auto;
                padding-bottom: 0.35rem;
            }

            .bar-wrap {
                min-width: 38px;
                flex: 0 0 38px;
            }

            .score-ring {
                width: 102px;
                height: 102px;
            }

            .score-ring::before {
                width: 74px;
                height: 74px;
            }

            .score-ring strong {
                font-size: 1rem;
            }
        }
    </style>
</x-app-layout>
