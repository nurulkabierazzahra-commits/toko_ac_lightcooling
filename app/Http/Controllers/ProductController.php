<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan katalog AC
    public function index()
    {
        $products = Product::whereNotNull('brand')->get();

        return view('products.index', compact('products'));
    }

    // Menambahkan produk AC
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required',
            'brand' => 'required|string|max:100',
            'tipe_ac' => 'required|string|max:100',
            'kapasitas' => 'required|string|max:30',
            'stok' => 'required|integer',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable',
        ]);

        $validated['deskripsi'] = $validated['deskripsi'] ?? '';
        Product::create($validated);

        return redirect('/products')
            ->with('success', 'Produk AC berhasil ditambahkan!');
    }

    // Memperbarui produk AC
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nama_barang' => 'required',
            'brand' => 'required|string|max:100',
            'tipe_ac' => 'required|string|max:100',
            'kapasitas' => 'required|string|max:30',
            'stok' => 'required|integer',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable',
        ]);

        $validated['deskripsi'] = $validated['deskripsi'] ?? '';
        $product->update($validated);

        return redirect('/products')
            ->with('success', 'Produk AC berhasil diperbarui!');
    }

    // Menghapus produk AC
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/products')
            ->with('success', 'Produk AC berhasil dihapus!');
    }

    // Download katalog AC dalam bentuk PDF
    public function downloadPdf()
    {
        $products = Product::whereNotNull('brand')->get();

        $pdf = Pdf::loadView('products.pdf', compact('products'));

        return $pdf->download('Katalog_AC.pdf');
    }
}
