@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-extrabold text-gray-800">Jelajahi Destinasi</h1>
    <p class="text-gray-600 mb-6">Cari ide destinasi populer untuk liburanmu</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($kategoris as $kategori)
            <a href="{{ route('jelajahi.show', $kategori) }}"
               class="group bg-white rounded-2xl border p-6 hover:shadow-md transition">

                <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center text-xl">
                    🗺️
                </div>

                <h3 class="mt-4 font-bold text-lg text-gray-800 group-hover:text-blue-600">
                    {{ $kategori->nama }}
                </h3>

                <p class="mt-1 text-sm text-gray-600">
                    {{ $kategori->deskripsi ?? 'Lihat paket wisata di destinasi ini' }}
                </p>
            </a>
        @endforeach
    </div>
</div>
@endsection
