<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_surat',
        'tanggal_surat',
        'tanggal_keluar',
        'penerima',
        'perihal',
        'file_surat',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_keluar' => 'date',
    ];
}
