<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = config('admin.email');
        $adminPassword = config('admin.password');

        if (! $adminEmail || ! $adminPassword) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD before running the database seeder.');
        }

        $admin = User::where('email', $adminEmail)->first()
            ?? User::where('email', 'test@example.com')->first()
            ?? new User;

        $admin->fill([
            'name' => config('admin.name'),
            'email' => $adminEmail,
            'password' => Hash::make($adminPassword),
        ])->save();

        if (Product::whereNotNull('brand')->exists()) {
            return;
        }

        Product::insert([
            [
                'nama_barang' => 'AC Split Eco',
                'brand' => 'Gree',
                'tipe_ac' => 'Split • Standard',
                'kapasitas' => '1/2 PK',
                'harga' => 2750000,
                'stok' => 8,
                'deskripsi' => 'Pendinginan efisien untuk kamar tidur dan ruang kecil.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'AC Split Deluxe',
                'brand' => 'Panasonic',
                'tipe_ac' => 'Split • Inverter',
                'kapasitas' => '1 PK',
                'harga' => 5350000,
                'stok' => 5,
                'deskripsi' => 'Inverter hemat energi dengan aliran udara nyaman.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'WindFree Comfort',
                'brand' => 'Samsung',
                'tipe_ac' => 'Split • Inverter',
                'kapasitas' => '1 PK',
                'harga' => 6250000,
                'stok' => 4,
                'deskripsi' => 'Pendinginan lembut untuk kenyamanan sehari-hari.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'AC Split Standard',
                'brand' => 'Daikin',
                'tipe_ac' => 'Split • Standard',
                'kapasitas' => '1/2 PK',
                'harga' => 3450000,
                'stok' => 6,
                'deskripsi' => 'Unit praktis untuk kebutuhan pendinginan rumah.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'J-Tech Inverter',
                'brand' => 'Sharp',
                'tipe_ac' => 'Split • Inverter',
                'kapasitas' => '1 PK',
                'harga' => 4950000,
                'stok' => 3,
                'deskripsi' => 'Teknologi inverter dengan mode pendinginan nyaman.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'DualCool Deluxe',
                'brand' => 'LG',
                'tipe_ac' => 'Split • Inverter',
                'kapasitas' => '1.5 PK',
                'harga' => 7150000,
                'stok' => 4,
                'deskripsi' => 'Kapasitas lebih besar untuk ruangan keluarga.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
