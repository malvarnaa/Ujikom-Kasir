<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\TransaksisController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', function() {
    return redirect('/login');
});


Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/login', [LoginController::class, 'admin'])->name('page.login');
Route::post('/login', [LoginCOntroller::class, 'login'])->name('page.login');

Route::middleware(['guest'])->group(function () {

});

Route::middleware(['auth', 'userAkses:admin,kasir,owner'])->group(function ()  {
    Route::get('/data-barang', [BarangController::class, 'index'])->name('data-barang');
    Route::get('/data-barang/detail', [BarangController::class, 'showStockHistory'])->name('barang.showStockHistory');


});

Route::middleware(['auth', 'userAkses:admin,owner'])->group(function () {
    Route::get('/data-kasir', [UserController::class, 'index'])->name('user.index');
});

Route::middleware(['auth', 'userAkses:admin,kasir'])->group(function () {
    Route::get('/transaksi', [TransaksisController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create', [TransaksisController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi/tambahBarang', [TransaksisController::class, 'tambahBarang'])->name('transaksi.tambahBarang');
    Route::post('/transaksi/store', [TransaksisController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/show/{id}', [TransaksisController::class, 'show'])->name('transaksi.show');
    Route::get('/transaksi/history', [TransaksisController::class, 'history'])->name('transaksi.history');
    Route::get('/transaksi/generatePDF', [TransaksisController::class, 'generatePDF'])->name('transaksi.generatePDF');
    Route::get('/transaksi/downloadPDF', [TransaksisController::class, 'downloadPDF'])->name('transaksi.downloadPDF');
    Route::get('/transaksi/downloadStruk/{id}', [TransaksisController::class, 'downloadStruk'])->name('transaksi.downloadStruk');
    Route::get('/transaksi/struk/{id}', [TransaksisController::class, 'cetakStruk'])->name('transaksi.struk');
    Route::delete('/transaksi/destroy/{id}', [TransaksisController::class, 'destroy'])->name('transaksi.destroy');
    Route::get('/transaksis/export-pdf', [TransaksisController::class, 'exportPDF'])->name('transaksi.export-pdf');
});
Route::middleware(['auth', 'userAkses:admin'])->group(function ()  {
    Route::get('/dashboard/admin', [AdminController::class, 'adminDashboard'])->name('dashboard.admin');

    Route::post('/data-barang/store', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/data-barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::get('/data-barang/show/{id}', [BarangController::class, 'show'])->name('barang.show');
    Route::get('/data-barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/data-barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/data-barang/destroy/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
    
    Route::post('/users/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
    Route::get('/users/{id}/editData', [UserController::class, 'editData'])->name('user.editData');
    Route::put('/users/{id}/update', [UserController::class, 'update'])->name('user.update');
    Route::delete('/users/destroy/{id}', [UserController::class, 'destroy'])->name('user.destroy');

    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pembayaran/store', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/{id}/edit', [PembayaranController::class, 'edit'])->name('pembayaran.edit');
    Route::get('/pembayaran/{id}/edit-api', [PembayaranController::class, 'editApi'])->name('pembayaran.edit-api');
    Route::put('/pembayaran/{id}/update', [PembayaranController::class, 'update'])->name('pembayaran.update');
    Route::delete('/pembayaran/destroy/{id}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
});

Route::middleware(['auth', 'userAkses:kasir'])->group(function ()  {
    Route::get('/dashboard/kasir', [AdminController::class, 'kasirDashboard'])->name('dashboard.kasir');
});

Route::middleware(['auth', 'userAkses:owner'])->group(function ()  {
    Route::get('/dashboard/owner', [AdminController::class, 'ownerDashboard'])->name('dashboard.owner');

});