<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Products Section -->
    <section id="products-section" class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <h2 class="text-2xl font-bold text-gray-900">Manajemen Produk</h2>
        <div class="flex gap-3 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-64">
                <input type="text" placeholder="Cari produk..." class="w-full pl-10 bg-white pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            <button id="add-product-btn" class="flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <i class="fas fa-plus mr-2"></i> Tambah
            </button>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                @foreach ($products as $product)
                <tbody id="products-table" class="bg-white divide-y divide-gray-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                <i class="fas fa-box text-indigo-500"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($product->deskripsi, 40, '...') }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            {{ $product->kategori === 'Makanan' ? 'bg-green-100 text-green-800' : 
                            ($product->kategori === 'Aksesoris' ? 'bg-blue-100 text-blue-800' : 
                            ($product->kategori === 'Vitamin' ? 'bg-purple-100 text-purple-800' : 
                            'bg-gray-100 text-gray-800')) }}">
                            
                            {{ $product->kategori === 'Makanan' ? 'Makanan' : 
                            ($product->kategori === 'Aksesoris' ? 'Aksesoris' :
                            ($product->kategori === 'Vitamin' ? 'Vitamin' : 'Lainnya')) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="text-sm text-gray-900">{{ $product->stok }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="text-sm text-gray-900">Rp{{ number_format($product->harga, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <button class="text-indigo-600 hover:text-indigo-900 mr-3 edit-product" data-id="{{ $product->id }}">Edit</button>
                        <form action="{{ route('product.destroy', $product->id) }}" method="POST"  onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </td>
                </tbody>
                @endforeach
            </table>
        </div>
    </div>

    <x-modal.product></x-modal.product>

    </section>
    
    @if(session('product_success'))
        <script>
            alert("{{ session('product_success') }}");
            hideModal('product'); // Menutup modal jika produk berhasil ditambahkan
        </script>
    @endif

</x-layout>
