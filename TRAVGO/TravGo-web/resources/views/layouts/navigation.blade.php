<nav class="bg-gradient-to-r from-blue-600 to-blue-700 shadow">
    <div class="max-w-7xl mx-auto px-6">
        <div class="h-16 flex items-center justify-between text-white">

            {{-- LEFT --}}
            <div class="flex items-center gap-10">
                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <div class="leading-tight">
                        <div class="font-extrabold">TravGo</div>
                        <div class="text-xs text-blue-100 -mt-0.5">Travel & Wisata</div>
                    </div>
                </a>

                {{-- Menu --}}
                <div class="hidden md:flex items-center gap-2 text-sm font-semibold">
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2 rounded-full transition
                       {{ request()->routeIs('dashboard')
                           ? 'bg-white text-blue-700'
                           : 'text-blue-100 hover:bg-white/20' }}">
                        Home
                    </a>

                    <a href="{{ route('pengunjung.pemesanans.index') }}"
                       class="px-4 py-2 rounded-full transition
                       {{ request()->routeIs('pengunjung.pemesanans.*')
                           ? 'bg-white text-blue-700'
                           : 'text-blue-100 hover:bg-white/20' }}">
                        Riwayat
                    </a>

                    <a href="{{ route('profile.edit') }}"
                        class="px-4 py-2 rounded-full transition
                        {{ request()->routeIs('profile.edit')
                            ? 'bg-white text-blue-700'
                            : 'text-blue-100 hover:bg-white/20' }}">
                        Profil
                    </a>

                    <a href="{{ route('tentang') }}"
                        class="px-4 py-2 rounded-full transition
                        {{ request()->routeIs('tentang')
                            ? 'bg-white text-blue-700'
                            : 'text-blue-100 hover:bg-white/20' }}">
                        Tentang
                    </a>
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="flex items-center gap-3">

                {{-- Search --}}
                <div class="hidden lg:block">
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔍</span>
                        <input
                            type="text"
                            placeholder="Cari paket / kategori..."
                            class="pl-9 pr-4 py-2 w-64 rounded-full
                                   text-sm text-gray-700 bg-white
                                   focus:outline-none focus:ring-2 focus:ring-blue-300"
                        >
                    </div>
                </div>

                {{-- User --}}
                <span class="hidden sm:block text-sm text-blue-100">
                    Hi, <b>{{ auth()->user()->name }}</b>
                </span>

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="px-4 py-2 rounded-full bg-white text-blue-700 text-sm font-bold
                               hover:bg-blue-50 transition">
                        Logout
                    </button>
                </form>

                {{-- Mobile --}}
                <button
                    class="md:hidden px-3 py-2 rounded-lg bg-white/20"
                    onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
                    ☰
                </button>
            </div>
        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div id="mobileMenu" class="md:hidden hidden bg-blue-700 border-t border-blue-500">
        <div class="px-6 py-4 space-y-2 text-white font-semibold">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-lg hover:bg-white/20">
                Home
            </a>
            <a href="{{ route('dashboard') }}#paket" class="block px-4 py-2 rounded-lg hover:bg-white/20">
                Packages
            </a>
            <a href="{{ route('pengunjung.pemesanans.index') }}" class="block px-4 py-2 rounded-lg hover:bg-white/20">
                Riwayat
            </a>
        </div>
    </div>
</nav>
