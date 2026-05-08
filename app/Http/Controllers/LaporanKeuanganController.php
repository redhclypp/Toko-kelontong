<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', now()->month);
        $tahun = $request->input('tahun', now()->year);

        // Query pembelian per tanggal
        $pembelian = Purchase::select(
            DB::raw('DATE(purchase_date) as tanggal'),
            DB::raw('SUM(total_price) as total')
        )
        ->whereYear('purchase_date', $tahun)
        ->whereMonth('purchase_date', $bulan)
        ->groupBy('tanggal')
        ->orderBy('tanggal')
        ->get()
        ->keyBy('tanggal');

        // Query penjualan per tanggal
        $penjualan = Sale::select(
            DB::raw('DATE(sale_date) as tanggal'),
            DB::raw('SUM(quantity * selling_price) as total')
        )
        ->whereYear('sale_date', $tahun)
        ->whereMonth('sale_date', $bulan)
        ->groupBy('tanggal')
        ->orderBy('tanggal')
        ->get()
        ->keyBy('tanggal');

        // Gabungkan semua tanggal
        $allDates = $pembelian->keys()->merge($penjualan->keys())->unique()->sort();

        $transaksi = [];
        $saldo = 0;
        $totalPemasukan = 0;
        $totalPengeluaran = 0;

        foreach ($allDates as $tanggal) {
            $pemasukan = $penjualan->get($tanggal)->total ?? 0;
            $pengeluaran = $pembelian->get($tanggal)->total ?? 0;
            
            $saldo += ($pemasukan - $pengeluaran);
            $totalPemasukan += $pemasukan;
            $totalPengeluaran += $pengeluaran;

            // Tentukan jenis transaksi
            $jenis = '';
            $keterangan = '';
            
            if ($pemasukan > 0 && $pengeluaran > 0) {
                $jenis = 'Penjualan & Pembelian';
                $keterangan = 'Transaksi campuran';
            } elseif ($pemasukan > 0) {
                $jenis = 'Penjualan';
                $keterangan = 'Penjualan barang';
            } elseif ($pengeluaran > 0) {
                $jenis = 'Pembelian';
                $keterangan = 'Pembelian stok';
            }

            $transaksi[] = [
                'tanggal' => Carbon::parse($tanggal)->format('d-m-Y'),
                'jenis' => $jenis,
                'keterangan' => $keterangan,
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'saldo' => $saldo
            ];
        }

        $labaBersih = $totalPemasukan - $totalPengeluaran;

        return view('dashboard.laporan_keuangan', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'labaBersih',
            'bulan',
            'tahun'
        ));
    }
}