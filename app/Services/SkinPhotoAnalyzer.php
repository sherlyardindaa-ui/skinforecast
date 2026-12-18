<?php

namespace App\Services;

use App\Exceptions\PhotoAnalysisException;
use GdImage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SkinPhotoAnalyzer
{
    private const SKIN_TYPES = ['Berminyak', 'Kering', 'Kombinasi', 'Normal', 'Sensitif'];

    private const SKIN_NOTES = [
        'Kombinasi' => 'Area T-zone tampak lebih berminyak, sementara area pipi terlihat relatif normal.',
        'Berminyak' => 'Kilap tampak cukup merata di area wajah, terutama pada dahi dan hidung.',
        'Kering' => 'Tekstur kulit tampak kurang halus dan minim kilap, sehingga kulit mungkin terasa kering.',
        'Sensitif' => 'Terlihat kemerahan pada area pipi. Kulit mungkin mudah bereaksi.',
        'Normal' => 'Kilap dan tekstur kulit tampak cukup seimbang tanpa tanda yang menonjol.',
    ];

    private const CONCERNS = [
        'jerawat_minyak' => ['Jerawat & minyak berlebih', 'Terlihat tanda jerawat ringan dan kilap pada area tertentu. Perhatikan respons kulit pada rutinitasmu.'],
        'jerawat' => ['Tanda jerawat ringan', 'Terlihat beberapa titik kemerahan yang mungkin berupa jerawat ringan. Hindari memencetnya.'],
        'kemerahan' => ['Kemerahan', 'Terlihat area kemerahan yang cukup menonjol. Perhatikan produk yang membuat kulit terasa tidak nyaman.'],
        'minyak' => ['Minyak berlebih', 'Terlihat kilap pada area tertentu. Pembersihan lembut dan pelembap ringan dapat membantu.'],
        'kering' => ['Kulit kering', 'Tekstur tampak kasar dan minim kilap. Perhatikan hidrasi dan hindari pembersih yang terasa menarik kulit.'],
        'seimbang' => ['Tidak ada masalah menonjol', 'Tidak terlihat tanda yang menonjol pada foto ini. Tetap perhatikan respons kulitmu.'],
    ];

    public function usesAi(): bool
    {
        return $this->driver() === 'claude';
    }

    /**
     * @return array{skin_type_label:string,skin_type_note:string,concern_title:string,concern_note:string,care_note:string,source:string}
     */
    public function analyze(string $path): array
    {
        return $this->usesAi() ? $this->analyzeWithClaude($path) : $this->analyzeLocally($path);
    }

    private function driver(): string
    {
        $driver = config('skinanalysis.driver', 'auto');

        if ($driver === 'claude' || ($driver === 'auto' && config('skinanalysis.claude.key'))) {
            return 'claude';
        }

        return 'local';
    }

    // ---------------------------------------------------------------
    // Mode lokal
    // ---------------------------------------------------------------

    private function analyzeLocally(string $path): array
    {
        $cfg = config('skinanalysis.local');

        $small = imagescale($this->loadImage($path), 200, -1, IMG_BILINEAR_FIXED);

        if (! $small) {
            throw new PhotoAnalysisException('Foto tidak dapat diproses. Coba foto lain.');
        }

        $face = $this->sample($small, [0.20, 0.10, 0.80, 0.90]);
        $skinRatio = $face['total'] > 0 ? count($face['pixels']) / $face['total'] : 0;

        if ($skinRatio < $cfg['min_skin_ratio']) {
            throw new PhotoAnalysisException('Wajah belum terlihat jelas. Hadapkan wajah ke kamera tanpa filter dan penghalang.');
        }

        $lumas = array_column($face['pixels'], 'luma');
        $mean = array_sum($lumas) / count($lumas);
        $std = sqrt(array_sum(array_map(fn ($v) => ($v - $mean) ** 2, $lumas)) / count($lumas));

        if ($mean < $cfg['min_brightness'] || $mean > $cfg['max_brightness'] || $std < $cfg['min_contrast']) {
            throw new PhotoAnalysisException('Pencahayaan kurang memadai. Gunakan cahaya alami yang merata, hindari bayangan serta cahaya yang terlalu redup atau terlalu terang.');
        }

        $tzone = $this->sample($small, [0.42, 0.15, 0.58, 0.75]);
        $cheekL = $this->sample($small, [0.25, 0.45, 0.40, 0.75]);
        $cheekR = $this->sample($small, [0.60, 0.45, 0.75, 0.75]);

        $cheekPixels = array_merge($cheekL['pixels'], $cheekR['pixels']);
        $diffCount = $cheekL['diffCount'] + $cheekR['diffCount'];

        $shineT = $this->shineRatio($tzone['pixels'], $mean, $cfg);
        $shineC = $this->shineRatio($cheekPixels, $mean, $cfg);
        $redness = $this->average(array_column($cheekPixels, 'red'));
        $roughness = $diffCount > 0 ? ($cheekL['diff'] + $cheekR['diff']) / $diffCount : 0;
        $blemish = $this->blemishRatio($face['pixels']);

        if (config('app.debug')) {
            logger()->info('Metrik analisis kulit lokal', compact('shineT', 'shineC', 'redness', 'roughness', 'blemish', 'mean', 'std'));
        }

        $oilyT = $shineT >= $cfg['shine_high'];
        $oilyC = $shineC >= $cfg['shine_high'] * 0.6;

        $skinType = match (true) {
            $oilyT && $oilyC => 'Berminyak',
            $oilyT => 'Kombinasi',
            $redness >= $cfg['redness_high'] => 'Sensitif',
            $roughness >= $cfg['roughness_high'] => 'Kering',
            default => 'Normal',
        };

        $concern = match (true) {
            $blemish >= $cfg['blemish_high'] && ($oilyT || $oilyC) => 'jerawat_minyak',
            $blemish >= $cfg['blemish_high'] => 'jerawat',
            $redness >= $cfg['redness_high'] => 'kemerahan',
            $oilyT || $oilyC => 'minyak',
            $roughness >= $cfg['roughness_high'] => 'kering',
            default => 'seimbang',
        };

        return [
            'skin_type_label' => $skinType,
            'skin_type_note' => self::SKIN_NOTES[$skinType],
            'concern_title' => self::CONCERNS[$concern][0],
            'concern_note' => self::CONCERNS[$concern][1],
            'care_note' => $this->careNote($skinType),
            'source' => 'local',
        ];
    }

    private function careNote(string $skinType): string
    {
        $moisturizer = match ($skinType) {
            'Kering', 'Sensitif' => 'pelembap yang cukup melembapkan',
            default => 'pelembap ringan',
        };

        return "Gunakan pembersih lembut, {$moisturizer}, dan sunscreen. Lihat rekomendasi yang disesuaikan dengan profil serta anggaranmu.";
    }

    private function loadImage(string $path): GdImage
    {
        $info = @getimagesize($path);
        $type = $info[2] ?? null;

        $image = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            default => false,
        };

        if (! $image) {
            throw new PhotoAnalysisException('Foto tidak dapat dibaca. Gunakan berkas JPG atau PNG yang valid.');
        }

        imagepalettetotruecolor($image);

        // Putar sesuai orientasi EXIF (foto dari ponsel)
        if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($path);
            $angle = match ($exif['Orientation'] ?? 1) {
                3 => 180,
                6 => -90,
                8 => 90,
                default => 0,
            };

            if ($angle !== 0 && ($rotated = imagerotate($image, $angle, 0))) {
                $image = $rotated;
            }
        }

        return $image;
    }

    /**
     * Ambil piksel kulit pada area (pecahan lebar/tinggi) tertentu.
     */
    private function sample(GdImage $img, array $box): array
    {
        $w = imagesx($img);
        $h = imagesy($img);
        [$x1, $y1, $x2, $y2] = [(int) ($box[0] * $w), (int) ($box[1] * $h), (int) ($box[2] * $w), (int) ($box[3] * $h)];

        $pixels = [];
        $total = 0;
        $diff = 0.0;
        $diffCount = 0;

        for ($y = $y1; $y < $y2; $y++) {
            $prevLuma = null;

            for ($x = $x1; $x < $x2; $x++) {
                $total++;
                $rgb = imagecolorat($img, $x, $y);
                $r = ($rgb >> 16) & 255;
                $g = ($rgb >> 8) & 255;
                $b = $rgb & 255;

                // Deteksi kulit sederhana di ruang warna YCbCr
                $cb = 128 - 0.168736 * $r - 0.331264 * $g + 0.5 * $b;
                $cr = 128 + 0.5 * $r - 0.418688 * $g - 0.081312 * $b;

                if ($cb < 77 || $cb > 127 || $cr < 133 || $cr > 173) {
                    $prevLuma = null;
                    continue;
                }

                $luma = 0.299 * $r + 0.587 * $g + 0.114 * $b;
                $max = max($r, $g, $b);

                $pixels[] = [
                    'luma' => $luma,
                    'sat' => $max > 0 ? ($max - min($r, $g, $b)) / $max : 0,
                    'red' => ($r - $g) / max(1, $r + $g),
                ];

                if ($prevLuma !== null) {
                    $diff += abs($luma - $prevLuma);
                    $diffCount++;
                }

                $prevLuma = $luma;
            }
        }

        return ['pixels' => $pixels, 'total' => $total, 'diff' => $diff, 'diffCount' => $diffCount];
    }

    private function shineRatio(array $pixels, float $mean, array $cfg): float
    {
        if (! $pixels) {
            return 0.0;
        }

        $shiny = 0;
        foreach ($pixels as $p) {
            if ($p['luma'] > $mean + $cfg['shine_delta'] && $p['sat'] < $cfg['shine_saturation']) {
                $shiny++;
            }
        }

        return $shiny / count($pixels);
    }

    private function blemishRatio(array $pixels): float
    {
        if (! $pixels) {
            return 0.0;
        }

        $reds = array_column($pixels, 'red');
        $meanRed = $this->average($reds);
        $stdRed = sqrt($this->average(array_map(fn ($v) => ($v - $meanRed) ** 2, $reds)));
        $meanLuma = $this->average(array_column($pixels, 'luma'));

        $count = 0;
        foreach ($pixels as $p) {
            if ($p['red'] > $meanRed + 1.5 * $stdRed && $p['luma'] < $meanLuma - 5) {
                $count++;
            }
        }

        return $count / count($pixels);
    }

    private function average(array $values): float
    {
        return $values ? array_sum($values) / count($values) : 0.0;
    }

    // ---------------------------------------------------------------
    // Mode Claude Vision
    // ---------------------------------------------------------------

    private function analyzeWithClaude(string $path): array
    {
        $key = config('skinanalysis.claude.key');

        if (! $key) {
            throw new PhotoAnalysisException('Layanan analisis AI belum dikonfigurasi.');
        }

        $image = $this->loadImage($path);

        if (imagesx($image) > 1024) {
            $image = imagescale($image, 1024, -1, IMG_BILINEAR_FIXED) ?: $image;
        }

        ob_start();
        imagejpeg($image, null, 85);
        $jpeg = ob_get_clean();

        $prompt = <<<'TXT'
Kamu adalah asisten edukasi perawatan kulit untuk aplikasi SkinForecast. Analisis foto wajah ini hanya untuk gambaran awal yang bersifat edukatif, BUKAN diagnosis medis. Jangan mengidentifikasi siapa pun dan jangan menyebut ras, usia, atau identitas.

Nilai: (1) apakah wajah terlihat jelas, (2) apakah pencahayaan memadai, (3) tipe kulit yang tampak, (4) satu masalah umum yang paling menonjol.

Gunakan bahasa yang hati-hati ("tampak", "terlihat"). Balas HANYA dengan satu objek JSON tanpa teks lain, dengan kunci persis:
{"face_visible": true atau false, "lighting_ok": true atau false, "skin_type": salah satu dari "Berminyak", "Kering", "Kombinasi", "Normal", "Sensitif", "skin_type_note": "satu kalimat", "concern_title": "judul singkat maksimal 5 kata", "concern_note": "satu sampai dua kalimat", "care_note": "satu sampai dua kalimat saran perawatan lembut (pembersih lembut, pelembap, sunscreen)"}
Jika face_visible atau lighting_ok bernilai false, isi bidang lain dengan string kosong dan skin_type dengan "Normal".
TXT;

        $response = Http::withHeaders([
            'x-api-key' => $key,
            'anthropic-version' => config('skinanalysis.claude.version'),
        ])
            ->timeout(45)
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => config('skinanalysis.claude.model'),
                'max_tokens' => 700,
                'messages' => [[
                    'role' => 'user',
                    'content' => [
                        ['type' => 'image', 'source' => ['type' => 'base64', 'media_type' => 'image/jpeg', 'data' => base64_encode($jpeg)]],
                        ['type' => 'text', 'text' => $prompt],
                    ],
                ]],
            ]);

        if ($response->failed()) {
            logger()->warning('Analisis foto via Claude gagal', ['status' => $response->status(), 'body' => $response->body()]);

            throw new PhotoAnalysisException('Layanan analisis AI sedang tidak tersedia. Coba lagi beberapa saat lagi.');
        }

        $text = collect($response->json('content', []))->where('type', 'text')->pluck('text')->implode('');

        if (! preg_match('/\{.*\}/s', $text, $match) || ! is_array($data = json_decode($match[0], true))) {
            throw new PhotoAnalysisException('Hasil analisis tidak dapat dibaca. Coba unggah ulang foto.');
        }

        if (! ($data['face_visible'] ?? false)) {
            throw new PhotoAnalysisException('Wajah belum terlihat jelas. Hadapkan wajah ke kamera tanpa filter dan penghalang.');
        }

        if (! ($data['lighting_ok'] ?? false)) {
            throw new PhotoAnalysisException('Pencahayaan kurang memadai. Gunakan cahaya alami yang merata, hindari bayangan serta cahaya yang terlalu redup atau terlalu terang.');
        }

        $skinType = in_array($data['skin_type'] ?? null, self::SKIN_TYPES, true) ? $data['skin_type'] : 'Normal';

        return [
            'skin_type_label' => $skinType,
            'skin_type_note' => Str::limit((string) ($data['skin_type_note'] ?? self::SKIN_NOTES[$skinType]), 500, ''),
            'concern_title' => Str::limit((string) ($data['concern_title'] ?? 'Tidak ada masalah menonjol'), 120, ''),
            'concern_note' => Str::limit((string) ($data['concern_note'] ?? ''), 600, ''),
            'care_note' => Str::limit((string) ($data['care_note'] ?? $this->careNote($skinType)), 600, ''),
            'source' => 'claude',
        ];
    }
}