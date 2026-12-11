<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenguranganStok extends Model
{
    use HasFactory;
    protected $table = 'pengurangan_stoks';

    protected $fillable = ['barang_id', 'jumlah_pengurangan', 'tanggal_pengurangan', 'alasan'];

public function barang()
{
    return $this->belongsTo(Barang::class);
}

}
