<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
            'nameHewan' => 'required|string',
            'jenisHewan' => 'required|string',
            'kontak' => 'required|string|max:15',
            'transaksi' => 'nullable|integer|min:0'
        ]);

        // Simpan ke database
        Pelanggan::create($validatedData);

        // Redirect kembali ke halaman utama dengan pesan sukses
        return redirect()->back()->with([
            'pelanggan_success' => 'Pelanggan berhasil ditambahkan!',
            'modal_closed' => true
        ]);
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id); // Cari produk berdasarkan ID
        $pelanggan->delete(); // Hapus data dari database

        return redirect()->back()->with('Pelanggan_success', 'Pelanggan berhasil dihapus!');
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
            'nameHewan' => 'required|string',
            'jenisHewan' => 'required|string',
            'kontak' => 'required|string|max:15',
            'transaksi' => 'nullable|integer|min:0'
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($validatedData);

        return redirect()->back()->with('pelanggan_success', 'Pelanggan berhasil diperbarui!');
    }
}
