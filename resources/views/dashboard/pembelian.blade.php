@extends('layouts.dashboard', ['title' => 'transaksi pembelian'])
@section('content')

    <div class="min-h-screen bg-[#D1F055] px-6 md:px-12 flex flex-col">
        <div class="min-h-screen w-full bg-[#d3f24d] p-6">
            <h1 class="text-center text-5xl font-extrabold mb-8">transaksi pembelian</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- KIRI -->
                <div class="bg-[#433bff] rounded-2xl p-6">
                    <!-- container putih -->
                    <div class="bg-white rounded-xl p-5 mb-5 space-y-4">
                        <div class="flex items-center gap-3">
                            <label class="w-30 text-black font-semibold">Nama barang</label>
                            <input type="text" id="inputNama" class="flex-1 px-3 py-1 rounded-lg border"
                                placeholder="nama barang">
                        </div>

                        <!-- kategori -->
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

                        <!-- tanggal masuk + expired + button add image -->
                        <div class="flex items-stretch justify-center gap-5 pt-2">
                            <!-- tanggal masuk -->
                            <div class="relative">
                                <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="hidden"
                                    onchange="document.getElementById('labelTanggal').innerText = this.value">
                                <button type="button" onclick="document.getElementById('tanggal_masuk').showPicker()"
                                    class="flex items-center justify-center gap-2 w-42 py-2.5 bg-black text-white rounded-lg whitespace-nowrap hover:bg-gray-800 transition">
                                    <img src="{{ asset('images/Calendar.png') }}" class="w-5 h-5" alt="">
                                    <span id="labelTanggal">Tanggal Masuk</span>
                                </button>
                            </div>

                            <!-- expired -->
                            <div class="relative">
                                <input type="date" id="expired_date" name="expired_date" class="hidden"
                                    onchange="document.getElementById('labelExpired').innerText = this.value">
                                <button type="button" onclick="document.getElementById('expired_date').showPicker()"
                                    class="flex items-center justify-center gap-2 w-30 py-2.5 bg-black text-white rounded-lg whitespace-nowrap  hover:bg-gray-800 transition">
                                    <img src="{{ asset('images/Calendar.png') }}" class="w-5 h-5" alt="">
                                    <span id="labelExpired">Expired</span>
                                </button>
                            </div>

                            <!-- add image -->
                            <input type="file" id="uploadImage" name="image" accept="image/*" class="hidden">
                            <button type="button" onclick="document.getElementById('uploadImage').click()"
                                class="flex items-center justify-center gap-2 w-44 py-2.5 bg-black text-white rounded-lg whitespace-nowrap hover:bg-gray-800 transition">
                                <img src="{{ asset('images/plus.png') }}" class="w-5 h-5 invert brightness-100" alt=""
                                    id="iconPlus">

                                <!-- Ceklis kecil muncul kalau sudah pilih gambar -->
                                <svg id="iconCheck" class="w-5 h-5 text-green-400 hidden" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>

                                <span>Add Image</span>
                            </button>
                        </div>
                    </div>

                    <!-- form pembelian -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <label class="w-40 text-white font-semibold">Jumlah:</label>
                            <input type="number" id="inputJumlah"
                                class="flex-1 px-3 py-1 rounded-lg bg-white text-black border border-gray-300"
                                placeholder="masukkan jumlah">
                        </div>

                        <div class="flex items-center gap-3">
                            <label class="w-40 text-white font-semibold">Harga beli per-unit:</label>
                            <input type="number" id="inputHargaBeli"
                                class="flex-1 px-3 py-1 rounded-lg bg-white text-black border border-gray-300"
                                placeholder="masukkan harga">
                        </div>

                        <div class="flex items-center gap-3">
                            <label class="w-40 text-white font-semibold">Harga jual per-unit:</label>
                            <input type="number" id="inputHargaJual"
                                class="flex-1 px-3 py-1 rounded-lg bg-white text-black border border-gray-300"
                                placeholder="masukkan harga">
                        </div>

                        <button id="btnHitung"
                            class="w-full bg-white py-2 rounded-lg font-semibold flex items-center gap-2 justify-start px-4">
                            <img src="{{ asset('images/wallet.png') }}" class="w-5 h-5" alt="">
                            <span>Hitung total belanja</span>
                        </button>

                        <button id="btnTambah"
                            class="w-full bg-white py-2 rounded-lg font-semibold flex items-center gap-2 justify-start px-4">
                            <img src="{{ asset('images/cart.png') }}" class="w-5 h-5" alt="">
                            <span>Masukkan ke daftar pembelian</span>
                        </button>

                        <div id="labelTotalBelanja"
                            class="w-full bg-black text-white text-center py-4 rounded-xl text-lg font-bold">
                            Total belanja rp …
                        </div>
                    </div>
                </div>

                <!-- KANAN -->
                <div class="bg-[#433bff] rounded-2xl p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-white text-left min-w-max">
                            <thead>
                                <tr class="border-b border-white">
                                    <th class="pb-3 pr-6">nama barang</th>
                                    <th class="pb-3 pr-6">kategori</th>
                                    <th class="pb-3 pr-6">jumlah</th>
                                    <th class="pb-3 pr-6">harga beli</th>
                                    <th class="pb-3 pr-6">harga jual</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <tr class="bg-white/20 h-10"></tr>
                                <tr class="bg-white/10 h-10"></tr>
                                <tr class="bg-white/20 h-10"></tr>
                                <tr class="bg-white/10 h-10"></tr>
                            </tbody>
                        </table>
                    </div>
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
            const tableBody = document.getElementById('tableBody');
            const totalLabel = document.getElementById('labelTotalBelanja');
            const uploadImage = document.getElementById('uploadImage');
            const labelImage = document.getElementById('labelImage');

            let items = [];
            let grandTotal = 0;
            let uploadedImageBase64 = null;

            uploadImage.addEventListener('change', function (e) {
                {
                    const file = e.target.files[0];
                    const iconPlus = document.getElementById('iconPlus');
                    const iconCheck = document.getElementById('iconCheck');

                    if (file) {
                        // Baca gambar jadi base64 (tetap disimpan)
                        const reader = new FileReader();
                        reader.onload = function (ev) {
                            uploadedImageBase64 = ev.target.result;
                        }
                        reader.readAsDataURL(file);

                        // Ganti ikon plus → ceklis hijau (tanda sudah pilih)
                        iconPlus.classList.add('hidden');
                        iconCheck.classList.remove('hidden');
                    } else {
                        // Kalau batal pilih
                        uploadedImageBase64 = null;
                        iconPlus.classList.remove('hidden');
                        iconCheck.classList.add('hidden');
                    }
                }
            });

            function showPopup(message) {
                document.getElementById('popupMessage').innerText = message;
                document.getElementById('popupNotif').classList.remove('hidden');
            }

            function closePopup() {
                document.getElementById('popupNotif').classList.add('hidden');
            }
            window.closePopup = closePopup;

            function formatRupiah(v) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0
                }).format(v || 0);
            }

            function renderTable() {
                tableBody.innerHTML = '';
                items.forEach((item, idx) => {
                    const tr = document.createElement('tr');
                    tr.className = idx % 2 === 0 ? 'bg-white/20 h-10' : 'bg-white/10 h-10';
                    tr.innerHTML = `
                                        <td class="px-2">${item.nama_barang}</td>
                                        <td class="px-2">${item.kategori || '-'}</td>
                                        <td class="px-2">${item.jumlah}</td>
                                        <td class="px-2">${formatRupiah(item.harga_beli)}</td>
                                        <td class="px-2">${formatRupiah(item.harga_jual)}</td>
                                    `;
                    tableBody.appendChild(tr);
                });
            }

            function updateTotalDisplay() {
                totalLabel.textContent = 'total belanja ' + formatRupiah(grandTotal);
            }

            // Hitung total
            document.getElementById('btnHitung').addEventListener('click', () => {
                if (items.length === 0) {
                    showPopup('Keranjang masih kosong! Masukkan barang dulu.');
                    return;
                }
                grandTotal = items.reduce((sum, item) => sum + (item.jumlah * item.harga_beli), 0);
                totalLabel.textContent = 'total belanja ' + formatRupiah(grandTotal);
                showPopup(`Total belanja: ${formatRupiah(grandTotal)}`);
            });

            // Tambah ke daftar
            document.getElementById('btnTambah').addEventListener('click', () => {
                const nama = document.getElementById('inputNama').value.trim();
                const kategori = document.getElementById('inputKategori').value;
                const qty = parseInt(document.getElementById('inputJumlah').value || 0);
                const hargaBeli = parseInt(document.getElementById('inputHargaBeli').value || 0);
                const hargaJual = parseInt(document.getElementById('inputHargaJual').value || 0);
                const tanggalMasuk = document.getElementById('tanggal_masuk').value;
                const expired = document.getElementById('expired_date').value;

                if (!nama || !qty || !hargaBeli || !hargaJual) {
                    showPopup('Lengkapi nama, jumlah, harga beli & harga jual!');
                    return;
                }

                items.push({
                    nama_barang: nama,
                    kategori: kategori || '-',
                    jumlah: qty,
                    harga_beli: hargaBeli,
                    harga_jual: hargaJual,
                    tanggal_masuk: tanggalMasuk || new Date().toISOString().slice(0, 10),
                    expired: expired || null,
                    image: uploadedImageBase64
                });

                renderTable();

                // Reset form
                document.getElementById('inputNama').value = '';
                document.getElementById('inputKategori').value = '';
                document.getElementById('inputJumlah').value = '';
                document.getElementById('inputHargaBeli').value = '';
                document.getElementById('inputHargaJual').value = '';
                document.getElementById('tanggal_masuk').value = '';
                document.getElementById('expired_date').value = '';
                document.getElementById('labelTanggal').textContent = 'Tanggal Masuk';
                document.getElementById('labelExpired').textContent = 'Expired';
                document.getElementById('labelImage').textContent = 'Add Image';
                uploadedImageBase64 = null;
                uploadImage.value = '';

                grandTotal = 0;
                updateTotalDisplay();
            });

            // Simpan transaksi
            document.getElementById('btnSimpanTransaksi').addEventListener('click', () => {
                if (items.length === 0) {
                    showPopup('Daftar pembelian masih kosong!');
                    return;
                }

                fetch("{{ route('transaksi.pembelian.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ items })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // Trigger event untuk refresh stock
                            window.dispatchEvent(new Event('stockUpdated'));

                            // Reset
                            items = [];
                            renderTable();
                            grandTotal = 0;
                            updateTotalDisplay();
                        } else {
                            showPopup('Gagal: ' + data.message);
                        }
                    })
                    .catch(() => {
                        showPopup('Gagal menyimpan transaksi!');
                    });
            });
        });
    </script>
@endsection