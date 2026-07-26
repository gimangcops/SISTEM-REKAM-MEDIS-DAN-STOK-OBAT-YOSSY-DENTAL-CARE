<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    use HasFactory;
    protected $fillable = [
        'no_reg',
        'tgl_reg',
        'nik',
        'nama',
        'tempat_lahir',
        'tgl_lahir',
        'jenis_kelamin',
        'no_hp',
        'email',
        'alamat_rumah',
        'telp_rumah',
        'pekerjaan',
        'nama_kantor',
        'alamat_kantor',
        'telp_kantor',
        'catatan'
    ];

    public function rekam_mediks(): HasMany
    {
        return $this->hasMany(RekamMedik::class, "pasien_id", "id");
    }
}
