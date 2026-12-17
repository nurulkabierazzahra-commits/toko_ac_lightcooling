<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('brand', 100)->nullable()->after('nama_barang');
            $table->string('tipe_ac', 100)->nullable()->after('brand');
            $table->string('kapasitas', 30)->nullable()->after('tipe_ac');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['brand', 'tipe_ac', 'kapasitas']);
        });
    }
};
