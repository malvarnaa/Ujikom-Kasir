<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    protected $fillable = [
        'no_transaksi',
        'tgl_transaksi',
        'pembayaran_id',
        'total_bayar',
        'kembalian',
        'uang_pembeli',
    ];

    public function transaksiBarang()
    {
        return $this->hasMany(TransaksiBarang::class);
    }
    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }
    public function barangs()
    {
        return $this->belongsToMany(Barang::class, 'transaksi_barangs', 'transaksi_id', 'barang_id')
                    ->withPivot('qty', 'subtotal'); // Jika ada kolom tambahan di tabel pivot
    }
    
}