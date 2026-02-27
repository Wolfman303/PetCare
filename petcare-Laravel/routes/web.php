<?php

use App\Models\Layanan;
use App\Models\Product;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;

Route::get('/', [ProductController::class, 'stock']);

Route::get('/login', function () {
    return view('login');
});

Route::get('/produk', function () {
    return view('produk', ['title' => 'Produk', 'products' => Product::all()]);
});

Route::get('/layanan', function () {
    return view('layanan', ['title' => 'Layanan', 'layanans' => Layanan::all()]);
});

Route::get('/pelanggan', function () {
    return view('pelanggan', ['title' => 'Pelanggan', 'pelanggans' => Pelanggan::all()]);
});

Route::get('/laporan', [LaporanController::class, 'laporanKeuangan'])->name('laporan.keuangan');


// transaksi
Route::get('/transaksi', [TransaksiController::class, 'createTransaction'])->name('transaksi.create');
Route::post('/transaksi/store', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::post('/transaksi/service', [TransaksiController::class, 'service'])->name('transaksi.service');


// product
Route::post('/products', [ProductController::class, 'store'])->name('product.store');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('product.update');
Route::get('/produk/{id}', function ($id) {
    return response()->json(Product::find($id));
});


// layanan
Route::post('/layanans', [LayananController::class, 'store'])->name('layanan.store');
Route::delete('/layanans/{id}', [LayananController::class, 'destroy'])->name('layanan.destroy');
Route::put('/layanans/{id}', [LayananController::class, 'update'])->name('layanan.update');
Route::get('/layanan/{id}', function ($id) {
    return response()->json(Layanan::find($id));
});

// pelanggan
Route::post('/pelanggans', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::delete('/pelanggans/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
Route::put('/pelanggans/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
Route::get('/pelanggan/{id}', function ($id) {
    return response()->json(Pelanggan::find($id));
});