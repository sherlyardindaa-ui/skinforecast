<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('login')->withErrors([
                'email' => 'Login dengan Google gagal. Silakan coba lagi.',
            ]);
        }

        $user = User::where('google_id', $googleUser->getId())->first();

        if (! $user) {
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Akun admin tidak boleh masuk lewat Google
                if ($user->isAdmin()) {
                    return redirect()->route('login')->withErrors([
                        'email' => 'Akun administrator tidak dapat masuk dengan Google.',
                    ]);
                }

                // Hubungkan akun lama dengan Google
                $user->forceFill([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            } else {
                // Buat akun pengguna baru
                $user = User::forceCreate([
                    'name' => $googleUser->getName() ?: $googleUser->getEmail(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'role' => 'user',
                    'email_verified_at' => now(),
                    'password' => null,
                ]);
            }
        }

        if ($user->isAdmin()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun administrator tidak dapat masuk dengan Google.',
            ]);
        }

        Auth::login($user, remember: true);

        session()->regenerate();

        return redirect()->intended($user->homeRoute());
    }
}