<?php

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;

use function Livewire\Volt\layout;
use function Livewire\Volt\rules;
use function Livewire\Volt\state;

layout('layouts.guest');

state(['email' => '']);

rules(['email' => ['required', 'string', 'email']]);

$sendPasswordResetLink = function () {
    $this->validate();

    $credentials = $this->only('email');
    $user = Password::broker()->getUser($credentials);

    if (! $user) {
        $this->addError('email', __(Password::INVALID_USER));

        return;
    }

    $email = (string) $credentials['email'];

    dispatch(function () use ($email) {
        try {
            $targetUser = Password::broker()->getUser(['email' => $email]);

            if (! $targetUser) {
                return;
            }

            $token = Password::broker()->createToken($targetUser);
            $targetUser->sendPasswordResetNotification($token);
        } catch (\Throwable $exception) {
            report($exception);
        }
    })->afterResponse();

    $this->reset('email');
    Session::flash('status', __(Password::RESET_LINK_SENT));
};

?>

<div>
    <div class="space-y-6">
        <div class="text-center">
            <h1 class="font-head text-2xl font-bold text-slate-900">Forgot Password</h1>
            <p class="mt-2 text-sm text-slate-600">Enter your account email and we will send a secure reset link.</p>
        </div>

        <x-auth-session-status class="rounded-xl bg-emerald-50/70 px-3 py-2.5 text-center text-[0.82rem] leading-tight text-emerald-700 sm:px-4 sm:py-3 sm:text-sm sm:leading-normal" :status="session('status')" />

        <form wire:submit="sendPasswordResetLink" class="auth-form-card space-y-4">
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
                        autofocus
                        autocomplete="username"
                        placeholder="name@example.com"
                        class="field-input"
                    >
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
            </div>

            <button type="submit" class="auth-submit-btn">
                Send Reset Link
            </button>

            <p class="text-center text-xs text-slate-500">Check your inbox and spam folder after submitting.</p>
        </form>

        <p class="text-center text-sm text-slate-600">
            Remembered your password?
            <a href="{{ route('login') }}" wire:navigate class="font-semibold text-emerald-700 hover:text-emerald-800">Back to login</a>
        </p>
    </div>
</div>
