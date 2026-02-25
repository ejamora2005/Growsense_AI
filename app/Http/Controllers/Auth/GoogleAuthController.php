<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Throwable;

class GoogleAuthController extends Controller
{
    protected function googleDriver()
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirectUrl(route('auth.google.callback'));
    }

    public function redirect(): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()->route('login')->withErrors([
                'google' => 'Google OAuth is not configured. Please set GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET.',
            ]);
        }

        try {
            return $this->googleDriver()->redirect();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('login')->withErrors([
                'google' => 'Unable to start Google sign-in. Please try again.',
            ]);
        }
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = $this->googleDriver()->user();
        } catch (InvalidStateException) {
            try {
                // Local dev sessions can occasionally lose OAuth state; retry stateless.
                $googleUser = $this->googleDriver()->stateless()->user();
            } catch (Throwable $exception) {
                report($exception);

                return redirect()->route('login')->withErrors([
                    'google' => 'Google sign-in failed. Please try again.',
                ]);
            }
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('login')->withErrors([
                'google' => 'Google sign-in failed. Please try again.',
            ]);
        }

        if (! $googleUser->getEmail()) {
            return redirect()->route('login')->withErrors([
                'google' => 'No email address was returned by Google.',
            ]);
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        $googleAvatar = $googleUser->getAvatar();

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Google User',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleAvatar,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(32)),
            ]);
        } else {
            $updates = [];

            if (! $user->google_id) {
                $updates['google_id'] = $googleUser->getId();
            }

            $hasCustomUploadedAvatar = $this->isLocalUploadedAvatar($user->avatar);

            if (! $hasCustomUploadedAvatar && $googleAvatar && $user->avatar !== $googleAvatar) {
                $updates['avatar'] = $googleAvatar;
            }

            if (! $user->email_verified_at) {
                $updates['email_verified_at'] = now();
            }

            if ($updates) {
                $user->update($updates);
            }
        }

        Auth::login($user, remember: true);
        request()->session()->regenerate();

        return redirect()->route('dashboard');
    }

    protected function isLocalUploadedAvatar(?string $avatar): bool
    {
        if (! is_string($avatar) || $avatar === '') {
            return false;
        }

        return str_starts_with($avatar, '/storage/avatars/users/');
    }
}
