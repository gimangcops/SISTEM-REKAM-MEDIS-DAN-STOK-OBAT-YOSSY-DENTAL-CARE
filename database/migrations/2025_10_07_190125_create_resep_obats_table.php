<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep_obats', function (Blueprint $table) {
            $table->id();
            $table->string('aturan_pakai');
            $table->integer('jumlah');
            $table->text('catatan')->nullable();
            $table->foreignId('obat_id')->constrained()->onDelete('cascade');
            $table->foreignId('rekam_medik_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep_obats');
    }
};
