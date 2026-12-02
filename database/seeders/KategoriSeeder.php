<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Makanan', 'slug' => 'makanan', 'tipe' => 'produk'],
            ['nama' => 'Minuman', 'slug' => 'minuman', 'tipe' => 'produk'],
            ['nama' => 'Kerajinan Tangan', 'slug' => 'kerajinan-tangan', 'tipe' => 'produk'],
            ['nama' => 'Jasa Fotografi', 'slug' => 'jasa-fotografi', 'tipe' => 'jasa'],
            ['nama' => 'Katering', 'slug' => 'katering', 'tipe' => 'jasa'],
            ['nama' => 'Desain Grafis', 'slug' => 'desain-grafis', 'tipe' => 'jasa'],
            ['nama' => 'Dekorasi Acara', 'slug' => 'dekorasi-acara', 'tipe' => 'jasa'],
        ];

        foreach ($data as $item) {
            Kategori::updateOrCreate(
                ['slug' => $item['slug']],
                ['nama' => $item['nama'], 'tipe' => $item['tipe']]
            );
        }
    }
}