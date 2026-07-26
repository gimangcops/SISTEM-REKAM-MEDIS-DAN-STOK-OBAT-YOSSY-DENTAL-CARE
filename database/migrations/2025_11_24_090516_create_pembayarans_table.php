<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekam_medik_id')->constrained()->onDelete('cascade');
            $table->integer('harga_dokter');
            $table->integer('harga_obat');
            $table->integer('harga_sebelum_pajak');
            $table->integer('pajak');
            $table->integer('harga_total');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
