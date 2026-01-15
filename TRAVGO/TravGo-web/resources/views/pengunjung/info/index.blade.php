@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 space-y-6">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-500 rounded-2xl p-6 text-white shadow">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-2xl font-extrabold">Info & Berita</h1>
                <p class="text-blue-100 text-sm">Update terbaru, promo, dan informasi penting.</p>
            </div>

            <form method="GET" action="{{ route('info.index') }}" class="relative w-full sm:w-96">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-blue-300">🔍</span>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari berita..."
                       class="w-full pl-10 pr-4 py-3 rounded-xl text-gray-800 bg-white
                              focus:outline-none focus:ring-2 focus:ring-blue-200" />
            </form>
        </div>
    </div>

    {{-- LIST --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($beritas as $b)
            <a href="{{ route('info.show', $b) }}"
               class="group bg-white rounded-2xl overflow-hidden shadow border border-blue-100 hover:shadow-lg transition">
                <div class="relative h-44">
                    @if($b->thumbnail)
                        <img src="{{ asset('storage/'.$b->thumbnail) }}" class="h-full w-full object-cover">
                    @else
                        <div class="h-full w-full bg-blue-50 flex items-center justify-center text-blue-600 font-bold">
                            INFO
                        </div>
                    @endif
                    <div class="absolute bottom-3 left-3 text-xs px-3 py-1 rounded-full bg-white/90 text-blue-700 font-semibold">
                        {{ $b->published_at?->format('d M Y') ?? $b->created_at->format('d M Y') }}
                    </div>
                </div>

                <div class="p-5 space-y-2">
                    <h3 class="font-extrabold text-lg text-gray-900 group-hover:text-blue-700 transition">
                        {{ $b->judul }}
                    </h3>

                    <p class="text-sm text-gray-600">
                        {{ \Illuminate\Support\Str::limit($b->ringkasan ?? strip_tags($b->konten), 90) }}
                    </p>

                    <div class="text-sm font-semibold text-blue-600">
                        Baca selengkapnya →
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white border rounded-xl p-6 text-center text-gray-500">
                Belum ada berita.
            </div>
        @endforelse
    </div>

    <div>
        {{ $beritas->links() }}
    </div>
</div>
@endsection
