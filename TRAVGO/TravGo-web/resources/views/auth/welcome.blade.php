<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>TravGo | Welcome</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-blue-100 flex items-center justify-center">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <!-- Logo / Title -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-extrabold text-blue-600">TravGo</h1>
            <p class="text-gray-500 mt-1">
                Aplikasi Pemesanan Wisata
            </p>
        </div>

        <!-- Card -->
        <div class="space-y-4">
            <p class="text-center text-gray-600">
                Silakan login atau daftar sebagai <b>pengunjung</b>
                untuk melanjutkan.
            </p>

            <!-- Buttons -->
            <div class="flex flex-col gap-3 mt-6">
                <a href="{{ route('login') }}"
                   class="w-full text-center px-4 py-3 rounded-lg
                          bg-blue-600 text-white font-semibold
                          hover:bg-blue-700 transition duration-200">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="w-full text-center px-4 py-3 rounded-lg
                          border border-blue-600 text-blue-600 font-semibold
                          hover:bg-blue-50 transition duration-200">
                    Register
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-xs text-gray-400 mt-8">
            © {{ date('Y') }} TravGo | All rights reserved.
        </div>
    </div>

</body>
</html>
