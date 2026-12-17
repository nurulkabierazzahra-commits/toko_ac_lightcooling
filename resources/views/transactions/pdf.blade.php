<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Transaksi {{ $transaction->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f3447; font-size: 12px; }
        .box { border: 1px solid #cbd8e3; border-radius: 10px; padding: 22px; }
        .header { border-bottom: 3px solid #1769aa; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { color: #1769aa; font-size: 22px; font-weight: bold; }
        .subtitle { color: #6f8394; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #dce5ec; padding: 9px; text-align: left; }
        th { background: #edf6fc; color: #1769aa; }
        .summary td { border: 0; padding: 5px 0; }
        .right { text-align: right; }
        .total { color: #1769aa; font-size: 15px; }
    </style>
</head>
<body>
    <div class="box">
        <div class="header">
            <div class="brand">LIGHT COOLING</div>
            <div class="subtitle">Nota Pembelian AC</div>
        </div>

        <p><strong>No. Transaksi:</strong> TRX-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</p>
        <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d/m/Y H:i') }}</p>

        <table>
            <thead>
                <tr>
                    <th>Produk AC</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $transaction->nama_barang }}</td>
                    <td>{{ $transaction->jumlah }}</td>
                    <td>Rp {{ number_format($transaction->harga_satuan, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <table class="summary" style="margin-top: 18px; width: 45%; float: right;">
            <tr><td>Bayar</td><td class="right">Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</td></tr>
            <tr><td>Kembalian</td><td class="right">Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</td></tr>
            <tr><td class="total"><strong>Total</strong></td><td class="right total"><strong>Rp {{ number_format($transaction->total, 0, ',', '.') }}</strong></td></tr>
        </table>
    </div>
</body>
</html>
