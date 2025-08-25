<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanPenagihan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_nasabah',
        'tanggal_tagihan',
        'jumlah_tagihan',
        'status',
        'keterangan',
        'foto_bukti',
        'penginput_id',
    ];

    public function penginput()
    {
        return $this->belongsTo(User::class, 'penginput_id');
    }
}
