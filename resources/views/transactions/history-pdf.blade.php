<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi AC</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f3447; font-size: 9px; }
        h1 { color: #1769aa; margin: 0 0 4px; }
        .meta { color: #6f8394; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #dce5ec; padding: 6px; text-align: left; }
        th { background: #1769aa; color: white; }
        .right { text-align: right; }
        .summary { margin-top: 12px; font-size: 11px; }
    </style>
</head>
<body>
    <h1>LIGHT COOLING</h1>
    <div class="meta">Riwayat Transaksi AC — Dicetak {{ now()->format('d/m/Y H:i') }}</div>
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
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $transaction->nama_barang }}</td>
                    <td class="right">{{ $transaction->jumlah }}</td>
                    <td class="right">Rp {{ number_format($transaction->harga_satuan, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p class="summary"><strong>Total transaksi:</strong> {{ $transactions->count() }} &nbsp;&nbsp; <strong>Total penjualan:</strong> Rp {{ number_format($transactions->sum('total'), 0, ',', '.') }}</p>
</body>
</html>
