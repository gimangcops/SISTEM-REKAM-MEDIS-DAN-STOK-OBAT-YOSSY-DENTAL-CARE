<?php

namespace Database\Factories;

use App\Models\RekamMedik;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenilaianuserFactory extends Factory
{
    public function definition(): array
    {
        $daftar_rentang_penilaian = ["Sangat Baik", "Baik", "Netral", "Kurang", "Sangat Kurang"];

        return [
            'cepat_tanggap_respon_int' => $this->faker->randomElement($daftar_rentang_penilaian),
            'cepat_tanggap_respon_ext' => $this->faker->randomElement($daftar_rentang_penilaian),
            'kualitas_komunikasi_int' => $this->faker->randomElement($daftar_rentang_penilaian),
            'kualitas_komunikasi_ext' => $this->faker->randomElement($daftar_rentang_penilaian),
            'pemilihan_narasi' => $this->faker->randomElement($daftar_rentang_penilaian),
            'ketepatan_penulisan' => $this->faker->randomElement($daftar_rentang_penilaian),
            'total_pemeriksaan' => RekamMedik::all()->count(),
            'prestasi' => $this->faker->text(),
            'pelanggaran' => $this->faker->text(),
            'gaji' => "Gaji Pokok: Rp " . $this->faker->numberBetween(100000, 100000000) . ", Bonus: Rp " . $this->faker->numberBetween(100000, 100000000) . ", Insentif: Rp " . $this->faker->numberBetween(100000, 100000000) . ", THR: Rp " . $this->faker->numberBetween(100000, 100000000) . ", Tunjangan: Rp " . $this->faker->numberBetween(100000, 100000000) . ", Uang Lembur: Rp " . $this->faker->numberBetween(100000, 100000000) . ", Komisi: Rp " . $this->faker->numberBetween(100000, 100000000) . ", Total: Rp " . $this->faker->numberBetween(100000, 100000000),
            'catatan' => $this->faker->text(),
            'user_id' => $this->faker->numberBetween(1, \App\Models\User::count())
        ];
    }
}
