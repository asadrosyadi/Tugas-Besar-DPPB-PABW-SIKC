@extends('layouts.guest')

@section('content')
<div class="min-h-screen grid lg:grid-cols-2 bg-[#f8fafc]">

    {{-- LEFT : IMAGE / BRANDING --}}
    <div class="relative hidden lg:flex items-end overflow-hidden">
        <img
            src="https://images.unsplash.com/photo-1555992336-cbf4fcb4f2c1?q=80&w=1600"
            alt="Kuliner Bandung"
            class="absolute inset-0 h-full w-full object-cover">

        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent"></div>

        <div class="relative z-10 p-12 text-white">
            <div class="flex items-center gap-2 mb-6">
                <span class="h-2 w-2 rounded-full bg-[#13ec13]"></span>
                <span class="font-bold text-lg">BandungDinespot</span>
            </div>

            <h1 class="text-4xl font-extrabold leading-tight mb-4">
                Temukan Rasa<br>Favorit Barumu
            </h1>

            <p class="text-gray-200 max-w-md text-sm leading-relaxed">
                Bergabunglah dengan komunitas pecinta kuliner Bandung dan nikmati
                pengalaman reservasi restoran yang mudah dan cepat.
            </p>
        </div>
    </div>

    {{-- RIGHT : FORM --}}
    <div class="flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">

            {{-- HEADER --}}
            <h2 class="text-3xl font-extrabold text-gray-900 mb-2">
                Daftar Akun Baru
            </h2>
            <p class="text-sm text-gray-500 mb-6">
                Mulai petualangan kulinermu di Bandung hari ini.
            </p>

            {{-- ROLE SWITCH (UI ONLY) --}}
            <div class="flex rounded-lg bg-[#e7f3e7] p-1 mb-6">
                <span
                    class="w-1/2 text-center rounded-md bg-[#13ec13]
                           text-[#0d1b0d] text-sm font-bold py-2">
                    Pelanggan
                </span>

                <a href="{{ route('register.restoran') }}"
                   class="w-1/2 text-center rounded-md py-2
                          text-sm font-semibold text-gray-600
                          hover:text-[#13ec13] transition">
                    Pemilik Restoran
                </a>
            </div>

            {{-- FORM --}}
            <form method="POST" action="{{ route('register.user') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="role" value="user">

                {{-- Nama --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text" name="name" required
                        placeholder="Cth: Budi Santoso"
                        class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm
                               focus:border-primary focus:ring-primary">
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                        Email
                    </label>
                    <input type="email" name="email" required
                        placeholder="nama@email.com"
                        class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm
                               focus:border-primary focus:ring-primary">
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                        Password
                    </label>
                    <input type="password" name="password" required
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm
                               focus:border-primary focus:ring-primary">
                </div>

                {{-- Konfirmasi --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                        Konfirmasi Password
                    </label>
                    <input type="password" name="password_confirmation" required
                        placeholder="Ulangi password"
                        class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm
                               focus:border-primary focus:ring-primary">
                </div>

                {{-- SUBMIT --}}
                <button type="submit"
                    class="w-full mt-2 rounded-xl bg-[#13ec13] py-3
                           text-sm font-bold text-[#0d1b0d]
                           hover:bg-[#0fb80f] transition-all active:scale-95">
                    Daftar Sekarang
                </button>
            </form>

            {{-- FOOTER --}}
            <p class="text-center text-sm text-gray-500 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                   class="font-bold text-primary hover:underline">
                    Masuk
                </a>
            </p>

        </div>
    </div>
</div>
@endsection
