<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $products = [];
        for ($i = 0; $i < 10; $i++) {
            $products[] = [
                'product_name' => ucfirst($faker->words(3, true)),
                'description' => $faker->paragraph(),
                'quantity' => $faker->numberBetween(1, 100),
                'price' => $faker->randomFloat(2, 5, 500),
                'discount' => $faker->randomFloat(2, 0, 50),
                'stock' => $faker->numberBetween(0, 50),
                'image' => $faker->imageUrl(640, 480, 'technics', true),
                'status' => $faker->boolean(80) ? 1 : 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('products')->insert($products);
    }
}
