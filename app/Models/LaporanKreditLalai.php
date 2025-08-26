<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKreditLalai extends Model
{
    protected $fillable = [
        'total_kl',
        'total_kb',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Hitung % KL otomatis
    public function getPresentasiKlAttribute()
    {
        if ($this->total_kb > 0) {
            return round(($this->total_kl / $this->total_kb) * 100, 2);
        }
        return 0;
    }
}