<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="max-w-5xl mx-auto bg-white shadow-sm rounded-xl p-6">
        <!-- Header -->
        <div class="flex justify-between">
            <h2 class="text-2xl font-semibold text-gray-800">Laporan Keuangan</h2>
            <h2 class="text-2xl font-semibold text-gray-800">{{ $startDate }} - {{ $endDate }}</h2>
        </div>

        <!-- Ringkasan Keuangan -->
        <div class="mt-6 grid grid-cols-3 gap-4 text-white">
            <div class="bg-green-500 p-4 rounded-lg">
                <p class="text-sm">Total Pendapatan</p>
                <h3 class="text-xl font-bold">Rp {{ number_format($transaksis->sum('total'), 0, ',', '.') }}</h3>
            </div>
            <div class="bg-blue-500 p-4 rounded-lg">
                <p class="text-sm">Total Pelanggan</p>
                <h3 class="text-xl font-bold">{{ $customers->count() }} Orang</h3>
            </div>
            <div class="bg-yellow-500 p-4 rounded-lg">
                <p class="text-sm">Transaksi Bulan Ini</p>
                <h3 class="text-xl font-bold">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Produk & Layanan Paling Laris -->
        {{-- <div class="mt-6 grid grid-cols-2 gap-4 text-white">
            <div class="bg-purple-500 p-4 rounded-lg">
                <p class="text-sm">Produk Terlaris</p>
                <h3 class="text-xl font-bold">Serum Wajah</h3>
            </div>
            <div class="bg-red-500 p-4 rounded-lg">
                <p class="text-sm">Layanan Terpopuler</p>
                <h3 class="text-xl font-bold">Perawatan Kulit</h3>
            </div>
        </div> --}}

        <!-- Tabel Transaksi -->
        <div class="mt-6">
            <h3 class="font-semibold text-gray-700">Detail Transaksi</h3>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full border-collapse bg-white divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-200 text-sm text-gray-700">
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Pelanggan</th>
                            <th class="p-3 text-left">Produk/Layanan</th>
                            <th class="p-3 text-left">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="text-base">

                        @foreach ( $transaksis as $transaksi)
                        <tr class="border-b">
                            <td class="p-3">{{ $transaksi->created_at }}</td>
                            <td class="p-3">{{ $transaksi->pelanggan }}</td>
                            <td class="p-3">{{ $transaksi->jenis }}</td>
                            <td class="p-3 text-green-500">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layout>