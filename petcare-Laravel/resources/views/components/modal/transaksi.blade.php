<!-- Add Transaksi Produk Modal -->
<div id="transaksi-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white z-50 relative rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="transaksi-form" action="{{ route('transaksi.store') }}" method="POST">
            @csrf
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="transaksi-modal-title">Beli Produk</h3>
                        <div class="mt-4 space-y-4">
                            <div>
                                <label for="transaksi-name-input" class="block text-sm font-medium text-gray-700">Pilih Pelanggan</label>
                                <select name="pelanggan" id="transaksi-name-input" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->name }}">{{ $customer->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="transaksi-product-input" class="block text-sm font-medium text-gray-700">Pilih Produk</label>
                                    <select name="product_id" id="transaksi-product-input" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" data-description="{{ $product->deskripsi }}" data-price="{{ $product->harga }}">{{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="transaksi-harga" class="block text-sm font-medium text-gray-700">Harga</label>
                                    <span id="transaksi-harga" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">Rp {{ number_format($products[0]->harga, 0, ',', '.') }}</span>
                                    <input type="hidden" name="total" id="harga-input" value="{{ $products[0]->harga }}">
                                </div>
                            </div>
                            <div>
                                <label for="product-description-input-edit" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                <span id="product-description-input-edit" class="mt-1 text-left block w-full min-h-24 border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">{{ $products[0]->deskripsi }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="submit" id="save-transaksi-btn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Beli
                </button>
                <button type="button" id="cancel-transaksi-btn" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Batal
                </button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Transaksi Layanan Modal -->
<div id="transaksi-layanan-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white z-50 relative rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="transaksi-layanan-form" action="{{ route('transaksi.service') }}" method="POST">
            @csrf
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="transaksi-layanan-modal-title">Sewa Layanan</h3>
                        <div class="mt-4 space-y-4">
                            <div>
                                <label for="transaksi-layanan-name-input" class="block text-sm font-medium text-gray-700">Pilih Pelanggan</label>
                                <select name="pelanggan" id="transaksi-layanan-name-input" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->name }}">{{ $customer->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="transaksi-layanan-input" class="block text-sm font-medium text-gray-700">Pilih Layanan</label>
                                    <select id="transaksi-layanan-input" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                        @foreach ($layanans as $layanan)
                                            <option value="{{ $layanan->id }}" data-deskripsi="{{ $layanan->deskripsi }}" data-prices="{{ $layanan->harga }}">{{ $layanan->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="transaksi-layanan-harga" class="block text-sm font-medium text-gray-700">Harga</label>
                                    <span id="transaksi-layanan-harga" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">Rp {{ number_format($layanans[0]->harga, 0, ',', '.') }}</span>
                                    <input type="hidden" name="total" id="harga-input-layanan" value="{{ $layanans[0]->harga }}">
                                </div>
                            </div>
                            <div>
                                <label for="transaksi-deskripsi-input-layanan" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                <span id="transaksi-deskripsi-input-layanan" class="mt-1 text-left block w-full min-h-24 border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">{{ $layanans[0]->deskripsi }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="submit" id="save-transaksi-layanan-btn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                    Beli
                </button>
                <button type="button" id="cancel-transaksi-layanan-btn" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Batal
                </button>
            </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('buy-product-btn').addEventListener('click', () => showModal('transaksi'));
    document.getElementById('cancel-transaksi-btn').addEventListener('click', () => hideModal('transaksi'));

    document.getElementById('buy-layanan-btn').addEventListener('click', () => showModal('transaksi-layanan'));
    document.getElementById('cancel-transaksi-layanan-btn').addEventListener('click', () => hideModal('transaksi-layanan'));

    document.addEventListener("DOMContentLoaded", function () {
        const productSelect = document.getElementById("transaksi-product-input");
        const priceDisplay = document.getElementById("transaksi-harga");
        const priceInput = document.getElementById("harga-input");
        const descriptionDisplay = document.getElementById("product-description-input-edit"); // Pastikan ID cocok

        productSelect.addEventListener("change", function () {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const price = selectedOption.getAttribute("data-price");
            const description = selectedOption.getAttribute("data-description");

            priceDisplay.textContent = price ? "Rp " + parseInt(price, 10).toLocaleString('id-ID') : "-";
            priceInput.value = price ? price : 0; // Memastikan harga diperbarui ke input hidden
            descriptionDisplay.textContent = description ? description : "Deskripsi tidak tersedia"; // Update deskripsi
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const productSelect = document.getElementById("transaksi-layanan-input");
        const priceDisplay = document.getElementById("transaksi-layanan-harga");
        const priceInput = document.getElementById("harga-input-layanan");
        const descriptionDisplay = document.getElementById("transaksi-deskripsi-input-layanan"); // Pastikan ID cocok

        productSelect.addEventListener("change", function () {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const price = selectedOption.getAttribute("data-prices");
            const description = selectedOption.getAttribute("data-deskripsi");

            priceDisplay.textContent = price ? "Rp " + parseInt(price, 10).toLocaleString('id-ID') : "-";
            priceInput.value = price ? price : 0; // Memastikan harga diperbarui ke input hidden
            descriptionDisplay.textContent = description ? description : "Deskripsi tidak tersedia"; // Update deskripsi
        });
    });
</script>