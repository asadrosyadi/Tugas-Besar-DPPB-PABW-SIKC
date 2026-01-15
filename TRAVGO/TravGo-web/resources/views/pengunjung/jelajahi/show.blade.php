@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <a href="{{ route('jelajahi') }}" class="text-sm text-blue-600 hover:underline">
        ← Kembali ke Destinasi
    </a>

    <h1 class="mt-2 text-2xl font-extrabold text-gray-800">
        Destinasi: {{ $kategori->nama }}
    </h1>

    <p class="text-gray-600 mb-6">
        {{ $kategori->deskripsi }}
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($pakets as $paket)
            <div class="bg-white rounded-2xl border overflow-hidden shadow-sm">
                @if($paket->thumbnail)
                    <img src="{{ asset('storage/'.$paket->thumbnail) }}"
                         class="h-40 w-full object-cover">
                @endif

                <div class="p-4">
                    <h3 class="font-bold text-lg">{{ $paket->nama }}</h3>
                    <p class="text-sm text-gray-600 mb-2">
                        {{ Str::limit($paket->deskripsi, 80) }}
                    </p>

                    <div class="flex justify-between items-center mt-3">
                        <span class="font-semibold text-blue-600">
                            Rp {{ number_format($paket->harga,0,',','.') }}
                        </span>

                        <a href="{{ route('pengunjung.pemesanans.create', $paket) }}"
                           class="px-4 py-2 bg-blue-600 text-white rounded-xl text-sm hover:bg-blue-700">
                            Pesan
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500">Belum ada paket di destinasi ini.</p>
        @endforelse
    </div>
</div>
@endsection
