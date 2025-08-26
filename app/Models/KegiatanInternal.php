<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanInternal extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kegiatan',
        'tanggal_kegiatan',
        'tempat_kegiatan',
        'penanggung_jawab',
        'jumlah_peserta',
        'deskripsi',
        'biaya',
        'daftar_hadir',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];
}
