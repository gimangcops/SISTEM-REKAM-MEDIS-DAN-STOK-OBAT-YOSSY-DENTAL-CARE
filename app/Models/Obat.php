<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode',
        'nama',
        'jenis',
        'golongan',
        'satuan',
        'stok',
        'lokasi_penyimpanan',
        'harga_jual',
        'data_lain',
        'catatan'
    ];

    public function getStokFormattedAttribute()
    {
        return number_format($this->stok, 0, ',', '.');
    }
    public function getHargaJualFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga_jual, 0, ',', '.');
    }
}
