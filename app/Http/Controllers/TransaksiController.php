<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\TransaksiBarang;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function create()
    {
        $barangs = Barang::all();
        $pembayarans = Pembayaran::all();
        return view('transaksi.create', compact('barangs', 'pembayarans'));
    }

    public function store(Request $request)
    {
        // Validasi dan simpan transaksi
        $request->validate([
            'nama_pembeli' => 'required',
            'pembayaran_id' => 'required',
            'jumlah_bayar' => 'required|numeric',
            'barang' => 'required|array',
            'qty' => 'required|array',
        ]);

        // Buat kode transaksi
        $kode_transaksi = 'TRX' . str_pad((Transaksi::count() + 1), 4, '0', STR_PAD_LEFT) . 'M';

        // Hitung total harga
        $total_harga = 0;

        foreach ($request->barang as $key => $barang_id) {
            $barang = Barang::find($barang_id);
            $qty = $request->qty[$key];
            $subtotal = $barang->harga_barang * $qty;
            $total_harga += $subtotal;

            // Kurangi stok
            $barang->decrement('stok', $qty);
        }

        // Simpan transaksi
        $transaksi = Transaksi::create([
            'kode_transaksi' => $kode_transaksi,
            'nama_pembeli' => $request->nama_pembeli,
            'total_harga' => $total_harga,
            'pembayaran_id' => $request->pembayaran_id,
            'jumlah_bayar' => $request->jumlah_bayar,
            'kembalian' => $request->jumlah_bayar - $total_harga,
        ]);

        // Simpan transaksi barang
        foreach ($request->barang as $key => $barang_id) {
            $qty = $request->qty[$key];
            $subtotal = Barang::find($barang_id)->harga_barang * $qty;

            TransaksiBarang::create([
                'transaksi_id' => $transaksi->id,
                'barang_id' => $barang_id,
                'qty' => $qty,
                'subtotal' => $subtotal,
            ]);
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan');
    }
}