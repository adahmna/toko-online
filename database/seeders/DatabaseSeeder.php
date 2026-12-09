<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Produk;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin: email & password dari .env (lihat SuperAdminSeeder)
        $this->call(SuperAdminSeeder::class);

        $adminId = User::orderBy('id')->value('id');

        // Kategori
        $ringan = Kategori::firstOrCreate(['nama_kategori' => 'Makanan Ringan']);
        $berat  = Kategori::firstOrCreate(['nama_kategori' => 'Makanan Berat']);

        // Produk
        Produk::firstOrCreate(
            ['nama_produk' => 'Brownies Coklat'],
            [
                'kategori_id' => $ringan->id,
                'user_id'     => $adminId,
                'status'      => 1,
                'detail'      => 'Brownies coklat lezat dan nikmat',
                'harga'       => 50000,
                'stok'        => 100,
                'berat'       => 0.5,
                'foto'        => 'default.jpg',
            ]
        );

        Produk::firstOrCreate(
            ['nama_produk' => 'Combro Pedas'],
            [
                'kategori_id' => $berat->id,
                'user_id'     => $adminId,
                'status'      => 1,
                'detail'      => 'Combro pedas khas Jawa Barat',
                'harga'       => 20000,
                'stok'        => 50,
                'berat'       => 0.3,
                'foto'        => 'default.jpg',
            ]
        );
    }
}