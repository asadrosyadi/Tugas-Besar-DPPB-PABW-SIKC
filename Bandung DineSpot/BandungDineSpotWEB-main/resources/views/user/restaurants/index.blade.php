@extends('layouts.app')

@section('title', 'Daftar Restoran')

@section('content')
<section class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-12">
            <h1 class="text-3xl font-extrabold mb-2">
                Jelajahi Restoran Terbaik di Bandung
            </h1>
            <p class="text-text-secondary-light max-w-2xl">
                Temukan restoran pilihan yang telah diverifikasi dan siap menerima reservasi.
            </p>
        </div>

        {{-- Empty State --}}
        @if($restaurants->isEmpty())
            <div class="text-center py-24 text-text-secondary-light">
                <span class="material-symbols-outlined text-6xl mb-4">restaurant</span>
                <p class="text-lg">Belum ada restoran tersedia.</p>
            </div>
        @else

        {{-- Grid --}}
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

            @foreach($restaurants as $r)
            <div class="group rounded-2xl overflow-hidden bg-surface-light dark:bg-surface-dark border border-[#e7f3e7] dark:border-white/10 shadow-sm hover:shadow-lg transition-all hover:-translate-y-1">

                {{-- Image --}}
                <div class="h-48 w-full overflow-hidden bg-background-dark">
                    <div class="h-full w-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                         style="background-image:url('{{ $r->image ?? 'https://source.unsplash.com/600x400/?restaurant' }}')">
                    </div>
                </div>

                {{-- Content --}}
                <div class="p-5">
                    <h3 class="text-lg font-bold mb-1 group-hover:text-primary transition-colors">
                        {{ $r->name }}
                    </h3>

                    <p class="text-sm text-text-secondary-light mb-4 line-clamp-2">
                        {{ $r->address }}
                    </p>

                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1 text-sm font-bold text-primary">
                            <span class="material-symbols-outlined text-[18px]">verified</span>
                            Terverifikasi
                        </span>

                        <a href="{{ url('/restaurants/'.$r->id) }}"
                        class="inline-flex items-center gap-1 text-sm font-bold text-text-main-light hover:text-primary transition-colors">
                            Lihat Detail
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>

                    </div>
                </div>
            </div>
            @endforeach

        </div>
        @endif

    </div>
</section>
@endsection
