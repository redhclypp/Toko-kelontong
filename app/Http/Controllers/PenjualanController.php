<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $stocks = Stock::where('quantity', '>', 0)->orderBy('name')->get();
        return view('dashboard.penjualan', compact('stocks'));
    }

    public function store(Request $request)
    {
        $items = $request->input('items', []);

        if (empty($items)) {
            return response()->json([
                'success' => false, 
                'message' => 'Keranjang kosong!'
            ]);
        }

        DB::beginTransaction();
        try {
            $grandTotal = 0;

            foreach ($items as $item) {
                $stock = Stock::find($item['stock_id']);
                
                if (!$stock) {
                    throw new \Exception("Barang {$item['nama_barang']} tidak ditemukan!");
                }
                
                if ($stock->quantity < $item['jumlah']) {
                    throw new \Exception("Stok {$item['nama_barang']} tidak cukup! Tersedia: {$stock->quantity}");
                }

                $totalHargaItem = $item['jumlah'] * $item['harga_jual'];
                $grandTotal += $totalHargaItem;

                // Kurangi stok
                $stock->quantity -= $item['jumlah'];
                $stock->save();

                // Simpan riwayat penjualan
                Sale::create([
                    'stock_id' => $stock->id,
                    'quantity' => $item['jumlah'],
                    'selling_price' => $item['harga_jual'],
                    'sale_date' => $item['tanggal'] ?? now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "✅ Penjualan berhasil! Total: Rp " . number_format($grandTotal, 0, ',', '.'),
                'grand_total' => $grandTotal
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false, 
                'message' => '❌ ' . $e->getMessage()
            ], 500);
        }
    }
}