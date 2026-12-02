<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;

class DataContohSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'email' => 'sari@example.com',
                'nama' => 'Sari Dewi',
                'umkm' => [
                    'nama_usaha' => 'Sambal Pecel Bu Dewi',
                    'slug' => 'sambal-pecel-bu-dewi',
                    'deskripsi' => 'Sambal pecel dan bumbu kacang rumahan khas Lumajang.',
                    'alamat' => 'Jl. Panglima Sudirman No. 5, Lumajang',
                    'kecamatan' => 'Lumajang',
                    'latitude' => -8.1300,
                    'longitude' => 113.2200,
                    'no_whatsapp' => '081200000001',
                ],
                'produk' => [
                    ['kategori' => 'makanan', 'nama' => 'Sambal Pecel Original', 'slug' => 'sambal-pecel-original', 'harga' => 20000],
                    ['kategori' => 'makanan', 'nama' => 'Bumbu Kacang Pedas', 'slug' => 'bumbu-kacang-pedas', 'harga' => 18000],
                ],
                'jasa' => [],
            ],
            [
                'email' => 'andi@example.com',
                'nama' => 'Andi Pratama',
                'umkm' => [
                    'nama_usaha' => 'Lumajang Foto Studio',
                    'slug' => 'lumajang-foto-studio',
                    'deskripsi' => 'Jasa fotografi pernikahan, wisuda, dan produk.',
                    'alamat' => 'Jl. Gajah Mada No. 22, Lumajang',
                    'kecamatan' => 'Lumajang',
                    'latitude' => -8.1350,
                    'longitude' => 113.2250,
                    'no_whatsapp' => '081200000002',
                ],
                'produk' => [],
                'jasa' => [
                    ['kategori' => 'jasa-fotografi', 'nama' => 'Foto Wisuda', 'slug' => 'foto-wisuda', 'harga_mulai' => 250000],
                    ['kategori' => 'jasa-fotografi', 'nama' => 'Foto Produk UMKM', 'slug' => 'foto-produk-umkm', 'harga_mulai' => 150000],
                ],
            ],
            [
                'email' => 'rina@example.com',
                'nama' => 'Rina Safitri',
                'umkm' => [
                    'nama_usaha' => 'Rina Craft dan Dekor',
                    'slug' => 'rina-craft-dan-dekor',
                    'deskripsi' => 'Kerajinan anyaman bambu dan dekorasi acara.',
                    'alamat' => 'Jl. Dr. Soetomo No. 8, Lumajang',
                    'kecamatan' => 'Tempeh',
                    'latitude' => -8.1500,
                    'longitude' => 113.2000,
                    'no_whatsapp' => '081200000003',
                ],
                'produk' => [
                    ['kategori' => 'kerajinan-tangan', 'nama' => 'Tas Anyaman Bambu', 'slug' => 'tas-anyaman-bambu', 'harga' => 85000],
                ],
                'jasa' => [
                    ['kategori' => 'dekorasi-acara', 'nama' => 'Dekorasi Lamaran', 'slug' => 'dekorasi-lamaran', 'harga_mulai' => 1500000],
                ],
            ],
        ];

        foreach ($data as $item) {
            $user = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['nama'],
                    'password' => 'password123',
                    'no_hp' => $item['umkm']['no_whatsapp'],
                ]
            );

            $umkm = Umkm::firstOrCreate(
                ['slug' => $item['umkm']['slug']],
                $item['umkm'] + ['user_id' => $user->id]
            );

            foreach ($item['produk'] as $p) {
                $umkm->produks()->firstOrCreate(
                    ['slug' => $p['slug']],
                    [
                        'kategori_id' => Kategori::where('slug', $p['kategori'])->value('id'),
                        'nama' => $p['nama'],
                        'deskripsi' => 'Produk lokal Lumajang.',
                        'harga' => $p['harga'],
                    ]
                );
            }

            foreach ($item['jasa'] as $j) {
                $umkm->jasas()->firstOrCreate(
                    ['slug' => $j['slug']],
                    [
                        'kategori_id' => Kategori::where('slug', $j['kategori'])->value('id'),
                        'nama' => $j['nama'],
                        'deskripsi' => 'Jasa dari pelaku usaha lokal Lumajang.',
                        'harga_mulai' => $j['harga_mulai'],
                    ]
                );
            }
        }
    }
}