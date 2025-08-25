<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul_kegiatan','tanggal_pengajuan','deskripsi','frekuensi','lama_kegiatan','jumlah_peserta','status','pengaju_id'
    ];

    public function pengaju()
    {
        return $this->belongsTo(User::class,'pengaju_id');
    }

    public function items()
    {
        return $this->hasMany(BudgetRequestItem::class);
    }
}
