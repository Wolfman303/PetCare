<!-- Sidebar -->
<div id="sidebar" class="flex flex-col w-64 duration-500 bg-white sideside border-r border-gray-200 lg:static fixed z-20 h-full -translate-x-full lg:translate-x-0 transition-transform">
    <div class="flex items-center justify-center h-16 px-4 border-b border-gray-200">
        <div class="flex items-center">
            <i class="fas fa-paw text-2xl text-indigo-600 mr-2"></i>
            <span class="text-xl font-semibold text-gray-800">PetCare Pro</span>
        </div>
    </div>
    <div class="flex-1 overflow-y-auto sidebar">
        <nav class="px-4 py-6">
            <div class="space-y-1">
                <a href="/" data-section="dashboard" class="{{ request()->is('/')? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }} flex items-center hamburger px-3 py-2 text-sm font-medium rounded-lg group">
                    <i class="{{ request()->is('/')? 'text-indigo-600' : 'text-gray-500 group-hover:text-gray-700' }} fas fa-chart-line mr-3"></i>
                    Dashboard
                </a>
                <a href="/produk" data-section="products" class="{{ request()->is('produk')? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }} flex items-center hamburger px-3 py-2 text-sm font-medium rounded-lg group">
                    <i class="{{ request()->is('produk')? 'text-indigo-600' : 'text-gray-500 group-hover:text-gray-700' }} fas fa-box-open mr-3"></i>
                    Produk
                </a>
                <a href="/layanan" data-section="products" class="{{ request()->is('layanan')? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }} flex items-center hamburger px-3 py-2 text-sm font-medium rounded-lg group">
                    <i class="{{ request()->is('layanan')? 'text-indigo-600' : 'text-gray-500 group-hover:text-gray-700' }} fas fa-spa mr-3"></i>
                    Layanan
                </a>
                <a href="/transaksi" data-section="products" class="{{ request()->is('transaksi')? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }} flex items-center hamburger px-3 py-2 text-sm font-medium rounded-lg group">
                    <i class="{{ request()->is('transaksi')? 'text-indigo-600' : 'text-gray-500 group-hover:text-gray-700' }} fas fa-receipt mr-3"></i>
                    Transaksi
                </a>
                <a href="/pelanggan" data-section="products" class="{{ request()->is('pelanggan')? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }} flex items-center hamburger px-3 py-2 text-sm font-medium rounded-lg group">
                    <i class="{{ request()->is('pelanggan')? 'text-indigo-600' : 'text-gray-500 group-hover:text-gray-700' }} fas fa-users mr-3"></i>
                    Pelanggan
                </a>
                <a href="/laporan" data-section="products" class="{{ request()->is('laporan')? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }} flex items-center hamburger px-3 py-2 text-sm font-medium rounded-lg group">
                    <i class="{{ request()->is('laporan')? 'text-indigo-600' : 'text-gray-500 group-hover:text-gray-700' }} fas fa-chart-pie mr-3"></i>
                    Laporan Keuanngan
                </a>
            </div>
        </nav>
    </div>
    <div class="p-4 border-t border-gray-200">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name=Admin&background=indigo&color=fff" alt="Admin">
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-gray-700">Admin</p>
                <p class="text-xs font-medium text-gray-500">petcare@example.com</p>
            </div>
        </div>
    </div>
</div>