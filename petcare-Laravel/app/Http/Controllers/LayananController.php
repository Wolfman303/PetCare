<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'name' => 'required|string',
            'durasi' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string'
        ]);

        // Simpan ke database
        Layanan::create($validatedData);

        // Redirect kembali ke halaman utama dengan pesan sukses
        return redirect()->back()->with([
            'layanan_success' => 'Layanan berhasil ditambahkan!',
            'modal_closed' => true
        ]);
    }

    public function destroy($id)
    {
        $product = Layanan::findOrFail($id); // Cari produk berdasarkan ID
        $product->delete(); // Hapus data dari database

        return redirect()->back()->with('Layanan_success', 'Layanan berhasil dihapus!');
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'durasi' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string'
        ]);

        $layanan = Layanan::findOrFail($id);
        $layanan->update($validatedData);

        return redirect()->back()->with('layanan_success', 'Layanan berhasil diperbarui!');
    }
}
