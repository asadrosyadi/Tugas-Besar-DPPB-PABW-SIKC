@extends('layouts.guest')

@section('content')
<div class="min-h-screen grid lg:grid-cols-2 bg-[#fffdf8]">

    {{-- LEFT : IMAGE / BRANDING --}}
    <div class="relative hidden lg:flex items-end overflow-hidden">
        <img
            src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?q=80&w=1600"
            alt="Restaurant Owner"
            class="absolute inset-0 h-full w-full object-cover">

        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent"></div>

        <div class="relative z-10 p-12 text-white">
            <div class="flex items-center gap-2 mb-6">
                <span class="h-2 w-2 rounded-full bg-[#13ec13]"></span>
                <span class="font-bold text-lg">BandungDinespot</span>
            </div>

            <h1 class="text-4xl font-extrabold leading-tight mb-4">
                Kembangkan<br>Restoran Anda
            </h1>

            <p class="text-gray-200 max-w-md text-sm leading-relaxed">
                Tampilkan restoran Anda ke ribuan pelanggan dan
                kelola reservasi secara profesional.
            </p>
        </div>
    </div>

    {{-- RIGHT : FORM --}}
    <div class="flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">

            {{-- CARD --}}
            <div class="bg-white rounded-3xl shadow-xl p-8 border border-[#e7f3e7]">

                {{-- HEADER --}}
                <h2 class="text-2xl font-extrabold text-gray-900 mb-1">
                    Daftarkan Restoran
                </h2>
                <p class="text-sm text-gray-500 mb-6">
                    Lengkapi data restoran untuk mulai menerima reservasi.
                </p>

                {{-- ROLE SWITCH (UI ONLY) --}}
                <div class="flex rounded-xl bg-[#e7f3e7] p-1 mb-6">
                    <a href="{{ route('register.user') }}"
                       class="w-1/2 text-center rounded-lg py-2
                              text-sm font-semibold text-gray-600
                              hover:text-[#13ec13] transition">
                        Pelanggan
                    </a>

                    <span
                        class="w-1/2 text-center rounded-lg bg-[#13ec13]
                               text-[#0d1b0d] text-sm font-bold py-2">
                        Pemilik Restoran
                    </span>
                </div>

                {{-- FORM --}}
                <form method="POST" action="{{ route('register.restoran') }}" class="space-y-4">
                    @csrf

                    {{-- Nama Restoran --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Nama Restoran
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            placeholder="Contoh: Seblak Uni Salwa"
                            class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm
                                   focus:border-primary focus:ring-primary">
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Alamat Restoran
                        </label>
                        <textarea name="address" rows="2" required
                            placeholder="Alamat lengkap restoran"
                            class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm
                                   resize-none focus:border-primary focus:ring-primary">{{ old('address') }}</textarea>
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Nomor Telepon
                        </label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required
                            placeholder="08xxxxxxxxxx"
                            class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm
                                   focus:border-primary focus:ring-primary">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Email Akun
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            placeholder="email@restoran.com"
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
                        Daftar & Ajukan Verifikasi
                    </button>
                </form>

                {{-- FOOTER --}}
                <p class="text-center text-xs text-gray-500 mt-6">
                    Data restoran akan diverifikasi oleh admin sebelum ditampilkan ke publik.
                </p>

            </div>

        </div>
    </div>
</div>
@endsection
