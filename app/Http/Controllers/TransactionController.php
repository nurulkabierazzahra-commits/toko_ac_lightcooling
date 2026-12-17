<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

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
        $products = Product::whereNotNull('brand')->where('stok', '>', 0)->get();

        return view('transactions.create', compact('products'));
    }

    // Menyimpan transaksi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', Rule::exists('products', 'id')->whereNotNull('brand')],
            'jumlah' => 'required|integer|min:1',
            'bayar' => 'required|integer|min:1',
        ]);

        $productId = (int) $validated['product_id'];
        $quantity = (int) $validated['jumlah'];
        $paid = (int) $validated['bayar'];

        $transaction = DB::transaction(function () use ($productId, $quantity, $paid) {
            $product = Product::whereNotNull('brand')
                ->where('id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($quantity > $product->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok AC tidak mencukupi!',
                ]);
            }

            $total = $product->harga * $quantity;

            if ($paid < $total) {
                throw ValidationException::withMessages([
                    'bayar' => 'Uang pembayaran masih kurang!',
                ]);
            }

            $transaction = Transaction::create([
                'product_id' => $product->id,
                'nama_barang' => trim($product->brand.' '.$product->nama_barang.' · '.$product->kapasitas),
                'jumlah' => $quantity,
                'harga_satuan' => $product->harga,
                'total' => $total,
                'bayar' => $paid,
                'kembalian' => $paid - $total,
            ]);

            // Mengurangi stok AC
            $product->decrement('stok', $quantity);

            return $transaction;
        });

        return redirect()->route('transactions.index')
            ->with('printed_transaction_id', $transaction->id)
            ->with('success', 'Transaksi berhasil disimpan!');
    }

    public function downloadPdf(Transaction $transaction)
    {
        $pdf = Pdf::loadView('transactions.pdf', [
            'transaction' => $transaction,
        ]);

        return $pdf->download('Nota-Transaksi-'.$transaction->id.'.pdf');
    }

    public function downloadHistoryPdf()
    {
        $transactions = Transaction::latest()->get();
        $pdf = Pdf::loadView('transactions.history-pdf', compact('transactions'));

        return $pdf->download('Riwayat-Transaksi-AC.pdf');
    }
}
