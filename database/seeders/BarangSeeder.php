<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataBarang = [
            [
                'kd_produk' => 'BRG001',
                'nama_produk' => 'Kaos Polos',
                'harga' => 50000.00,
                'stok' => 100,
                'ukuran' => 'M',
            ],
            [
                'kd_produk' => 'BRG002',
                'nama_produk' => 'Celana Jeans',
                'harga' => 150000.00,
                'stok' => 50,
                'ukuran' => 'L',
            ],
            [
                'kd_produk' => 'BRG003',
                'nama_produk' => 'Jaket Hoodie',
                'harga' => 250000.00,
                'stok' => 30,
                'ukuran' => 'XL',
            ],
        ];

        foreach($dataBarang as $key => $val) {
            Barang::create($val);
        }
    }
}
