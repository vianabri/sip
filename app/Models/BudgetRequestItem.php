<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'budget_request_id','nama_item','jumlah','satuan','harga_satuan','total'
    ];

    public function budgetRequest()
    {
        return $this->belongsTo(BudgetRequest::class);
    }
}
