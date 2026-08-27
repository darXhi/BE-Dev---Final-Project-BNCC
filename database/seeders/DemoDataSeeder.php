<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Spec: "buatlah minimal satu kategori barang dengan barang yang
     * diinput" - seed at least one category that already has items.
     */
    public function run(): void
    {
        $makanan = Category::firstOrCreate(['nama_kategori' => 'Makanan']);
        $minuman = Category::firstOrCreate(['nama_kategori' => 'Minuman']);

        Barang::firstOrCreate(
            ['nama_barang' => 'Bakmie Ayam Spesial'],
            ['category_id' => $makanan->id, 'harga' => 25000, 'jumlah' => 50, 'foto' => null]
        );

        Barang::firstOrCreate(
            ['nama_barang' => 'Nasi Goreng Kampung'],
            ['category_id' => $makanan->id, 'harga' => 22000, 'jumlah' => 30, 'foto' => null]
        );

        Barang::firstOrCreate(
            ['nama_barang' => 'Es Teh Manis Segar'],
            ['category_id' => $minuman->id, 'harga' => 8000, 'jumlah' => 100, 'foto' => null]
        );

        Barang::firstOrCreate(
            ['nama_barang' => 'Kopi Susu Gula Aren'],
            ['category_id' => $minuman->id, 'harga' => 18000, 'jumlah' => 0, 'foto' => null]
        );
    }
}
