<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Tiket;
use Illuminate\Database\Seeder;
use App\Models\User;

class TiketSeeder extends Seeder
{
    public function run(): void
    {
        $alam = Kategori::create(['nama' => 'Wisata Alam']);
        $budaya = Kategori::create(['nama' => 'Wisata Budaya']);
        $hiburan = Kategori::create(['nama' => 'Hiburan']);

        Tiket::create(['kategori_id' => $budaya->id, 'nama' => 'Candi Borobudur', 'harga' => 50000, 'stok' => 100]);
        Tiket::create(['kategori_id' => $alam->id, 'nama' => 'Pantai Parangtritis', 'harga' => 10000, 'stok' => 200]);
        Tiket::create(['kategori_id' => $budaya->id, 'nama' => 'Keraton Yogyakarta', 'harga' => 15000, 'stok' => 150]);
        Tiket::create(['kategori_id' => $hiburan->id, 'nama' => 'Jogja Bay', 'harga' => 120000, 'stok' => 80]);
        Tiket::create(['kategori_id' => $alam->id, 'nama' => 'Gunung Merapi Tour', 'harga' => 350000, 'stok' => 30]);
    
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User Biasa',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);
    }
}