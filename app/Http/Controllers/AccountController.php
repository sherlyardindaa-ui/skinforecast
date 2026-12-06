<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->password) {
            $request->validateWithBag('accountDeletion', [
                'password' => ['required', 'current_password'],
            ], [
                'password.required' => 'Masukkan kata sandimu untuk konfirmasi.',
                'password.current_password' => 'Kata sandi tidak sesuai.',
            ]);
        } else {
            // Akun Google tidak punya kata sandi
            $request->validateWithBag('accountDeletion', [
                'confirmation' => ['required', 'in:HAPUS'],
            ], [
                'confirmation.required' => 'Ketik HAPUS untuk konfirmasi.',
                'confirmation.in' => 'Ketik HAPUS (huruf besar) untuk konfirmasi.',
            ]);
        }

        Auth::logout();

        // Berkas pribadi pengguna (misalnya foto jurnal)
        Storage::disk('local')->deleteDirectory('users/'.$user->id);

        // Data terkait ikut terhapus lewat relasi cascade di database
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Akunmu telah dihapus.');
    }
}