<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaianusers', function (Blueprint $table) {
            $table->id();
            $table->enum('cepat_tanggap_respon_int', ['Sangat Baik', 'Baik', 'Netral', 'Kurang', 'Sangat Kurang']);
            $table->enum('cepat_tanggap_respon_ext', ['Sangat Baik', 'Baik', 'Netral', 'Kurang', 'Sangat Kurang']);
            $table->enum('kualitas_komunikasi_int', ['Sangat Baik', 'Baik', 'Netral', 'Kurang', 'Sangat Kurang']);
            $table->enum('kualitas_komunikasi_ext', ['Sangat Baik', 'Baik', 'Netral', 'Kurang', 'Sangat Kurang']);
            $table->enum('pemilihan_narasi', ['Sangat Baik', 'Baik', 'Netral', 'Kurang', 'Sangat Kurang']);
            $table->enum('ketepatan_penulisan', ['Sangat Baik', 'Baik', 'Netral', 'Kurang', 'Sangat Kurang']);
            $table->integer('total_pemeriksaan')->nullable();
            $table->text('prestasi')->nullable();
            $table->text('pelanggaran')->nullable();
            $table->text('gaji')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaianusers');
    }
};
