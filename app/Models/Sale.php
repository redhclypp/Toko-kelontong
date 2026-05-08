<?php
// app/Models/Sale.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'stock_id', 'quantity', 'selling_price', 'sale_date'
    ];

    protected $dates = ['sale_date'];

    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }
}