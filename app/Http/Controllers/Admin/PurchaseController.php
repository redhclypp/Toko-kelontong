<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    // KLIK TOMBOL HIJAU → LANGSUNG TAMBAH STOK +10 TANPA ERROR
    public function quickAdd($id)
    {
        $stock = Stock::findOrFail($id);

        // Tambah stok (ubah angka 10 sesuai keinginan)
        $stock->quantity += 10;
        $stock->save();

        return redirect()->route('stocks.index')
            ->with('success', "Stok {$stock->name} bertambah +10! Total sekarang: {$stock->quantity}");
    }
}