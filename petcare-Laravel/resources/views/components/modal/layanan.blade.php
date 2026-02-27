{{-- modal layanan update --}}
<div id="layanan-modal-update" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white z-50 relative rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="layanan-form-update" action="{{ route('layanan.update', ['id' => '__PRODUCT_ID__']) }}" method="POST">
            @csrf
            @method('PUT')
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <input type="hidden" id="layanan-id-input-edit" name="id">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="layanan-modal-title-update">Update Layanan Baru</h3>
                            <div class="mt-4 space-y-4">
                                <div>
                                    <label for="layanan-name-input-edit" class="block text-sm font-medium text-gray-700">Nama Layanan</label>
                                    <input type="text" name="name" id="layanan-name-input-edit" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" autocomplete="off" required>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="layanan-duration-input-edit" class="block text-sm font-medium text-gray-700">Durasi</label>
                                        <input type="number" name="durasi" id="layanan-duration-input-edit" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required placeholder="Masukkan dalam menit" min="1">
                                    </div>
                                    <div>
                                        <label for="layanan-price-input-edit" class="block text-sm font-medium text-gray-700">Harga</label>
                                        <div class="mt-1 relative rounded-md shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500 sm:text-sm">Rp</span>
                                            </div>
                                            <input type="number" name="harga" id="layanan-price-input-edit"  class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 pr-12 sm:text-sm border-gray-300 rounded-md py-2 px-3" placeholder="0.00" required>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label for="layanan-description-input-edit" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                    <textarea name="deskripsi" id="layanan-description-input-edit" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button id="layanan-form-edit" type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Update
                    </button>
                    <button type="button" id="cancel-layanan-btn-edit" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- modal layanan add --}}
<div id="service-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white z-50 relative rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="layanan-form" action="{{ route('layanan.store') }}" method="POST">
            @csrf
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="service-modal-title">Tambah Layanan Baru</h3>
                        <div class="mt-4 space-y-4">
                            <div>
                                <label for="service-name-input" class="block text-sm font-medium text-gray-700">Nama Layanan</label>
                                <input type="text" name="name" id="service-name-input" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" autocomplete="off" required>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="service-duration-input" class="block text-sm font-medium text-gray-700">Durasi</label>
                                    <input type="number" name="durasi" id="service-duration-input" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required placeholder="Masukkan dalam menit" min="1">
                                </div>
                                <div>
                                    <label for="service-price-input" class="block text-sm font-medium text-gray-700">Harga</label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">Rp</span>
                                        </div>
                                        <input type="number" name="harga" id="service-price-input" required autocomplete="off" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 pr-12 sm:text-sm border-gray-300 rounded-md py-2 px-3" placeholder="0.00">
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="service-description-input" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                <textarea id="service-description-input" name="deskripsi" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="submit" id="save-service-btn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Tambah
                </button>
                <button type="button" id="cancel-service-btn" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Batal
                </button>
            </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('add-service-btn').addEventListener('click', () => showModal('service'));
    document.getElementById('cancel-service-btn').addEventListener('click', () => hideModal('service'));

    document.querySelectorAll('.edit-service').forEach(button => {
        button.addEventListener('click', function () {
            let layananId = this.getAttribute('data-id'); // Ambil ID produk

            fetch(`/layanan/${layananId}`) // Ambil data produk dari server berdasarkan ID
                .then(response => response.json())
                .then(data => {
                    document.getElementById('layanan-id-input-edit').value = data.id; // Isi ID produk
                    document.getElementById('layanan-form-update').setAttribute('action', `/layanans/${data.id}`); // Update action form

                    document.getElementById('layanan-name-input-edit').value = data.name;
                    document.getElementById('layanan-duration-input-edit').value = data.durasi;
                    document.getElementById('layanan-price-input-edit').value = data.harga;
                    document.getElementById('layanan-description-input-edit').value = data.deskripsi;

                    document.getElementById('layanan-modal-update').classList.remove('hidden');
                })
                .catch(error => console.error('Error:', error));
        });
    });

    document.getElementById('layanan-form-edit').addEventListener('submit', function (e) {
        e.preventDefault();

        let layananId = document.getElementById('layanan-id-input-edit').value;
        let formData = new FormData(this);

        fetch(`/layanans/${layananId}`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: formData
        })
        .catch(error => console.error('Error:', error));
    });


    document.getElementById('cancel-layanan-btn-edit').addEventListener('click', function () {
        let edit = document.getElementById('layanan-modal-update');
        edit.classList.add('hidden'); // Toggle class hidden
    })
</script>