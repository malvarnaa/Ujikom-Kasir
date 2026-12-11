<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $title = 'Jenis Pembayaran';
        $pembayarans = Pembayaran::all();
        return view('pembayaran.index', compact('pembayarans', 'title'));
    }

    public function create()
    {
        return view('pembayaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pembayaran' => 'required',
            'metode_pembayaran' => 'required|in:Tunai,Non-Tunai', // Validasi untuk jenis pembayaran
        ]);

        Pembayaran::create($request->all());
        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran created successfully.');
    }

    public function edit($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        return view('pembayaran.edit', compact('pembayaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pembayaran' => 'required',
            'metode_pembayaran' => 'required|in:Tunai,Non-Tunai', // Validasi untuk jenis pembayaran
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update($request->all());
        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran updated successfully.');
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();
        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran deleted successfully.');
    }
}