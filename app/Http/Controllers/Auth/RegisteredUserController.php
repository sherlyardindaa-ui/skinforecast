<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'birth_date' => ['required', 'date', 'before_or_equal:'.now()->subYears(18)->toDateString()],
            'password' => ['required', Rules\Password::defaults()],
            'privacy_consent' => ['accepted'],
        ], [
            'birth_date.before_or_equal' => 'Pendaftaran hanya tersedia untuk pengguna usia 18 tahun ke atas.',
            'privacy_consent.accepted' => 'Anda harus menyetujui penggunaan data untuk mendaftar.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'birth_date' => $request->birth_date,
            'password' => $request->password,
            'privacy_consent_at' => now(),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect($user->homeRoute());
    }
}