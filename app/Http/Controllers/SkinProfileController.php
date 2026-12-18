<?php

namespace App\Http\Controllers;

use App\Models\SkinProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SkinProfileController extends Controller
{
    public function start(): RedirectResponse
    {
        return redirect()->route('skin-profile.type');
    }

        // Langkah 1: tipe kulit
    public function type(Request $request): View
    {
        $user = $request->user();

        return view('skin-profile.type', [
            'profile' => $user->skinProfile,
            'types' => SkinProfile::SKIN_TYPES,
            'descriptions' => SkinProfile::SKIN_TYPE_DESCRIPTIONS,
            'needsConsent' => ! $user->birth_date || ! $user->privacy_consent_at,
        ]);
    }

    public function storeType(Request $request): RedirectResponse
    {
        $user = $request->user();
        $needsConsent = ! $user->birth_date || ! $user->privacy_consent_at;

        $rules = [
            'skin_type' => ['required', Rule::in(array_keys(SkinProfile::SKIN_TYPES))],
        ];

        if ($needsConsent) {
            $rules['birth_date'] = ['required', 'date', 'before_or_equal:'.now()->subYears(18)->toDateString()];
            $rules['privacy_consent'] = ['accepted'];
        }

        $data = $request->validate($rules, [
            'skin_type.required' => 'Pilih salah satu tipe kulit.',
            'skin_type.in' => 'Tipe kulit tidak valid.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.before_or_equal' => 'Layanan ini hanya tersedia untuk pengguna usia 18 tahun ke atas.',
            'privacy_consent.accepted' => 'Anda harus menyetujui penggunaan data untuk melanjutkan.',
        ]);

        if ($needsConsent) {
            $user->update([
                'birth_date' => $data['birth_date'],
                'privacy_consent_at' => now(),
            ]);
        }

        $user->skinProfile()->updateOrCreate([], ['skin_type' => $data['skin_type']]);

        return redirect()->route('skin-profile.concern');
    }

    // Langkah 2: masalah utama
    public function concern(Request $request): View|RedirectResponse
    {
        $profile = $request->user()->skinProfile;

        if (! $profile?->skin_type) {
            return redirect()->route('skin-profile.type');
        }

        return view('skin-profile.concern', [
            'profile' => $profile,
            'concerns' => SkinProfile::CONCERNS,
        ]);
    }

    public function storeConcern(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'concern' => ['required', Rule::in(array_keys(SkinProfile::CONCERNS))],
        ], [
            'concern.required' => 'Pilih salah satu masalah utama.',
            'concern.in' => 'Pilihan tidak valid.',
        ]);

        $request->user()->skinProfile()->updateOrCreate([], ['concerns' => [$data['concern']]]);

        return redirect()->route('skin-profile.city');
    }

    // Langkah 3: kota dan anggaran
    public function city(Request $request): View|RedirectResponse
    {
        $profile = $request->user()->skinProfile;

        if (! $profile?->skin_type) {
            return redirect()->route('skin-profile.type');
        }

        if (empty($profile->concerns)) {
            return redirect()->route('skin-profile.concern');
        }

        return view('skin-profile.city', [
            'profile' => $profile,
            'cities' => array_keys(config('cities')),
        ]);
    }

    public function storeCity(Request $request): RedirectResponse
    {
        $cities = config('cities');

        $data = $request->validate([
            'city' => ['required', Rule::in(array_keys($cities))],
            'monthly_budget' => ['required', 'integer', 'min:1', 'max:100000000'],
        ], [
            'city.required' => 'Pilih kota tempat tinggalmu.',
            'city.in' => 'Kota tidak ada dalam daftar.',
            'monthly_budget.required' => 'Anggaran per bulan wajib diisi.',
            'monthly_budget.integer' => 'Anggaran harus berupa angka.',
            'monthly_budget.min' => 'Anggaran harus lebih dari 0.',
            'monthly_budget.max' => 'Anggaran terlalu besar.',
        ]);

        $profile = $request->user()->skinProfile;

        if (! $profile?->skin_type || empty($profile->concerns)) {
            return redirect()->route('skin-profile.type');
        }

        [$latitude, $longitude] = $cities[$data['city']];

        $profile->update([
            'city' => $data['city'],
            'latitude' => $latitude,
            'longitude' => $longitude,
            'monthly_budget' => $data['monthly_budget'],
            'completed_at' => $profile->completed_at ?? now(),
        ]);

        return redirect()->route('dashboard')->with('status', 'Profil kulitmu tersimpan.');
    }
}