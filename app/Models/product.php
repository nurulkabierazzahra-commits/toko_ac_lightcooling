<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nama_barang
 * @property string|null $brand
 * @property string|null $tipe_ac
 * @property string|null $kapasitas
 * @property int $stok
 * @property int $harga
 * @property string $deskripsi
 */
class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'nama_barang',
        'brand',
        'tipe_ac',
        'kapasitas',
        'stok',
        'harga',
        'deskripsi',
    ];

    // Relasi produk dengan transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
