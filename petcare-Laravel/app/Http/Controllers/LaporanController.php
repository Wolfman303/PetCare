<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function laporanKeuangan()
    {
        $customers = Pelanggan::all();
        $transaksis = Transaksi::orderBy('created_at', 'desc')->get(); // Tanpa map(), karena sudah di model
        
        $totalBulanIni = Transaksi::whereMonth('created_at', Carbon::now()->month)
                                  ->whereYear('created_at', Carbon::now()->year)
                                  ->sum('total');

        $startDate = Carbon::now()->startOfMonth()->format('d/m/Y');
        $endDate = Carbon::now()->endOfMonth()->format('d/m/Y');
        $title = "Laporan Keuangan";

        return view('laporan', compact('customers', 'transaksis', 'totalBulanIni', 'startDate', 'endDate', 'title'));
    }
}