<x-app-layout>
    @php
        $user = auth()->user();
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
        $firstName = trim(explode(' ', $user->name)[0] ?? $user->name);
        $provider = $user->google_id ? 'Google OAuth' : 'Email + Password';
        $verification = $user->email_verified_at ? 'Verified' : 'Pending';
        $verificationClass = $user->email_verified_at ? 'ok' : 'warn';
    @endphp

    <x-slot name="header">
        <div class="board-head">
            <div>
                <p class="board-kicker">Hydroponic AI Intelligence</p>
                <h2 class="board-title font-head">Dashboard Overview</h2>
            </div>
            <a href="{{ route('ai') }}" wire:navigate class="board-btn board-btn-primary">Open AI Lab</a>
        </div>
    </x-slot>

    <section class="board-hero">
        <article class="board-hero-main">
            <span class="board-chip">Control Center</span>
            <h1 class="board-hero-title font-head">{{ $greeting }}, {{ $firstName }}.</h1>
            <p class="board-hero-sub">
                Monitor your GrowSense account health, move quickly to profile updates, and prepare your workspace for
                hydroponic prediction workflows.
            </p>
            <div class="board-actions">
                <a href="{{ route('profile') }}" wire:navigate class="board-btn board-btn-primary">Manage Profile</a>
                <a href="{{ route('ai') }}" wire:navigate class="board-btn board-btn-secondary">Try Gemini Page</a>
            </div>
        </article>

        <aside class="board-hero-side">
            <p class="board-side-label">Signed In As</p>
            <p class="board-side-name">{{ $user->name }}</p>
            <p class="board-side-email">{{ $user->email }}</p>

            <div class="board-side-row">
                <span class="board-mini-label">Provider</span>
                <span class="board-mini-value">{{ $provider }}</span>
            </div>
            <div class="board-side-row">
                <span class="board-mini-label">Email Status</span>
                <span class="board-mini-value {{ $verificationClass }}">{{ $verification }}</span>
            </div>
            <div class="board-side-row">
                <span class="board-mini-label">Member Since</span>
                <span class="board-mini-value">{{ optional($user->created_at)->format('M d, Y') }}</span>
            </div>
        </aside>
    </section>

    <section class="board-grid">
        <article class="board-card">
            <p class="board-card-kicker">Prediction Confidence</p>
            <p class="board-card-value">93.8%</p>
            <p class="board-card-text">Current baseline confidence from your hydroponic model profile.</p>
        </article>
        <article class="board-card">
            <p class="board-card-kicker">Average Alert Time</p>
            <p class="board-card-value">&lt; 8 min</p>
            <p class="board-card-text">Expected time for status alerts from connected monitoring streams.</p>
        </article>
        <article class="board-card">
            <p class="board-card-kicker">Estimated Efficiency</p>
            <p class="board-card-value">+17%</p>
            <p class="board-card-text">Projected optimization based on tuned hydroponic controls.</p>
        </article>
    </section>

    <section class="board-split">
        <article class="board-card board-card-tall">
            <h3 class="board-section-title font-head">Next Steps</h3>
            <ul class="board-list">
                <li>Finalize your profile and account recovery settings.</li>
                <li>Use AI Lab to test Gemini prompts with crop-related questions.</li>
                <li>Prepare sensor datasets to start prediction experiments.</li>
            </ul>
        </article>

        <article class="board-card board-card-tall">
            <h3 class="board-section-title font-head">Quick Links</h3>
            <div class="board-link-stack">
                <a href="{{ route('ai') }}" wire:navigate class="board-link-item">Go to AI Lab</a>
                <a href="{{ route('profile') }}" wire:navigate class="board-link-item">Update Profile</a>
                <a href="{{ url('/') }}" wire:navigate class="board-link-item">View Landing Page</a>
            </div>
        </article>
    </section>

    <style>
        .board-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .board-kicker {
            margin: 0;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #3f7057;
        }

        .board-title {
            margin: 0.18rem 0 0;
            color: #123322;
            font-size: 1.35rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .board-hero {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 0.95rem;
        }

        .board-hero-main,
        .board-hero-side,
        .board-card {
            border: 1px solid rgba(15, 42, 28, 0.12);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 22px 44px -34px rgba(13, 30, 19, 0.45);
        }

        .board-hero-main {
            padding: 1.2rem 1.15rem;
        }

        .board-chip {
            display: inline-flex;
            border-radius: 999px;
            padding: 0.3rem 0.72rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #0f5132;
            background: rgba(21, 128, 61, 0.12);
            border: 1px solid rgba(21, 128, 61, 0.24);
        }

        .board-hero-title {
            margin: 0.78rem 0 0;
            color: #14532d;
            font-size: clamp(1.45rem, 2.4vw, 2.05rem);
            line-height: 1.12;
        }

        .board-hero-sub {
            margin: 0.7rem 0 0;
            color: #476956;
            font-size: 0.95rem;
            line-height: 1.58;
            max-width: 58ch;
        }

        .board-actions {
            margin-top: 1rem;
            display: flex;
            align-items: center;
            gap: 0.55rem;
            flex-wrap: wrap;
        }

        .board-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            padding: 0.62rem 1rem;
            font-size: 0.84rem;
            line-height: 1;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .board-btn-primary {
            color: #fff;
            border: 1px solid rgba(21, 128, 61, 0.84);
            background: linear-gradient(100deg, #15803d, #16a34a);
            box-shadow: 0 14px 28px -16px rgba(21, 128, 61, 0.75);
        }

        .board-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 30px -16px rgba(21, 128, 61, 0.84);
        }

        .board-btn-secondary {
            color: #153825;
            border: 1px solid rgba(15, 42, 28, 0.2);
            background: #fff;
        }

        .board-btn-secondary:hover {
            border-color: #16a34a;
            transform: translateY(-1px);
        }

        .board-hero-side {
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.48rem;
        }

        .board-side-label {
            margin: 0;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #56816a;
        }

        .board-side-name {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            color: #103322;
        }

        .board-side-email {
            margin: 0 0 0.4rem;
            font-size: 0.82rem;
            color: #4d705d;
            word-break: break-word;
        }

        .board-side-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.54rem 0.62rem;
            border-radius: 11px;
            border: 1px solid rgba(15, 42, 28, 0.08);
            background: rgba(255, 255, 255, 0.85);
        }

        .board-mini-label {
            font-size: 0.72rem;
            color: #598068;
            font-weight: 700;
        }

        .board-mini-value {
            font-size: 0.76rem;
            color: #1b4d34;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: right;
        }

        .board-mini-value.ok {
            color: #0f8a55;
        }

        .board-mini-value.warn {
            color: #b36a07;
        }

        .board-grid {
            margin-top: 0.95rem;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.95rem;
        }

        .board-card {
            padding: 0.92rem 0.95rem;
        }

        .board-card-kicker {
            margin: 0;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #5a816b;
        }

        .board-card-value {
            margin: 0.42rem 0 0;
            font-size: 1.25rem;
            font-weight: 800;
            color: #14532d;
        }

        .board-card-text {
            margin: 0.5rem 0 0;
            font-size: 0.84rem;
            color: #557764;
            line-height: 1.56;
        }

        .board-split {
            margin-top: 0.95rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.95rem;
        }

        .board-card-tall {
            min-height: 208px;
        }

        .board-section-title {
            margin: 0;
            font-size: 1rem;
            color: #103322;
            font-weight: 800;
        }

        .board-list {
            margin: 0.8rem 0 0;
            padding-left: 1.15rem;
            color: #4f745f;
            font-size: 0.9rem;
            line-height: 1.65;
        }

        .board-link-stack {
            margin-top: 0.82rem;
            display: grid;
            gap: 0.5rem;
        }

        .board-link-item {
            display: inline-flex;
            align-items: center;
            border-radius: 11px;
            border: 1px solid rgba(15, 42, 28, 0.12);
            background: #fff;
            padding: 0.6rem 0.72rem;
            color: #1d543b;
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none;
        }

        .board-link-item:hover {
            border-color: rgba(22, 163, 74, 0.5);
            color: #166534;
        }

        @media (max-width: 1024px) {
            .board-hero {
                grid-template-columns: 1fr;
            }

            .board-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .board-grid,
            .board-split {
                grid-template-columns: 1fr;
            }
        }
    </style>
</x-app-layout>
