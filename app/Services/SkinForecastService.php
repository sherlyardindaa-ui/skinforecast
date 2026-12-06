<?php

namespace App\Services;

use App\Models\SkinProfile;

class SkinForecastService
{
    private const RULES = [
        'uv' => [
            'label' => 'Butuh proteksi ekstra',
            'tip' => 'Gunakan ulang sunscreen.',
            'headline' => 'Kulit butuh perlindungan ekstra hari ini.',
            'explanation' => 'Indeks UV yang tinggi membuat kulit lebih mudah terpapar sinar UV.',
            'advice' => 'gunakan sunscreen sebelum beraktivitas dan aplikasikan ulang jika berada di luar ruangan.',
        ],
        'hot_humid' => [
            'label' => 'Lebih berminyak',
            'tip' => 'Pelembap ringan dan sunscreen.',
            'headline' => 'Kulit lebih mudah berminyak hari ini.',
            'explanation' => 'Cuaca panas dan lembap dapat meningkatkan minyak pada area T-zone.',
            'advice' => 'pilih pelembap ringan dan gunakan sunscreen sebelum beraktivitas.',
        ],
        'wet' => [
            'label' => 'Cuaca basah',
            'tip' => 'Bersihkan wajah setelah terkena hujan.',
            'headline' => 'Kulit mungkin terasa lembap dan kurang nyaman.',
            'explanation' => 'Hujan dan udara basah dapat membuat wajah terasa lembap dan mudah tertempel kotoran.',
            'advice' => 'bersihkan wajah dengan lembut setelah beraktivitas dan jaga rutinitas tetap sederhana.',
        ],
        'humid' => [
            'label' => 'Lembap & berminyak',
            'tip' => 'Bersihkan wajah dengan lembut.',
            'headline' => 'Udara lembap dapat membuat kulit terasa lebih berminyak.',
            'explanation' => 'Kelembapan udara yang tinggi dapat membuat wajah terasa lengket.',
            'advice' => 'bersihkan wajah dengan lembut dan pilih pelembap bertekstur ringan.',
        ],
        'dry' => [
            'label' => 'Udara kering',
            'tip' => 'Perkuat hidrasi dan pelembap.',
            'headline' => 'Kulit lebih mudah terasa kering hari ini.',
            'explanation' => 'Udara dengan kelembapan rendah dapat membuat kulit kehilangan air lebih cepat.',
            'advice' => 'gunakan pelembap secukupnya dan perbanyak minum air.',
        ],
        'calm' => [
            'label' => 'Jaga kenyamanan kulit',
            'tip' => 'Pertahankan hidrasi secukupnya.',
            'headline' => 'Cuaca cukup bersahabat untuk kulitmu hari ini.',
            'explanation' => 'Tidak ada kondisi cuaca yang menonjol hari ini.',
            'advice' => 'pertahankan rutinitas dan hidrasi secukupnya.',
        ],
    ];

    private const SKIN_NOTES = [
        'berminyak' => 'Untuk kulit berminyak, fokus pada pelembap bertekstur ringan dan pembersihan yang lembut.',
        'kering' => 'Untuk kulit kering, prioritaskan hidrasi dan hindari pembersih yang terasa menarik kulit.',
        'kombinasi' => 'Untuk kulit kombinasi, sesuaikan: ringan di area T-zone dan lebih melembapkan di area yang kering.',
        'normal' => 'Untuk kulit normal, pertahankan rutinitas sederhana yang sudah terasa nyaman.',
        'sensitif' => 'Untuk kulit sensitif, hindari mencoba banyak produk baru sekaligus saat cuaca berubah.',
    ];

    /**
     * @param  array  $day  Satu elemen 'days' dari WeatherService::forecast()
     */
    public function forDay(array $day, ?SkinProfile $profile = null): array
    {
        $temperature = $day['temp_max'] ?? 0;
        $humidity = $day['humidity'] ?? 70;
        $uv = $day['uv'] ?? 0;
        $wet = WeatherService::isWet($day['code'] ?? 0);

        $rule = match (true) {
            $uv >= 8 => 'uv',
            $temperature >= 30 && $humidity >= 70 => 'hot_humid',
            $wet => 'wet',
            $humidity >= 80 => 'humid',
            $humidity < 50 => 'dry',
            default => 'calm',
        };

        return self::RULES[$rule] + [
            'rule' => $rule,
            'profile_note' => self::SKIN_NOTES[$profile?->skin_type] ?? null,
        ];
    }
}