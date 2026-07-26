<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $daftar_jenis_kelamin = ["Laki-laki", "Perempuan"];

        $faker = Faker::create();

        User::create([
            'no_id' => "D" . $faker->unique()->numerify('-YDC-000###'),
            'nik' => $faker->unique()->numerify('################'),
            'username' => 'tesdokter',
            'password' => Hash::make('tesdokter'),
            'role' => 'Dokter',
            'status' => 'Aktif',
            'nama' => 'Yossy Juliarni',
            'tempat_lahir' => $faker->city(),
            'tgl_lahir' => $faker->dateTimeInInterval('1960-01-01', '+62 years'),
            'jenis_kelamin' => $faker->randomElement($daftar_jenis_kelamin),
            'no_hp' => $faker->phoneNumber(),
            'email' => $faker->safeEmail(),
            'alamat' => $faker->address(),
            'foto_profile' => 'yossy.jpg',
            'catatan' => $faker->text()
        ]);
        User::create([
            'no_id' => "AD" . $faker->unique()->numerify('-YDC-000###'),
            'nik' => $faker->unique()->numerify('################'),
            'username' => 'tesasistendokter',
            'password' => Hash::make('tesasistendokter'),
            'role' => 'Asisten Dokter',
            'status' => 'Aktif',
            'nama' => 'Indra Saputra',
            'tempat_lahir' => $faker->city(),
            'tgl_lahir' => $faker->dateTimeInInterval('1960-01-01', '+62 years'),
            'jenis_kelamin' => $faker->randomElement($daftar_jenis_kelamin),
            'no_hp' => $faker->phoneNumber(),
            'email' => $faker->safeEmail(),
            'alamat' => $faker->address(),
            'foto_profile' => 'indra.jpg',
            'catatan' => $faker->text()
        ]);
        User::create([
            'no_id' => "SA" . $faker->unique()->numerify('-YDC-000###'),
            'nik' => $faker->unique()->numerify('################'),
            'username' => 'tesstaffadministrasi',
            'password' => Hash::make('tesstaffadministrasi'),
            'role' => 'Staff Administrasi',
            'status' => 'Aktif',
            'nama' => 'Staff Administrasi Satu',
            'tempat_lahir' => $faker->city(),
            'tgl_lahir' => $faker->dateTimeInInterval('1960-01-01', '+62 years'),
            'jenis_kelamin' => $faker->randomElement($daftar_jenis_kelamin),
            'no_hp' => $faker->phoneNumber(),
            'email' => $faker->safeEmail(),
            'alamat' => $faker->address(),
            'catatan' => $faker->text()
        ]);
        User::create([
            'no_id' => "ADM" . $faker->unique()->numerify('-YDC-000###'),
            'nik' => $faker->unique()->numerify('################'),
            'username' => 'tesadministrator',
            'password' => Hash::make('tesadministrator'),
            'role' => 'Administrator',
            'status' => 'Aktif',
            'nama' => 'Agus Kuncoro',
            'tempat_lahir' => $faker->city(),
            'tgl_lahir' => $faker->dateTimeInInterval('1960-01-01', '+62 years'),
            'jenis_kelamin' => $faker->randomElement($daftar_jenis_kelamin),
            'no_hp' => $faker->phoneNumber(),
            'email' => $faker->safeEmail(),
            'alamat' => $faker->address(),
            'catatan' => $faker->text()
        ]);
        User::Factory()->count(20)->create();
    }
}
