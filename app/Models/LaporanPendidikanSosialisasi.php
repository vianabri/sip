<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanPendidikanSosialisasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis_kegiatan',
        'jumlah_peserta',
        'fasilitator',
        'co_fasilitator',
        'tanggal_kegiatan',
        'jumlah_biaya',
        'daftar_hadir',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];
}
