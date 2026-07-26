<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PasienFactory extends Factory
{
    public function definition(): array
    {
        $daftar_jenis_kelamin = ["Laki-laki", "Perempuan"];
        return [
            'no_reg' => $this->faker->unique()->numerify('P-YDC-000###'),
            'tgl_reg' => $this->faker->dateTimeInInterval('2020-01-01', '5 years'),
            'nik' => $this->faker->unique()->bothify('################'),
            'nama' => $this->faker->firstName() . " " . $this->faker->lastName(),
            'tempat_lahir' => $this->faker->city(),
            'tgl_lahir' => $this->faker->dateTimeInInterval('1960-01-01', '+62 years'),
            'jenis_kelamin' => $this->faker->randomElement($daftar_jenis_kelamin),
            'no_hp' => $this->faker->phoneNumber(),
            'email' => $this->faker->safeEmail(),
            'alamat_rumah' => $this->faker->address(),
            'telp_rumah' => $this->faker->phoneNumber(),
            'pekerjaan' => $this->faker->jobTitle(),
            'nama_kantor' => $this->faker->company(),
            'alamat_kantor' => $this->faker->address(),
            'telp_kantor' => $this->faker->phoneNumber(),
            'catatan' => $this->faker->text()
        ];
    }
}
