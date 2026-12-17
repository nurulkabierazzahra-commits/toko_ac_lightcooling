
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi AC — Light Cooling</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f8fc;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            color: #1769aa;
        }

        .btn-blue {
            background: #1769aa;
            color: white;
            padding: 11px 20px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .btn-blue:hover {
            background: #125487;
        }

        .form-control {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-top: 6px;
        }

        .form-control:focus {
            outline: none;
            border-color: #1769aa;
        }
    </style>
</head>

<body>

<div class="max-w-6xl mx-auto">

    {{-- Navbar --}}
    @include('products.navbar')

    <div class="container">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold">❄ Buat Transaksi</h2>
                <p class="text-gray-500 text-sm mt-1">
                    Masukkan detail pembelian AC.
                </p>
            </div>

            <a href="{{ route('transactions.index') }}"
               class="text-blue-700 hover:text-blue-900 flex items-center gap-1">
                <span class="material-icons">history</span>
                Riwayat Transaksi
            </a>
        </div>

        {{-- Notifikasi Error --}}
        @if($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded mb-5">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="transaction-form" action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Pilih Produk --}}
                <div>
                    <label class="font-semibold text-gray-700">
                        Pilih Produk AC
                    </label>

                    <select name="product_id" id="product_id"
                            class="form-control" required>

                        <option value="">-- Pilih Produk AC --</option>

                        @forelse($products as $product)
                            <option value="{{ $product->id }}"
                                    data-harga="{{ $product->harga }}"
                                    data-stok="{{ $product->stok }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>

                                {{ $product->brand }} {{ $product->nama_barang }} · {{ $product->kapasitas }}
                                (Stok: {{ $product->stok }})
                            </option>
                        @empty
                            <option value="" disabled>
                                Belum ada produk AC dengan stok tersedia
                            </option>
                        @endforelse

                    </select>
                </div>

                {{-- Jumlah --}}
                <div>
                    <label class="font-semibold text-gray-700">
                        Jumlah Pembelian
                    </label>

                    <input type="number"
                           name="jumlah"
                           id="jumlah"
                           class="form-control"
                           min="1"
                           value="{{ old('jumlah', 1) }}"
                           required>
                    <small id="info-stok" class="text-gray-500">
                        Pilih produk AC terlebih dahulu.
                    </small>
                </div>

                {{-- Harga Satuan --}}
                <div>
                    <label class="font-semibold text-gray-700">
                        Harga Satuan
                    </label>

                    <input type="text"
                           id="harga"
                           class="form-control bg-gray-100"
                           value="Rp 0"
                           readonly>
                </div>

                {{-- Total --}}
                <div>
                    <label class="font-semibold text-gray-700">
                        Total Harga
                    </label>

                    <input type="text"
                           id="total"
                           class="form-control bg-blue-50 font-bold text-blue-700"
                           value="Rp 0"
                           readonly>
                </div>

                {{-- Pembayaran --}}
                <div>
                    <label class="font-semibold text-gray-700">
                        Uang Pembayaran
                    </label>

                    <input type="number"
                           name="bayar"
                           id="bayar"
                           class="form-control"
                           min="0"
                           value="{{ old('bayar') }}"
                           placeholder="Masukkan uang pembayaran"
                           required>
                </div>

                {{-- Kembalian --}}
                <div>
                    <label class="font-semibold text-gray-700">
                        Uang Kembalian
                    </label>

                    <input type="text"
                           id="kembalian"
                           class="form-control bg-green-50 font-bold text-green-700"
                           value="Rp 0"
                           readonly>
                </div>

            </div>

            {{-- Ringkasan --}}
            <div class="bg-blue-50 rounded-xl p-5 mt-7">
                <h3 class="font-bold text-blue-700 mb-3">
                    Ringkasan Pembayaran
                </h3>

                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Total Belanja</span>
                    <span id="ringkasan-total" class="font-semibold">
                        Rp 0
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-600">Kembalian</span>
                    <span id="ringkasan-kembalian"
                          class="font-semibold text-green-700">
                        Rp 0
                    </span>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 mt-6">

                <a href="{{ route('products.index') }}"
                   class="px-5 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">
                    Batal
                </a>

                <button type="submit"
                        class="btn-blue flex items-center gap-2"
                        @if($products->isEmpty()) disabled @endif>
                    <span class="material-icons text-base">payments</span>
                    Proses Transaksi
                </button>

            </div>

        </form>

    </div>
</div>

<script>
    const produk = document.getElementById('product_id');
    const jumlah = document.getElementById('jumlah');
    const harga = document.getElementById('harga');
    const total = document.getElementById('total');
    const bayar = document.getElementById('bayar');
    const kembalian = document.getElementById('kembalian');

    const infoStok = document.getElementById('info-stok');
    const ringkasanTotal = document.getElementById('ringkasan-total');
    const ringkasanKembalian = document.getElementById('ringkasan-kembalian');

    let hargaProduk = 0;
    let stokProduk = 0;

    function rupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function hitungTransaksi() {

        const pilihan = produk.options[produk.selectedIndex];

        hargaProduk = pilihan && pilihan.dataset.harga
            ? Number(pilihan.dataset.harga)
            : 0;

        stokProduk = pilihan && pilihan.dataset.stok
            ? Number(pilihan.dataset.stok)
            : 0;

        const jumlahBeli = Number(jumlah.value) || 0;
        const uangBayar = Number(bayar.value) || 0;

        const totalHarga = hargaProduk * jumlahBeli;

        const sisa = uangBayar - totalHarga;
        const uangKembali = sisa >= 0 ? sisa : 0;

        harga.value = rupiah(hargaProduk);
        total.value = rupiah(totalHarga);
        kembalian.value = rupiah(uangKembali);

        ringkasanTotal.textContent = rupiah(totalHarga);
        ringkasanKembalian.textContent = rupiah(uangKembali);

        if (produk.value) {
            infoStok.textContent = 'Stok tersedia: ' + stokProduk;

            if (jumlahBeli > stokProduk) {
                infoStok.textContent = 'Stok tidak mencukupi!';
                infoStok.className = 'text-red-600 text-sm';
            } else {
                infoStok.className = 'text-gray-500 text-sm';
            }
        } else {
            infoStok.textContent = 'Pilih produk AC terlebih dahulu.';
            infoStok.className = 'text-gray-500 text-sm';
        }
    }

    produk.addEventListener('change', hitungTransaksi);
    jumlah.addEventListener('input', hitungTransaksi);
    bayar.addEventListener('input', hitungTransaksi);

    document.getElementById('transaction-form').addEventListener('submit', function(e) {
        const jumlahBeli = Number(jumlah.value);
        const uangBayar = Number(bayar.value);
        const totalHarga = hargaProduk * jumlahBeli;

        if (!produk.value || jumlahBeli < 1 || jumlahBeli > stokProduk) {
            e.preventDefault();
            alert('Periksa kembali pilihan AC dan jumlah pembelian!');
        } else if (uangBayar < totalHarga) {
            e.preventDefault();
            alert('Uang pembayaran masih kurang!');
        }
    });

    hitungTransaksi();
</script>

</body>
</html>
