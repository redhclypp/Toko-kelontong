@extends('layouts.dashboard', ['title' => 'Laporan Keuangan'])

@section('content')
    <div class="min-h-screen bg-[#D1F055] px-6 md:px-12 py-8">
        <h1 class="text-center text-5xl font-extrabold mb-8 text-black">LAPORAN KEUANGAN</h1>

        <div class="bg-blue-800 rounded-2xl p-6 mb-6 shadow-xl">
            <!-- Form Filter + Tombol TAMPILKAN di pojok kanan -->
            <form method="GET" class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
                <div class="flex flex-col sm:flex-row gap-4">
                    <select name="bulan"
                        class="px-5 py-3 rounded-lg text-black font-medium focus:ring-4 focus:ring-yellow-300">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>

                    <select name="tahun"
                        class="px-5 py-3 rounded-lg text-black font-medium focus:ring-4 focus:ring-yellow-300">
                        @for($y = 2020; $y <= 2030; $y++)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <!-- Tombol TAMPILKAN di pojok kanan -->
                <button type="submit"
                    class="bg-black hover:bg-gray-900 text-white px-10 py-3 rounded-lg font-bold text-lg transition duration-200 shadow-lg transform hover:scale-105">
                    TAMPILKAN
                </button>
            </form>

            <!-- Tabel -->
            <div class="overflow-x-auto">
                <table class="w-full text-white text-left bg-white rounded-xl shadow-lg">
                    <thead>
                        <tr class="bg-blue-700">
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Jenis</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4 text-right">Pemasukan</th>
                            <th class="px-6 py-4 text-right">Pengeluaran</th>
                            <th class="px-6 py-4 text-right">Saldo</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-800">
                        @foreach($transaksi as $t)
                            <tr
                                class="border-b border-gray-200 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-gray-100 transition">
                                <td class="px-6 py-4">{{ $t['tanggal'] }}</td>
                                <td class="px-6 py-4">{{ $t['jenis'] }}</td>
                                <td class="px-6 py-4">{{ $t['keterangan'] }}</td>
                                <td class="px-6 py-4 text-right font-medium text-green-600">Rp
                                    {{ number_format($t['pemasukan'], 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right font-medium text-red-600">Rp
                                    {{ number_format($t['pengeluaran'], 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right font-bold">Rp {{ number_format($t['saldo'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Ringkasan 3 Kotak -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8 bg-white rounded-xl p-6 shadow-lg">
                <div
                    class="text-center bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border-2 border-green-300">
                    <h3 class="font-bold text-xl text-gray-700">TOTAL PEMASUKAN</h3>
                    <p class="text-3xl font-extrabold text-green-600 mt-2">Rp
                        {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
                </div>
                <div class="text-center bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-6 border-2 border-red-300">
                    <h3 class="font-bold text-xl text-gray-700">TOTAL PENGELUARAN</h3>
                    <p class="text-3xl font-extrabold text-red-600 mt-2">Rp
                        {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                </div>
                <div
                    class="text-center bg-gradient-to-br {{ $labaBersih >= 0 ? 'from-emerald-50 to-emerald-100 border-emerald-300' : 'from-rose-50 to-rose-100 border-rose-300' }} rounded-xl p-6 border-2">
                    <h3 class="font-bold text-xl text-gray-700">LABA BERSIH</h3>
                    <p class="text-3xl font-extrabold {{ $labaBersih >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-2">
                        Rp {{ number_format($labaBersih, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Tombol Kembali -->
        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-3 text-xl font-bold text-black hover:text-gray-800 transition">
            <img src="{{ asset('images/back.png') }}" class="w-6 h-6" alt="back">
            Kembali
        </a>
    </div>
@endsection