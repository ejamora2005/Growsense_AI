<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>GrowSense AI | Hydroponic Farming</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg-1: #effcf3;
            --bg-2: #dff7e6;
            --ink: #0f2a1c;
            --muted: #4a6a57;
            --line: rgba(15, 42, 28, 0.15);
            --panel: rgba(255, 255, 255, 0.82);
            --green-1: #16a34a;
            --green-2: #15803d;
            --green-3: #14532d;
            --mint: #34d399;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Manrope', sans-serif;
            color: var(--ink);
            min-height: 100vh;
            min-height: 100dvh;
            overflow-x: hidden;
            background:
                radial-gradient(circle at 8% -12%, rgba(22, 163, 74, 0.24) 0%, rgba(22, 163, 74, 0) 42%),
                radial-gradient(circle at 100% 2%, rgba(52, 211, 153, 0.24) 0%, rgba(52, 211, 153, 0) 36%),
                linear-gradient(160deg, var(--bg-1), var(--bg-2));
        }

        .font-head {
            font-family: 'Sora', sans-serif;
        }

        .screen {
            position: relative;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 1rem;
        }

        .hero-shell {
            min-height: calc(100vh - 2rem);
            min-height: calc(100dvh - 2rem);
            border-radius: 28px;
            border: 1px solid var(--line);
            background: var(--panel);
            backdrop-filter: blur(10px);
            box-shadow: 0 30px 70px -38px rgba(13, 30, 19, 0.4);
            overflow: hidden;
            display: grid;
            grid-template-rows: auto 1fr;
            position: relative;
            isolation: isolate;
        }

        .hero-shell::before,
        .hero-shell::after {
            content: '';
            position: absolute;
            border-radius: 9999px;
            filter: blur(34px);
            pointer-events: none;
            z-index: -1;
            animation: orbFloat 9s ease-in-out infinite;
        }

        .hero-shell::before {
            width: 180px;
            height: 180px;
            left: -40px;
            top: 24%;
            background: rgba(34, 197, 94, 0.23);
        }

        .hero-shell::after {
            width: 230px;
            height: 230px;
            right: -70px;
            top: 9%;
            background: rgba(52, 211, 153, 0.2);
            animation-delay: 1.2s;
        }

        .topbar {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid rgba(15, 42, 28, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand-badge {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-weight: 800;
            color: white;
            background: transparent;
            border: none;
            box-shadow: none;
            position: relative;
            overflow: hidden;
        }

        .brand-badge::after {
            content: none;
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, 0.55) 50%, transparent 65%);
            transform: translateX(-120%);
            animation: shineSwipe 3.8s ease-in-out infinite;
        }

        .brand-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 1px 3px rgba(15, 42, 28, 0.35));
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .btn {
            border-radius: 12px;
            padding: 0.58rem 1rem;
            font-size: 0.84rem;
            font-weight: 700;
            line-height: 1;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-secondary {
            color: #153825;
            border: 1px solid rgba(15, 42, 28, 0.2);
            background: #ffffff;
        }

        .btn-secondary:hover {
            border-color: var(--green-1);
            color: var(--green-2);
        }

        .btn-primary {
            color: white;
            background: linear-gradient(100deg, var(--green-2), var(--green-1));
            box-shadow: 0 14px 28px -16px rgba(21, 128, 61, 0.7);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 32px -16px rgba(21, 128, 61, 0.8);
        }

        .btn-capsule {
            border-radius: 9999px;
            padding: 1.12rem 2.9rem;
            font-size: 1.1rem;
            min-width: 280px;
            letter-spacing: 0.02em;
            position: relative;
            overflow: hidden;
            animation: capsuleBreath 3.4s ease-in-out infinite;
        }

        .btn-capsule::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, 0.45) 50%, transparent 65%);
            transform: translateX(-120%);
            animation: capsuleShine 3.4s ease-in-out infinite;
            pointer-events: none;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 1rem;
            padding: 1rem;
            min-height: 0;
        }

        .left-panel {
            border-radius: 24px;
            border: 1px solid rgba(15, 42, 28, 0.1);
            background: linear-gradient(165deg, rgba(255, 255, 255, 0.92), rgba(236, 251, 241, 0.92));
            padding: clamp(1rem, 2vw, 2rem);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .eyebrow {
            width: fit-content;
            border-radius: 999px;
            padding: 0.35rem 0.75rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #0f5132;
            background: rgba(21, 128, 61, 0.12);
            border: 1px solid rgba(21, 128, 61, 0.24);
        }

        .title {
            margin-top: 0.9rem;
            margin-bottom: 0;
            font-family: 'Sora', sans-serif;
            font-size: clamp(2rem, 4.3vw, 3.75rem);
            line-height: 1.08;
            color: var(--green-3);
        }

        .subtitle {
            margin-top: 0.85rem;
            margin-bottom: 0;
            max-width: 62ch;
            color: var(--muted);
            font-size: clamp(0.95rem, 1.2vw, 1.05rem);
            line-height: 1.6;
        }

        .stats {
            margin-top: 1.25rem;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.55rem;
        }

        .stat-card {
            border-radius: 14px;
            border: 1px solid rgba(15, 42, 28, 0.08);
            background: #ffffff;
            padding: 0.65rem 0.7rem;
        }

        .stat-label {
            font-size: 0.65rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #61806d;
            font-weight: 700;
        }

        .stat-value {
            margin-top: 0.28rem;
            font-size: clamp(1rem, 1.9vw, 1.35rem);
            font-weight: 800;
            color: #0f5132;
        }

        .developer-footer {
            margin-top: auto;
            padding-top: 0.95rem;
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #4c715c;
            font-weight: 700;
        }

        .action-strip {
            margin-top: 1.8rem;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            flex-wrap: wrap;
        }

        .right-panel {
            min-height: 0;
            border-radius: 24px;
            border: 1px solid rgba(15, 42, 28, 0.1);
            padding: 0.9rem;
            background: rgba(255, 255, 255, 0.78);
            display: grid;
        }

        .image-frame {
            position: relative;
            border-radius: 18px;
            min-height: 0;
            overflow: hidden;
            border: 1px solid rgba(15, 42, 28, 0.2);
            background:
                linear-gradient(145deg, rgba(11, 45, 28, 0.38), rgba(16, 120, 65, 0.24)),
                url("{{ asset('images/hydroponics-lettuce.jpg') }}") center/cover no-repeat,
                linear-gradient(155deg, #0f3b25, #1f8d4d);
            box-shadow: inset 0 -90px 110px -80px rgba(0, 0, 0, 0.8);
        }

        .image-frame::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent 42%, rgba(255, 255, 255, 0.22) 50%, transparent 58%);
            transform: translateX(-130%);
            animation: frameSweep 5s ease-in-out infinite;
            pointer-events: none;
        }

        .image-frame::after {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(52, 211, 153, 0.35), rgba(21, 128, 61, 0.18));
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            padding: 1px;
            pointer-events: none;
        }

        .image-overlay {
            position: absolute;
            inset: auto 0 0 0;
            padding: 0.95rem;
            background: linear-gradient(180deg, rgba(13, 33, 21, 0), rgba(13, 33, 21, 0.86));
            color: #e7ffee;
        }

        .overlay-title {
            margin: 0;
            font-family: 'Sora', sans-serif;
            font-size: clamp(0.95rem, 1.25vw, 1.15rem);
            font-weight: 700;
        }

        .overlay-sub {
            margin-top: 0.4rem;
            margin-bottom: 0;
            font-size: 0.8rem;
            color: #d9ffe7;
            line-height: 1.45;
        }

        .path-badge {
            display: inline-flex;
            margin-top: 0.6rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            padding: 0.32rem 0.55rem;
            font-size: 0.7rem;
            color: #f0fff5;
            background: rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 960px) {
            .hero-grid {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .image-frame {
                min-height: 260px;
            }

            .hero-shell {
                overflow: auto;
            }

            body {
                overflow: auto;
                height: auto;
            }
        }

        @media (max-width: 680px) {
            .screen {
                padding: 0.7rem;
            }

            .hero-shell {
                height: auto;
                min-height: calc(100vh - 1.4rem);
                border-radius: 18px;
            }

            .topbar {
                padding: 0.8rem 0.9rem;
                flex-direction: column;
                align-items: flex-start;
            }

            .left-panel,
            .right-panel {
                border-radius: 14px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .action-strip {
                justify-content: flex-start;
            }

            .top-actions {
                width: 100%;
            }

            .top-actions .btn {
                flex: 1 1 auto;
                text-align: center;
            }

            .btn-capsule {
                min-width: 0;
                width: 100%;
                max-width: 360px;
                padding: 0.95rem 1.2rem;
                font-size: 0.96rem;
            }
        }

        @keyframes frameSweep {
            0% {
                transform: translateX(-130%);
            }
            45% {
                transform: translateX(130%);
            }
            100% {
                transform: translateX(130%);
            }
        }

        @keyframes shineSwipe {
            0% {
                transform: translateX(-120%);
            }
            32% {
                transform: translateX(120%);
            }
            100% {
                transform: translateX(120%);
            }
        }

        @keyframes orbFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-16px);
            }
        }

        @keyframes capsuleBreath {
            0%, 100% {
                transform: translateY(0px);
                box-shadow: 0 14px 28px -16px rgba(21, 128, 61, 0.72);
            }
            50% {
                transform: translateY(-3px);
                box-shadow: 0 20px 34px -16px rgba(21, 128, 61, 0.8);
            }
        }

        @keyframes capsuleShine {
            0% {
                transform: translateX(-120%);
            }
            32% {
                transform: translateX(120%);
            }
            100% {
                transform: translateX(120%);
            }
        }

    </style>
