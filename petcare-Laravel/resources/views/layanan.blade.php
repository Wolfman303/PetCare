<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Services Section -->
    <section id="services-section" class="space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="text-2xl font-bold text-gray-900">Manajemen Layanan</h2>
            <div class="flex gap-3 w-full sm:w-auto">
                <div class="relative flex-1 sm:w-64">
                    <input type="text" placeholder="Cari layanan..." class="w-full pl-10 pr-4 bg-white py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
                <button id="add-service-btn" class="flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <i class="fas fa-plus mr-2"></i> Tambah
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Layanan</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Durasi</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    @foreach ($layanans as $layanan)
                    <tbody id="services-table" class="bg-white divide-y divide-gray-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-spa text-green-500"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900" required>{{ $layanan->name }}</div>
                                    <div class="text-sm text-gray-500">{{ Str::limit($layanan->deskripsi, 40, '...') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div id="durasi" class="text-sm duration-layanan text-gray-900" required data-durasi="{{ $layanan->durasi }}"></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="text-sm text-gray-900" required>Rp{{ number_format($layanan->harga, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="text-indigo-600 hover:text-indigo-900 mr-3 edit-service" data-id="{{ $layanan->id }}">Edit</button>
                            <form action="{{ route('layanan.destroy', $layanan->id) }}" method="POST"  onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')">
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
    </section>
    
    <x-modal.layanan></x-modal.layanan>

    @if(session('layanan_success'))
        <script>
            alert("{{ session('layanan_success') }}");
            hideModal('layanan'); // Menutup modal jika produk berhasil ditambahkan
        </script>
    @endif

    <script>
        function formatDurasi(durasi) {
            if (durasi < 60) {
                return durasi + ' menit';
            } else if (durasi === 60) {
                return '1 jam';
            } else {
                return Math.floor(durasi / 60) + ' jam' + (durasi % 60 ? ' ' + (durasi % 60) + ' menit' : '');
            }
        }

        function updateDurasi() {
            // Ambil semua elemen dengan class "duration-layanan"
            document.querySelectorAll('.duration-layanan').forEach(element => {
                let durasi = parseInt(element.getAttribute('data-durasi')); // Ambil nilai dari atribut data-durasi
                element.textContent = formatDurasi(durasi); // Set teks elemen dengan format yang sudah diubah
            });
        }

        // Jalankan fungsi setelah halaman selesai dimuat
        document.addEventListener('DOMContentLoaded', updateDurasi);
    </script>

</x-layout>