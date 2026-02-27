<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Product;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function createTransaction()
    {
        $customers = Pelanggan::all();
        $products = Product::all();
        $layanans = Layanan::all();
        $transaksis = Transaksi::orderBy('created_at', 'desc')->get(); // Tambahkan transaksi
        return view('transaksi', compact('customers', 'products', 'layanans', 'transaksis'))
            ->with('title', 'Transaksi');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan' => 'required|string',
            'total' => 'required|integer|min:0',
            'product_id' => 'required|exists:products,id', // Pastikan produk yang dipilih valid
        ]);

        // Ambil produk yang dipilih
        $product = Product::findOrFail($request->product_id);

        // Periksa apakah stok mencukupi
        if ($product->stok > 0) {
            // Kurangi stok produk sebanyak 1
            $product->decrement('stok', 1);

            // Simpan transaksi ke database
            Transaksi::create([
                'pelanggan' => $request->pelanggan,
                'jenis' => "Produk",
                'total' => $request->total,
            ]);

            // Update kolom transaksi di tabel pelanggan
            Pelanggan::where('name', $request->pelanggan)->update([
                'transaksi' => DB::raw("COALESCE(transaksi, 0) + 1")
            ]);

            return redirect()->back()->with('transaksi_success', 'Transaksi berhasil!');
        } else {
            // Batalkan transaksi jika stok kosong
            return redirect()->back()->with('transaksi_failed', 'Transaksi gagal! Stok produk habis.');
        }
    }

    public function service(Request $request)
    {
        $request->validate([
            'pelanggan' => 'required|string',
            'total' => 'required|integer|min:0',
        ]);

        Transaksi::create([
            'pelanggan' => $request->pelanggan,
            'jenis' => "Layanan",
            'total' => $request->total,
        ]);

        // Update kolom transaksi di tabel pelanggan
        Pelanggan::where('name', $request->pelanggan)->update([
            'transaksi' => DB::raw("COALESCE(transaksi, 0) + 1")
        ]);

        return redirect()->back()->with('transaksi_success', 'Transaksi berhasil!');
    }
}
