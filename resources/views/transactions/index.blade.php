
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi AC — Light Cooling</title>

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
            background: #1769aa;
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
                    ❄ Riwayat Transaksi
                </h2>

                <p class="text-gray-500 text-sm mt-1">
                    Daftar seluruh transaksi penjualan AC.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('transactions.historyPdf') }}"
                   class="border border-blue-700 text-blue-700 hover:bg-blue-50 px-4 py-2 rounded-lg flex items-center gap-2">
                    <span class="material-icons text-base">picture_as_pdf</span>
                    PDF Riwayat
                </a>
                <a href="{{ route('transactions.create') }}"
                   class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <span class="material-icons text-base">add</span>
                    Buat Transaksi
                </a>
            </div>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded mb-5">
                {{ session('success') }}
                @if(session('printed_transaction_id'))
                    <a href="{{ route('transactions.pdf', session('printed_transaction_id')) }}"
                       class="inline-flex items-center gap-1 ml-3 font-semibold text-blue-700 hover:text-blue-900">
                        <span class="material-icons text-base">print</span>
                        Cetak nota PDF
                    </a>
                @endif
            </div>
        @endif

        {{-- Jumlah Transaksi --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">

            <div class="bg-blue-50 p-5 rounded-xl">
                <p class="text-gray-500 text-sm">
                    Total Transaksi
                </p>

                <h3 class="text-2xl font-bold text-blue-700 mt-1">
                    {{ $transactions->count() }}
                </h3>
            </div>

            <div class="bg-blue-50 p-5 rounded-xl">
                <p class="text-gray-500 text-sm">
                    Total Penjualan
                </p>

                <h3 class="text-2xl font-bold text-blue-700 mt-1">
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
                        <th>Produk AC</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembalian</th>
                        <th>PDF</th>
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

                            <td class="font-semibold text-blue-700">
                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($transaction->bayar, 0, ',', '.') }}
                            </td>

                            <td class="text-green-700 font-semibold">
                                Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('transactions.pdf', $transaction->id) }}"
                                   class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-blue-200 text-blue-700 hover:bg-blue-50"
                                   title="Cetak nota PDF"
                                   aria-label="Cetak nota PDF">
                                    <span class="material-icons text-base">picture_as_pdf</span>
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center text-gray-500 py-8">
                                <span class="material-icons text-4xl text-blue-300">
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