</head>
<body>
<main class="screen">
    <section class="hero-shell">
        <header class="topbar">
            <div class="flex items-center gap-3">
                <span class="brand-badge">
                    <x-application-logo class="brand-logo" />
                </span>
                <div>
                    <p class="font-head text-base font-bold leading-tight">GrowSense AI</p>
                </div>
            </div>

            @if (Route::has('login'))
                <div class="top-actions">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary" wire:navigate>Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-secondary" wire:navigate>Login</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary" wire:navigate>Register</a>
                        @endif
                    @endauth
                </div>
            @endif
        </header>

        <div class="hero-grid">
            <article class="left-panel">
                <span class="eyebrow">Hydroponic AI Intelligence</span>
                <h1 class="title">Lettuce Growth Prediction</h1>
                <p class="subtitle">
                    Predict lettuce growth early and harvest with confidence using real-time hydroponic data and practical AI insights.
                </p>

                <div class="stats">
                    <div class="stat-card">
                        <p class="stat-label">Prediction</p>
                        <p class="stat-value">93.8%</p>
                    </div>
                    <div class="stat-card">
                        <p class="stat-label">Alert Time</p>
                        <p class="stat-value">&lt; 8 min</p>
                    </div>
                    <div class="stat-card">
                        <p class="stat-label">Efficiency</p>
                        <p class="stat-value">+17%</p>
                    </div>
                </div>

                <div class="action-strip">
                    @guest
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-primary btn-capsule" wire:navigate>Get Started</a>
                        @endif
                    @endguest
                </div>

                <p class="developer-footer">Developed by: Emil Jon Amora</p>
            </article>

            <aside class="right-panel">
                <div class="image-frame">
                    <div class="image-overlay">
                        <p class="overlay-title">Hydroponic Farming Intelligence</p>
                        <p class="overlay-sub">
                            A decision-support system that analyzes environmental sensor data to predict lettuce growth trends and assist growers in planning and monitoring hydroponic operations.
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</main>
</body>
</html>
