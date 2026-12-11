<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $fillable = [
        'kd_produk',
        'nama_produk',
        'ukuran',
        'harga',
        'stok',
    ];


    public function transaksis()
    {
        return $this->belongsToMany(Transaksi::class, 'transaksi_barangs', 'barang_id', 'transaksi_id');
    }
}