@extends('layouts.dashboard', ['title' => 'Stok'])

@section('content')

    <div class="min-h-screen bg-lime-300 px-10 py-10">
        <h1 class="text-5xl font-extrabold text-center mb-10">STOK</h1>
        <div class="bg-blue-800 p-6 rounded-2xl shadow-xl">
            <div class="max-h-96 overflow-y-auto rounded-xl">
                <table class="w-full border-collapse text-center bg-white rounded-xl overflow-hidden">
                    <thead class="sticky top-top bg-blue-700 text-white z-10">
                        <tr class="bg-blue-700 text-white">
                            <th class="px-4 py-3">Gambar</th>
                            <th class="px-4 py-3">Nama Barang</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Tanggal Masuk</th>
                            <th class="px-4 py-3">Expired</th>
                            <th class="px-4 py-3">Harga Beli</th>
                            <th class="px-4 py-3">Harga Jual</th>
                            <th class="px-4 py-3">Jumlah Stok</th>
                            <th class="px-4 py-3">Operasi</th>
                        </tr>
                    </thead>
                    <tbody id="stockTableBody">
                        @foreach ($stocks as $stock)
                            <tr class="border-b border-gray-300">
                                <td class="py-4">
                                    @if ($stock->image)
                                        <img src="{{ asset('storage/' . $stock->image) }}"
                                            class="w-16 h-16 object-cover rounded-md mx-auto">
                                    @else
                                        <span class="text-gray-400 italic">No Image</span>
                                    @endif
                                </td>
                                <td class="py-4">{{ $stock->name }}</td>
                                <td class="py-4">{{ $stock->category }}</td>
                                <td class="py-4">
                                    {{ $stock->created_at ? $stock->created_at->format('d-m-Y') : '-' }}
                                </td>
                                <td class="py-4">
                                    {{ $stock->expired ? \Carbon\Carbon::parse($stock->expired)->format('d-m-Y') : '-' }}
                                </td>
                                <td class="py-4">Rp {{ number_format($stock->purchase_price, 0, ',', '.') }}</td>
                                <td class="py-4">Rp {{ number_format($stock->selling_price, 0, ',', '.') }}</td>
                                <td class="py-4">{{ $stock->quantity }}</td>
                                <td class="py-4 flex justify-center gap-2">
                                    <a href="{{ route('stocks.edit', $stock->id) }}"
                                        class="bg-black p-3 rounded-lg hover:opacity-80 transition">
                                        <img src="{{ asset('images/EditStok.png') }}" class="w-6 h-6 object-contain">
                                    </a>
                                    <form action="{{ route('stocks.destroy', $stock->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus stok ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-600 p-3 rounded-lg hover:opacity-80 transition">
                                            <img src="{{ asset('images/HapusStok.png') }}" class="w-6 h-6 object-contain">
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- back button --}}
        <div class="mt-10">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-xl font-bold">
                <img src="{{ asset('images/back.png') }}" class="w-7">
                Kembali
            </a>
        </div>

        <script>
            function fetchStock() {
                fetch('/api/stocks')
                    .then(res => res.json())
                    .then(data => {
                        const tableBody = document.getElementById('stockTableBody');
                        tableBody.innerHTML = '';

                        data.forEach(stock => {
                            const tr = document.createElement('tr');
                            tr.className = 'border-b border-gray-300';

                            const tanggalMasuk = stock.created_at ? new Date(stock.created_at).toLocaleDateString('id-ID') : '-';
                            const expired = stock.expired ? new Date(stock.expired).toLocaleDateString('id-ID') : '-';

                            tr.innerHTML = `
                                    <td class="py-4">
                                        ${stock.image ? `<img src="/storage/${stock.image}" class="w-16 h-16 object-cover rounded-md mx-auto">` : '<span class="text-gray-400 italic">No Image</span>'}
                                    </td>
                                    <td class="py-4">${stock.name}</td>
                                    <td class="py-4">${stock.category || '-'}</td>
                                    <td class="py-4">${tanggalMasuk}</td>
                                    <td class="py-4">${expired}</td>
                                    <td class="py-4">Rp ${Number(stock.purchase_price || 0).toLocaleString('id-ID')}</td>
                                    <td class="py-4">Rp ${Number(stock.selling_price || 0).toLocaleString('id-ID')}</td>
                                    <td class="py-4">${stock.quantity}</td>
                                    <td class="py-4 flex justify-center gap-2">
                                        <a href="/stocks/${stock.id}/edit" class="bg-black p-3 rounded-lg hover:opacity-80 transition">
                                            <img src="{{ asset('images/EditStok.png') }}" class="w-6 h-6 object-contain">
                                        </a>
                                        <form action="/stocks/${stock.id}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-600 p-3 rounded-lg hover:opacity-80 transition">
                                                <img src="{{ asset('images/HapusStok.png') }}" class="w-6 h-6 object-contain">
                                            </button>
                                        </form>
                                    </td>
                                `;
                            tableBody.appendChild(tr);
                        });
                    })
                    .catch(err => console.error('Error fetching stocks:', err));
            }
            fetchStock();
            window.addEventListener('stockUpdated', fetchStock);
        </script>

    </div>

@endsection