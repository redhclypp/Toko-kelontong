<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = [
        'name',
        'category',
        'expired',
        'purchase_price',
        'selling_price',
        'quantity',
        'image',
    ];

    protected $dates = ['expired'];

    // Relasi pembelian
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    // Relasi penjualan — TARO DI SINI, MASIH DI DALAM CLASS!
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}