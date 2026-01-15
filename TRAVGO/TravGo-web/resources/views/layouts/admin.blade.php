<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - TravGo</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r hidden md:flex md:flex-col">
            <div class="h-16 flex items-center px-6 border-b">
                <div>
                    <div class="text-lg font-extrabold text-blue-700">TravGo</div>
                    <div class="text-xs text-gray-500 -mt-0.5">Admin Panel</div>
                </div>
            </div>

            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium
                            {{ request()->is('admin') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50' }}">
                    <span>🏠</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.kategoris.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium
                            {{ request()->is('admin/kategoris*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50' }}">
                    <span>🗂️</span>
                    <span>Kategori</span>
                </a>

                <a href="{{ route('admin.pakets.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium
                            {{ request()->is('admin/pakets*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50' }}">
                    <span>🧳</span>
                    <span>Paket</span>
                </a>

                {{-- ✅ MENU PEMESANAN --}}
                <a href="{{ route('admin.pemesanans.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium
                            {{ request()->is('admin/pemesanans*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50' }}">
                    <span>🧾</span>
                    <span>Pemesanan</span>
                </a>

                {{-- 📰 MENU BERITA --}}
                <a href="{{ route('admin.beritas.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium
                            {{ request()->is('admin/beritas*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50' }}">
                    <span>📰</span>
                    <span>Berita</span>
                </a>

            </nav>

            <div class="mt-auto p-4 border-t">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-3 py-2 rounded-lg text-sm font-semibold
                               bg-red-50 text-red-700 hover:bg-red-100 transition">
                        ⎋ Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col">

            <!-- Topbar -->
            <header class="h-16 bg-white border-b flex items-center justify-between px-4 md:px-6">
                <div class="flex items-center gap-3">
                    <div class="md:hidden text-xl">☰</div>
                    <div>
                        <div class="text-sm text-gray-500">Admin</div>
                        <div class="font-semibold text-gray-800">@yield('page_title', 'Dashboard')</div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-sm text-gray-600">
                        Hi, <span class="font-semibold">{{ auth()->user()->name }}</span>
                    </div>
                    <span class="text-xs px-2 py-1 rounded bg-blue-50 text-blue-700 font-semibold">
                        {{ auth()->user()->getRoleNames()->first() ?? 'user' }}
                    </span>
                </div>
            </header>

            <!-- Content -->
            <main class="p-4 md:p-6">
                @if(session('success'))
                    <div class="mb-4 rounded-lg bg-green-50 text-green-700 px-4 py-3">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 rounded-lg bg-red-50 text-red-700 px-4 py-3">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
