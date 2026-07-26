<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('no_id', 20)->unique("users_no_id_unique");
            $table->string('username', 50)->unique("users_username_unique");
            $table->string('password');
            $table->string('nik', 20)->unique("users_nik_unique");
            $table->string('nama');
            $table->enum('role', ['Dokter', 'Asisten Dokter', 'Staff Administrasi', 'Administrator']);
            $table->string('status');
            $table->string('tempat_lahir')->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->string('no_hp')->nullable();
            $table->string('email')->nullable();
            $table->string('alamat')->nullable();
            $table->text('foto_profile')->default('foto_profile_default.jpeg');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
