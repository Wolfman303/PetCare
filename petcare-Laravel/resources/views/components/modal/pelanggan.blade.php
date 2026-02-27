<!-- Edit Customer Modal -->
<div id="edit-customer-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white z-50 relative rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="customer-form-update" action="{{ route('pelanggan.update', ['id' => '__PRODUCT_ID__']) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <input type="hidden" id="customer-id-input-edit" name="id">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="customer-modal-title">Edit Pelanggan</h3>
                        <div class="mt-4 space-y-4">
                            <div>
                                <label for="edit-customer-name-input" class="block text-sm font-medium text-gray-700">Nama Pelanggan</label>
                                <input type="text" id="edit-customer-name-input" autocomplete="off" name="name" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="edit-customer-phone-input" class="block text-sm font-medium text-gray-700">Telepon</label>
                                    <input type="text" pattern="[0-9]+" maxlength="15" autocomplete="off" id="edit-customer-phone-input" name="kontak" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="edit-customer-email-input" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" id="edit-customer-email-input" autocomplete="off" name="email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Hewan Peliharaan</label>
                                <div class="flex gap-2 items-end">
                                    <div class="flex-1">
                                        <label class="block text-xs text-gray-500">Nama</label>
                                        <input type="text" name="nameHewan" autocomplete="off" id="edit-customer-nameHewan-input" class="pet-name mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-1 px-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                    </div>
                                    <div class="w-24">
                                        <label class="block text-xs text-gray-500">Jenis</label>
                                        <select name="jenisHewan" id="edit-customer-jenisHewan-input" class="pet-type mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-1 px-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                            <option value="Kucing">Kucing</option>
                                            <option value="Anjing">Anjing</option>
                                            <option value="Burung">Burung</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="submit" id="edit-customer-btn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Update
                </button>
                <button type="button" id="edit-cancel-customer-btn" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Batal
                </button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Customer Modal -->
<div id="customer-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white z-50 relative rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="pelanggan-form" action="{{ route('pelanggan.store') }}" method="POST">
            @csrf
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="customer-modal-title">Tambah Pelanggan Baru</h3>
                        <div class="mt-4 space-y-4">
                            <div>
                                <label for="customer-name-input" class="block text-sm font-medium text-gray-700">Nama Pelanggan</label>
                                <input type="text" id="customer-name-input" autocomplete="off" name="name" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="customer-phone-input" class="block text-sm font-medium text-gray-700">Telepon</label>
                                    <input type="text" autocomplete="off" pattern="[0-9]+" maxlength="15" id="customer-phone-input" name="kontak" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="customer-email-input" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" id="customer-email-input" autocomplete="off" name="email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Hewan Peliharaan</label>
                                <div class="flex gap-2 items-end">
                                    <div class="flex-1">
                                        <label class="block text-xs text-gray-500">Nama</label>
                                        <input type="text" autocomplete="off" name="nameHewan" class="pet-name mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-1 px-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                    </div>
                                    <div class="w-24">
                                        <label class="block text-xs text-gray-500">Jenis</label>
                                        <select name="jenisHewan" class="pet-type mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-1 px-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                            <option value="Kucing">Kucing</option>
                                            <option value="Anjing">Anjing</option>
                                            <option value="Burung">Burung</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="submit" id="save-customer-btn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Tambah
                </button>
                <button type="button" id="cancel-customer-btn" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Batal
                </button>
            </div>
            </form>
        </div>
    </div>
</div>


<script>
    document.getElementById('add-customer-btn').addEventListener('click', () => showModal('customer'));
    document.getElementById('cancel-customer-btn').addEventListener('click', () => hideModal('customer'));

    document.querySelectorAll('.edit-customer').forEach(button => {
        button.addEventListener('click', function () {
            let pelangganId = this.getAttribute('data-id'); // Ambil ID produk

            fetch(`/pelanggan/${pelangganId}`) // Ambil data produk dari server berdasarkan ID
                .then(response => response.json())
                .then(data => {
                    document.getElementById('customer-id-input-edit').value = data.id; // Isi ID produk
                    document.getElementById('customer-form-update').setAttribute('action', `/pelanggans/${data.id}`); // Update action form

                    document.getElementById('edit-customer-name-input').value = data.name;
                    document.getElementById('edit-customer-phone-input').value = data.kontak;
                    document.getElementById('edit-customer-email-input').value = data.email;
                    document.getElementById('edit-customer-nameHewan-input').value = data.nameHewan;
                    document.getElementById('edit-customer-jenisHewan-input').value = data.jenisHewan;

                    document.getElementById('edit-customer-modal').classList.remove('hidden');
                })
                .catch(error => console.error('Error:', error));
        });
    });

    document.getElementById('edit-customer-btn').addEventListener('submit', function (e) {
        e.preventDefault();

        let pelangganId = document.getElementById('customer-id-input-edit').value;
        let formData = new FormData(this);

        fetch(`/pelanggans/${pelangganId}`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: formData
        })
        .catch(error => console.error('Error:', error));
    });

    document.getElementById('edit-cancel-customer-btn').addEventListener('click', function () {
        let edit = document.getElementById('edit-customer-modal');
        edit.classList.add('hidden'); // Toggle class hidden
    })
</script>