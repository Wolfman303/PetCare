<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>PetCare Pro | Manajemen Pet Shop</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
        .sidebar {
            scrollbar-width: thin;
        }
    </style>
    <script>
        // Fungsi untuk memeriksa session
        function checkSession() {
            const sessionData = JSON.parse(localStorage.getItem('petcareSession') || sessionStorage.getItem('petcareSession') || '{}');
            
            // Jika tidak ada session atau session expired
            if (!sessionData.isAuthenticated || (sessionData.expires && sessionData.expires <= Date.now())) {
                // Hapus session yang expired
                localStorage.removeItem('petcareSession');
                sessionStorage.removeItem('petcareSession');
                
                // Redirect ke login
                window.location.href = '/login';
                return false;
            }
            
            return true;
        }

        // Cegah kembali ke halaman login dengan history API
        window.addEventListener('popstate', function(event) {
            const sessionData = JSON.parse(localStorage.getItem('petcareSession') || sessionStorage.getItem('petcareSession') || '{}');
            
            if (!sessionData.isAuthenticated || (sessionData.expires && sessionData.expires <= Date.now())) {
                window.location.href = '/login';
            } else {
                // Jika user mencoba kembali tapi masih login, tetap di halaman ini
                window.history.pushState(null, null, window.location.href);
            }
        });

        // Inisialisasi state
        window.history.pushState(null, null, window.location.href);

        // Cek session saat halaman dimuat
        if (!checkSession()) {
            // Hentikan eksekusi lebih lanjut jika tidak valid
            throw new Error('Unauthorized access');
        }

        // Fungsi logout
        function logout() {
            localStorage.removeItem('petcareSession');
            sessionStorage.removeItem('petcareSession');
            window.location.href = '/login';
        }

        // Cek session secara berkala (setiap 1 menit)
        setInterval(checkSession, 60000);
    </script>
</head>
<body class="bg-gray-50 text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <!-- Mobile sidebar toggle -->
        <input type="checkbox" id="sidebar-toggle" class="peer hidden">
        <label for="sidebar-toggle" class="fixed lg:hidden z-10 inset-0 bg-black/50 hamburger sidebar-toggle hidden"></label>

        <x-sidebar></x-sidebar>

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top navigation -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between px-4 py-3">
                    <div class="flex items-center">
                        <label for="sidebar-toggle" class="lg:hidden hamburger mr-2 text-gray-600">
                            <i class="fas fa-bars text-xl"></i>
                        </label>
                        <h1 class="text-lg font-semibold text-gray-800">{{ $title }}</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button class="p-2 text-gray-600 hover:text-gray-900 rounded-full hover:bg-gray-100">
                            <i class="fas fa-bell"></i>
                        </button>
                        <div class="relative">
                            <button id="user-menu-button" class="p-2 text-gray-600 hover:text-gray-900 rounded-full hover:bg-gray-100">
                                <i class="fas fa-cog"></i>
                            </button>
                            <div id="user-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                <a href="#" onclick="logout()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 overflow-y-auto p-4 bg-gray-50">
            
                {{ $slot }}

            </main>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>