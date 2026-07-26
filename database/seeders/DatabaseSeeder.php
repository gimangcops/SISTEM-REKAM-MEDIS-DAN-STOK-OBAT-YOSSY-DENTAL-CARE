<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $faker->seed(123);

        $this->call(UserSeeder::class);
        $this->call(PasienSeeder::class);
        $this->call(ObatSeeder::class);
        $this->call(RekammedikSeeder::class);
        $this->call(PenilaianuserSeeder::class);
    }
}
