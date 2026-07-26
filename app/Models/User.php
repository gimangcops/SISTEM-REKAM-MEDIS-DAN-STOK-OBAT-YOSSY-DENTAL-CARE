<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    use HasFactory;
    protected $fillable = [
        'no_id',
        'username',
        'password',
        'nik',
        'nama',
        'role',
        'status',
        'tempat_lahir',
        'tgl_lahir',
        'jenis_kelamin',
        'no_hp',
        'email',
        'alamat',
        'catatan',
        'foto_profile',
    ];

    public function rekam_mediks_dokter(): HasMany
    {
        return $this->hasMany(RekamMedik::class, "dokter_id", "id");
    }
    public function rekam_mediks_asistendokter1(): HasMany
    {
        return $this->hasMany(RekamMedik::class, "asistendokter1_id", "id");
    }
    public function rekam_mediks_asistendokter2(): HasMany
    {
        return $this->hasMany(RekamMedik::class, "asistendokter2_id", "id");
    }
    public function penilaianusers(): HasMany
    {
        return $this->hasMany(Penilaianuser::class, "user_id", "id");
    }
}
