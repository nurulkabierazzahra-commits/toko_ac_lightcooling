<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('nama_barang')->after('product_id');
            $table->integer('jumlah')->after('nama_barang');
            $table->unsignedBigInteger('harga_satuan')->after('jumlah');
            $table->unsignedBigInteger('total')->after('harga_satuan');
            $table->unsignedBigInteger('bayar')->after('total');
            $table->unsignedBigInteger('kembalian')->after('bayar');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'nama_barang',
                'jumlah',
                'harga_satuan',
                'total',
                'bayar',
                'kembalian',
            ]);
        });
    }
};