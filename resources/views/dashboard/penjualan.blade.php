@extends('layouts.dashboard', ['title' => 'Transaksi Penjualan'])

@section('content')
    <div class="min-h-screen bg-[#D1F055] px-6 md:px-12 flex flex-col">
        <div class="min-h-screen w-full bg-[#d3f24d] p-6">
            <h1 class="text-center text-5xl font-extrabold mb-8">TRANSAKSI PENJUALAN</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- KIRI: Form Input -->
                <div class="bg-[#433bff] rounded-2xl p-6">
                    <!-- container putih -->
                    <div class="bg-white rounded-xl p-5 mb-5 space-y-4">
                        <div class="flex items-center gap-3">
                            <label class="w-30 text-black font-semibold">Barang</label>
                            <select id="selectBarang" class="flex-1 px-3 py-1 rounded-lg bg-white text-black border">
                                <option value="">Pilih barang</option>
                                @foreach($stocks as $stock)
                                    <option value="{{ $stock->id }}" data-name="{{ $stock->name }}"
                                        data-kategori="{{ $stock->category }}" data-harga="{{ $stock->selling_price }}"
                                        data-stok="{{ $stock->quantity }}">
                                        {{ $stock->name }} (Stok: {{ $stock->quantity }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="w-45 text-black font-semibold">Kategori</label>
                            <select id="inputKategori"
                                class="w-full appearance-none px-10 py-1 rounded-lg border font-semibold text-center bg-white text-black cursor-pointer">
                                <option value="" selected></option>
                                <option value="Makanan">Makanan</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Peralatan Mandi">Peralatan Mandi</option>
                                <option value="Bumbu Dapur">Bumbu Dapur</option>
                                <option value="Bahan Dapur">Bahan Dapur</option>
                                <option value="Bahan Kue">Bahan Kue</option>
                            </select>
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="w-30 text-black font-semibold">Tanggal</label>
                            <input type="date" id="tanggalPenjualan" class="flex-1 px-3 py-1 rounded-lg border">
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="w-30 text-black font-semibold">Jumlah</label>
                            <input type="number" id="inputJumlah"
                                class="flex-1 px-3 py-1 rounded-lg bg-white text-black border" placeholder="jumlah" min="1">
                        </div>
                        <input type="hidden" id="inputHargaJual" value="0">
                    </div>

                    <!-- Form Item -->
                    <div class="space-y-4">
                        <button id="btnHitung"
                            class="w-full bg-white py-2 rounded-lg font-semibold flex items-center gap-2 justify-start px-4">
                            <img src="{{ asset('images/wallet.png') }}" class="w-5 h-5" alt="">
                            <span>Hitung total belanja</span>
                        </button>
                        <button id="btnTambah"
                            class="w-full bg-white py-2 rounded-lg font-semibold flex items-center gap-2 justify-start px-4">
                            <img src="{{ asset('images/cart.png') }}" class="w-5 h-5" alt="">
                            <span>Masukkan ke Keranjang</span>
                        </button>
                        <div id="labelTotalBelanja"
                            class="w-full bg-black text-white text-center py-4 rounded-xl text-lg font-bold">
                            Total belanja rp …
                        </div>
                    </div>
                </div>

                <!-- KANAN: Tabel Keranjang -->
                <div class="bg-[#433bff] rounded-2xl p-6">
                    <table class="w-full text-white text-left">
                        <thead>
                            <tr class="border-b border-white">
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <!-- Dynamic -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- popup notif -->
            <div id="popupNotif" class="fixed inset-0 h-screen z-50 hidden flex items-center justify-center bg-black/50">
                <div class="bg-white rounded-2xl p-6 w-80 text-center shadow-xl">
                    <h2 class="text-lg font-bold text-black mb-3" id="popupMessage">pesan notif</h2>
                    <button onclick="closePopup()" class="mt-3 w-full py-2 rounded-xl font-bold bg-[#D1F055]">oke</button>
                </div>
            </div>

            <!-- footer -->
            <div class="mt-5 flex flex-col md:flex-row justify-between items-center gap-10">
                <div class="w-full md:w-[40%]">
                    <div class="h-[3px] bg-black mb-4"></div>
                    <a href="{{ route('transaksi') }}"
                        class="inline-flex items-center gap-3 text-lg md:text-xl font-semibold text-black">
                        <img src="{{ asset('images/back.png') }}" class="w-5 h-5" alt="">
                        <span>kembali</span>
                    </a>
                </div>

                <div class="w-full md:w-[40%] text-right">
                    <div class="h-[3px] bg-black mb-4"></div>
                    <button type="button" id="btnSimpanTransaksi"
                        class="inline-flex items-center gap-3 text-lg md:text-xl font-semibold text-black">
                        <img src="{{ asset('images/plus.png') }}" class="w-5 h-5" alt="">
                        <span>tambahkan transaksi baru</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let items = [];
            let grandTotal = 0;

            const tableBody = document.getElementById('tableBody');
            const totalLabel = document.getElementById('labelTotalBelanja');
            const selectBarang = document.getElementById('selectBarang');
            const inputJumlah = document.getElementById('inputJumlah');
            const inputHargaJual = document.getElementById('inputHargaJual'); // PASTI ADA SEKARANG
            const tanggalPenjualan = document.getElementById('tanggalPenjualan');

            function formatRupiah(angka) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0
                }).format(angka || 0);
            }

            // Pas pilih barang → otomatis isi harga ke input hidden
            selectBarang.addEventListener('change', function () {
                const option = this.selectedOptions[0];
                if (option && option.value) {
                    inputHargaJual.value = option.dataset.harga || 0;
                } else {
                    inputHargaJual.value = 0;
                }
            });

            function renderTable() {
                tableBody.innerHTML = '';
                items.forEach((item, idx) => {
                    const tr = document.createElement('tr');
                    tr.className = idx % 2 === 0 ? 'bg-white/20 h-10' : 'bg-white/10 h-10';
                    tr.innerHTML = `
                    <td class="px-2">${item.nama_barang}</td>
                    <td class="px-2">${item.kategori || '-'}</td>
                    <td class="px-2">${item.jumlah}</td>
                    <td class="px-2">${formatRupiah(item.harga_jual)}</td>
                    <td class="px-2">${item.tanggal}</td>
                `;
                    tableBody.appendChild(tr);
                });
            }

            function hitungTotal() {
                grandTotal = items.reduce((sum, i) => sum + (i.jumlah * i.harga_jual), 0);
                totalLabel.textContent = 'Total belanja ' + formatRupiah(grandTotal);
            }

            // TOMBOL: Masukkan ke Keranjang
            document.getElementById('btnTambah').addEventListener('click', () => {
                const option = selectBarang.selectedOptions[0];
                if (!option || !option.value) {
                    showPopup('Pilih barang dulu!');
                    return;
                }

                const qty = parseInt(inputJumlah.value) || 0;
                const harga = parseInt(inputHargaJual.value) || 0;
                const stok = parseInt(option.dataset.stok);

                if (qty <= 0) {
                    showPopup('Masukkan jumlah!');
                    return;
                }
                if (harga <= 0) {
                    showPopup('Harga barang tidak ditemukan! Pastikan selling_price terisi di database.');
                    return;
                }
                if (qty > stok) {
                    showPopup(`Stok hanya ${stok}!`);
                    return;
                }

                const itemBaru = {
                    stock_id: option.value,
                    nama_barang: option.dataset.name,
                    kategori: option.dataset.kategori || '-',
                    jumlah: qty,
                    harga_jual: harga,
                    tanggal: tanggalPenjualan.value || new Date().toISOString().slice(0, 10)
                };

                // Cek kalau barang sudah ada di keranjang
                const existing = items.find(i => i.stock_id === itemBaru.stock_id);
                if (existing) {
                    if (existing.jumlah + qty > stok) {
                        showPopup('Jumlah melebihi stok!');
                        return;
                    }
                    existing.jumlah += qty;
                } else {
                    items.push(itemBaru);
                }

                renderTable();
                showPopup(`${itemBaru.nama_barang} ×${qty} masuk keranjang!`);

                // Reset form
                selectBarang.value = '';
                inputJumlah.value = '';
                tanggalPenjualan.value = '';
                inputHargaJual.value = 0;
            });

            // Hitung total
            document.getElementById('btnHitung').addEventListener('click', () => {
                if (items.length === 0) {
                    showPopup('Keranjang kosong!');
                    return;
                }
                hitungTotal();
            });

            // Simpan transaksi
            document.getElementById('btnSimpanTransaksi').addEventListener('click', () => {
                if (items.length === 0) {
                    showPopup('Keranjang kosong!');
                    return;
                }

                fetch("{{ route('transaksi.penjualan.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ items })
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            showPopup('Transaksi berhasil! Stok berkurang.');
                            items = [];
                            grandTotal = 0;
                            renderTable();
                            totalLabel.textContent = 'Total belanja rp …';
                            window.dispatchEvent(new Event('stockUpdated'));
                        } else {
                            showPopup('Gagal: ' + data.message);
                        }
                    })
                    .catch(() => showPopup('Koneksi error!'));
            });

            function showPopup(message) {
                document.getElementById('popupMessage').innerText = message;
                document.getElementById('popupNotif').classList.remove('hidden');
            }

            window.closePopup = () => document.getElementById('popupNotif').classList.add('hidden');
        });
    </script>
@endsection