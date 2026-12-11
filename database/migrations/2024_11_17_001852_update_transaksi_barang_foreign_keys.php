<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('transaksi_barang', function (Blueprint $table) {
            $table->dropForeign(['barang_id']); // Hapus foreign key lama
            $table->foreign('barang_id')->references('id')->on('barang')->onDelete('cascade'); // Tambahkan cascade
        });
    }
    
    public function down()
    {
        Schema::table('transaksi_barang', function (Blueprint $table) {
            $table->dropForeign(['barang_id']); // Hapus foreign key baru
            $table->foreign('barang_id')->references('id')->on('barang'); // Kembalikan foreign key lama
        });
    }
    
};
