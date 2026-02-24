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
        :root {
            --bg-1: #effcf3;
            --bg-2: #dff7e6;
            --ink: #0f2a1c;
            --muted: #4a6a57;
            --line: rgba(15, 42, 28, 0.15);
            --panel: rgba(255, 255, 255, 0.84);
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
            background:
                radial-gradient(circle at 8% -12%, rgba(22, 163, 74, 0.24) 0%, rgba(22, 163, 74, 0) 42%),
                radial-gradient(circle at 100% 2%, rgba(52, 211, 153, 0.24) 0%, rgba(52, 211, 153, 0) 36%),
                linear-gradient(160deg, var(--bg-1), var(--bg-2));
        }

        .font-head {
            font-family: 'Sora', sans-serif;
        }

        .app-auth-screen {
            min-height: 100vh;
            padding: 1rem;
        }

        .app-auth-shell {
            min-height: calc(100vh - 2rem);
            border-radius: 28px;
            border: 1px solid var(--line);
            background: var(--panel);
            backdrop-filter: blur(10px);
            box-shadow: 0 30px 70px -38px rgba(13, 30, 19, 0.4);
            overflow: hidden;
            display: grid;
            grid-template-rows: auto auto 1fr;
            position: relative;
            isolation: isolate;
        }

        .app-auth-shell::before,
        .app-auth-shell::after {
            content: '';
            position: absolute;
            border-radius: 9999px;
            filter: blur(34px);
            pointer-events: none;
            z-index: -1;
            animation: orbFloat 9s ease-in-out infinite;
        }

        .app-auth-shell::before {
            width: 180px;
            height: 180px;
            left: -40px;
            top: 24%;
            background: rgba(34, 197, 94, 0.23);
        }

        .app-auth-shell::after {
            width: 230px;
            height: 230px;
            right: -70px;
            top: 9%;
            background: rgba(52, 211, 153, 0.2);
            animation-delay: 1.2s;
        }

        .app-topbar {
            border-bottom: 1px solid rgba(15, 42, 28, 0.08);
            background: rgba(255, 255, 255, 0.62);
        }

        .app-topbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0.9rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .app-brand-wrap {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            min-width: 0;
        }

        .app-brand-link {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
            color: inherit;
        }

        .app-brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: transparent;
        }

        .app-brand-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
            filter: drop-shadow(0 1px 3px rgba(15, 42, 28, 0.35));
        }

        .app-brand-name {
            margin: 0;
            font-size: 1rem;
            font-weight: 800;
            color: #163323;
            line-height: 1;
            white-space: nowrap;
        }

        .app-nav-links {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            margin-left: 0.8rem;
            flex-wrap: wrap;
        }

        .app-nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            padding: 0.45rem 0.72rem;
            font-size: 0.82rem;
            line-height: 1;
            font-weight: 700;
            text-decoration: none;
            color: #2f6149;
            border: 1px solid transparent;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .app-nav-link:hover {
            color: #14532d;
            border-color: rgba(21, 128, 61, 0.2);
            background: rgba(255, 255, 255, 0.76);
        }

        .app-nav-link.is-active {
            color: #ffffff;
            border-color: rgba(21, 128, 61, 0.8);
            background: linear-gradient(100deg, var(--green-2), var(--green-1));
            box-shadow: 0 12px 24px -16px rgba(21, 128, 61, 0.9);
        }

        .app-user-area {
            display: flex;
            align-items: center;
            gap: 0.55rem;
        }

        .app-user-name {
            font-size: 0.82rem;
            color: #3d6c56;
            font-weight: 700;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .app-logout-btn {
            border: 1px solid rgba(15, 42, 28, 0.2);
            border-radius: 10px;
            background: #fff;
            color: #1e4f36;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 0.42rem 0.72rem;
            line-height: 1;
            transition: all .2s ease;
        }

        .app-logout-btn:hover {
            border-color: rgba(239, 68, 68, 0.4);
            color: #b91c1c;
            background: #fff6f6;
        }

        .app-menu-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid rgba(15, 42, 28, 0.2);
            background: rgba(255, 255, 255, 0.84);
            color: #1f573d;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .app-menu-btn:hover {
            border-color: rgba(21, 128, 61, 0.45);
        }

        .app-mobile-menu {
            border-top: 1px solid rgba(15, 42, 28, 0.08);
            padding: 0.65rem 1rem 0.9rem;
            background: rgba(255, 255, 255, 0.68);
        }

        .app-mobile-links {
            display: grid;
            gap: 0.45rem;
        }

        .app-mobile-user {
            margin-top: 0.45rem;
            margin-bottom: 0.65rem;
            padding-bottom: 0.55rem;
            border-bottom: 1px solid rgba(15, 42, 28, 0.08);
            font-size: 0.78rem;
            color: #426d58;
            font-weight: 700;
            word-break: break-word;
        }

        .app-mobile-link {
            width: 100%;
            text-align: left;
            display: inline-flex;
            border-radius: 10px;
            border: 1px solid rgba(15, 42, 28, 0.14);
            background: #fff;
            color: #1f543a;
            text-decoration: none;
            padding: 0.52rem 0.68rem;
            font-size: 0.84rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .app-mobile-link.is-active {
            color: #fff;
            border-color: rgba(21, 128, 61, 0.8);
            background: linear-gradient(100deg, var(--green-2), var(--green-1));
        }

        .app-mobile-logout {
            width: 100%;
            margin-top: 0.55rem;
            border-radius: 10px;
            border: 1px solid rgba(239, 68, 68, 0.35);
            background: #fff6f6;
            color: #b91c1c;
            padding: 0.52rem 0.68rem;
            font-size: 0.84rem;
            font-weight: 700;
            line-height: 1.2;
            text-align: left;
        }

        .app-page-header {
            border-bottom: 1px solid rgba(15, 42, 28, 0.08);
            background: rgba(255, 255, 255, 0.6);
        }

        .app-page-header-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0.9rem 1.25rem;
        }

        .app-main {
            min-height: 0;
            overflow: auto;
            padding: 1rem 1.25rem 1.2rem;
        }

        .app-content-wrap {
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (max-width: 980px) {
            .app-auth-screen {
                padding: 0.7rem;
            }

            .app-auth-shell {
                min-height: calc(100vh - 1.4rem);
                border-radius: 18px;
            }

            .desktop-only {
                display: none !important;
            }

            .app-menu-btn {
                display: inline-flex;
            }

            .app-topbar-inner {
                padding: 0.8rem 0.9rem;
            }

            .app-page-header-inner,
            .app-main {
                padding-left: 0.9rem;
                padding-right: 0.9rem;
            }
        }

        @media (min-width: 981px) {
            .mobile-only {
                display: none !important;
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
    </style>
</head>
<body class="antialiased">
<div class="app-auth-screen">
    <div class="app-auth-shell">
        <livewire:layout.navigation />

        @if (isset($header))
            <header class="app-page-header">
                <div class="app-page-header-inner">
                    {{ $header }}
                </div>
            </header>
        @endif

        <main class="app-main">
            <div class="app-content-wrap">
                {{ $slot }}
            </div>
        </main>
    </div>
</div>
</body>
</html>
