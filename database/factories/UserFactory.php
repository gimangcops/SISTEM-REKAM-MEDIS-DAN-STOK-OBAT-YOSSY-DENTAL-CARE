<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $daftar_kode_id = ["D", "AD", "SA", "ADM"];
        $daftar_role = ["Dokter", "Asisten Dokter", "Staff Administrasi", "Administrator"];
        $daftar_status = ["Aktif", "Non-aktif"];
        $daftar_jenis_kelamin = ["Laki-laki", "Perempuan"];
        return [
            'no_id' => $this->faker->randomElement($daftar_kode_id) . $this->faker->unique()->numerify('-YDC-000###'),
            'nik' => $this->faker->unique()->numerify('################'),
            'username' => $this->faker->unique()->userName(),
            'password' => $this->faker->password(8, 50),
            'role' => $this->faker->randomElement($daftar_role),
            'status' => $this->faker->randomElement($daftar_status),
            'nama' => $this->faker->firstName() . " " . $this->faker->lastName(),
            'tempat_lahir' => $this->faker->city(),
            'tgl_lahir' => $this->faker->dateTimeInInterval('1960-01-01', '+62 years'),
            'jenis_kelamin' => $this->faker->randomElement($daftar_jenis_kelamin),
            'no_hp' => $this->faker->phoneNumber(),
            'email' => $this->faker->safeEmail(),
            'alamat' => $this->faker->address(),
            'catatan' => $this->faker->text()
        ];
    }
}
