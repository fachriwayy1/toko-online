<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun contoh. forceCreate dipakai karena 'role' sengaja tidak ada di $fillable.
        User::forceCreate([
            'name' => 'Admin Toko',
            'email' => 'admin@toko.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);

        User::forceCreate([
            'name' => 'Pelanggan Contoh',
            'email' => 'pelanggan@toko.test',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
            'phone' => '081298765432',
            'email_verified_at' => now(),
        ]);

        // Kategori dan produk contoh: [nama, deskripsi, harga, stok]
        $data = [
            'Alat Tulis' => [
                ['Pulpen Gel Hitam', 'Pulpen gel tinta hitam 0.5 mm', 4500, 100],
                ['Buku Tulis 38 Lembar', 'Buku tulis sampul keras', 6000, 80],
            ],
            'Elektronik' => [
                ['Mouse Wireless', 'Mouse nirkabel 2.4 GHz', 85000, 25],
                ['Kabel USB Type-C', 'Kabel data dan pengisi daya 1 meter', 35000, 40],
            ],
            'Peralatan Rumah' => [
                ['Botol Minum 750 ml', 'Botol minum bebas BPA', 55000, 30],
                ['Lampu Meja LED', 'Lampu belajar dengan tiga tingkat cahaya', 120000, 15],
            ],
        ];

        foreach ($data as $categoryName => $products) {
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
            ]);

            foreach ($products as [$name, $description, $price, $stock]) {
                $category->products()->create([
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                ]);
            }
        }
    }
}