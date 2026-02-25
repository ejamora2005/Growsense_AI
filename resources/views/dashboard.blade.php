<x-app-layout>
    @php
        $user = auth()->user();
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
        $firstName = trim(explode(' ', $user->name)[0] ?? $user->name);
        $provider = $user->google_id ? 'Google OAuth' : 'Email + Password';
        $verification = $user->email_verified_at ? 'Verified' : 'Pending';
        $verificationClass = $user->email_verified_at ? 'ok' : 'warn';
        $todayLabel = now()->format('l, M d');
        $dailyTodosByDay = [
            1 => [
                ['title' => 'Calibrate pH sensor and verify EC/TDS readings.', 'time' => '08:00 AM'],
                ['title' => 'Inspect roots for discoloration and check water clarity.', 'time' => '12:30 PM'],
                ['title' => 'Top up reservoir and log nutrient adjustments.', 'time' => '04:30 PM'],
            ],
            2 => [
                ['title' => 'Check pump flow rate and clean inlet filters.', 'time' => '08:15 AM'],
                ['title' => 'Review temperature-humidity trend and airflow balance.', 'time' => '01:00 PM'],
                ['title' => 'Prune damaged leaves and clear tray debris.', 'time' => '05:00 PM'],
            ],
            3 => [
                ['title' => 'Validate sensor sync on Dashboard and Monitor page.', 'time' => '08:00 AM'],
                ['title' => 'Recheck pH drift and correct to target range.', 'time' => '12:45 PM'],
                ['title' => 'Sanitize tools used for nutrient handling.', 'time' => '04:45 PM'],
            ],
            4 => [
                ['title' => 'Measure reservoir temperature and dissolved solids.', 'time' => '08:20 AM'],
                ['title' => 'Inspect seedlings for signs of tip burn or stress.', 'time' => '01:15 PM'],
                ['title' => 'Prepare next-day nutrient mix and stock check.', 'time' => '05:10 PM'],
            ],
            5 => [
                ['title' => 'Run full pH/EC checkpoint before growth prediction.', 'time' => '08:10 AM'],
                ['title' => 'Compare batch growth pace with AI forecast notes.', 'time' => '12:40 PM'],
                ['title' => 'Flush and rinse dosing lines if buildup is visible.', 'time' => '04:50 PM'],
            ],
            6 => [
                ['title' => 'Deep clean reservoir covers and surrounding area.', 'time' => '09:00 AM'],
                ['title' => 'Audit recent alerts and resolve unresolved flags.', 'time' => '01:20 PM'],
                ['title' => 'Record weekly hydroponic health summary.', 'time' => '05:15 PM'],
            ],
            7 => [
                ['title' => 'Run low-load system check and leak inspection.', 'time' => '09:10 AM'],
                ['title' => 'Confirm backup water and nutrient availability.', 'time' => '01:30 PM'],
                ['title' => 'Finalize prep list for Monday operations.', 'time' => '05:00 PM'],
            ],
        ];
        $dailyTodos = $dailyTodosByDay[(int) now()->format('N')] ?? $dailyTodosByDay[1];
    @endphp

    <x-slot name="header">
        <div class="dash-head">
            <div>
                <p class="dash-kicker">Hydroponic Operations</p>
                <h2 class="dash-title font-head">Analytics Dashboard</h2>
            </div>

            <div class="dash-head-tools">
                <label for="dashboard-range" class="dash-head-label">Range</label>
                <select id="dashboard-range" class="dash-head-select">
                    <option>This Week</option>
                    <option>This Month</option>
                    <option>Last 30 Days</option>
                </select>
                <a href="{{ route('ai') }}" wire:navigate class="dash-head-btn">Run AI Forecast</a>
            </div>
        </div>
    </x-slot>

    <section class="dash-metrics">
        <article class="dash-metric-card">
            <p class="dash-metric-label">Total Batches</p>
            <p class="dash-metric-value">24</p>
            <p class="dash-metric-note">+4 from last week</p>
        </article>
        <article class="dash-metric-card">
            <p class="dash-metric-label">Active Batches</p>
            <p class="dash-metric-value">12</p>
            <p class="dash-metric-note">4 nearing harvest</p>
        </article>
        <article class="dash-metric-card">
            <p class="dash-metric-label">Pending Alerts</p>
            <p class="dash-metric-value">2</p>
            <p class="dash-metric-note">1 nutrient, 1 pH</p>
        </article>
        <article class="dash-metric-card">
            <p class="dash-metric-label">System Uptime</p>
            <p class="dash-metric-value">99.2%</p>
            <p class="dash-metric-note">Stable monitoring stream</p>
        </article>
    </section>

    <section class="dash-grid">
        <article class="dash-panel dash-panel-wide">
            <div class="dash-panel-head">
                <div>
                    <p class="dash-panel-kicker">Project Analytics</p>
                    <h3 class="dash-panel-title font-head">{{ $greeting }}, {{ $firstName }}</h3>
                </div>
                <span class="dash-chip">Live</span>
            </div>

            <div class="dash-bar-chart">
                <div class="dash-bar" style="--h: 44%"><span>Mon</span></div>
                <div class="dash-bar" style="--h: 58%"><span>Tue</span></div>
                <div class="dash-bar active" style="--h: 76%"><span>Wed</span></div>
                <div class="dash-bar active" style="--h: 82%"><span>Thu</span></div>
                <div class="dash-bar active" style="--h: 88%"><span>Fri</span></div>
                <div class="dash-bar" style="--h: 62%"><span>Sat</span></div>
                <div class="dash-bar" style="--h: 52%"><span>Sun</span></div>
            </div>

            <div class="dash-range-card">
                <div class="dash-range-head">
                    <p class="dash-range-title">Nutrient Range Tuning</p>
                    <strong id="dash-range-value">64%</strong>
                </div>
                <input id="dash-range-slider" type="range" min="20" max="95" value="64" class="dash-range-slider">
                <p class="dash-range-note">Recommended operating band: 55% to 72% for current crop stage.</p>
            </div>
        </article>

        <article class="dash-panel">
            <p class="dash-panel-kicker">Project Progress</p>
            <h3 class="dash-panel-title font-head">Current Cycle</h3>

            <div class="dash-gauge" style="--value: 41;">
                <div class="dash-gauge-center">41%</div>
            </div>

            <div class="dash-status-list">
                <p><span class="dot good"></span> EC Stability: Healthy</p>
                <p><span class="dot warn"></span> pH Drift: Watch</p>
                <p><span class="dot good"></span> Water Temp: Optimal</p>
            </div>
        </article>

        <article class="dash-panel">
            <p class="dash-panel-kicker">Reminders</p>
            <h3 class="dash-panel-title font-head">Today</h3>
            <p class="dash-reminder-date">{{ $todayLabel }}</p>

            <div class="dash-reminders">
                @foreach ($dailyTodos as $todo)
                    <div class="dash-reminder-item">
                        <p class="title">{{ $todo['title'] }}</p>
                        <p class="meta">{{ $todo['time'] }}</p>
                    </div>
                @endforeach
            </div>
        </article>
    </section>

    <section class="dash-grid dash-grid-bottom">
        <article class="dash-panel">
            <p class="dash-panel-kicker">Team Collaboration</p>
            <h3 class="dash-panel-title font-head">Recent Activity</h3>
            <div class="dash-activity">
                <p><strong>Arlo</strong> updated growth recommendation template.</p>
                <p><strong>Lian</strong> approved nutrient schedule for Zone C.</p>
                <p><strong>Maria</strong> flagged pH variance in Batch 17.</p>
            </div>
        </article>

        <article class="dash-panel">
            <p class="dash-panel-kicker">Quick Actions</p>
            <h3 class="dash-panel-title font-head">Workspace Shortcuts</h3>
            <div class="dash-links">
                <a href="{{ route('ai') }}" wire:navigate class="dash-link-btn">Open AI Lab</a>
                <a href="{{ route('profile') }}" wire:navigate class="dash-link-btn">Update Profile</a>
                <a href="{{ route('monitor') }}" wire:navigate class="dash-link-btn">Open Monitor</a>
            </div>
        </article>

        <article class="dash-panel">
            <p class="dash-panel-kicker">Account</p>
            <h3 class="dash-panel-title font-head">User Snapshot</h3>
            <div class="dash-account">
                <p><span>Provider</span><strong>{{ $provider }}</strong></p>
                <p><span>Email Status</span><strong class="{{ $verificationClass }}">{{ $verification }}</strong></p>
                <p><span>Member Since</span><strong>{{ optional($user->created_at)->format('M d, Y') }}</strong></p>
            </div>
        </article>
    </section>
    <script>
        function initDashboardRange() {
            var slider = document.getElementById('dash-range-slider');
            var valueLabel = document.getElementById('dash-range-value');

            if (!slider || !valueLabel) {
                return;
            }

            if (slider.dataset.bound === '1') {
                return;
            }

            slider.dataset.bound = '1';

            slider.addEventListener('input', function () {
                valueLabel.textContent = slider.value + '%';
            });
        }

        document.addEventListener('DOMContentLoaded', initDashboardRange);
        document.addEventListener('livewire:navigated', initDashboardRange);
    </script>

    <style>
        .dash-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .dash-kicker {
            margin: 0;
            font-size: 0.71rem;
            letter-spacing: 0.11em;
            text-transform: uppercase;
            font-weight: 800;
            color: #55806a;
        }

        .dash-title {
            margin: 0.2rem 0 0;
            font-size: 1.38rem;
            color: #102f20;
            font-weight: 800;
        }

        .dash-head-tools {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .dash-head-label {
            font-size: 0.73rem;
            font-weight: 800;
            color: #2f5f48;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .dash-head-select {
            border-radius: 11px;
            border: 1px solid rgba(15, 42, 28, 0.18);
            background: rgba(255, 255, 255, 0.92);
            padding: 0.5rem 0.62rem;
            font-size: 0.82rem;
            color: #123c28;
            font-weight: 700;
        }

        .dash-head-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            border: 1px solid rgba(21, 128, 61, 0.8);
            background: linear-gradient(100deg, #15803d, #16a34a);
            color: #fff;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 800;
            padding: 0.52rem 0.8rem;
        }

        .dash-metrics {
            margin-top: 0.95rem;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.85rem;
        }

        .dash-metric-card,
        .dash-panel {
            border: 1px solid rgba(15, 42, 28, 0.11);
            border-radius: 18px;
            background: linear-gradient(165deg, rgba(255, 255, 255, 0.95), rgba(236, 251, 241, 0.8));
            box-shadow: 0 22px 40px -34px rgba(13, 30, 19, 0.55);
            padding: 0.95rem 0.92rem 1rem;
            position: relative;
        }

        .dash-metric-card {
            overflow: hidden;
        }

        .dash-metric-card::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 3px;
            background: linear-gradient(90deg, rgba(21, 128, 61, 0.95), rgba(16, 185, 129, 0.72));
        }

        .dash-metric-label {
            margin: 0;
            font-size: 0.69rem;
            color: #5e836f;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            font-weight: 800;
        }

        .dash-metric-value {
            margin: 0.5rem 0 0;
            font-size: 1.6rem;
            font-weight: 900;
            color: #11462f;
            line-height: 1;
        }

        .dash-metric-note {
            margin: 0.45rem 0 0;
            font-size: 0.78rem;
            color: #5a7b68;
        }

        .dash-grid {
            margin-top: 0.9rem;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr 0.8fr;
            gap: 0.85rem;
        }

        .dash-grid-bottom {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .dash-panel-wide {
            min-height: 0;
            min-width: 0;
        }

        .dash-panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.7rem;
        }

        .dash-panel-kicker {
            margin: 0;
            font-size: 0.69rem;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: #5f846e;
            font-weight: 800;
        }

        .dash-panel-title {
            margin: 0.38rem 0 0;
            font-size: 1.2rem;
            color: #123523;
            font-weight: 800;
        }

        .dash-chip {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            border: 1px solid rgba(22, 163, 74, 0.35);
            background: rgba(22, 163, 74, 0.12);
            color: #166534;
            padding: 0.3rem 0.58rem;
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .dash-bar-chart {
            margin-top: 0.95rem;
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            align-items: end;
            gap: 0.48rem;
            min-height: 155px;
            padding-bottom: 0.2rem;
        }

        .dash-bar {
            border-radius: 11px;
            background: repeating-linear-gradient(
                -45deg,
                rgba(15, 42, 28, 0.08),
                rgba(15, 42, 28, 0.08) 5px,
                rgba(15, 42, 28, 0.03) 5px,
                rgba(15, 42, 28, 0.03) 10px
            );
            height: var(--h);
            min-height: 22px;
            display: grid;
            align-content: end;
            padding: 0.3rem;
            animation: dashGrow .65s ease both;
        }

        .dash-bar.active {
            background: linear-gradient(180deg, #1ea764, #0f7c48);
            box-shadow: 0 10px 18px -14px rgba(15, 124, 72, 0.8);
        }

        .dash-bar span {
            margin-top: calc(var(--h) + 0.24rem);
            font-size: 0.66rem;
            font-weight: 800;
            color: #5a7a67;
            text-align: center;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .dash-range-card {
            margin-top: 0.9rem;
            border-radius: 12px;
            border: 1px solid rgba(15, 42, 28, 0.14);
            background: rgba(255, 255, 255, 0.86);
            padding: 0.72rem;
        }

        .dash-range-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.4rem;
        }

        .dash-range-title {
            margin: 0;
            font-size: 0.76rem;
            font-weight: 800;
            color: #204f39;
            letter-spacing: 0.02em;
        }

        .dash-range-head strong {
            color: #14532d;
            font-size: 0.9rem;
        }

        .dash-range-slider {
            width: 100%;
            margin-top: 0.55rem;
            accent-color: #16a34a;
        }

        .dash-range-note {
            margin: 0.5rem 0 0;
            font-size: 0.74rem;
            color: #587965;
            line-height: 1.45;
        }

        .dash-gauge {
            --value: 40;
            margin: 0.9rem auto 0;
            width: 136px;
            height: 136px;
            border-radius: 50%;
            background: conic-gradient(#16a34a calc(var(--value) * 1%), rgba(15, 42, 28, 0.12) 0);
            display: grid;
            place-items: center;
            position: relative;
        }

        .dash-gauge::before {
            content: '';
            width: 102px;
            height: 102px;
            border-radius: 50%;
            background: rgba(236, 249, 239, 0.95);
            border: 1px dashed rgba(15, 42, 28, 0.16);
        }

        .dash-gauge-center {
            position: absolute;
            font-size: 1.36rem;
            font-weight: 900;
            color: #14532d;
        }

        .dash-status-list {
            margin-top: 0.82rem;
            display: grid;
            gap: 0.35rem;
        }

        .dash-status-list p {
            margin: 0;
            font-size: 0.79rem;
            color: #4d705d;
            display: inline-flex;
            align-items: center;
            gap: 0.38rem;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            display: inline-block;
        }

        .dot.good {
            background: #16a34a;
        }

        .dot.warn {
            background: #d97706;
        }

        .dash-reminders {
            margin-top: 0.8rem;
            display: grid;
            gap: 0.48rem;
        }

        .dash-reminder-date {
            margin: 0.35rem 0 0;
            font-size: 0.72rem;
            color: #5a7b68;
            font-weight: 700;
        }

        .dash-reminder-item {
            border-radius: 11px;
            border: 1px solid rgba(15, 42, 28, 0.1);
            background: rgba(255, 255, 255, 0.94);
            padding: 0.54rem 0.62rem;
        }

        .dash-reminder-item .title {
            margin: 0;
            font-size: 0.81rem;
            color: #214e39;
            font-weight: 700;
        }

        .dash-reminder-item .meta {
            margin: 0.24rem 0 0;
            font-size: 0.72rem;
            color: #658874;
            font-weight: 700;
        }

        .dash-activity {
            margin-top: 0.75rem;
            display: grid;
            gap: 0.55rem;
        }

        .dash-activity p {
            margin: 0;
            border-radius: 11px;
            border: 1px solid rgba(15, 42, 28, 0.1);
            background: rgba(255, 255, 255, 0.94);
            padding: 0.48rem 0.62rem;
            font-size: 0.78rem;
            color: #4d705d;
            line-height: 1.4;
        }

        .dash-activity strong {
            color: #103322;
        }

        .dash-links {
            margin-top: 0.72rem;
            display: grid;
            gap: 0.45rem;
        }

        .dash-link-btn {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 11px;
            border: 1px solid rgba(15, 42, 28, 0.12);
            background: rgba(255, 255, 255, 0.95);
            padding: 0.52rem 0.62rem;
            color: #1d543b;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 800;
            transition: all .2s ease;
        }

        .dash-link-btn:hover {
            border-color: rgba(22, 163, 74, 0.52);
            color: #166534;
            background: #ffffff;
        }

        .dash-account {
            margin-top: 0.72rem;
            display: grid;
            gap: 0.42rem;
        }

        .dash-account p {
            margin: 0;
            border-radius: 11px;
            border: 1px solid rgba(15, 42, 28, 0.1);
            background: rgba(255, 255, 255, 0.95);
            padding: 0.5rem 0.62rem;
            display: flex;
            justify-content: space-between;
            gap: 0.6rem;
            font-size: 0.76rem;
            color: #567966;
            font-weight: 700;
        }

        .dash-account strong {
            color: #18452f;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .dash-account strong.ok {
            color: #0f8a55;
        }

        .dash-account strong.warn {
            color: #b36a07;
        }

        @media (max-width: 1240px) {
            .dash-metrics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dash-grid,
            .dash-grid-bottom {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 680px) {
            .dash-metrics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.65rem;
            }

            .dash-grid,
            .dash-grid-bottom {
                grid-template-columns: 1fr;
            }

            .dash-panel,
            .dash-panel-wide {
                overflow: visible;
            }

            .dash-metric-card {
                aspect-ratio: 1 / 1;
                min-height: 0;
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 0.72rem 0.7rem 0.68rem;
            }

            .dash-metric-value {
                font-size: 1.34rem;
                margin-top: 0.4rem;
            }

            .dash-metric-note {
                margin-top: 0.36rem;
                font-size: 0.72rem;
                line-height: 1.35;
            }

            .dash-head-tools {
                width: 100%;
            }

            .dash-head-label {
                width: 100%;
            }

            .dash-head-select,
            .dash-head-btn {
                flex: 0 0 100%;
                width: 100%;
            }

            .dash-grid {
                margin-top: 0.75rem;
            }

            .dash-panel-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .dash-panel-title {
                font-size: 1.05rem;
            }

            .dash-bar-chart {
                display: flex;
                gap: 0.45rem;
                overflow-x: auto;
                min-height: 126px;
                padding-bottom: 0.35rem;
                scrollbar-width: thin;
            }

            .dash-bar {
                min-width: 34px;
                flex: 0 0 34px;
            }

            .dash-bar span {
                margin-top: 0.22rem;
                font-size: 0.62rem;
            }
        }

        @media (max-width: 520px) {
            .dash-title {
                font-size: 1.14rem;
            }

            .dash-metrics {
                gap: 0.55rem;
            }

            .dash-metric-card {
                border-radius: 13px;
                padding: 0.62rem 0.58rem;
            }

            .dash-metric-label {
                font-size: 0.61rem;
            }

            .dash-metric-value {
                font-size: 1.16rem;
            }

            .dash-metric-note {
                font-size: 0.66rem;
                line-height: 1.28;
                display: -webkit-box;
                -webkit-box-orient: vertical;
                -webkit-line-clamp: 2;
                overflow: hidden;
            }

            .dash-panel {
                border-radius: 14px;
                padding: 0.82rem 0.78rem 0.88rem;
            }

            .dash-bar-chart {
                min-height: 120px;
                padding-bottom: 0.35rem;
            }

            .dash-bar {
                min-width: 34px;
                flex: 0 0 34px;
            }

            .dash-bar span {
                margin-top: 0.22rem;
                font-size: 0.6rem;
            }

            .dash-gauge {
                width: 118px;
                height: 118px;
            }

            .dash-gauge::before {
                width: 88px;
                height: 88px;
            }

            .dash-gauge-center {
                font-size: 1.18rem;
            }

            .dash-account p {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @keyframes dashGrow {
            from {
                transform: scaleY(0.25);
                transform-origin: bottom;
                opacity: 0.4;
            }
            to {
                transform: scaleY(1);
                transform-origin: bottom;
                opacity: 1;
            }
        }
    </style>
</x-app-layout>

