<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class WeatherService
{
    private const ENDPOINT = 'https://api.open-meteo.com/v1/forecast';
    private const FORECAST_DAYS = 4;
    private const CACHE_MINUTES = 30;

    /**
     * Ambil cuaca saat ini dan prakiraan harian. Mengembalikan null jika gagal.
     */
    public function forecast(float $latitude, float $longitude): ?array
    {
        $key = sprintf('weather:%.2f:%.2f', $latitude, $longitude);

        $cached = Cache::get($key);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $json = Http::timeout(8)
                ->retry(2, 300)
                ->get(self::ENDPOINT, [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'current' => 'temperature_2m,relative_humidity_2m,weather_code',
                    'hourly' => 'relative_humidity_2m',
                    'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,uv_index_max',
                    'timezone' => 'auto',
                    'forecast_days' => self::FORECAST_DAYS,
                ])
                ->throw()
                ->json();
        } catch (Throwable $e) {
            report($e);

            return null;
        }

        $data = $this->normalize($json);

        if ($data) {
            Cache::put($key, $data, now()->addMinutes(self::CACHE_MINUTES));
        }

        return $data;
    }

    private function normalize(?array $json): ?array
    {
        $current = $json['current'] ?? null;
        $daily = $json['daily'] ?? null;

        if (! $current || ! $daily || empty($daily['time'])) {
            return null;
        }

        // Rata-rata kelembapan harian dihitung dari data per jam
        $humidityByDate = [];
        foreach ($json['hourly']['time'] ?? [] as $i => $time) {
            $value = $json['hourly']['relative_humidity_2m'][$i] ?? null;
            if ($value !== null) {
                $humidityByDate[substr($time, 0, 10)][] = $value;
            }
        }

        $days = [];
        foreach ($daily['time'] as $i => $date) {
            $code = (int) ($daily['weather_code'][$i] ?? 0);
            [$condition, $icon] = self::describe($code);
            $values = $humidityByDate[$date] ?? [];
            $uv = $daily['uv_index_max'][$i] ?? null;

            $days[] = [
                'date' => $date,
                'temp_max' => (int) round($daily['temperature_2m_max'][$i] ?? 0),
                'temp_min' => (int) round($daily['temperature_2m_min'][$i] ?? 0),
                'humidity' => $values ? (int) round(array_sum($values) / count($values)) : null,
                'uv' => $uv !== null ? (int) round($uv) : null,
                'code' => $code,
                'condition' => $condition,
                'icon' => $icon,
            ];
        }

        $currentCode = (int) ($current['weather_code'] ?? 0);
        [$currentCondition, $currentIcon] = self::describe($currentCode);

        return [
            'current' => [
                'temperature' => (int) round($current['temperature_2m'] ?? 0),
                'humidity' => isset($current['relative_humidity_2m']) ? (int) round($current['relative_humidity_2m']) : null,
                'code' => $currentCode,
                'condition' => $currentCondition,
                'icon' => $currentIcon,
            ],
            'days' => $days,
        ];
    }

    /**
     * Terjemahan kode cuaca WMO menjadi [label, ikon].
     */
    public static function describe(int $code): array
    {
        return match (true) {
            $code === 0 => ['Cerah', 'sun'],
            $code === 1 => ['Cerah berawan', 'cloud-sun'],
            $code === 2 => ['Berawan sebagian', 'cloud-sun'],
            $code === 3 => ['Berawan', 'cloud'],
            in_array($code, [45, 48], true) => ['Berkabut', 'fog'],
            $code >= 51 && $code <= 57 => ['Gerimis', 'rain'],
            $code >= 61 && $code <= 67 => ['Hujan', 'rain'],
            $code >= 71 && $code <= 77 => ['Salju', 'cloud'],
            $code >= 80 && $code <= 82 => ['Hujan lebat', 'rain'],
            $code === 85 || $code === 86 => ['Hujan salju', 'cloud'],
            $code >= 95 => ['Badai petir', 'storm'],
            default => ['Berawan', 'cloud'],
        };
    }

    public static function isWet(int $code): bool
    {
        return ($code >= 51 && $code <= 67) || ($code >= 80 && $code <= 82) || $code >= 95;
    }

    /**
     * Kategori indeks UV mengikuti skala umum WHO.
     */
    public static function uvLabel(?int $uv): string
    {
        return match (true) {
            $uv === null => '-',
            $uv < 3 => 'Rendah',
            $uv < 6 => 'Sedang',
            $uv < 8 => 'Tinggi',
            $uv < 11 => 'Sangat tinggi',
            default => 'Ekstrem',
        };
    }
}