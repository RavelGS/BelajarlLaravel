<?php

namespace Database\Seeders;

use App\Models\Product;
use Faker\Factory;
use FakerRestaurant\Provider\en_US\Restaurant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('en_US');
        $faker->seed(707);
        $faker->addProvider(new Restaurant($faker));

        for ($index = 1; $index <= 12; $index++) {
            $name = Str::limit($faker->foodName(), 16, '') . ' ' . $index;

            Product::firstOrCreate(['name_product' => $name], [
                'stock_product' => $faker->numberBetween(1, 50),
                'price_product' => $faker->numberBetween(5000, 100000),
                'desc_product' => $faker->sauceName(),
                'id_category' => 1 + (($index - 1) % 6),
            ]);
        }
    }
}
