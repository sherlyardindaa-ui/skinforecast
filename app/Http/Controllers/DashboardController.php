<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SkinForecastService;
use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private WeatherService $weather,
        private SkinForecastService $forecast,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = $user->skinProfile;

        $weather = $this->weather->forecast((float) $profile->latitude, (float) $profile->longitude);
        $today = $weather['days'][0] ?? null;

        return view('dashboard', [
            'profile' => $profile,
            'weather' => $weather,
            'today' => $today,
            'skinForecast' => $today ? $this->forecast->forDay($today, $profile) : null,
            'chart' => $this->weeklyOilChart($user),
        ]);
    }

    /**
     * Titik grafik skor "minyak" jurnal untuk minggu berjalan (Senin sampai Minggu).
     */
    private function weeklyOilChart(User $user): array
    {
        $start = now()->startOfWeek();

        $entries = $user->skinJournals()
            ->whereBetween('entry_date', [$start->toDateString(), $start->copy()->endOfWeek()->toDateString()])
            ->get()
            ->keyBy(fn ($entry) => $entry->entry_date->toDateString());

        $points = [];
        for ($i = 0; $i < 7; $i++) {
            $entry = $entries->get($start->copy()->addDays($i)->toDateString());

            if ($entry) {
                $points[] = [
                    'x' => (int) round((($i + 0.5) / 7) * 490),
                    'y' => 96 - (($entry->oil_score - 1) * 24),
                ];
            }
        }

        return [
            'points' => $points,
            'polyline' => collect($points)->map(fn ($p) => $p['x'].','.$p['y'])->implode(' '),
        ];
    }
}