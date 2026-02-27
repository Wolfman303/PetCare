{{-- modal product update --}}
<div id="product-modal-update" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white z-50 relative rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="product-form-update" action="{{ route('product.update', ['id' => '__PRODUCT_ID__']) }}" method="POST">
            @csrf
            @method('PUT')
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <input type="hidden" id="product-id-input-edit" name="id">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="product-modal-title-update">Update Produk Baru</h3>
                            <div class="mt-4 space-y-4">
                                <div>
                                    <label for="product-name-input-edit" class="block text-sm font-medium text-gray-700">Nama Produk</label>
                                    <input type="text" name="name" id="product-name-input-edit" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" autocomplete="off" required>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="product-category-input-edit"  class="block text-sm font-medium text-gray-700">Kategori</label>
                                        <select name="kategori" id="product-category-input-edit" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                            <option value="Makanan">Makanan</option>
                                            <option value="Aksesoris">Aksesoris</option>
                                            <option value="Vitamin">Vitamin</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="product-stock-input-edit" class="block text-sm font-medium text-gray-700">Stok</label>
                                        <input type="number" name="stok" id="product-stock-input-edit" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                    </div>
                                </div>
                                <div>
                                    <label for="product-price-input-edit" class="block text-sm font-medium text-gray-700">Harga</label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">Rp</span>
                                        </div>
                                        <input type="number" name="harga" id="product-price-input-edit"  class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 pr-12 sm:text-sm border-gray-300 rounded-md py-2 px-3" placeholder="0.00" required>
                                    </div>
                                </div>
                                <div>
                                    <label for="product-description-input-edit" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                    <textarea name="deskripsi" id="product-description-input-edit" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button id="product-form-edit" type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Update
                    </button>
                    <button type="button" id="cancel-product-btn-edit" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- modal product add --}}
<div id="product-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white z-50 relative rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="product-form" action="{{ route('product.store') }}" method="POST">
            @csrf
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="product-modal-title">Tambah Produk Baru</h3>
                            <div class="mt-4 space-y-4">
                                <div>
                                    <label for="product-name-input" class="block text-sm font-medium text-gray-700">Nama Produk</label>
                                    <input type="text" name="name" id="product-name-input" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" autocomplete="off" required>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="product-category-input"  class="block text-sm font-medium text-gray-700">Kategori</label>
                                        <select name="kategori" id="product-category-input" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                            <option value="Makanan">Makanan</option>
                                            <option value="Aksesoris">Aksesoris</option>
                                            <option value="Vitamin">Vitamin</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="product-stock-input" class="block text-sm font-medium text-gray-700">Stok</label>
                                        <input type="number" name="stok" id="product-stock-input" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                    </div>
                                </div>
                                <div>
                                    <label for="product-price-input" class="block text-sm font-medium text-gray-700">Harga</label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">Rp</span>
                                        </div>
                                        <input type="number" name="harga" id="product-price-input"  class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 pr-12 sm:text-sm border-gray-300 rounded-md py-2 px-3" autocomplete="off" placeholder="0.00" required>
                                    </div>
                                </div>
                                <div>
                                    <label for="product-description-input" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                    <textarea name="deskripsi" id="product-description-input" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Tambah
                    </button>
                    <button type="button" id="cancel-product-btn" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('add-product-btn').addEventListener('click', () => showModal('product'));
    document.getElementById('cancel-product-btn').addEventListener('click', () => hideModal('product'));

    document.querySelectorAll('.edit-product').forEach(button => {
        button.addEventListener('click', function () {
            let productId = this.getAttribute('data-id'); // Ambil ID produk

            fetch(`/produk/${productId}`) // Ambil data produk dari server berdasarkan ID
                .then(response => response.json())
                .then(data => {
                    document.getElementById('product-id-input-edit').value = data.id; // Isi ID produk
                    document.getElementById('product-form-update').setAttribute('action', `/products/${data.id}`); // Update action form

                    document.getElementById('product-name-input-edit').value = data.name;
                    document.getElementById('product-category-input-edit').value = data.kategori;
                    document.getElementById('product-stock-input-edit').value = data.stok;
                    document.getElementById('product-price-input-edit').value = data.harga;
                    document.getElementById('product-description-input-edit').value = data.deskripsi;

                    document.getElementById('product-modal-update').classList.remove('hidden');
                })
                .catch(error => console.error('Error:', error));
        });
    });

    document.getElementById('product-form-edit').addEventListener('submit', function (e) {
        e.preventDefault();

        let productId = document.getElementById('product-id-input-edit').value;
        let formData = new FormData(this);

        fetch(`/products/${productId}`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: formData
        })
        .catch(error => console.error('Error:', error));
    });


    document.getElementById('cancel-product-btn-edit').addEventListener('click', function () {
        let edit = document.getElementById('product-modal-update');
        edit.classList.add('hidden'); // Toggle class hidden
    })
</script>