<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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

        $this->call(BookstoreSeeder::class);
    }
}