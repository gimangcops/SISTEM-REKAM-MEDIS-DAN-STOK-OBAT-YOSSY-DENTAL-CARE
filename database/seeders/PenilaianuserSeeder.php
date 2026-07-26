<?php

namespace Database\Seeders;

use App\Models\Penilaianuser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenilaianuserSeeder extends Seeder
{
    public function run(): void
    {
        Penilaianuser::Factory()->count(40)->create();
    }
}
