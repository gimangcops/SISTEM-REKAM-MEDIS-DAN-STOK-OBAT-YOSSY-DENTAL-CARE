<?php

namespace Database\Seeders;

use App\Models\RekamMedik;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RekamMedikSeeder extends Seeder
{
    public function run(): void
    {
        RekamMedik::Factory()->count(30)->create();
    }
}
