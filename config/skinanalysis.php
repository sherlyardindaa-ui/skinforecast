<?php

return [
    // auto = pakai Claude jika ANTHROPIC_API_KEY terisi, selain itu lokal | local | claude
    'driver' => env('SKIN_ANALYZER', 'auto'),

    'claude' => [
        'key' => env('ANTHROPIC_API_KEY'),
        'model' => env('ANTHROPIC_MODEL', 'claude-haiku-5-5'),
        'version' => env('ANTHROPIC_VERSION', '2026-10-21'),
    ],

    // Ambang batas analisis lokal. Perkiraan awal, belum dikalibrasi.
    'local' => [
        'min_skin_ratio' => 0.35,   // minimal bagian wajah yang terdeteksi sebagai kulit
        'min_brightness' => 70,     // terlalu gelap di bawah ini
        'max_brightness' => 205,    // terlalu terang di atas ini
        'min_contrast' => 12,       // terlalu datar di bawah ini
        'shine_delta' => 38,        // seberapa lebih terang dari rata-rata agar dihitung kilap
        'shine_saturation' => 0.30, // kilap bersaturasi rendah
        'shine_high' => 0.08,       // proporsi kilap yang dianggap berminyak
        'redness_high' => 0.22,
        'roughness_high' => 4.0,
        'blemish_high' => 0.06,
    ],
];