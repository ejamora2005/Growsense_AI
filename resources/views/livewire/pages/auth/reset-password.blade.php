<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

use function Livewire\Volt\layout;
use function Livewire\Volt\rules;
use function Livewire\Volt\state;

layout('layouts.guest');

state('token')->locked();

state([
    'email' => fn () => request()->string('email')->value(),
    'password' => '',
    'password_confirmation' => ''
]);

rules([
    'token' => ['required'],
    'email' => ['required', 'string', 'email'],
    'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
]);

$resetPassword = function () {
    $this->validate();

    // Here we will attempt to reset the user's password. If it is successful we
    // will update the password on an actual user model and persist it to the
    // database. Otherwise we will parse the error and return the response.
    $status = Password::reset(
        $this->only('email', 'password', 'password_confirmation', 'token'),
        function ($user) {
            $user->forceFill([
                'password' => Hash::make($this->password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        }
    );

    // If the password was successfully reset, we will redirect the user back to
    // the application's home authenticated view. If there is an error we can
    // redirect them back to where they came from with their error message.
    if ($status != Password::PASSWORD_RESET) {
        $this->addError('email', __($status));

        return;
    }

    Session::flash('status', __($status));

    $this->redirectRoute('login', navigate: true);
};

?>

<div>
    <div class="space-y-6">
        <div class="text-center">
            <h1 class="font-head text-2xl font-bold text-slate-900">Set New Password</h1>
            <p class="mt-2 text-sm text-slate-600">Create a new password for your account.</p>
        </div>

        <form wire:submit="resetPassword" class="auth-form-card space-y-4">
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

            <div class="field-group" x-data="{ showPassword: false, hasPassword: false }">
                <label for="password" class="field-label">New Password</label>
                <div class="field-shell has-toggle">
                    <span class="field-icon">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="5" y="10" width="14" height="10" rx="2.2" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M8 10V7.8a4 4 0 118 0V10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input
                        wire:model="password"
                        id="password"
                        x-bind:type="showPassword ? 'text' : 'password'"
                        x-on:input="hasPassword = $event.target.value.length > 0; if (!hasPassword) showPassword = false"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Create a secure password"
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
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
            </div>

            <div class="field-group" x-data="{ showPasswordConfirm: false, hasPasswordConfirm: false }">
                <label for="password_confirmation" class="field-label">Confirm New Password</label>
                <div class="field-shell has-toggle">
                    <span class="field-icon">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M8 12.8l2.1 2.1L16 9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="5" y="4.8" width="14" height="14" rx="2.2" stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                    </span>
                    <input
                        wire:model="password_confirmation"
                        id="password_confirmation"
                        x-bind:type="showPasswordConfirm ? 'text' : 'password'"
                        x-on:input="hasPasswordConfirm = $event.target.value.length > 0; if (!hasPasswordConfirm) showPasswordConfirm = false"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Re-enter your password"
                        class="field-input"
                    >
                    <button type="button" class="field-toggle" x-show="hasPasswordConfirm" x-cloak @click="showPasswordConfirm = !showPasswordConfirm" x-bind:aria-label="showPasswordConfirm ? 'Hide password' : 'Show password'">
                        <svg x-show="!showPasswordConfirm" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M2 12s3.8-6 10-6 10 6 10 6-3.8 6-10 6-10-6-10-6z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
                        </svg>
                        <svg x-show="showPasswordConfirm" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M3 3l18 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            <path d="M10.6 6.3A10.9 10.9 0 0112 6c6.2 0 10 6 10 6a18.1 18.1 0 01-4.1 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M6.2 6.8C3.7 8.4 2 12 2 12s3.8 6 10 6a9.8 9.8 0 005.1-1.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.9 9.8A3 3 0 0012 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
            </div>

            <button type="submit" class="auth-submit-btn">
                Reset Password
            </button>
        </form>
    </div>
</div>
