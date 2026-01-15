@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 space-y-6">

    <div class="flex items-end justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Semua Paket</h1>
            <p class="text-gray-600">Pilih paket wisata yang tersedia</p>
        </div>

        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-blue-600 hover:underline">
            ← Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($pakets as $paket)
            <div class="bg-indigo-50/50 rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition flex flex-col">
                <!-- Image -->
                <div class="relative h-48 w-full">
                    @if($paket->thumbnail)
                        <img src="{{ asset('storage/'.$paket->thumbnail) }}" class="h-full w-full object-cover">
                    @else
                        <div class="h-full w-full bg-blue-100 flex items-center justify-center text-blue-500">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Content -->
                <div class="p-5 flex flex-col flex-1">
                    <!-- Title -->
                    <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $paket->nama }}</h3>

                    <!-- Hotel Info -->
                    @if($paket->hotel_nama)
                    <div class="flex items-center text-gray-600 mb-2">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="text-sm font-medium">{{ $paket->hotel_nama }}</span>
                    </div>
                    @endif

                    <!-- Rating -->
                    <div class="flex items-center text-gray-600 mb-2">
                        <svg class="w-5 h-5 mr-2 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <span class="text-sm font-medium">{{ $paket->rating }} / 5</span>
                    </div>

                    <!-- Price & Duration -->
                    <div class="flex items-center space-x-4 mb-2">
                        <div class="flex items-center text-green-600">
                            <span class="font-bold text-lg">Rp {{ number_format($paket->harga, 0, ',', '') }}</span>
                        </div>
                        <div class="flex items-center text-gray-600">
                             <svg class="w-5 h-5 mr-1 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm font-medium">{{ $paket->durasi_hari }} Hari</span>
                        </div>
                    </div>

                    <!-- Capacity -->
                    <div class="flex items-center text-gray-600 mb-4">
                        <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="text-sm font-medium">Kapasitas: {{ $paket->kapasitas }} orang</span>
                    </div>

                    <!-- Amenities -->
                    <div class="flex items-center space-x-3 text-gray-500 mb-6">
                        @if($paket->has_wifi)
                        <div class="flex items-center" title="Wifi">
                            <svg class="w-5 h-5 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                            </svg>
                            <span class="text-xs">wifi</span>
                        </div>
                        @endif
                        
                        @if($paket->has_pool)
                        <div class="flex items-center" title="Pool">
                            <svg class="w-5 h-5 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /> <!-- Using simpler icon for pool as quick sub, usually waves -->
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 14.5a2.5 2.5 0 005 0v-4a2.5 2.5 0 00-5 0v4zM15 14.5a2.5 2.5 0 005 0v-4a2.5 2.5 0 00-5 0v4z" />
                            </svg>
                            <span class="text-xs">pool</span>
                        </div>
                        @endif

                        @if($paket->has_restaurant)
                        <div class="flex items-center" title="Restaurant">
                            <svg class="w-5 h-5 mr-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 .75.75 0 00-.75.75v5.25c0 .414.336.75.75.75h23.25c.414 0 .75-.336.75-.75v-5.25a.75.75 0 00-.75-.75h-.75zM12 3v13m0-13C9 3 9 7 9 7h6s0-4-3-4zM6 7v8M6 7H3M18 7v8M18 7h3" />
                            </svg>
                            <span class="text-xs">restaurant</span>
                        </div>
                        @endif
                    </div>

                    <!-- Create Spacer to push button to bottom -->
                    <div class="mt-auto">
                        <a href="{{ route('pengunjung.pemesanans.create', $paket) }}" 
                           class="block w-full text-center px-4 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition">
                            Pesan Sekarang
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

    <div class="mt-6">
        {{ $pakets->links() }}
    </div>
</div>
@endsection
