<?php

namespace App\Http\Controllers;

use App\Services\SkinForecastService;
use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ForecastController extends Controller
{
    public function __construct(
        private WeatherService $weather,
        private SkinForecastService $forecast,
    ) {
    }

    public function index(Request $request): View
    {
        $profile = $request->user()->skinProfile;

        $weather = $this->weather->forecast((float) $profile->latitude, (float) $profile->longitude);

        $days = collect($weather['days'] ?? [])
            ->map(fn (array $day) => $day + ['forecast' => $this->forecast->forDay($day, $profile)]);

        return view('forecast.index', [
            'profile' => $profile,
            'weather' => $weather,
            'days' => $days,
        ]);
    }
}