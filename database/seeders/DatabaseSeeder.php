<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PrintCategory;
use App\Models\PaperMaterial;
use App\Models\PrintProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Percetakan',
            'email'    => 'admin@percetakan.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'no_hp'    => '081234567890',
        ]);

        User::create([
            'name'     => 'Anisa Herviana',
            'email'    => 'anisa@percetakan.test',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'no_hp'    => '089876543210',
        ]);

        $catOffset = PrintCategory::create([
            'nama_kategori'  => 'Cetak Offset',
            'tipe_kalkulasi' => 'offset',
            'deskripsi'      => 'Cetak massal brosur, buku, dan kemasan menggunakan plat cetak.'
        ]);

        $catLarge = PrintCategory::create([
            'nama_kategori'  => 'Large Format / Outdoor',
            'tipe_kalkulasi' => 'large_format',
            'deskripsi'      => 'Cetak spanduk, baliho, X-banner dihitung per meter persegi.'
        ]);

        $catDigital = PrintCategory::create([
            'nama_kategori'  => 'Digital Printing A3+',
            'tipe_kalkulasi' => 'digital',
            'deskripsi'      => 'Cetak cepat satuan/lembaran kartu nama, stiker, poster.'
        ]);

        PaperMaterial::create(['nama_bahan' => 'Art Paper 150gr', 'harga_per_unit' => 1200, 'stok_tersedia' => 5000, 'satuan' => 'lembar']);
        PaperMaterial::create(['nama_bahan' => 'Art Carton 260gr', 'harga_per_unit' => 3500, 'stok_tersedia' => 2000, 'satuan' => 'lembar']);
        PaperMaterial::create(['nama_bahan' => 'Flexi China 280gr', 'harga_per_unit' => 25000, 'stok_tersedia' => 300, 'satuan' => 'meter']);
        PaperMaterial::create(['nama_bahan' => 'Flexi Korea 440gr', 'harga_per_unit' => 45000, 'stok_tersedia' => 150, 'satuan' => 'meter']);
        PaperMaterial::create(['nama_bahan' => 'Stiker Vinyl Glossy A3+', 'harga_per_unit' => 7500, 'stok_tersedia' => 1000, 'satuan' => 'lembar']);

        PrintProduct::create(['category_id' => $catOffset->id, 'nama_produk' => 'Brosur Promosi Lipat 3', 'harga_dasar' => 150000, 'minimal_order' => 500]);
        PrintProduct::create(['category_id' => $catLarge->id, 'nama_produk' => 'Spanduk / Banner Outdoor', 'harga_dasar' => 0, 'minimal_order' => 1]);
        PrintProduct::create(['category_id' => $catDigital->id, 'nama_produk' => 'Kartu Nama / Stiker Label A3+', 'harga_dasar' => 0, 'minimal_order' => 5]);
    }
}
