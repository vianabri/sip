<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class SuratMasuk extends Model
{
     use HasFactory;

    protected $fillable = [
        'no_surat',
        'tanggal_surat',
        'tanggal_terima',
        'pengirim',
        'perihal',
        'file_surat',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_terima' => 'date',
    ];
}
