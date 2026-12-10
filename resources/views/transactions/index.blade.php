
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Flower of Life</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f7;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            color: #c2185b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #c2185b;
            color: white;
        }
    </style>
</head>

<body>

<div class="max-w-7xl mx-auto">

    {{-- Navbar --}}
    @include('products.navbar')

    <div class="container">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-5">
            <div>
                <h2 class="text-2xl font-bold">
                    🌷 Riwayat Transaksi
                </h2>

                <p class="text-gray-500 text-sm mt-1">
                    Daftar seluruh transaksi penjualan bunga.
                </p>
            </div>

            <a href="{{ route('transactions.create') }}"
               class="bg-pink-700 hover:bg-pink-800 text-white px-4 py-2 rounded-lg flex items-center gap-2">

                <span class="material-icons text-base">add</span>
                Buat Transaksi
            </a>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded mb-5">
                {{ session('success') }}
            </div>
        @endif

        {{-- Jumlah Transaksi --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">

            <div class="bg-pink-50 p-5 rounded-xl">
                <p class="text-gray-500 text-sm">
                    Total Transaksi
                </p>

                <h3 class="text-2xl font-bold text-pink-700 mt-1">
                    {{ $transactions->count() }}
                </h3>
            </div>

            <div class="bg-pink-50 p-5 rounded-xl">
                <p class="text-gray-500 text-sm">
                    Total Penjualan
                </p>

                <h3 class="text-2xl font-bold text-pink-700 mt-1">
                    Rp {{ number_format($transactions->sum('total'), 0, ',', '.') }}
                </h3>
            </div>

        </div>

        {{-- Tabel Riwayat --}}
        <h3 class="text-lg font-semibold text-gray-700 mt-4">
            Daftar Transaksi
        </h3>

        <div class="overflow-x-auto">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Bunga</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembalian</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $transaction)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $transaction->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="font-medium">
                                {{ $transaction->nama_barang }}
                            </td>

                            <td>
                                {{ $transaction->jumlah }}
                            </td>

                            <td>
                                Rp {{ number_format($transaction->harga_satuan, 0, ',', '.') }}
                            </td>

                            <td class="font-semibold text-pink-700">
                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($transaction->bayar, 0, ',', '.') }}
                            </td>

                            <td class="text-green-700 font-semibold">
                                Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center text-gray-500 py-8">
                                <span class="material-icons text-4xl text-pink-300">
                                    receipt_long
                                </span>

                                <p class="mt-2">
                                    Belum ada transaksi.
                                </p>

                                <p class="text-sm">
                                    Silakan buat transaksi terlebih dahulu.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>
