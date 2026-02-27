<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare Pro | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-xl shadow-md w-[90%] max-w-md">
            <div class="text-center mb-8">
                <div class="flex items-center justify-center mb-4">
                    <i class="fas fa-paw text-3xl text-indigo-600 mr-2"></i>
                    <span class="text-2xl font-semibold text-gray-800">PetCare Pro</span>
                </div>
                <h1 class="text-xl font-bold text-gray-800">Masuk ke Dashboard</h1>
            </div>
            
            <form id="loginForm" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox" 
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-700">Ingat saya</label>
                    </div>
                    
                    <div class="text-sm">
                        <a href="https://wa.me/62895600687971" target="_blank" rel="noopener noreferrer" class="font-medium text-indigo-600 hover:text-indigo-500">Lupa password?</a>
                    </div>
                </div>
                
                <div>
                    <button type="submit" 
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Masuk
                    </button>
                </div>
            </form>
            
            <div class="mt-6 text-center text-sm text-gray-600">
                Belum punya akun?
                <a href="https://wa.me/62895600687971" target="_blank" rel="noopener noreferrer" class="font-medium text-indigo-600 hover:text-indigo-500">Hubungi admin</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const rememberMe = document.getElementById('remember-me').checked;
            
            // Contoh validasi sederhana
            if (email === 'admin@petcare.com' && password === 'petpet_777') {
                // Buat objek session data
                const sessionData = {
                    isAuthenticated: true,
                    expires: rememberMe ? Date.now() + 604800000 : null // 7 hari
                };

                // Di dalam blok login success
                if (rememberMe) {
                    localStorage.setItem('petcareSession', JSON.stringify(sessionData));
                } else {
                    sessionStorage.setItem('petcareSession', JSON.stringify(sessionData));
                }

                // Ganti history agar tidak bisa kembali ke login
                window.history.replaceState(null, null, window.location.href);
                window.location.href = '/';

                
                // Simpan di localStorage jika rememberMe dicentang, atau sessionStorage jika tidak
                if (rememberMe) {
                    localStorage.setItem('petcareSession', JSON.stringify(sessionData));
                } else {
                    sessionStorage.setItem('petcareSession', JSON.stringify(sessionData));
                }
                
                // Redirect ke halaman utama
                window.location.href = '/';
            } else {
                alert('Email atau password salah!');
            }
        });

        // Cek jika user sudah login, redirect ke dashboard
        (function() {
            const sessionData = JSON.parse(localStorage.getItem('petcareSession') || sessionStorage.getItem('petcareSession') || '{}');
            
            if (sessionData.isAuthenticated) {
                // Periksa masa berlaku session jika rememberMe aktif
                if (sessionData.expires && sessionData.expires > Date.now()) {
                    window.location.href = '/';
                } else if (!sessionData.expires) {
                    // SessionStorage masih aktif (selama tab tidak ditutup)
                    window.location.href = '/';
                } else {
                    // Session expired, hapus data
                    localStorage.removeItem('petcareSession');
                    sessionStorage.removeItem('petcareSession');
                }
            }
        })();
    </script>
</body>
</html>