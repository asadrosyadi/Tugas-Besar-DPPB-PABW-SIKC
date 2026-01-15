@extends('layouts.guest')

@section('content')

{{-- HERO --}}
<section class="relative overflow-hidden pt-12 pb-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden bg-[#102210]">

            {{-- background --}}
            <div class="absolute inset-0 bg-cover bg-center"
                 style="background-image:url('https://images.unsplash.com/photo-1555992336-cbf4fcb4f2c1?q=80&w=1600');">
            </div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-transparent"></div>

            <div class="relative z-10 min-h-[520px] flex flex-col justify-center px-6 md:px-12 lg:w-3/5">

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-[#13ec13] mb-6">
                    <span class="material-symbols-outlined text-[16px]">location_on</span>
                    Explore Bandung
                </span>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                    Jelajahi Surga <span class="text-[#13ec13]">Kuliner</span> Bandung
                </h1>

                <p class="text-lg text-gray-200 mb-8 max-w-xl">
                    Temukan restoran terbaik, hidden gems, dan tempat makan favorit warga lokal
                    dengan sistem reservasi mudah dan cepat.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/restaurants"
                       class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-[#13ec13] px-6 text-base font-bold text-[#0d1b0d] hover:bg-[#0fb80f] transition">
                        <span class="material-symbols-outlined">search</span>
                        Cari Restoran
                    </a>

                    <a href="/register"
                       class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-white/10 border border-white/20 px-6 text-base font-bold text-white hover:bg-white/20 transition">
                        Daftar Sekarang
                    </a>
                </div>

                <div class="mt-10 text-sm text-gray-300">
                    Dipercaya oleh <span class="font-bold text-white">10.000+</span> pecinta kuliner
                </div>
            </div>

        </div>
    </div>
</section>

{{-- WHY --}}
<section class="py-16 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-14">
            <h2 class="text-3xl font-extrabold mb-4">
                Kenapa BandungDinespot?
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Platform kuliner yang menghubungkan pelanggan dan restoran dengan pengalaman terbaik.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="rounded-2xl border border-[#e7f3e7] p-8 hover:shadow-md transition">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-[#13ec13]/10 text-[#13ec13]">
                    <span class="material-symbols-outlined text-3xl">verified</span>
                </div>
                <h3 class="font-bold text-xl mb-2">Restoran Terverifikasi</h3>
                <p class="text-gray-600">
                    Semua restoran telah diverifikasi kualitas dan keabsahannya.
                </p>
            </div>

            <div class="rounded-2xl border border-[#e7f3e7] p-8 hover:shadow-md transition">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-[#13ec13]/10 text-[#13ec13]">
                    <span class="material-symbols-outlined text-3xl">calendar_month</span>
                </div>
                <h3 class="font-bold text-xl mb-2">Reservasi Mudah</h3>
                <p class="text-gray-600">
                    Pesan meja tanpa ribet, langsung dari aplikasi.
                </p>
            </div>

            <div class="rounded-2xl border border-[#e7f3e7] p-8 hover:shadow-md transition">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-[#13ec13]/10 text-[#13ec13]">
                    <span class="material-symbols-outlined text-3xl">reviews</span>
                </div>
                <h3 class="font-bold text-xl mb-2">Ulasan Asli</h3>
                <p class="text-gray-600">
                    Review jujur dari pengunjung nyata, bukan bot.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 bg-[#102210]">
    <div class="mx-auto max-w-4xl px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-6">
            Siap Memulai Petualangan Rasa?
        </h2>
        <p class="text-gray-300 text-lg mb-10">
            Bergabung dan temukan pengalaman kuliner terbaik di Bandung hari ini.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="/register"
               class="inline-flex h-12 items-center justify-center rounded-lg bg-[#13ec13] px-8 font-bold text-[#0d1b0d] hover:bg-[#0fb80f] transition">
                Mulai Gratis
            </a>
            <a href="/restaurants"
               class="inline-flex h-12 items-center justify-center rounded-lg border border-white/20 bg-white/5 px-8 font-bold text-white hover:bg-white/10 transition">
                Jelajahi Restoran
            </a>
        </div>
    </div>
</section>

@endsection
