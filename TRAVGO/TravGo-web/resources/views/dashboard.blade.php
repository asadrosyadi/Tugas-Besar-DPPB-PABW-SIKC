@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 space-y-6">

    {{-- HERO / SEARCH --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-500 rounded-2xl p-6 text-white shadow">
        <div class="flex flex-col gap-4">
            <div>
                <h1 class="text-2xl font-extrabold">TravGo</h1>
                <p class="text-blue-100 text-sm">Temukan paket wisata terbaik</p>
            </div>

            <form method="GET" action="{{ route('dashboard') }}" class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-blue-400">🔍</span>
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari paket / kategori…"
                    class="w-full pl-10 pr-4 py-3 rounded-xl text-gray-800
                           bg-white focus:outline-none focus:ring-2 focus:ring-blue-300"
                />
            </form>
        </div>
    </div>

    {{-- QUICK MENU --}}
    @php
        $menus = [
            [
                'title' => 'Jelajahi',
                'desc'  => 'Cari ide destinasi populer',
                'icon'  => '🗺️',
                'href'  => route('jelajahi'),
            ],
            [
                'title' => 'Paket',
                'desc'  => 'Pilih paket sesuai budget',
                'icon'  => '🧳',
                // GANTI kalau route paket kamu beda:
                // contoh: route('pakets.index') / route('pengunjung.pakets.index') dll
                'href'  => url('/pakets'),
            ],
            [
                'title' => 'Info',
                'desc'  => 'Update & promo terbaru',
                'icon'  => '📰',
                'href'  => route('info.index'),
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($menus as $m)
            <a href="{{ $m['href'] }}"
               class="block bg-white border border-blue-100 rounded-2xl p-5
                      hover:border-blue-400 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500">{{ $m['title'] }}</div>
                        <div class="text-lg font-extrabold text-gray-900">{{ $m['title'] }}</div>
                        <div class="text-xs text-gray-500 mt-1">{{ $m['desc'] }}</div>
                    </div>

                    <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 text-xl">
                        {{ $m['icon'] }}
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    {{-- TRENDING HEADER --}}
    <div class="flex items-end justify-between">
        <div>
            <h2 class="text-xl font-extrabold text-gray-900">
                Trending <span class="text-blue-600">🔥</span>
            </h2>
            <p class="text-sm text-gray-500">Rekomendasi paket yang sedang ramai</p>
        </div>

        <a href="{{ url('/pakets') }}"
           class="text-sm font-semibold text-blue-600 hover:underline">
            Lihat semua
        </a>
    </div>

    {{-- TRENDING CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($pakets as $paket)
            <div class="bg-white rounded-2xl overflow-hidden shadow
                        hover:shadow-lg transition border border-blue-100">
                <div class="relative h-44">
                    @if($paket->thumbnail)
                        <img src="{{ asset('storage/'.$paket->thumbnail) }}"
                             class="h-full w-full object-cover">
                    @else
                        <div class="h-full w-full bg-blue-50 flex items-center justify-center text-blue-600 font-bold">
                            No Image
                        </div>
                    @endif

                    <span class="absolute top-3 left-3 text-xs px-3 py-1 rounded-full
                                 bg-blue-600 text-white font-semibold">
                        {{ $paket->kategori?->nama ?? 'Tanpa Kategori' }}
                    </span>
                </div>

                <div class="p-5 space-y-3">
                    <h3 class="font-extrabold text-lg text-gray-900">
                        {{ $paket->nama }}
                    </h3>

                    <p class="text-sm text-gray-600">
                        {{ \Illuminate\Support\Str::limit($paket->deskripsi, 80) }}
                    </p>

                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs text-gray-500">Mulai dari</div>
                            <div class="text-lg font-extrabold text-blue-600">
                                Rp {{ number_format($paket->harga,0,',','.') }}
                            </div>
                        </div>

                        <a href="{{ route('pengunjung.pemesanans.create', $paket) }}"
                           class="px-4 py-2 rounded-xl bg-blue-600 text-white
                                  font-semibold hover:bg-blue-700 transition">
                            Pesan
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border rounded-xl p-6 text-center text-gray-500">
                Belum ada paket untuk ditampilkan.
            </div>
        @endforelse
    </div>

</div>
@endsection
