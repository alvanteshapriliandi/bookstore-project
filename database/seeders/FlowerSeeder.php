<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlowerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = fake();
        $flowerNames = [
            'Mawar',
            'Tulip',
            'Lily',
            'Anggrek',
            'Melati',
            'Matahari',
            'Lavender',
            'Daisy',
            'Peony',
            'Aster',
        ];

        $records = [];
        for ($i = 0; $i < 50; $i++) {
            $name = $flowerNames[array_rand($flowerNames)] . ' ' . $faker->colorName();
            $records[] = [
                'name' => $name,
                'price' => $faker->numberBetween(10000, 150000),
                'description' => $faker->sentence(10),
                'image' => $faker->slug(2) . '.jpg',
                'stock' => $faker->numberBetween(1, 100),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('flowers')->insert($records);
    }
}
