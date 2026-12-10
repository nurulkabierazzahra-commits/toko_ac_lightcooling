<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaction;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'nama_barang',
        'stok',
        'harga',
        'deskripsi'
    ];

    // Relasi produk dengan transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
