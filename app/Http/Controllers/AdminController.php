<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function adminDashboard()
    {
        $title = 'Beranda Admin';
        $totalBarang = Barang::count();
        $totalTransaksi = Transaksi::count();
        $totalPembayaran = Pembayaran::count(); 
        $totalKasir = User::where('role', 'kasir')->count();
        $transaksis = Transaksi::with(['pembayaran', 'transaksiBarang.barang'])->orderBy('created_at', 'desc')->paginate(5);

        return view('page.dashboard', compact('title', 'totalBarang', 'transaksis', 'totalTransaksi', 'totalPembayaran', 'totalKasir'));
    }

    public function kasirDashboard()
    {
        $title = 'Beranda Kasir';
        $totalTransaksi = Transaksi::count();
        $transaksis = Transaksi::with(['pembayaran', 'transaksiBarang.barang'])->orderBy('created_at', 'desc')->paginate(5);
        return view('page.dashboard', compact('title', 'transaksis', 'totalTransaksi'));
    }

    public function ownerDashboard()
    {
        $title = 'Beranda Pimpinan';
        $totalTransaksi = Transaksi::count();
        $transaksis = Transaksi::with(['pembayaran', 'transaksiBarang.barang'])->orderBy('created_at', 'desc')->paginate(5);
        return view('page.dashboard', compact('title', 'transaksis', 'totalTransaksi'));
    }
}
