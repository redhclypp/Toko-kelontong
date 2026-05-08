<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembelianController extends Controller
{
    public function index()
    {
        return view('dashboard.pembelian');
    }

    public function store(Request $request)
    {
        $items = $request->input('items', []);

        if (empty($items)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang pembelian kosong!'
            ]);
        }

        DB::beginTransaction();
        try {
            $grandTotal = 0;

            foreach ($items as $item) {
                $totalPerItem = $item['jumlah'] * $item['harga_beli'];
                $grandTotal += $totalPerItem;

                // Cari barang berdasarkan nama, atau buat baru
                $stock = Stock::firstOrCreate(
                    ['name' => $item['nama_barang']],
                    [
                        'category'       => $item['kategori'] ?? null,
                        'purchase_price' => $item['harga_beli'],
                        'selling_price'  => $item['harga_jual'],     // INI YANG BIKIN HARGA JUAL MASUK DB
                        'quantity'       => 0,
                        'expired'        => $item['expired'] ?? null,
                    ]
                );

                // Update data stok
                $stock->quantity       += $item['jumlah'];
                $stock->purchase_price  = $item['harga_beli'];
                $stock->selling_price   = $item['harga_jual'];           // PENTING BANGET!
                $stock->category        = $item['kategori'] ?? $stock->category;
                $stock->expired         = $item['expired'] ?? $stock->expired;

                // Handle gambar base64
                if (!empty($item['image'])) {
                    $imagePath = $this->saveBase64Image($item['image']);
                    if ($imagePath) {
                        // Hapus gambar lama kalau ada
                        if ($stock->image && Storage::disk('public')->exists($stock->image)) {
                            Storage::disk('public')->delete($stock->image);
                        }
                        $stock->image = $imagePath;
                    }
                }

                $stock->save();

                // Simpan riwayat pembelian
                Purchase::create([
                    'stock_id'       => $stock->id,
                    'quantity'       => $item['jumlah'],
                    'purchase_price' => $item['harga_beli'],
                    'total_price'    => $totalPerItem,
                    'purchase_date'  => $item['tanggal_masuk'] ?? now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success'     => true,
                'message'     => "Pembelian berhasil disimpan! Total: Rp " . number_format($grandTotal, 0, ',', '.'),
                'grand_total' => $grandTotal
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal: ' . $e->getMessage()
            ]);
        }
    }

    // Helper untuk simpan gambar dari base64
    private function saveBase64Image($base64String)
    {
        if (empty($base64String) || !str_contains($base64String, ',')) {
            return null;
        }

        $imageData = explode(',', $base64String)[1];
        $image = base64_decode($imageData);

        if (!$image) return null;

        $extension = 'jpg';
        if (str_contains($base64String, 'png')) $extension = 'png';
        if (str_contains($base64String, 'webp')) $extension = 'webp';

        $filename = 'stocks/' . uniqid() . '.' . $extension;
        Storage::disk('public')->put($filename, $image);

        return $filename;
    }
}