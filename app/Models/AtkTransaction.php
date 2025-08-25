<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtkTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'atk_item_id',
        'tipe',
        'jumlah',
        'tanggal',
        'keterangan',
    ];

    public function item()
    {
        return $this->belongsTo(AtkItem::class, 'atk_item_id');
    }

    protected static function booted()
    {
        static::created(function ($trx) {
            $item = $trx->item;
            if ($trx->tipe === 'masuk') {
                $item->increment('stok_masuk', $trx->jumlah);
            } else {
                $item->increment('stok_keluar', $trx->jumlah);
            }
            $item->stok_akhir = ($item->stok_awal + $item->stok_masuk) - $item->stok_keluar;
            $item->save();
        });

        static::deleted(function ($trx) {
            $item = $trx->item;
            if ($trx->tipe === 'masuk') {
                $item->decrement('stok_masuk', $trx->jumlah);
            } else {
                $item->decrement('stok_keluar', $trx->jumlah);
            }
            $item->stok_akhir = ($item->stok_awal + $item->stok_masuk) - $item->stok_keluar;
            $item->save();
        });
    }
}
