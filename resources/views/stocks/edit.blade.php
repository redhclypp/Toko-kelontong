@extends('layouts.dashboard', ['title' => 'Edit Stok'])

@section('content')
    <div class="min-h-screen bg-lime-300 p-10">

        {{-- Title --}}
        <h1 class="text-5xl font-extrabold text-center mb-10">EDIT STOK</h1>

        {{-- Main Card --}}
        <div class="bg-[#3d34ff] rounded-3xl p-10 max-w-6xl mx-auto">

            <form action="{{ route('stocks.update', $stock->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Row --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
                    <label class="text-white font-semibold">Gambar</label>
                    <div class="md:col-span-3 flex gap-4">
                        <input type="file" name="image" class="w-full bg-white rounded-xl p-3">
                    </div>
                </div>

                {{-- Preview --}}
                @if($stock->image)
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div></div>
                        <div class="md:col-span-3">
                            <img src="{{ asset('storage/' . $stock->image) }}" class="w-32 rounded-xl">
                        </div>
                    </div>
                @endif

                {{-- Nama Barang --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
                    <label class="text-white font-semibold">Nama Barang</label>
                    <input type="text" name="name" required class="md:col-span-3 bg-white rounded-xl p-3"
                        value="{{ old('name', $stock->name) }}">
                </div>

                {{-- Kategori --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
                    <label class="text-white font-semibold">Kategori</label>
                    <input type="text" name="category" class="md:col-span-3 bg-white rounded-xl p-3"
                        value="{{ old('category', $stock->category) }}">
                </div>

                {{-- Expired --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
                    <label class="text-white font-semibold">Expired</label>
                    <input type="date" name="expired" class="md:col-span-3 bg-white rounded-xl p-3"
                        value="{{ old('expired', $stock->expired) }}">
                </div>

                {{-- Harga Beli --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
                    <label class="text-white font-semibold">Harga Beli</label>
                    <input type="number" name="purchase_price" class="md:col-span-3 bg-white rounded-xl p-3"
                        value="{{ old('purchase_price', $stock->purchase_price) }}">
                </div>

                {{-- Harga Jual --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
                    <label class="text-white font-semibold">Harga Jual</label>
                    <input type="number" name="selling_price" class="md:col-span-3 bg-white rounded-xl p-3"
                        value="{{ old('selling_price', $stock->selling_price) }}">
                </div>

                {{-- Jumlah Stok --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
                    <label class="text-white font-semibold">Jumlah Stok</label>
                    <input type="number" name="quantity" class="md:col-span-3 bg-white rounded-xl p-3"
                        value="{{ old('quantity', $stock->quantity) }}">
                </div>
        </div>
        <div class="mt-5 flex flex-col md:flex-row justify-between items-center gap-5">
            <div class="w-full md:w-[30%]">
                <div class="h-[3px] bg-black mb-4"></div>
                <a href="{{ route('transaksi') }}"
                    class="inline-flex items-center gap-3 text-lg md:text-xl font-semibold text-black">
                    <img src="{{ asset('images/back.png') }}" class="w-5 h-5" alt="">
                    <span>kembali</span>
                </a>
            </div>

            <button type="submit" class="px-10 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl">
                SIMPAN
            </button>
        </div>
        </form>
    </div>
@endsection