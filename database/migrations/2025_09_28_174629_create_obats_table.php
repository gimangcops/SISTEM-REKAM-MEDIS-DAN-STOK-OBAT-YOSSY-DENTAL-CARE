<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique("obats_kode_unique");
            $table->string('nama');
            $table->string('jenis')->nullable();
            $table->string('golongan')->nullable();
            $table->string('satuan')->nullable();
            $table->integer('stok');
            // $table->date('tgl_kadaluarsa')->nullable();
            // $table->string('no_batch_lot', 20);
            $table->string('lokasi_penyimpanan');
            // $table->date('tgl_masuk')->nullable();
            // $table->integer('harga_beli')->nullable();
            $table->integer('harga_jual');
            // $table->string('supplier_pemasok');
            // $table->string('status');
            $table->text('data_lain')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};
