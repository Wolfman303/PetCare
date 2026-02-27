<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Product;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function stock() {
        $title = 'Dashboard';
        $products = Product::all();
        $layanans = Layanan::all();
        $transaksi = Transaksi::orderBy('created_at', 'desc')->get(); // Transaksi terbaru dulu
        $latestTransactions = $transaksi->take(5); // Batasi tampilan hanya untuk 5 terbaru
        $todayTransactions = Transaksi::whereDate('created_at', now()->toDateString())->count();
        $lowStockProducts = Product::where('stok', '<', 10)
            ->orderBy('stok', 'asc') // Urutkan dari stok paling kecil ke terbesar
            ->take(4) // Ambil hanya 4 produk pertama
            ->get();
        
        return view('dashboard', compact('title', 'products', 'lowStockProducts', 'layanans', 'transaksi', 'latestTransactions', 'todayTransactions'));
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id); // Cari produk berdasarkan ID
        $product->delete(); // Hapus data dari database

        return redirect()->back()->with('success', 'Produk berhasil dihapus!');
    }

    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'name' => 'required|string',
            'kategori' => 'required|string',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string'
        ]);

        // Simpan ke database
        Product::create($validatedData);

        // Redirect kembali ke halaman utama dengan pesan sukses
        return redirect()->back()->with([
            'product_success' => 'Produk berhasil ditambahkan!',
            'modal_closed' => true
        ]);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'kategori' => 'required|string',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string'
        ]);

        $product = Product::findOrFail($id);
        $product->update($validatedData);

        return redirect()->back()->with('product_success', 'Produk berhasil diperbarui!');
    }
}
