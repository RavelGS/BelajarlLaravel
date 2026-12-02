<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Makanan US', 'Makanan Asia', 'Makanan Ringan',
            'Minuman', 'Pencuci Mulut', 'Makanan Lokal',
        ];

        foreach ($names as $index => $name) {
            $id = $index + 1;
            if (DB::table('category_product')->where('id_category', $id)->exists()) {
                continue;
            }

            DB::table('category_product')->insert([
                'id_category' => $id,
                'category_name' => $name,
                'description' => 'Daftar produk ' . $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
