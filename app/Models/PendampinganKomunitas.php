<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendampinganKomunitas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_komunitas',
        'tempat_pendampingan',
        'deskripsi',
        'jumlah_peserta',
        'catatan',
        'komter',
        'fasilitator',
        'notulis',
        'dokumentasi',
        'tanggal_kegiatan',
        'pengaju_id',
    ];

    public function pengaju()
    {
        return $this->belongsTo(User::class, 'pengaju_id');
    }

    public function staf()
    {
        return $this->belongsToMany(User::class, 'pendampingan_staf', 'pendampingan_id', 'user_id');
    }
}
