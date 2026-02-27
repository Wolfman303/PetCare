<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Transactions Section -->
    <section id="transactions-section" class="space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="text-2xl font-bold text-gray-900">Riwayat Transaksi</h2>
            <div class="flex gap-3 w-full sm:w-auto">
                <div class="relative flex-1 sm:w-64">
                    <input type="text" placeholder="Cari transaksi..." class="w-full pl-10 bg-white pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
                <button class="flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <i class="fas fa-filter mr-2"></i> Filter
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    @foreach ($transaksis as $transaksi)
                    <tbody id="transactions-table" class="bg-white divide-y divide-gray-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $transaksi->id }}</div>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $transaksi->created_at }}</div>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $transaksi->pelanggan }}</div>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $transaksi->jenis  === 'Produk' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'}}">
                                {{ $transaksi->jenis }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="text-sm text-gray-900">Rp{{ number_format($transaksi->total, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="text-indigo-600 hover:text-indigo-900">Detail</button>
                        </td>
                    </tbody>
                    @endforeach
                </table>
            </div>
        </div>

        {{-- <div class="fixed bottom-0 sm:bottom-6 mr-4 sm:right-6"> --}}
        <div class="sticky bottom-0 sm:bottom-6 sm:right-6">
            <div class="flex sm:place-content-end gap-4">
                <div class="flex gap-3 w-full sm:w-auto">
                    <button id="buy-product-btn" class="flex items-center justify-center px-4 text-lg py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fas fa-box-open mr-2"></i> Beli Produk
                    </button>
                    <button id="buy-layanan-btn" class="flex items-center justify-center px-4 text-lg py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                        <i class="fas fa-spa mr-2"></i> Sewa Layanan
                    </button>
                </div>
            </div>
        </div>

        <x-modal.transaksi :customers="$customers" :products="$products" :layanans="$layanans"></x-modal>

        @if(session('transaksi_success'))
            <script>
                alert("{{ session('transaksi_success') }}");
                hideModal('transaksi'); // Menutup modal jika produk berhasil ditambahkan
            </script>
        @endif

        @if(session('transaksi_failed'))
            <script>
                alert("{{ session('transaksi_failed') }}");
            </script>
        @endif

    </section>

</x-layout>