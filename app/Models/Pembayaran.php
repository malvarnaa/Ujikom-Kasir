<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';
    protected $fillable = [
        'nama_pembayaran',
        'metode_pembayaran'
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'pembayaran_id');
    }
}