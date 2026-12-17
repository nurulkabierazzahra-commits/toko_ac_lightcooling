<!DOCTYPE html>
<html>
<head>
    <title>Katalog AC Light Cooling</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; color: #1769aa; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #1769aa; color: white; }
        tr:nth-child(even) { background-color: #eff7fc; }
    </style>
</head>
<body>
    <h2>KATALOG PRODUK AC LIGHT COOLING</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Merek</th>
                <th>Tipe AC</th>
                <th>Kapasitas</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->brand }}</td>
                <td>{{ $item->tipe_ac }}</td>
                <td>{{ $item->kapasitas }}</td>
                <td>{{ $item->stok }}</td>
                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td>{{ $item->deskripsi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>