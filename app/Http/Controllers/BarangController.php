<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StockHistory;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $stockHistories = StockHistory::with('barang')->get();
        // $barang = Barang::findOrFail($id);
        $barangs = Barang::all();
        return view('barang.index', compact('barangs', 'stockHistories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'ukuran' => 'required|string'
        ]);

        // Generate kd_produk
        $prefix = strtoupper(substr($request->nama_produk, 0, 3));
        $lastBarang = Barang::where('kd_produk', 'like', "$prefix%")->orderBy('kd_produk', 'desc')->first();
        $nextNumber = $lastBarang ? intval(substr($lastBarang->kd_produk, -4)) + 1 : 1;
        $kd_produk = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        Barang::create([
            'kd_produk' => $kd_produk,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'ukuran' => $request->ukuran
        ]);

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan');
    }

    public function show($id)
    {
        // Cari barang berdasarkan ID
        $barang = Barang::findOrFail($id);

        // Kembalikan view dengan membawa data barang
        return view('barang.detail', compact('barang'));
    }


    public function edit($id) {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    // Handle the update request
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'ukuran' => 'required|string',
        ]);

        $barang = Barang::findOrFail($id);

        // Update the kd_produk if nama_produk changes
        if ($barang->nama_produk !== $request->nama_produk) {
            $prefix = strtoupper(substr($request->nama_produk, 0, 3));
            $lastBarang = Barang::where('kd_produk', 'like', "$prefix%")
                ->orderBy('kd_produk', 'desc')
                ->first();

            $nextNumber = $lastBarang ? intval(substr($lastBarang->kd_produk, -4)) + 1 : 1;
            $barang->kd_produk = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        }

        $barang->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'ukuran' => $request->ukuran,
        ]);

        return redirect()->back()->with('success', 'Barang berhasil diperbarui');
    }


    public function destroy($id)
    {
        Barang::destroy($id);
        return redirect()->back()->with('success', 'Barang berhasil dihapus');
    }
}