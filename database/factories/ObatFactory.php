<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ObatFactory extends Factory
{
    public function definition(): array
    {
        $daftar_jenis = ["Tablet", "Kapsul", "Sirup", "Salep", "Injeksi"];
        $daftar_golongan = ["Bebas", "Bebas terbatas", "Keras", "Psikotropika", "Narkotika"];
        $daftar_satuan = ["Strip", "Botol", "Vial", "Tube"];
        // $daftar_status = ["Aktif", "Expired", "Rusak", "Habis"];
        return [
            'kode' => $this->faker->unique()->numerify('O-YDC-000###'),
            'nama' => $this->faker->unique()->sentence(3),
            'jenis' => $this->faker->randomElement($daftar_jenis),
            'golongan' => $this->faker->randomElement($daftar_golongan),
            'satuan' => $this->faker->randomElement($daftar_satuan),
            'stok' => $this->faker->numberBetween(0, 1000),
            // 'tgl_kadaluarsa' => $this->faker->dateTimeInInterval('2025-01-01', '5 years'),
            // 'no_batch_lot' => $this->faker->bothify('?#?#?#?#?#?#?#?#?#?#'),
            'lokasi_penyimpanan' => $this->faker->word() . " " . $this->faker->randomNumber(3, false),
            // 'tgl_masuk' => $this->faker->dateTimeThisYear(),
            // 'harga_beli' => $this->faker->numberBetween(5000, 500000),
            'harga_jual' => $this->faker->numberBetween(5000, 500000),
            // 'supplier_pemasok' => $this->faker->company(),
            // 'status' => $this->faker->randomElement($daftar_status),
            'data_lain' => $this->faker->text(),
            'catatan' => $this->faker->text()
        ];
    }
}
