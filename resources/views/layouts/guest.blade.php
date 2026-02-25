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
        body {
            margin: 0;
            font-family: 'Manrope', sans-serif;
            min-height: 100vh;
            min-height: 100dvh;
            overflow-x: hidden;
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
            min-height: 100dvh;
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

        .field-shell.has-toggle .field-input {
            padding-right: 2.95rem;
        }

        .field-toggle {
            position: absolute;
            right: 0.62rem;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #047857;
            opacity: 0.9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            line-height: 1;
            cursor: pointer;
        }

        .field-toggle:hover {
            color: #065f46;
        }

        .field-toggle:focus-visible {
            outline: 2px solid rgba(16, 185, 129, 0.45);
            outline-offset: 2px;
            border-radius: 8px;
        }

        [x-cloak] {
            display: none !important;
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

        @media (max-width: 640px) {
            .auth-card {
                padding: 1rem;
            }
        }

        @media (max-width: 480px) {
            .auth-stage {
                padding: 0.75rem;
            }

            .auth-shell {
                width: 100%;
            }

            .auth-card {
                border-radius: 16px;
                padding: 0.85rem;
            }

            .auth-form-card {
                border-radius: 14px;
                padding: 0.8rem;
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

        bindLivewireRequestHooks();
    })();
</script>
</body>
</html>
