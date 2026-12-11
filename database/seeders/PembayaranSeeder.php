<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataJenisPembayaran = [
            [
                'nama_pembayaran' => 'Cash',
                'metode_pembayaran' => 'Tunai',
            ],
            [
                'nama_pembayaran' => 'Debit Card',
                'metode_pembayaran' => 'Non-Tunai',
            ],
            [
                'nama_pembayaran' => 'E-Wallet',
                'metode_pembayaran' => 'Non-Tunai',
            ],
        ];

        foreach($dataJenisPembayaran as $key => $val) {
            Pembayaran::create($val);
        }
    }
}
