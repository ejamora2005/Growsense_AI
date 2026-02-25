<?php

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

use function Livewire\Volt\state;
use function Livewire\Volt\usesFileUploads;

usesFileUploads();

state([
    'name' => fn () => auth()->user()->name,
    'email' => fn () => auth()->user()->email,
    'avatar_upload' => null,
]);

$updateProfileInformation = function () {
    $user = Auth::user();

    $validated = $this->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        'avatar_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $payload = [
        'name' => $validated['name'],
        'email' => $validated['email'],
    ];

    if ($this->avatar_upload) {
        $oldAvatar = (string) $user->avatar;

        if (str_starts_with($oldAvatar, '/storage/')) {
            $oldPath = ltrim(str_replace('/storage/', '', $oldAvatar), '/');

            if ($oldPath !== '' && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $storedPath = $this->avatar_upload->store('avatars/users', 'public');
        $payload['avatar'] = '/storage/'.$storedPath;
    }

    $user->fill($payload);

    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    $user->save();
    $this->reset('avatar_upload');

    $this->dispatch('profile-updated', name: $user->name);
};

$sendVerification = function () {
    $user = Auth::user();

    if ($user->hasVerifiedEmail()) {
        $this->redirectIntended(default: RouteServiceProvider::HOME);

        return;
    }

    $user->sendEmailVerificationNotification();

    Session::flash('status', 'verification-link-sent');
};

?>

<section>
    @php
        $currentAvatar = auth()->user()->avatar;
    @endphp

    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form wire:submit="updateProfileInformation" class="mt-6 space-y-6">
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input wire:model="name" id="name" name="name" type="text" class="mt-1 block w-full" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" name="email" type="email" class="mt-1 block w-full" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if (auth()->user() instanceof MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ __('Your email address is unverified.') }}

                        <button wire:click.prevent="sendVerification" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="avatar_upload" :value="__('Profile Photo')" />
            <div class="mt-2 flex items-center gap-4">
                <span class="inline-flex h-14 w-14 items-center justify-center overflow-hidden rounded-full border border-emerald-950/15 bg-emerald-50 text-xs font-semibold text-emerald-800">
                    @if ($avatar_upload)
                        <img src="{{ $avatar_upload->temporaryUrl() }}" alt="Selected profile photo" class="h-full w-full object-cover">
                    @elseif ($currentAvatar)
                        <img src="{{ $currentAvatar }}" alt="Current profile photo" class="h-full w-full object-cover">
                    @else
                        Photo
                    @endif
                </span>

                <input
                    wire:model="avatar_upload"
                    id="avatar_upload"
                    name="avatar_upload"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="block w-full text-sm text-emerald-900/80 file:mr-3 file:rounded-lg file:border file:border-emerald-700/20 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-800 hover:file:bg-emerald-100"
                >
            </div>
            <p class="mt-2 text-xs text-emerald-900/60">Upload JPG, PNG, or WEBP (max 2MB).</p>
            <x-input-error class="mt-2" :messages="$errors->get('avatar_upload')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            <x-action-message class="me-3" on="profile-updated">
                {{ __('Saved.') }}
            </x-action-message>
        </div>
    </form>
</section>
