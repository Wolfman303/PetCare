<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Dashboard Section -->
    <section id="dashboard-section" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Produk</p>
                        <h3 id="total-products" class="mt-1 text-2xl font-semibold text-gray-900">{{ $products->count() }}</h3>
                    </div>
                    <div class="py-4 px-3 rounded-lg flex justify-center bg-indigo-50 text-indigo-600">
                        <i class="fas fa-box-open text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Layanan</p>
                        <h3 id="total-services" class="mt-1 text-2xl font-semibold text-gray-900">{{ $layanans->count() }}</h3>
                    </div>
                    <div class="py-4 px-3 rounded-lg flex justify-center bg-green-50 text-green-600">
                        <i class="fas fa-spa text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Transaksi Hari Ini</p>
                        <h3 id="today-transactions" class="mt-1 text-2xl font-semibold text-gray-900">{{ number_format($todayTransactions, 0, ',', '.') }}</h3>
                    </div>
                    <div class="py-4 px-3 rounded-lg flex justify-center bg-blue-50 text-blue-600">
                        <i class="fas fa-receipt text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Pendapatan</p>
                        <h3 id="total-income" class="mt-1 text-2xl font-semibold text-gray-900">Rp{{ number_format($transaksi->sum('total'), 0, ',', '.') }}</h3>
                    </div>
                    <div class="py-4 px-3 rounded-lg flex justify-center bg-purple-50 text-purple-600">
                        <i class="fas fa-wallet text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Transaksi Terakhir</h2>
                    <a href="/transaksi" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            </tr>
                        </thead>
                        @foreach ($latestTransactions as $trans)
                        <tbody id="recent-transactions" class="bg-white divide-y divide-gray-200">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $trans->id }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm text-gray-500">{{ $trans->created_at }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm text-gray-500">Rp{{ number_format($trans->total, 0, ',', '.') }}</td>
                        </tbody>
                        @endforeach
                    </table>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Produk Stok Rendah</h2>
                    <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Lihat Semua</a>
                </div>
                <div class="space-y-4">
                    <div id="low-stock-products">
                        @foreach($lowStockProducts as $product)
                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg mb-0.5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                        <i class="fas fa-exclamation text-yellow-500"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                        <p class="text-sm text-gray-500">Stok: {{ $product->stok }}</p>
                                    </div>
                                </div>
                                <button class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Restok</button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layout>