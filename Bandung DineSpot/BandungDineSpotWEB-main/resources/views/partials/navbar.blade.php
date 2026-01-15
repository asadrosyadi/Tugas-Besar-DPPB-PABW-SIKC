<header
    class="sticky top-0 z-50 w-full border-b border-[#e7f3e7] dark:border-white/10
           bg-white/80 dark:bg-slate-900/80 backdrop-blur-md">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            {{-- LOGO --}}
            <div class="flex items-center gap-2">
                <div class="flex h-9 w-9 items-center justify-center
                            rounded-xl bg-primary text-black">
                    <span class="material-symbols-outlined">
                        restaurant_menu
                    </span>
                </div>

                @auth
                    @if(auth()->user()->role === 'user')
                        <a href="{{ route('restaurants.index') }}"
                           class="text-lg font-extrabold tracking-tight">
                            BandungDinespot
                        </a>
                    @elseif(auth()->user()->role === 'restoran')
                        <a href="{{ route('dashboard.restoran') }}"
                           class="text-lg font-extrabold tracking-tight">
                            BandungDinespot
                        </a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard.admin') }}"
                           class="text-lg font-extrabold tracking-tight">
                            BandungDinespot
                        </a>
                    @endif
                @else
                    <a href="{{ url('/') }}"
                       class="text-lg font-extrabold tracking-tight">
                        BandungDinespot
                    </a>
                @endauth
            </div>

            {{-- MENU TENGAH --}}
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold">

                @auth
                    {{-- USER --}}
                    @if(auth()->user()->role === 'user')
                        <a href="{{ route('restaurants.index') }}"
                           class="hover:text-primary transition">
                            Beranda
                        </a>
                        <a href="{{ route('dashboard.user') }}"
                           class="hover:text-primary transition">
                            Reservasi Saya
                        </a>

                    {{-- RESTORAN --}}
                    @elseif(auth()->user()->role === 'restoran')
                        <a href="{{ route('dashboard.restoran') }}"
                           class="hover:text-primary transition">
                            Dashboard
                        </a>
                        <a href="{{ route('dashboard.restoran.reservasi') }}"
                           class="hover:text-primary transition">
                            Reservasi Masuk
                        </a>

                    {{-- ADMIN --}}
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard.admin') }}"
                           class="hover:text-primary transition">
                            Dashboard
                        </a>
                    @endif

                {{-- GUEST --}}
                @else
                    <a href="{{ url('/') }}"
                       class="hover:text-primary transition">
                        Beranda
                    </a>

                    <a href="{{ route('restaurants.index') }}"
                       class="hover:text-primary transition">
                        Restoran
                    </a>
                @endauth

            </nav>

            {{-- AKSI KANAN --}}
            <div class="flex items-center gap-4">

                {{-- GUEST --}}
                @guest
                    <a href="{{ route('login') }}"
                       class="hidden md:inline-flex h-9 items-center px-4
                              rounded-lg font-bold hover:bg-black/5 transition">
                        Masuk
                    </a>

                    {{-- DAFTAR (LANGSUNG KE REGISTER USER) --}}
                    <a href="{{ route('register.user') }}"
                       class="h-9 inline-flex items-center px-4
                              rounded-lg bg-primary font-bold
                              text-black hover:bg-primary-dark transition">
                        Daftar
                    </a>
                @endguest

                {{-- AUTH --}}
                @auth
                    @if(auth()->user()->role === 'user')
                        <span class="text-sm font-semibold text-gray-600">
                            {{ auth()->user()->name }}
                        </span>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="text-sm font-bold text-gray-500
                                   hover:text-red-600 transition">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>

        </div>
    </div>
</header>
