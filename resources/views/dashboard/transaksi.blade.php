@extends('layouts.dashboard', ['title' => 'Transaksi'])

@section('content')
    <div class="flex min-h-screen bg-white">
        {{-- sidebar --}}
        <aside class="w-20 bg-[#3d34ff] flex flex-col justify-between py-3 relative z-10 min-h-screen rounded-tr-3xl rounded-br-3xl">

            {{-- logo --}}
            <div class="flex justify-center items-center px-2">
                <div
                    class="w-15 h-15 rounded-full border-4 border-lime-300 flex items-center justify-center bg-yellow-100 overflow-hidden">
                    <img src="{{ asset('images/MASKOT.png') }}" alt="Grocery Store" class="w-full h-full object-contain">
                </div>
            </div>

            <div class="flex justify-center items-center px-4">
                <svg class="w-8 h-8 text-white cursor-pointer hover:opacity-80 transition" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
        </aside>

        {{-- main content --}}
        <div class="flex-1 flex flex-col bg-lime-300">
            {{-- header --}}
            <header class="bg-lime-300 px-6 py-4 flex justify-end items-center
               relative -ml-20 pl-20 z-0">
                <div class="flex items-center gap-3">
                    <span class="font-bold">{{ Auth::user()->username }}</span>
                </div>
            </header>

            <main class="flex-1 bg-white p-8">
                <h1 class="text-5xl font-extrabold text-black text-center mb-10">TRANSAKSI</h1>
                {{-- modules --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto mt-15">
                    {{-- penjualan --}}
                    <div class="flex flex-col items-center">
                        <a href="{{ route('transaksi.penjualan') }}" class="flex flex-col items-center">
                            <div
                                class="bg-lime-300 rounded-xl px-8 py-8 flex flex-col items-center cursor-pointer hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 mb-3">
                                <div class="bg-[#3d34ff] rounded-lg p-2 mb-2">
                                    <img src="{{ asset('images/penjualan.png') }}" alt="Penjualan"
                                        class="w-40 h-40 object-contain">
                                </div>
                            </div>
                            <h2 class="text-xl font-bold text-black">Penjualan</h2>
                        </a>
                    </div>

                    {{-- pembelian --}}
                    <div class="flex flex-col items-center">
                        <a href="{{ route('transaksi.pembelian') }}" class="flex flex-col items-center">
                            <div
                                class="bg-lime-300 rounded-xl px-8 py-8 flex flex-col items-center cursor-pointer hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 mb-3">
                                <div class="bg-[#3d34ff] rounded-lg p-2 mb-2">
                                    <img src="{{ asset('images/pembelian.png') }}" alt="Pembelian"
                                        class="w-40 h-40 object-contain">
                                </div>
                            </div>
                            <h2 class="text-xl font-bold text-black">Pembelian</h2>
                        </a>
                    </div>
                </div>
                {{-- back button --}}
                <div class="mt-10">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-xl font-bold">
                        <img src="{{ asset('images/back.png') }}" class="w-7">
                        Kembali
                    </a>
                </div>
            </main>
        </div>
    </div>
@endsection