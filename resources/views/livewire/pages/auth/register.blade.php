<?php

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

use function Livewire\Volt\layout;
use function Livewire\Volt\rules;
use function Livewire\Volt\state;

layout('layouts.guest');

state([
    'name' => '',
    'email' => '',
    'password' => '',
    'password_confirmation' => ''
]);

rules([
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
    'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
]);

$register = function () {
    $validated = $this->validate();

    $validated['password'] = Hash::make($validated['password']);

    event(new Registered($user = User::create($validated)));

    Auth::login($user);

    $this->redirect(RouteServiceProvider::HOME, navigate: true);
};

?>

<div>
    <div class="space-y-6">
        <div class="text-center">
            <h1 class="font-head text-2xl font-bold text-slate-900">Create Account</h1>
            <p class="mt-2 text-sm text-slate-600">Set up your GrowSense workspace to monitor hydroponic crop predictions.</p>
        </div>

        @if ($errors->has('google'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first('google') }}
            </div>
        @endif

        <form wire:submit="register" class="auth-form-card space-y-4">
            <div class="field-group">
                <label for="name" class="field-label">Name</label>
                <div class="field-shell">
                    <span class="field-icon">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M5.8 18.5a6.2 6.2 0 0112.4 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input
                        wire:model="name"
                        id="name"
                        type="text"
                        name="name"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Your full name"
                        class="field-input"
                    >
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
            </div>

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
                        wire:model="email"
                        id="email"
                        type="email"
                        name="email"
                        required
                        autocomplete="username"
                        placeholder="name@example.com"
                        class="field-input"
                    >
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
            </div>

            <div class="field-group">
                <label for="password" class="field-label">Password</label>
                <div class="field-shell">
                    <span class="field-icon">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="5" y="10" width="14" height="10" rx="2.2" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M8 10V7.8a4 4 0 118 0V10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input
                        wire:model="password"
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Create a secure password"
                        class="field-input"
                    >
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
            </div>

            <div class="field-group">
                <label for="password_confirmation" class="field-label">Confirm password</label>
                <div class="field-shell">
                    <span class="field-icon">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M8 12.8l2.1 2.1L16 9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="5" y="4.8" width="14" height="14" rx="2.2" stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                    </span>
                    <input
                        wire:model="password_confirmation"
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Re-enter your password"
                        class="field-input"
                    >
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
            </div>

            <button type="submit" class="auth-submit-btn">
                Register
            </button>
        </form>

        <div class="text-center space-y-2">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Sign in with</p>
            <a
                href="{{ route('auth.google.redirect') }}"
                class="google-auth-btn mx-auto inline-flex items-center justify-center border border-emerald-300 bg-white text-slate-700 shadow-sm transition hover:border-emerald-500 hover:bg-emerald-50 hover:text-emerald-700"
                aria-label="Sign up with Google"
                title="Sign up with Google"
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
            Already registered?
            <a href="{{ route('login') }}" wire:navigate class="font-semibold text-emerald-700 hover:text-emerald-800">Log in here</a>
        </p>
    </div>
</div>
