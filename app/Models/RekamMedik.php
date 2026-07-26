<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekamMedik extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_file',
        'golongan_darah',
        'tekanan_darah',
        'ket_tekanan_darah',
        'is_penyakit_jantung',
        'is_diabetes',
        'is_haemophilia',
        'is_hepatitis',
        'is_penyakit_lain',
        'ket_penyakit_lain',
        'is_alergi_obat',
        'ket_alergi_obat',
        'is_alergi_makanan',
        'ket_alergi_makanan',
        'odontogram',
        'upload_odontogram',
        'catatan',
        'pasien_id',
        'dokter_id',
        'asistendokter1_id',
        'asistendokter2_id',
        'remark',
    ];

    protected $casts = [
        'is_penyakit_jantung' => 'boolean',
        'is_diabetes' => 'boolean',
        'is_haemophilia' => 'boolean',
        'is_hepatitis' => 'boolean',
        'is_penyakit_lain' => 'boolean',
        'is_alergi_obat' => 'boolean',
        'is_alergi_makanan' => 'boolean',
        'odontogram' => 'array'
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, "pasien_id", "id");
    }
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, "dokter_id", "id");
    }
    public function asistendokter1(): BelongsTo
    {
        return $this->belongsTo(User::class, "asistendokter1_id", "id");
    }
    public function asistendokter2(): BelongsTo
    {
        return $this->belongsTo(User::class, "asistendokter2_id", "id");
    }
}
