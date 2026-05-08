<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'stock_id',
        'quantity',
        'total_price',
        'supplier',
        'purchase_date',
        'total_price',
    ];

    protected $dates = ['purchase_date'];

    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }
}
