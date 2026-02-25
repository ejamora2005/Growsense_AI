<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GrowSense AI') }}</title>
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

        .app-auth-screen {
            min-height: 100vh;
            padding: 0;
        }

        .app-auth-shell {
            min-height: 100vh;
            min-height: 100dvh;
            border-radius: 0;
            border: 0;
            background: transparent;
            backdrop-filter: none;
            box-shadow: none;
            overflow: visible;
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            position: relative;
            isolation: isolate;
        }

        .app-auth-shell::before,
        .app-auth-shell::after {
            display: none;
        }

        .app-sidebar {
            border-right: 1px solid rgba(15, 42, 28, 0.12);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.48), rgba(229, 246, 236, 0.62));
            padding: 1rem 0.9rem;
            display: flex;
            flex-direction: column;
            gap: 0.72rem;
            height: 100vh;
            max-height: 100dvh;
            overflow: hidden;
        }

        .app-sidebar-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.58rem;
            text-decoration: none;
            color: inherit;
        }

        .app-sidebar-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(15, 42, 28, 0.1);
            background: rgba(255, 255, 255, 0.8);
        }

        .app-sidebar-brand-logo {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }

        .app-sidebar-brand-text {
            font-size: 0.95rem;
            font-weight: 800;
            color: #153424;
        }

        .app-sidebar-caption {
            margin: 0.5rem 0 0;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #5e7f6d;
        }

        .app-sidebar-links {
            display: grid;
            gap: 0.35rem;
        }

        .app-side-link {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            border-radius: 12px;
            border: 1px solid transparent;
            padding: 0.58rem 0.68rem;
            color: #1f4d38;
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 700;
            transition: all .2s ease;
        }

        .app-side-link:hover {
            border-color: rgba(21, 128, 61, 0.28);
            background: rgba(255, 255, 255, 0.75);
        }

        .app-side-link.is-active {
            color: #fff;
            border-color: rgba(21, 128, 61, 0.85);
            background: linear-gradient(105deg, #15803d, #16a34a);
            box-shadow: 0 12px 22px -16px rgba(21, 128, 61, 0.85);
        }

        .app-side-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: currentColor;
            opacity: 0.62;
        }

        .app-sidebar-note-title {
            margin: 0.4rem 0 0;
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-weight: 800;
            color: #2c6047;
        }

        .app-sidebar-note-text {
            margin: 0.38rem 0 0;
            font-size: 0.76rem;
            line-height: 1.45;
            color: #4f725f;
        }

        .app-sidebar-user {
            margin-top: 0.4rem;
            padding-top: 0.75rem;
            border-top: 1px dashed rgba(15, 42, 28, 0.18);
        }

        .app-sidebar-user-name {
            margin: 0;
            font-size: 0.82rem;
            font-weight: 800;
            color: #133826;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .app-sidebar-user-email {
            margin: 0.12rem 0 0;
            font-size: 0.72rem;
            color: #557866;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .app-sidebar-bottom {
            margin-top: auto;
            padding-top: 0.65rem;
            border-top: 1px dashed rgba(15, 42, 28, 0.18);
        }

        .app-sidebar-account {
            display: flex;
            align-items: center;
            gap: 0.56rem;
            border: 1px solid rgba(15, 42, 28, 0.12);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.8);
            padding: 0.42rem 0.48rem;
        }

        .app-sidebar-avatar {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: 1px solid rgba(21, 128, 61, 0.24);
            background: linear-gradient(145deg, #eefcf4, #d8f2e3);
            color: #14532d;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            display: grid;
            place-items: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .app-sidebar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .app-sidebar-account-meta {
            min-width: 0;
            flex: 1;
        }

        .app-side-logout {
            width: 100%;
            margin-top: 0.62rem;
            border-radius: 10px;
            border: 1px solid rgba(239, 68, 68, 0.35);
            background: #fff6f6;
            color: #b91c1c;
            padding: 0.48rem 0.62rem;
            font-size: 0.78rem;
            font-weight: 700;
            text-align: center;
            transition: all .2s ease;
        }

        .app-side-logout:hover {
            background: #ffecec;
            border-color: rgba(239, 68, 68, 0.5);
        }

        .app-workspace {
            min-width: 0;
            display: grid;
            grid-template-rows: auto minmax(0, 1fr) auto;
            height: 100vh;
            min-height: 100dvh;
        }

        .app-mobile-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.72rem;
            padding: 0.72rem 0.9rem;
            border-bottom: 1px solid rgba(15, 42, 28, 0.12);
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 45;
        }

        .app-mobile-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.58rem;
            text-decoration: none;
            min-width: 0;
        }

        .app-mobile-brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid rgba(15, 42, 28, 0.14);
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.98), rgba(233, 250, 240, 0.84));
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .app-mobile-brand-logo {
            width: 24px;
            height: 24px;
            object-fit: contain;
        }

        .app-mobile-brand-copy {
            display: grid;
            min-width: 0;
            line-height: 1.1;
            gap: 0.16rem;
        }

        .app-mobile-brand-title {
            color: #143624;
            font-size: 0.84rem;
            font-weight: 800;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .app-mobile-brand-sub {
            color: #5c7d6a;
            font-size: 0.61rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .app-mobile-toggle {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid rgba(21, 128, 61, 0.34);
            background: linear-gradient(145deg, #ffffff, #e9f9ee);
            color: #15543a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 14px 24px -22px rgba(21, 128, 61, 0.85);
            cursor: pointer;
            padding: 0;
        }

        .app-mobile-toggle-box {
            width: 18px;
            height: 14px;
            position: relative;
            display: block;
        }

        .app-mobile-toggle-line {
            position: absolute;
            left: 0;
            width: 18px;
            height: 2px;
            border-radius: 999px;
            background: currentColor;
            transition: transform .2s ease, opacity .2s ease, top .2s ease;
        }

        .app-mobile-toggle-line:nth-child(1) {
            top: 0;
        }

        .app-mobile-toggle-line:nth-child(2) {
            top: 6px;
        }

        .app-mobile-toggle-line:nth-child(3) {
            top: 12px;
        }

        .app-mobile-toggle-line.is-open-top {
            top: 6px;
            transform: rotate(45deg);
        }

        .app-mobile-toggle-line.is-open-mid {
            opacity: 0;
        }

        .app-mobile-toggle-line.is-open-bot {
            top: 6px;
            transform: rotate(-45deg);
        }

        .app-mobile-backdrop {
            position: fixed;
            inset: 0;
            z-index: 42;
            background: rgba(8, 26, 16, 0.2);
            backdrop-filter: blur(1px);
        }

        .app-mobile-drawer {
            position: fixed;
            top: 4.2rem;
            left: 0.75rem;
            right: 0.75rem;
            z-index: 43;
            border: 1px solid rgba(15, 42, 28, 0.13);
            border-radius: 16px;
            padding: 0.72rem;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 30px 50px -34px rgba(13, 30, 19, 0.68);
            display: grid;
            gap: 0.45rem;
            max-height: calc(100dvh - 5.1rem);
            overflow: auto;
        }

        .app-mobile-drawer-user {
            margin-bottom: 0.12rem;
            padding: 0.12rem 0.24rem 0.62rem;
            border-bottom: 1px dashed rgba(15, 42, 28, 0.16);
        }

        .app-mobile-drawer-account {
            display: flex;
            align-items: center;
            gap: 0.56rem;
            min-width: 0;
        }

        .app-mobile-drawer-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            border: 1px solid rgba(21, 128, 61, 0.24);
            background: linear-gradient(145deg, #eefcf4, #d8f2e3);
            color: #14532d;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            display: grid;
            place-items: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .app-mobile-drawer-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .app-mobile-drawer-name {
            margin: 0;
            color: #143826;
            font-size: 0.8rem;
            font-weight: 800;
            line-height: 1.3;
        }

        .app-mobile-drawer-email {
            margin: 0.12rem 0 0;
            color: #557866;
            font-size: 0.7rem;
            word-break: break-word;
        }

        .app-mobile-side-link {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            border-radius: 10px;
            border: 1px solid rgba(15, 42, 28, 0.14);
            background: #fff;
            color: #1f543a;
            text-decoration: none;
            padding: 0.6rem 0.72rem;
            font-size: 0.84rem;
            font-weight: 800;
            line-height: 1.2;
            transition: border-color .2s ease, background-color .2s ease, transform .2s ease;
        }

        .app-mobile-side-link:hover {
            border-color: rgba(21, 128, 61, 0.36);
            background: #f9fefb;
        }

        .app-mobile-side-link-main {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            min-width: 0;
        }

        .app-mobile-side-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: currentColor;
            opacity: 0.72;
            flex-shrink: 0;
        }

        .app-mobile-side-arrow {
            font-size: 1rem;
            line-height: 1;
            opacity: 0.5;
            flex-shrink: 0;
        }

        .app-mobile-side-link.is-active {
            color: #fff;
            border-color: rgba(21, 128, 61, 0.8);
            background: linear-gradient(100deg, var(--green-2), var(--green-1));
            box-shadow: 0 14px 24px -20px rgba(21, 128, 61, 0.84);
        }

        .app-mobile-side-link.is-active .app-mobile-side-dot,
        .app-mobile-side-link.is-active .app-mobile-side-arrow {
            opacity: 0.95;
        }

        .app-mobile-side-logout {
            width: 100%;
            border-radius: 12px;
            border: 1px solid rgba(239, 68, 68, 0.35);
            background: #fff5f5;
            color: #b91c1c;
            padding: 0.6rem 0.72rem;
            font-size: 0.82rem;
            font-weight: 800;
            line-height: 1.2;
            text-align: left;
            margin-top: 0.14rem;
            transition: background-color .2s ease, border-color .2s ease;
        }

        .app-mobile-side-logout:hover {
            background: #ffecec;
            border-color: rgba(239, 68, 68, 0.48);
        }

        .app-page-header {
            border-bottom: 1px solid rgba(15, 42, 28, 0.08);
            background: rgba(255, 255, 255, 0.42);
        }

        .app-page-header-inner {
            padding: 0.92rem 1rem;
        }

        .app-main {
            min-height: 0;
            overflow: auto;
            overflow-x: hidden;
            padding: 1rem 1rem 1.2rem;
        }

        .app-content-wrap {
            width: 100%;
        }

        .app-footer {
            border-top: 1px solid rgba(15, 42, 28, 0.1);
            background: rgba(255, 255, 255, 0.38);
            padding: 0.64rem 1rem 0.72rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            flex-wrap: wrap;
            font-size: 0.72rem;
            color: #547663;
            line-height: 1.4;
            text-align: center;
        }

        .app-footer strong {
            color: #174530;
            font-weight: 800;
        }


        .gs-loader-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: grid;
            place-items: center;
            background:
                radial-gradient(circle at 50% 34%, rgba(255, 255, 255, 0.62), rgba(239, 252, 243, 0.5)),
                rgba(12, 29, 19, 0.14);
            backdrop-filter: blur(2px);
            opacity: 0;
            pointer-events: none;
            transition: opacity .24s ease;
        }

        .gs-loader-overlay.is-active {
            opacity: 1;
            pointer-events: auto;
        }

        .gs-loader-shell {
            width: min(90vw, 340px);
            padding: 0 0.4rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            text-align: center;
        }

        .gs-loader-core {
            position: relative;
            width: 166px;
            height: 166px;
            display: grid;
            place-items: center;
            margin: 0 auto;
        }

        .gs-loader-logo-wrap {
            width: 86px;
            height: 86px;
            border-radius: 22px;
            display: grid;
            place-items: center;
            background: transparent;
            border: 0;
            box-shadow: none;
            z-index: 4;
            animation: loaderLogoPulse 1.8s ease-in-out infinite;
        }

        .gs-loader-logo {
            width: 62px;
            height: 62px;
            object-fit: contain;
            filter: drop-shadow(0 2px 5px rgba(15, 42, 28, 0.3));
        }

        .gs-loader-ring,
        .gs-loader-ring::before {
            position: absolute;
            content: '';
            border-radius: 999px;
        }

        .gs-loader-ring {
            inset: 0;
            border: 2px solid rgba(16, 185, 129, 0.18);
            border-top-color: rgba(16, 185, 129, 0.82);
            border-right-color: rgba(22, 163, 74, 0.65);
            animation: loaderSpin 1.25s linear infinite;
        }

        .gs-loader-ring::before {
            inset: 12px;
            border: 2px dashed rgba(21, 128, 61, 0.52);
            animation: loaderSpinReverse 1.7s linear infinite;
        }

        .gs-loader-ring-secondary {
            position: absolute;
            inset: 24px;
            border-radius: 999px;
            border: 2px solid rgba(15, 118, 110, 0.23);
            border-bottom-color: rgba(15, 118, 110, 0.75);
            animation: loaderSpin 2.1s linear infinite;
        }

        .gs-loader-label {
            margin: 0;
            width: 100%;
            text-align: center;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            line-height: 1.35;
            text-wrap: balance;
            color: #14532d;
        }

        @media (max-width: 980px) {
            .app-auth-screen {
                padding: 0;
            }

            .app-auth-shell {
                min-height: 100vh;
                min-height: 100dvh;
                border-radius: 0;
                grid-template-columns: 1fr;
            }

            .desktop-only {
                display: none !important;
            }

            .app-page-header-inner,
            .app-main {
                padding-left: 0.9rem;
                padding-right: 0.9rem;
            }

            .app-workspace {
                height: auto;
                min-height: 100vh;
                min-height: 100dvh;
            }

            .app-footer {
                padding-left: 0.9rem;
                padding-right: 0.9rem;
            }
        }

        @media (max-width: 640px) {
            .app-mobile-nav {
                padding: 0.64rem 0.75rem;
            }

            .app-mobile-drawer {
                top: 3.95rem;
                left: 0.56rem;
                right: 0.56rem;
                padding: 0.62rem;
            }

            .app-mobile-brand-sub {
                display: none;
            }

            .app-page-header-inner,
            .app-main,
            .app-footer {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            .app-footer {
                flex-direction: column;
                align-items: center;
                gap: 0.45rem;
            }

            .gs-loader-shell {
                width: min(92vw, 300px);
                gap: 0.65rem;
            }

            .gs-loader-core {
                width: 136px;
                height: 136px;
            }

            .gs-loader-logo-wrap {
                width: 74px;
                height: 74px;
            }

            .gs-loader-logo {
                width: 54px;
                height: 54px;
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

        @keyframes loaderSpin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes loaderSpinReverse {
            from {
                transform: rotate(360deg);
            }
            to {
                transform: rotate(0deg);
            }
        }

        @keyframes loaderLogoPulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
    </style>
</head>
<body class="antialiased">
<div class="app-auth-screen">
    <div class="app-auth-shell">
        <livewire:layout.navigation />
        <section class="app-workspace">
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

            <footer class="app-footer">
                <span><strong>GrowSense AI</strong> &copy; {{ now()->year }}. Hydroponic analytics workspace.</span>
            </footer>
        </section>
    </div>
</div>
<div id="gs-loader" class="gs-loader-overlay" aria-hidden="true">
    <div class="gs-loader-shell" role="status" aria-live="polite" aria-atomic="true">
        <div class="gs-loader-core">
            <span class="gs-loader-ring"></span>
            <span class="gs-loader-ring-secondary"></span>
            <span class="gs-loader-logo-wrap">
                <img src="{{ asset('images/logo.png') }}" alt="GrowSense AI" class="gs-loader-logo">
            </span>
        </div>
        <p id="gs-loader-label" class="gs-loader-label">Loading...</p>
    </div>
</div>
<script>
    (function () {
        var overlay = document.getElementById('gs-loader');
        var label = document.getElementById('gs-loader-label');
        var pendingCount = 0;

        function setActive(isActive, message) {
            if (!overlay || !label) {
                return;
            }

            if (message && typeof message === 'string') {
                label.textContent = message;
            } else if (!isActive) {
                label.textContent = 'Loading...';
            }

            overlay.classList.toggle('is-active', isActive);
            overlay.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        }

        window.GrowSenseLoader = {
            show: function (message) {
                pendingCount += 1;
                setActive(true, message || 'Loading...');
            },
            hide: function () {
                pendingCount = Math.max(0, pendingCount - 1);
                if (pendingCount === 0) {
                    setActive(false);
                }
            },
            reset: function () {
                pendingCount = 0;
                setActive(false);
            }
        };

        window.addEventListener('beforeunload', function () {
            window.GrowSenseLoader.show('Opening page...');
        });

        function shouldShowLoaderForLink(anchor) {
            if (!anchor) {
                return false;
            }

            var href = anchor.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
                return false;
            }

            if (anchor.hasAttribute('download') || anchor.getAttribute('target') === '_blank') {
                return false;
            }

            try {
                var nextUrl = new URL(anchor.href, window.location.href);

                if (nextUrl.href === window.location.href) {
                    return false;
                }
            } catch (error) {
                return false;
            }

            return true;
        }

        function isLivewireSubmitForm(form) {
            if (!form || typeof form.getAttributeNames !== 'function') {
                return false;
            }

            return form.getAttributeNames().some(function (name) {
                return name === 'wire:submit' || name.indexOf('wire:submit.') === 0;
            });
        }

        function bindLivewireRequestHooks() {
            if (window.__growSenseLivewireLoaderHookBound) {
                return;
            }

            if (!window.Livewire || typeof window.Livewire.hook !== 'function') {
                setTimeout(bindLivewireRequestHooks, 120);
                return;
            }

            window.__growSenseLivewireLoaderHookBound = true;

            window.Livewire.hook('request', function ({ succeed, fail }) {
                var settle = function () {
                    queueMicrotask(function () {
                        window.GrowSenseLoader.reset();
                    });
                };

                succeed(settle);
                fail(settle);
            });
        }

        document.addEventListener('click', function (event) {
            if (event.defaultPrevented || event.button !== 0) {
                return;
            }

            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            var anchor = event.target && event.target.closest ? event.target.closest('a[href]') : null;
            if (!shouldShowLoaderForLink(anchor)) {
                return;
            }

            window.GrowSenseLoader.show('Opening page...');
        }, true);

        document.addEventListener('submit', function (event) {
            if (event.defaultPrevented) {
                return;
            }

            var form = event.target;
            if (!form || form.tagName !== 'FORM') {
                return;
            }

            if (isLivewireSubmitForm(form)) {
                window.GrowSenseLoader.show('Processing request...');
                return;
            }

            if (form.getAttribute('target') === '_blank') {
                return;
            }

            window.GrowSenseLoader.show('Submitting...');
        }, true);

        document.addEventListener('livewire:navigating', function () {
            window.GrowSenseLoader.show('Loading page...');
        });

        document.addEventListener('livewire:navigated', function () {
            window.GrowSenseLoader.reset();
        });

        document.addEventListener('visibilitychange', function () {
            if (!document.hidden && pendingCount === 0) {
                window.GrowSenseLoader.reset();
            }
        });

        bindLivewireRequestHooks();
    })();
</script>
</body>
</html>

