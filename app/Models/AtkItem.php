<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AtkItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'satuan',
        'stok_awal',
        'stok_masuk',
        'stok_keluar',
        'stok_akhir',
        'keterangan',
    ];

    // otomatis hitung stok akhir setiap kali save
    protected static function booted()
    {
        static::saving(function ($item) {
            $item->stok_akhir = ($item->stok_awal + $item->stok_masuk) - $item->stok_keluar;
        });
    }
}
