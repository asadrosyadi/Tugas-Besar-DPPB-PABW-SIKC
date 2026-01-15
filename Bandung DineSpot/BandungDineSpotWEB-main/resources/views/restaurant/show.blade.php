@extends('layouts.app')

@section('content')
<div class="bg-background-light dark:bg-background-dark py-12">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- ================= HEADER ================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-14">

            {{-- GAMBAR --}}
            <div class="rounded-2xl overflow-hidden shadow">
                <img
                    src="{{ $restaurant->gambar
                        ? asset('storage/' . $restaurant->gambar)
                        : 'https://source.unsplash.com/900x600/?restaurant'
                    }}"
                    class="w-full h-[420px] object-cover"
                />
            </div>

            {{-- INFO --}}
            <div class="flex flex-col justify-between">

                <div>
                    <h1 class="text-4xl font-extrabold text-text-main-light dark:text-text-main-dark mb-3">
                        {{ $restaurant->name }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-4 text-sm mb-4">

                        {{-- RATING RATA-RATA --}}
                        <div class="flex items-center gap-1 text-yellow-400">
                            <span class="material-symbols-outlined text-base">star</span>
                            <span class="font-semibold">
                                {{ $ratingRataRata ? number_format($ratingRataRata, 1) : 'Belum ada rating' }}
                            </span>
                        </div>

                        {{-- LOKASI --}}
                        <div class="flex items-center gap-1 text-text-secondary-light">
                            <span class="material-symbols-outlined text-base">location_on</span>
                            <span>{{ $restaurant->address ?? '—' }}</span>
                        </div>

                        {{-- BADGE --}}
                        <span class="bg-primary/10 text-primary text-xs font-bold px-3 py-1 rounded-full">
                            Terverifikasi
                        </span>
                    </div>

                    <p class="text-text-secondary-light leading-relaxed max-w-xl">
                        {{ $restaurant->deskripsi ?? 'Restoran pilihan dengan kualitas terbaik dan pelayanan profesional.' }}
                    </p>
                </div>

                {{-- CTA --}}
                <div class="mt-8">
                    <a href="{{ url('/reservasi/create?restaurant=' . $restaurant->id) }}"
                       class="inline-flex items-center justify-center gap-2
                              rounded-xl bg-primary px-7 py-3
                              text-sm font-bold text-[#0d1b0d]
                              hover:bg-primary-dark transition-all
                              hover:scale-[1.03] active:scale-95 shadow">
                        Reservasi Sekarang
                        <span class="material-symbols-outlined text-[20px]">
                            calendar_month
                        </span>
                    </a>
                </div>

            </div>
        </div>

        {{-- ================= INFORMASI TAMBAHAN ================= --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">

            <div class="bg-white rounded-xl p-6 shadow border">
                <h3 class="font-bold mb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined">schedule</span>
                    Jam Operasional
                </h3>
                <p class="text-sm text-text-secondary-light">
                    {{ $restaurant->jam_operasional ?? '10.00 – 22.00 WIB' }}
                </p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow border">
                <h3 class="font-bold mb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined">groups</span>
                    Kapasitas
                </h3>
                <p class="text-sm text-text-secondary-light">
                    Hingga {{ $restaurant->kapasitas ?? '—' }} orang
                </p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow border">
                <h3 class="font-bold mb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined">verified</span>
                    Status
                </h3>
                <p class="text-sm text-green-600 font-semibold">
                    Aktif & Terverifikasi
                </p>
            </div>

        </div>

        {{-- ================= ULASAN ================= --}}
        <div class="bg-white rounded-2xl shadow border p-8">

            <h2 class="text-2xl font-extrabold mb-8 flex items-center gap-2">
                <span class="material-symbols-outlined text-yellow-500">
                    reviews
                </span>
                Ulasan Pelanggan
            </h2>

            @forelse ($restaurant->ulasans as $ulasan)
                <div class="border-b pb-6 mb-6 last:border-b-0 last:mb-0">

                    {{-- USER --}}
                    <div class="flex items-center gap-3 mb-2">
                        <div class="h-10 w-10 rounded-full bg-primary/20
                                    flex items-center justify-center
                                    font-bold text-primary">
                            {{ strtoupper(substr($ulasan->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-semibold">
                                {{ $ulasan->user->name }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $ulasan->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>

                    {{-- RATING USER --}}
                    <div class="flex items-center gap-1 text-yellow-400 text-sm mb-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="material-symbols-outlined text-sm">
                                {{ $i <= $ulasan->rating ? 'star' : 'star_outline' }}
                            </span>
                        @endfor
                    </div>

                    {{-- ISI ULASAN --}}
                    <p class="text-sm text-gray-700 ml-12">
                        {{ $ulasan->komentar }}
                    </p>

                    {{-- BALASAN RESTORAN --}}
                    @if ($ulasan->balasan)
                        <div class="mt-4 ml-12 bg-gray-50
                                    border-l-4 border-primary
                                    p-4 rounded-lg">
                            <p class="text-xs font-bold text-primary mb-1">
                                Balasan Restoran
                            </p>
                            <p class="text-sm text-gray-700">
                                {{ $ulasan->balasan->balasan }}
                            </p>
                        </div>
                    @endif

                </div>
            @empty
                <p class="text-center text-gray-500">
                    Belum ada ulasan untuk restoran ini.
                </p>
            @endforelse

        </div>

    </div>
</div>
@endsection
