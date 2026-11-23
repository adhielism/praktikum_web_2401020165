<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori; // Tambahkan ini

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::firstOrCreate(['nama' => 'Pemrograman']);
        Kategori::firstOrCreate(['nama' => 'Basis Data']);
    }
}