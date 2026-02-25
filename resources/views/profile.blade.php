<x-app-layout>
    @php
        $user = auth()->user();
        $firstName = trim(explode(' ', $user->name)[0] ?? $user->name);
        $provider = $user->google_id ? 'Google OAuth' : 'Email + Password';
        $verification = $user->email_verified_at ? 'Verified' : 'Pending';
        $verificationClass = $user->email_verified_at ? 'ok' : 'warn';
        $memberSince = optional($user->created_at)->format('M d, Y');
        $avatarUrl = $user->avatar;
        $totalPlantSets = (int) ($totalPlantSets ?? 0);
        $activePlantSets = (int) ($activePlantSets ?? 0);
        $harvestWindowSets = (int) ($harvestWindowSets ?? 0);
        $avgPlantAge = (int) ($avgPlantAge ?? 0);
        $nearestHarvestIn = isset($nearestHarvestIn) ? (int) $nearestHarvestIn : null;
        $plantInsight = (string) ($plantInsight ?? 'No monitor data yet.');

        $nameParts = preg_split('/\s+/', trim((string) $user->name)) ?: [];
        $nameParts = array_values(array_filter($nameParts));
        $initials = '';

        foreach (array_slice($nameParts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        if ($initials === '') {
            $initials = 'U';
        }
    @endphp

    <x-slot name="header">
        <div class="profile-head">
            <div>
                <p class="profile-kicker">Hydroponic AI Intelligence</p>
                <h2 class="profile-title font-head">Profile Workspace</h2>
            </div>
        </div>
    </x-slot>

    <section class="profile-overview">
        <article class="profile-summary">
            <div class="profile-identity">
                <div class="profile-avatar">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}">
                    @else
                        <span>{{ $initials }}</span>
                    @endif
                </div>

                <div class="profile-identity-copy">
                    <p class="profile-chip">Account Center</p>
                    <h1 class="profile-hero-title font-head">Welcome back, {{ $firstName }}.</h1>
                    <p class="profile-hero-sub">
                        Manage your identity, update security details, and keep your GrowSense access protected.
                    </p>
                </div>
            </div>

            <div class="profile-meta-grid">
                <div class="profile-meta-item">
                    <p class="profile-meta-label">Provider</p>
                    <p class="profile-meta-value">{{ $provider }}</p>
                </div>
                <div class="profile-meta-item">
                    <p class="profile-meta-label">Email Status</p>
                    <p class="profile-meta-value {{ $verificationClass }}">{{ $verification }}</p>
                </div>
                <div class="profile-meta-item">
                    <p class="profile-meta-label">Member Since</p>
                    <p class="profile-meta-value">{{ $memberSince }}</p>
                </div>
            </div>

            <div class="profile-actions">
                <a href="{{ route('ai') }}" wire:navigate class="profile-btn profile-btn-primary">Open AI Lab</a>
                <a href="{{ route('monitor') }}" wire:navigate class="profile-btn profile-btn-secondary">Open Monitor</a>
            </div>
        </article>

        <aside class="profile-plants-card">
            <p class="profile-plants-kicker">Planted Counts</p>
            <h3 class="profile-plants-title font-head">Hydroponics Snapshot</h3>

            <div class="profile-plants-grid">
                <div class="profile-plants-item">
                    <p>Total Sets</p>
                    <strong>{{ $totalPlantSets }}</strong>
                </div>
                <div class="profile-plants-item">
                    <p>Active Sets</p>
                    <strong>{{ $activePlantSets }}</strong>
                </div>
                <div class="profile-plants-item">
                    <p>Harvest Window</p>
                    <strong>{{ $harvestWindowSets }}</strong>
                </div>
                <div class="profile-plants-item">
                    <p>Avg Plant Age</p>
                    <strong>{{ $avgPlantAge }}d</strong>
                </div>
            </div>

            <p class="profile-plants-note">{{ $plantInsight }}</p>
            <p class="profile-plants-mini">
                @if ($nearestHarvestIn !== null)
                    Nearest harvest in <strong>{{ $nearestHarvestIn }} day(s)</strong>.
                @else
                    Start by enrolling a plant set in Monitor.
                @endif
            </p>
        </aside>
    </section>

    <section class="profile-edit-zone" x-data="{ editView: null }">
        <div class="profile-edit-switch">
            <button
                type="button"
                class="profile-switch-btn"
                :class="{ 'is-active': editView === 'profile' }"
                @click="editView = editView === 'profile' ? null : 'profile'"
            >
                Change Profile Info
            </button>
            <button
                type="button"
                class="profile-switch-btn"
                :class="{ 'is-active': editView === 'password' }"
                @click="editView = editView === 'password' ? null : 'password'"
            >
                Change Password
            </button>
        </div>

        <p class="profile-edit-hint" x-show="!editView" x-cloak>Select what you want to update.</p>

        <section class="profile-grid-single" x-show="editView === 'profile'" x-transition.opacity x-cloak>
            <article class="profile-panel">
                <header class="profile-panel-head">
                    <p class="profile-panel-kicker">Identity</p>
                    <h3 class="profile-panel-title font-head">Profile Information</h3>
                </header>
                <div class="profile-panel-body">
                    <livewire:profile.update-profile-information-form />
                </div>
            </article>
        </section>

        <section class="profile-grid-single" x-show="editView === 'password'" x-transition.opacity x-cloak>
            <article class="profile-panel">
                <header class="profile-panel-head">
                    <p class="profile-panel-kicker">Security</p>
                    <h3 class="profile-panel-title font-head">Update Password</h3>
                </header>
                <div class="profile-panel-body">
                    <livewire:profile.update-password-form />
                </div>
            </article>
        </section>
    </section>

    <section class="profile-panel profile-panel-danger">
        <header class="profile-panel-head">
            <p class="profile-panel-kicker danger">Critical Action</p>
            <h3 class="profile-panel-title font-head">Delete Account</h3>
        </header>
        <div class="profile-panel-body">
            <livewire:profile.delete-user-form />
        </div>
    </section>

    <style>
        .profile-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .profile-kicker {
            margin: 0;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #3f7057;
        }

        .profile-title {
            margin: 0.18rem 0 0;
            color: #123322;
            font-size: 1.35rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .profile-overview {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 0.95rem;
        }

        .profile-summary,
        .profile-plants-card,
        .profile-panel {
            border: 1px solid rgba(15, 42, 28, 0.12);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 22px 44px -34px rgba(13, 30, 19, 0.45);
        }

        .profile-summary {
            padding: 1rem;
            display: grid;
            gap: 0.92rem;
        }

        .profile-plants-card {
            padding: 0.92rem;
            display: grid;
            align-content: start;
            gap: 0.52rem;
        }

        .profile-plants-kicker {
            margin: 0;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #5a816b;
        }

        .profile-plants-title {
            margin: 0;
            color: #103322;
            font-size: 1.02rem;
            font-weight: 800;
        }

        .profile-plants-grid {
            margin-top: 0.2rem;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.45rem;
        }

        .profile-plants-item {
            border: 1px solid rgba(15, 42, 28, 0.1);
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.86);
            padding: 0.5rem 0.52rem;
        }

        .profile-plants-item p {
            margin: 0;
            font-size: 0.68rem;
            color: #5a816c;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .profile-plants-item strong {
            display: block;
            margin-top: 0.32rem;
            color: #174530;
            font-size: 1.08rem;
            font-weight: 900;
            line-height: 1;
        }

        .profile-plants-note {
            margin: 0.34rem 0 0;
            font-size: 0.78rem;
            color: #476c59;
            line-height: 1.45;
        }

        .profile-plants-mini {
            margin: 0;
            font-size: 0.74rem;
            color: #5c816e;
            line-height: 1.4;
        }

        .profile-plants-mini strong {
            color: #14532d;
            font-weight: 800;
        }

        .profile-identity {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            min-width: 0;
        }

        .profile-avatar {
            width: 84px;
            height: 84px;
            border-radius: 999px;
            border: 2px solid rgba(21, 128, 61, 0.24);
            background: linear-gradient(145deg, #ecfbf3, #d7f4e4);
            color: #14532d;
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            display: grid;
            place-items: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .profile-identity-copy {
            min-width: 0;
        }

        .profile-chip {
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
            margin: 0;
        }

        .profile-hero-title {
            margin: 0.72rem 0 0;
            color: #14532d;
            font-size: clamp(1.35rem, 2.2vw, 1.85rem);
            line-height: 1.12;
        }

        .profile-hero-sub {
            margin: 0.62rem 0 0;
            color: #476956;
            font-size: 0.92rem;
            line-height: 1.55;
        }

        .profile-meta-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.6rem;
        }

        .profile-meta-item {
            border: 1px solid rgba(15, 42, 28, 0.1);
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.86);
            padding: 0.6rem 0.65rem;
        }

        .profile-meta-label {
            margin: 0;
            font-size: 0.69rem;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            font-weight: 700;
            color: #5d826d;
        }

        .profile-meta-value {
            margin: 0.32rem 0 0;
            font-size: 0.78rem;
            font-weight: 800;
            color: #194c35;
            text-transform: uppercase;
            line-height: 1.3;
        }

        .profile-meta-value.ok {
            color: #0f8a55;
        }

        .profile-meta-value.warn {
            color: #b36a07;
        }

        .profile-actions {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            flex-wrap: wrap;
        }

        .profile-btn {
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
            border: 1px solid transparent;
        }

        .profile-btn-primary {
            color: #fff;
            border-color: rgba(21, 128, 61, 0.84);
            background: linear-gradient(100deg, #15803d, #16a34a);
            box-shadow: 0 14px 28px -16px rgba(21, 128, 61, 0.75);
        }

        .profile-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 30px -16px rgba(21, 128, 61, 0.84);
        }

        .profile-btn-secondary {
            color: #153825;
            border-color: rgba(15, 42, 28, 0.2);
            background: #fff;
        }

        .profile-btn-secondary:hover {
            border-color: #16a34a;
            transform: translateY(-1px);
        }

        .profile-grid {
            margin-top: 0.95rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.95rem;
        }

        .profile-grid-single {
            margin-top: 0.95rem;
        }

        .profile-edit-zone {
            margin-top: 0.95rem;
        }

        .profile-edit-switch {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            flex-wrap: wrap;
        }

        .profile-switch-btn {
            border-radius: 12px;
            border: 1px solid rgba(15, 42, 28, 0.16);
            background: rgba(255, 255, 255, 0.9);
            color: #1b4a34;
            font-size: 0.82rem;
            font-weight: 800;
            line-height: 1;
            padding: 0.62rem 0.9rem;
            transition: border-color .2s ease, background-color .2s ease, color .2s ease, transform .2s ease;
        }

        .profile-switch-btn:hover {
            border-color: rgba(21, 128, 61, 0.4);
            transform: translateY(-1px);
        }

        .profile-switch-btn.is-active {
            color: #fff;
            border-color: rgba(21, 128, 61, 0.82);
            background: linear-gradient(100deg, #15803d, #16a34a);
            box-shadow: 0 12px 24px -18px rgba(21, 128, 61, 0.75);
        }

        .profile-edit-hint {
            margin: 0.65rem 0 0;
            font-size: 0.82rem;
            color: #537865;
            font-weight: 700;
        }

        .profile-panel {
            padding: 0.95rem;
        }

        .profile-panel-head {
            margin-bottom: 0.68rem;
        }

        .profile-panel-kicker {
            margin: 0;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #5a816b;
        }

        .profile-panel-kicker.danger {
            color: #b45309;
        }

        .profile-panel-title {
            margin: 0.35rem 0 0;
            color: #103322;
            font-size: 1.03rem;
            font-weight: 800;
        }

        .profile-panel-body :is(header h2) {
            color: #103322;
            font-size: 1.06rem;
            font-weight: 800;
        }

        .profile-panel-body :is(header p) {
            color: #4d705d;
        }

        .profile-panel-body :is(input, textarea, select) {
            border-radius: 12px;
        }

        .profile-panel-body .flex.items-center.gap-4 {
            flex-wrap: wrap;
            gap: 0.6rem;
        }

        .profile-panel-danger {
            margin-top: 0.95rem;
        }

        [x-cloak] {
            display: none !important;
        }

        @media (max-width: 1100px) {
            .profile-overview {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 900px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 680px) {
            .profile-title {
                font-size: 1.16rem;
            }

            .profile-summary,
            .profile-plants-card,
            .profile-panel {
                border-radius: 16px;
                padding: 0.84rem;
            }

            .profile-identity {
                align-items: flex-start;
                gap: 0.62rem;
            }

            .profile-avatar {
                width: 66px;
                height: 66px;
                font-size: 1.02rem;
            }

            .profile-meta-grid {
                grid-template-columns: 1fr;
                gap: 0.48rem;
            }

            .profile-actions {
                width: 100%;
            }

            .profile-actions .profile-btn {
                width: 100%;
            }

            .profile-edit-switch {
                display: grid;
                grid-template-columns: 1fr;
                width: 100%;
            }

            .profile-switch-btn {
                width: 100%;
            }

            .profile-plants-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</x-app-layout>
