<?php

namespace App\Http\Controllers;

use App\Models\barang;

use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\TransaksiBarang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class TransaksisController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['pembayaran', 'transaksiBarang.barang'])->orderBy('created_at', 'desc')->paginate(5);
        return view('transaksis.index',[
            'title' => 'Entri Transaksi',
            'transaksis' => $transaksis
        ]);
    }

    public function history()
    {
        $transaksis = Transaksi::with(['pembayaran', 'transaksiBarang.barang'])->orderBy('created_at', 'desc')->paginate(5);
        return view('transaksis.riwayat', [
            'title' => 'History Order',
            'transaksis' => $transaksis
        ]);
    }


    public function create()
    {
        $title = 'Entry Transaksi';
        $today = now()->format('Y-m-d');
    
        if (session('last_transaction_date') !== $today) {
            session()->put('transaction_counter', 0); // Reset counter jika hari berganti
            session()->put('last_transaction_date', $today);
        }
    
        $counter = session()->increment('transaction_counter', 1);
        $noTransaksi = 'NT-' . now()->format('ymd') . str_pad($counter, 2, '0', STR_PAD_LEFT);
    
        $pembayarans = Pembayaran::all();
        $barangs = Barang::all();
    
        return view('transaksis.create', compact('pembayarans', 'barangs', 'noTransaksi', 'title'));
    }    


    public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'tgl_transaksi' => 'required|date',
        'pembayaran_id' => 'required',
        'barang_id' => 'required|array|min:1',
        'barang_id.*' => 'required|exists:barang,id',
        'qty' => 'required|array|min:1',
        'qty.*' => 'required|integer|min:1',
        'uang_pembeli' => 'required|numeric|min:0', // Pastikan uang_pembeli ada di input
    ]);

    // Generate nilai no_transaksi yang unik di backend
    do {
        $noTransaksi = 'NT-' . date('ymd') . mt_rand(100, 999);
    } while (DB::table('transaksi')->where('no_transaksi', $noTransaksi)->exists());

    // Total bayar yang akan dihitung berdasarkan barang yang dibeli
    $total_bayar = 0;

    // Menyimpan transaksi pertama
    $transaksi = Transaksi::create([
        'no_transaksi' => $noTransaksi, // Gunakan no_transaksi dari generator
        'tgl_transaksi' => $request->tgl_transaksi,
        'pembayaran_id' => $request->pembayaran_id,
        'total_bayar' => $total_bayar,  // Total bayar masih 0 saat transaksi pertama dibuat
        'uang_pembeli' => $request->uang_pembeli,
        'kembalian' => 0,  // Kembalian dihitung setelah total_bayar diperbarui
    ]);

    // Mengambil data barang_id dan qty dari request
    $barangIds = $request->input('barang_id');
    $qtys = $request->input('qty');

    foreach ($barangIds as $index => $barangId) {
        $barang = Barang::find($barangId);
    
        // Pastikan harga barang ditemukan
        if (!$barang || !$barang->harga) {
            return redirect()->back()->withErrors("Harga untuk barang {$barang->nama_produk} tidak ditemukan.");
        }
    
        $harga = $barang->harga;
        $qty = $qtys[$index];
    
        // Validasi stok
        if ($barang->stok < $qty) {
            return redirect()->back()->withErrors("Stok barang {$barang->nama_produk} tidak mencukupi.");
        }
    
        // Menghitung subtotal untuk barang yang dibeli
        $subtotal = $harga * $qty;
    
        // Update total bayar
        $total_bayar += $subtotal;
    
        // Mengurangi stok barang
        $barang->stok -= $qty;
        $barang->save();
    
        // Cek apakah barang yang sama sudah ada di transaksi
        $existingBarang = TransaksiBarang::where('transaksi_id', $transaksi->id)
                                        ->where('barang_id', $barangId)
                                        ->first();
    
        if ($existingBarang) {
            // Jika barang sudah ada, update hanya qty-nya tanpa kalikan subtotal
            $existingBarang->qty += $qty; // Tambahkan qty yang baru
            $existingBarang->subtotal = $harga * $existingBarang->qty; // Update subtotal berdasarkan qty yang baru
            $existingBarang->save();
        } else {
            // Jika barang belum ada, tambahkan barang baru ke transaksi_barang
            TransaksiBarang::create([
                'transaksi_id' => $transaksi->id,
                'barang_id' => $barangId,
                'qty' => $qty,
                'subtotal' => $subtotal, // Menggunakan subtotal yang sudah dihitung
            ]);
        }
    }
    

    // Update total bayar pada transaksi
    $transaksi->total_bayar = $total_bayar;
    // Menghitung kembalian
    $transaksi->kembalian = $request->uang_pembeli - $total_bayar;
    $transaksi->save();

    // Redirect setelah transaksi berhasil disimpan
    return redirect()->route('transaksi.struk', ['id' => $transaksi->id])->with('success', 'Transaksi berhasil disimpan.');}

    




    public function show($id)
    {
        // Memastikan data transaksi ada dan memiliki relasi 'transaksiBarang' dan 'pembayaran'
        $transaksi = Transaksi::with('transaksiBarang.barang', 'pembayaran')->find($id);
    
        // Cek apakah data transaksi ditemukan
        if (!$transaksi) {
            // Jika transaksi tidak ditemukan, kirimkan response error atau redirect
            return redirect()->route('transaksi.index')->with('error', 'Transaksi tidak ditemukan');
        }
    
        // Kirim data transaksi ke view
        return view('transaksis.detail', [
            'title' => 'Detail Transaksi',
            'transaksi' => $transaksi
        ]);
    }
    

    public function destroy(Transaksi $transaksi, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        // Redirect back to konsumen list with a success message
        return redirect()->route('transaksi.index')->with('success', 'Data berhasil dihapus!');
    }

    public function generatePDF(Request $request)
    {
        // Validasi input tanggal
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);
    
        // Filter data berdasarkan tanggal
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
    
        $transaksis = Transaksi::with(['pembayaran', 'transaksiBarang.barang'])
            ->whereBetween('tgl_transaksi', [$fromDate, $toDate])
            ->get();
    
        // Buat file PDF menggunakan view laporan
        $pdf = Pdf::loadView('transaksis.pdf', compact('transaksis', 'fromDate', 'toDate'));
    
        // Beri nama file PDF yang spesifik
        $fileName = "laporan-transaksi-{$fromDate}-to-{$toDate}.pdf";
    
        // Unduh file PDF
        return $pdf->download($fileName);
    }

    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with(['transaksiBarang.barang', 'pembayaran'])->findOrFail($id);    
        // Pastikan transaksi ditemukan
        if (!$transaksi) {
            return redirect()->route('transaksi.index')->with('error', 'Transaksi tidak ditemukan');
        }
    
        return view('transaksis.struk', compact('transaksi'));
    }

    public function downloadStruk($id)
    {
        // Ambil data transaksi berdasarkan ID dengan relasi transaksiBarang dan pembayaran
        $transaksi = Transaksi::with(['transaksiBarang.barang', 'pembayaran'])->findOrFail($id);

        // Pastikan data transaksi ditemukan
        if (!$transaksi) {
            return redirect()->route('transaksi.index')->with('error', 'Transaksi tidak ditemukan');
        }

        // Generate file PDF menggunakan view 'transaksis.struk-pdf'
        $pdf = Pdf::loadView('transaksis.struk-pdf', compact('transaksi'));

        // Nama file PDF yang akan diunduh
        $fileName = "struk-transaksi-{$transaksi->no_transaksi}.pdf";

        // Kembalikan response untuk mendownload file PDF
        return $pdf->download($fileName);
    }


    public function downloadPDF($id)
    {
        $transaksi = Transaksi::with(['transaksiBarang.barang', 'pembayaran'])->findOrFail($id);

        $pdf = Pdf::loadView('transaksi.struk-pdf', compact('transaksi'));
        $fileName = "struk-transaksi-{$transaksi->no_transaksi}.pdf";

        return $pdf->download($fileName);
    }

    

}