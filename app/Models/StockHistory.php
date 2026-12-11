<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    use HasFactory;
    protected $table = 'stock_history'; // Create this table in your database
    protected $fillable = [
        'barang_id',
        'jumlah_pengurangan',
        'stok_awal',
        'stok_akhir',
        'tanggal_pengurangan',
        'alasan'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
