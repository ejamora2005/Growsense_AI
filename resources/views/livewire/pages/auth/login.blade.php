<?php

use App\Livewire\Forms\LoginForm;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Session;

use function Livewire\Volt\form;
use function Livewire\Volt\layout;

layout('layouts.guest');

form(LoginForm::class);

$login = function () {
    $this->validate();

    $this->form->authenticate();

    Session::regenerate();

    $this->redirect(RouteServiceProvider::HOME, navigate: true);
};

?>

<div>
    <div class="space-y-6">
        <div class="text-center">
            <h1 class="font-head text-2xl font-bold text-slate-900">Welcome Back</h1>
            <p class="mt-2 text-sm text-slate-600">Sign in to continue to your hydroponic AI workspace.</p>
        </div>

        <x-auth-session-status class="rounded-xl bg-emerald-50/70 px-4 py-3 text-center text-sm text-emerald-700" :status="session('status')" />

        @if ($errors->has('google'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first('google') }}
            </div>
        @endif

        <form wire:submit="login" class="auth-form-card space-y-4">
            <div class="field-group">
                <label for="email" class="field-label">Email</label>
                <div class="field-shell">
                    <span class="field-icon">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M3 7.5l9 6 9-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="3" y="5" width="18" height="14" rx="2.2" stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                    </span>
                    <input
                        wire:model="form.email"
                        id="email"
                        type="email"
                        name="email"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="name@example.com"
                        class="field-input"
                    >
                </div>
                <x-input-error :messages="$errors->get('form.email')" class="mt-2 text-sm text-red-600" />
            </div>

            <div class="field-group" x-data="{ showPassword: false, hasPassword: false }">
                <label for="password" class="field-label">Password</label>
                <div class="field-shell has-toggle">
                    <span class="field-icon">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="5" y="10" width="14" height="10" rx="2.2" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M8 10V7.8a4 4 0 118 0V10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input
                        wire:model="form.password"
                        id="password"
                        x-bind:type="showPassword ? 'text' : 'password'"
                        x-on:input="hasPassword = $event.target.value.length > 0; if (!hasPassword) showPassword = false"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="field-input"
                    >
                    <button type="button" class="field-toggle" x-show="hasPassword" x-cloak @click="showPassword = !showPassword" x-bind:aria-label="showPassword ? 'Hide password' : 'Show password'">
                        <svg x-show="!showPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M2 12s3.8-6 10-6 10 6 10 6-3.8 6-10 6-10-6-10-6z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
                        </svg>
                        <svg x-show="showPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M3 3l18 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            <path d="M10.6 6.3A10.9 10.9 0 0112 6c6.2 0 10 6 10 6a18.1 18.1 0 01-4.1 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M6.2 6.8C3.7 8.4 2 12 2 12s3.8 6 10 6a9.8 9.8 0 005.1-1.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.9 9.8A3 3 0 0012 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('form.password')" class="mt-2 text-sm text-red-600" />
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2">
                <label for="remember" class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input wire:model="form.remember" id="remember" type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" wire:navigate class="text-sm font-medium text-emerald-700 hover:text-emerald-800">
                        Forgot password?
                    </a>
                @endif
            </div>

            <button type="submit" class="auth-submit-btn">
                Log in
            </button>
        </form>

        <div class="text-center space-y-2">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Sign in with</p>
            <a
                href="{{ route('auth.google.redirect') }}"
                class="google-auth-btn mx-auto inline-flex items-center justify-center border border-emerald-300 bg-white text-slate-700 shadow-sm transition hover:border-emerald-500 hover:bg-emerald-50 hover:text-emerald-700"
                aria-label="Sign in with Google"
                title="Sign in with Google"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.6 3.9-5.5 3.9-3.3 0-6-2.8-6-6.2s2.7-6.2 6-6.2c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3 14.6 2 12 2 6.9 2 2.8 6.4 2.8 11.8S6.9 21.5 12 21.5c6.9 0 9.1-4.9 9.1-7.3 0-.5 0-.9-.1-1.2H12z"/>
                    <path fill="#34A853" d="M3.8 7.2l3.2 2.4C7.9 7.4 9.8 6 12 6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3 14.6 2 12 2 8.1 2 4.8 4.2 3.8 7.2z"/>
                    <path fill="#FBBC05" d="M12 21.5c2.5 0 4.7-.8 6.3-2.3l-2.9-2.4c-.8.6-1.9 1.1-3.4 1.1-3.9 0-5.3-2.6-5.6-3.9l-3.1 2.4C4.3 19.2 7.8 21.5 12 21.5z"/>
                    <path fill="#4285F4" d="M21.1 14.2c.1-.3.1-.7.1-1.2 0-.4 0-.8-.1-1.2H12v2.3h5.2c-.2 1.1-.9 2.1-1.9 2.8l2.9 2.4c1.7-1.6 2.9-4 2.9-7.1z"/>
                </svg>
            </a>
        </div>

        <p class="text-center text-sm text-slate-600">
            Need an account?
            <a href="{{ route('register') }}" wire:navigate class="font-semibold text-emerald-700 hover:text-emerald-800">Register here</a>
        </p>
    </div>
</div>
