@extends('layouts.guest')

@section('content')
<section class="relative overflow-hidden py-20">
    {{-- Background --}}
    <div class="absolute inset-0 -z-10">
        <div class="h-full w-full bg-gradient-to-br from-primary/20 via-transparent to-transparent"></div>
    </div>

    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            {{-- LEFT CONTENT --}}
            <div class="hidden lg:block">
                <div class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1 text-sm font-semibold text-primary mb-6">
                    <span class="material-symbols-outlined text-[18px]">restaurant_menu</span>
                    BandungDinespot
                </div>

                <h1 class="text-4xl font-extrabold leading-tight mb-6">
                    Selamat Datang Kembali <br>
                    di <span class="text-primary">BandungDinespot</span>
                </h1>

                <p class="text-lg text-text-secondary-light dark:text-text-secondary-dark max-w-md mb-10">
                    Masuk untuk mengelola reservasi, menjelajahi restoran favorit, dan melanjutkan petualangan kuliner Anda.
                </p>

                <div class="flex items-center gap-6 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">check_circle</span>
                        Reservasi Cepat
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">check_circle</span>
                        Status Real-Time
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">check_circle</span>
                        Ulasan & Rating
                    </div>
                </div>
            </div>

            {{-- RIGHT FORM --}}
            <div class="bg-white dark:bg-surface-dark border border-[#e7f3e7] dark:border-white/10 rounded-2xl p-8 shadow-sm">

                <h2 class="text-2xl font-bold mb-2">Masuk ke Akun</h2>
                <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark mb-6">
                    Silakan login untuk melanjutkan 🍽️
                </p>

                {{-- Error --}}
                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="text-sm font-semibold">Email</label>
                        <input type="email" name="email" required autofocus
                            class="mt-1 w-full rounded-lg border-gray-300 dark:border-white/10 dark:bg-white/5 focus:border-primary focus:ring-primary">
                    </div>

                    <div>
                        <label class="text-sm font-semibold">Password</label>
                        <input type="password" name="password" required
                            class="mt-1 w-full rounded-lg border-gray-300 dark:border-white/10 dark:bg-white/5 focus:border-primary focus:ring-primary">
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="remember"
                                class="rounded border-gray-300 text-primary focus:ring-primary">
                            Ingat saya
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="font-semibold text-primary hover:underline">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <button
                        class="mt-6 w-full h-12 rounded-lg bg-primary text-[#0d1b0d] font-bold
                               hover:bg-primary-dark transition-all hover:scale-[1.02]
                               shadow-[0_0_20px_rgba(19,236,19,0.35)]">
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-sm text-center text-text-secondary-light dark:text-text-secondary-dark">
                    Belum punya akun?
                    <a href="{{ route('register.user') }}" class="font-bold text-primary hover:underline">
                        Daftar sekarang
                    </a>
                </p>
            </div>

        </div>
    </div>
</section>
@endsection
