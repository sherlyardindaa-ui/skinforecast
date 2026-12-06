<?php

namespace Database\Seeders;

use App\Models\ActiveIngredient;
use App\Models\Category;
use App\Models\IngredientRule;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori
        $categories = [
            ['name' => 'Cleanser', 'slug' => 'cleanser', 'step_order' => 1, 'use_morning' => true, 'use_night' => true],
            ['name' => 'Pelembap', 'slug' => 'pelembap', 'step_order' => 2, 'use_morning' => true, 'use_night' => true],
            ['name' => 'Sunscreen', 'slug' => 'sunscreen', 'step_order' => 3, 'use_morning' => true, 'use_night' => false],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(['slug' => $data['slug']], $data);
        }

        // Bahan aktif
        $ingredients = [
            'Retinol' => 'Turunan vitamin A yang umum dipakai pada rutinitas malam.',
            'Vitamin C' => 'Antioksidan yang umumnya dipakai pada pagi hari.',
            'AHA' => 'Kelompok asam pengelupas lembut untuk membantu memperbarui permukaan kulit.',
            'Niacinamide' => 'Turunan vitamin B3 yang umum ditemukan pada serum dan pelembap.',
            'Asam hialuronat' => 'Humektan yang membantu menjaga kelembapan kulit.',
        ];

        foreach ($ingredients as $name => $description) {
            ActiveIngredient::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description]
            );
        }

        $id = fn (string $name) => ActiveIngredient::where('slug', Str::slug($name))->value('id');

        // Aturan kombinasi (contoh awal, mohon diverifikasi admin)
        $rules = [
            [
                'pair' => ['Retinol', 'Vitamin C'],
                'status' => 'hati_hati',
                'reason' => 'Kombinasi ini dapat meningkatkan risiko iritasi pada sebagian orang, terutama jika kulit sensitif atau baru mulai menggunakan bahan aktif.',
                'usage_guide' => 'Gunakan Vitamin C pada pagi hari dan retinol pada malam hari. Mulai secara bertahap, sertakan pelembap, dan gunakan sunscreen pada pagi hari.',
            ],
            [
                'pair' => ['Retinol', 'AHA'],
                'status' => 'dipisah',
                'reason' => 'Keduanya dapat memicu iritasi bila dipakai bersamaan, terutama pada kulit sensitif atau pengguna baru.',
                'usage_guide' => 'Gunakan pada waktu atau hari yang berbeda, mulai secara bertahap, dan sertakan pelembap serta sunscreen pada pagi hari.',
            ],
            [
                'pair' => ['Niacinamide', 'Asam hialuronat'],
                'status' => 'aman',
                'reason' => 'Umumnya dapat digunakan bersama dan sering dipadukan untuk membantu menjaga hidrasi kulit.',
                'usage_guide' => 'Aplikasikan dari tekstur paling ringan ke paling kental, lalu lanjutkan dengan pelembap. Perhatikan respons kulitmu.',
            ],
        ];

        foreach ($rules as $rule) {
            $a = min($id($rule['pair'][0]), $id($rule['pair'][1]));
            $b = max($id($rule['pair'][0]), $id($rule['pair'][1]));

            IngredientRule::updateOrCreate(
                ['ingredient_a_id' => $a, 'ingredient_b_id' => $b],
                [
                    'status' => $rule['status'],
                    'reason' => $rule['reason'],
                    'usage_guide' => $rule['usage_guide'],
                ]
            );
        }

        // Produk contoh mengikuti wireframe (BPOM belum diisi)
        $products = [
            [
                'category' => 'cleanser',
                'name' => 'Gel cleanser',
                'brand' => 'Merek A',
                'price' => 65000,
                'description' => 'Pembersih wajah untuk langkah pertama rutinitas. Gunakan dengan lembut, lalu bilas hingga bersih.',
            ],
            [
                'category' => 'pelembap',
                'name' => 'Pelembap',
                'brand' => 'Merek B',
                'price' => 89000,
                'description' => 'Membantu menjaga hidrasi dan kenyamanan kulit. Pilih tekstur yang nyaman dan gunakan secukupnya.',
            ],
            [
                'category' => 'sunscreen',
                'name' => 'Sunscreen',
                'brand' => 'Merek C',
                'price' => 120000,
                'description' => 'Lindungi kulit dari paparan UV. Gunakan sesuai petunjuk label dan aplikasikan ulang saat diperlukan.',
            ],
        ];

        foreach ($products as $data) {
            $categoryId = Category::where('slug', $data['category'])->value('id');

            Product::updateOrCreate(
                ['name' => $data['name'], 'brand' => $data['brand']],
                [
                    'category_id' => $categoryId,
                    'price' => $data['price'],
                    'description' => $data['description'],
                    'bpom_number' => null,
                    'skin_types' => null,
                ]
            );
        }
    }
}