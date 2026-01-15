@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6 space-y-6">

    <a href="{{ route('info.index') }}" class="text-sm font-semibold text-blue-600 hover:underline">
        ← Kembali ke Info
    </a>

    <div class="bg-white rounded-2xl shadow border border-blue-100 overflow-hidden">
        @if($berita->thumbnail)
            <div class="h-64">
                <img src="{{ asset('storage/'.$berita->thumbnail) }}" class="h-full w-full object-cover">
            </div>
        @endif

        <div class="p-6 space-y-3">
            <div class="text-sm text-gray-500">
                {{ $berita->published_at?->format('d M Y, H:i') ?? $berita->created_at->format('d M Y, H:i') }}
            </div>

            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                {{ $berita->judul }}
            </h1>

            @if($berita->ringkasan)
                <p class="text-gray-600">
                    {{ $berita->ringkasan }}
                </p>
            @endif

            <div class="prose max-w-none prose-blue">
                {!! nl2br(e($berita->konten)) !!}
            </div>
        </div>
    </div>

    {{-- BERITA LAINNYA --}}
    @if($lainnya->count())
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-xl font-extrabold text-gray-900">Berita Lainnya</h2>
                <p class="text-sm text-gray-500">Rekomendasi info lain untuk kamu.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($lainnya as $b)
                <a href="{{ route('info.show', $b) }}"
                   class="group bg-white rounded-2xl overflow-hidden shadow border border-blue-100 hover:shadow-lg transition">
                    <div class="relative h-36">
                        @if($b->thumbnail)
                            <img src="{{ asset('storage/'.$b->thumbnail) }}" class="h-full w-full object-cover">
                        @else
                            <div class="h-full w-full bg-blue-50 flex items-center justify-center text-blue-600 font-bold">
                                INFO
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <div class="text-xs text-gray-500 mb-1">
                            {{ $b->published_at?->format('d M Y') ?? $b->created_at->format('d M Y') }}
                        </div>
                        <div class="font-extrabold text-gray-900 group-hover:text-blue-700 transition">
                            {{ \Illuminate\Support\Str::limit($b->judul, 55) }}
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
