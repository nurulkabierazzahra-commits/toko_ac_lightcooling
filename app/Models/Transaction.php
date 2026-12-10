<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'product_id',
        'nama_barang',
        'jumlah',
        'harga_satuan',
        'total',
        'bayar',
        'kembalian'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}