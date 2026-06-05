<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Categories;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $faker = Faker::create('id_ID');
        for ($i = 0; $i < 10; $i++) {
            Categories::create([
                'name_category' => $faker->word(),
                'slug' => $faker->slug(),
                'description' => $faker->paragraph(),
            ]);
        }
    }
}
