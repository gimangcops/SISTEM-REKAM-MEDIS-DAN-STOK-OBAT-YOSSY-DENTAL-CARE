<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('no_reg', 20)->unique("pasiens_no_reg_unique");
            $table->date('tgl_reg');
            $table->string('nik', 20)->unique("pasiens_nik_unique");
            $table->string('nama');
            $table->string('tempat_lahir');
            $table->date('tgl_lahir');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->string('no_hp');
            $table->string('email');
            $table->text('alamat_rumah');
            $table->string('telp_rumah')->nullable();
            $table->string('pekerjaan');
            $table->string('nama_kantor')->nullable();
            $table->text('alamat_kantor')->nullable();
            $table->string('telp_kantor')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};
