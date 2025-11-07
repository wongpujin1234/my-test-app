<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class TodoSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // 1. Delete all old data
        DB::table('todos')->truncate(); 

        // 2. Create 10 new records
        for ($i = 0; $i < 10; $i++) {
            DB::table('todos')->insert([
                'title' => $faker->realText(40),
                'description' => $faker->realText(150),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}