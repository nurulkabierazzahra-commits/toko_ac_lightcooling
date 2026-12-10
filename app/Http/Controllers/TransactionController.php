<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    // Menampilkan riwayat transaksi
    public function index()
    {
        $transactions = Transaction::latest()->get();

        return view('transactions.index', compact('transactions'));
    }

    // Menampilkan halaman buat transaksi
    public function create()
    {
        $products = Product::where('stok', '>', 0)->get();

        return view('transactions.create', compact('products'));
    }

    // Menyimpan transaksi
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'bayar' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $product = Product::where('id', $request->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->jumlah > $product->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok bunga tidak mencukupi!',
                ]);
            }

            $total = $product->harga * $request->jumlah;

            if ($request->bayar < $total) {
                throw ValidationException::withMessages([
                    'bayar' => 'Uang pembayaran masih kurang!',
                ]);
            }

            Transaction::create([
                'product_id' => $product->id,
                'nama_barang' => $product->nama_barang,
                'jumlah' => $request->jumlah,
                'harga_satuan' => $product->harga,
                'total' => $total,
                'bayar' => $request->bayar,
                'kembalian' => $request->bayar - $total,
            ]);

            // Mengurangi stok bunga
            $product->decrement('stok', $request->jumlah);
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan!');
    }
}