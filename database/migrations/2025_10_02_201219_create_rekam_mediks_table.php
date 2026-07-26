<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekam_mediks', function (Blueprint $table) {
            $table->id();
            $table->char('no_file')->unique("rekam_mediks_nik_unique");
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O'])->nullable();
            $table->string('tekanan_darah');
            $table->enum('ket_tekanan_darah', ['Normal', 'Hipotensi', 'Hipertensi']);
            $table->boolean('is_penyakit_jantung');
            $table->boolean('is_diabetes');
            $table->boolean('is_haemophilia');
            $table->boolean('is_hepatitis');
            $table->boolean('is_penyakit_lain');
            $table->text('ket_penyakit_lain')->nullable();
            $table->boolean('is_alergi_obat');
            $table->text('ket_alergi_obat')->nullable();
            $table->boolean('is_alergi_makanan');
            $table->text('ket_alergi_makanan')->nullable();
            $table->json('odontogram')->nullable();
            $table->text('upload_odontogram')->nullable();
            $table->text('catatan');
            $table->foreignId('pasien_id')->constrained()->onDelete('cascade');
            $table->foreignId('dokter_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('asistendokter1_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('asistendokter2_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekam_mediks');
    }
};
