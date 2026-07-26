<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RekamMedikFactory extends Factory
{
    public function definition(): array
    {
        $daftar_golongan_darah = ["A", "B", "AB", "O"];
        $daftar_ket_tekanan_darah = ["Normal", "Hipotensi", "Hipertensi"];
        return [
            'no_file' => $this->faker->unique()->numerify('REC-00###'),
            'golongan_darah' => $this->faker->randomElement($daftar_golongan_darah),
            'tekanan_darah' => $this->faker->words(2, true),
            'ket_tekanan_darah' => $this->faker->randomElement($daftar_ket_tekanan_darah),
            'is_penyakit_jantung' => $this->faker->boolean(),
            'is_diabetes' => $this->faker->boolean(),
            'is_haemophilia' => $this->faker->boolean(),
            'is_hepatitis' => $this->faker->boolean(),
            'is_penyakit_lain' => $this->faker->boolean(),
            'ket_penyakit_lain' => $this->faker->text(),
            'is_alergi_obat' => $this->faker->boolean(),
            'ket_alergi_obat' => $this->faker->text(),
            'is_alergi_makanan' => $this->faker->boolean(),
            'ket_alergi_makanan' => $this->faker->text(),
            'odontogram' => $this->faker->words(4),
            'upload_odontogram' => $this->faker->sentence(3),
            'catatan' => $this->faker->text(),
            'pasien_id' => $this->faker->numberBetween(1, \App\Models\Pasien::count()),
            'dokter_id' => $this->faker->randomElement(
                User::where('role', 'Dokter')->pluck('id')->toArray()
            ),
            'asistendokter1_id' => $this->faker->randomElement(
                User::where('role', 'Asisten Dokter')->pluck('id')->toArray()
            ),
            'asistendokter2_id' => $this->faker->optional()->randomElement(
                User::where('role', 'Asisten Dokter')->pluck('id')->toArray()
            ),
        ];
    }
}
