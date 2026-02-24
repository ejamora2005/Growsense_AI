<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GrowSense AI') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            font-family: 'Manrope', sans-serif;
            background:
                radial-gradient(circle at 12% -8%, rgba(22, 163, 74, 0.24) 0%, rgba(22, 163, 74, 0) 42%),
                radial-gradient(circle at 100% 5%, rgba(20, 184, 166, 0.22) 0%, rgba(20, 184, 166, 0) 38%),
                linear-gradient(160deg, #f0fdf4, #e5f8ee);
            color: #0f2a1c;
        }

        .font-head {
            font-family: 'Sora', sans-serif;
        }

        .auth-stage {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.2rem;
        }

        .auth-shell {
            width: min(94vw, 460px);
        }

        .brand-inside {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            margin-bottom: 1rem;
            text-decoration: none;
            color: inherit;
        }

        .brand-logo-wrap {
            width: 64px;
            height: 64px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: transparent;
            border: none;
            box-shadow: none;
        }

        .brand-logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .brand-title {
            display: block;
            font-family: 'Sora', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: #102a1d;
            line-height: 1.15;
        }

        .auth-card {
            border-radius: 22px;
            border: 1px solid rgba(15, 42, 28, 0.14);
            background: rgba(255, 255, 255, 0.84);
            box-shadow: 0 28px 60px -36px rgba(15, 42, 28, 0.42);
            backdrop-filter: blur(9px);
            padding: 1.35rem;
        }

        .auth-form-card {
            border: 1px solid rgba(15, 42, 28, 0.08);
            border-radius: 18px;
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.95), rgba(240, 253, 244, 0.72));
            box-shadow: 0 16px 36px -28px rgba(5, 46, 22, 0.45);
            padding: 1rem;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }

        .field-label {
            font-size: 0.875rem;
            font-weight: 700;
            color: #1f3a2d;
            letter-spacing: 0.01em;
        }

        .field-shell {
            position: relative;
            border: 1px solid rgba(5, 150, 105, 0.22);
            border-radius: 14px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.98), rgba(220, 252, 231, 0.55));
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.75),
                0 8px 18px -14px rgba(5, 150, 105, 0.42);
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .field-shell:focus-within {
            border-color: rgba(5, 150, 105, 0.62);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.9),
                0 0 0 3px rgba(16, 185, 129, 0.16),
                0 16px 26px -18px rgba(5, 150, 105, 0.6);
            transform: translateY(-1px);
        }

        .field-icon {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: #059669;
            opacity: 0.9;
            pointer-events: none;
        }

        .field-input {
            width: 100%;
            border: 0;
            background: transparent;
            outline: 0;
            padding: 0.86rem 0.95rem 0.86rem 2.65rem;
            border-radius: 14px;
            font-size: 0.95rem;
            font-weight: 500;
            color: #0f2a1c;
            letter-spacing: 0.01em;
        }

        .field-input::placeholder {
            color: #7ca090;
            font-weight: 500;
        }

        .google-auth-btn {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            width: 54px;
            height: 54px;
            padding: 0;
            animation: googleFloat 3.2s ease-in-out infinite;
        }

        .google-auth-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, 0.55) 50%, transparent 65%);
            transform: translateX(-120%);
            animation: googleShine 3.2s ease-in-out infinite;
            pointer-events: none;
        }

        .auth-submit-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: min(185px, 100%);
            margin: 0.9rem auto 0;
            border: 1px solid rgba(5, 150, 105, 0.56);
            border-radius: 12px;
            background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
            color: #fff;
            font-size: 0.95rem;
            font-weight: 700;
            line-height: 1;
            padding: 0.78rem 0.9rem;
            box-shadow: 0 14px 26px -18px rgba(5, 150, 105, 0.95);
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }

        .auth-submit-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.03);
            box-shadow: 0 16px 28px -16px rgba(5, 150, 105, 0.95);
        }

        .auth-submit-btn:focus-visible {
            outline: 3px solid rgba(16, 185, 129, 0.28);
            outline-offset: 2px;
        }

        .auth-submit-btn:disabled {
            opacity: 0.62;
            cursor: not-allowed;
            transform: none;
            filter: none;
        }

        @keyframes googleFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-2px);
            }
        }

        @keyframes googleShine {
            0% {
                transform: translateX(-120%);
            }
            36% {
                transform: translateX(120%);
            }
            100% {
                transform: translateX(120%);
            }
        }

        @media (max-width: 640px) {
            .auth-card {
                padding: 1rem;
            }
        }
    </style>
</head>
<body class="antialiased">
<main class="auth-stage">
    <section class="auth-shell">
        <div class="auth-card">
            <a href="/" wire:navigate class="brand-inside">
                <span class="brand-logo-wrap">
                    <x-application-logo class="brand-logo" />
                </span>
                <span class="brand-title">GrowSense AI</span>
            </a>
            {{ $slot }}
        </div>
    </section>
</main>
</body>
</html>
