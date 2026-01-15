@extends('layouts.app')

@section('title', $restaurant->name)

@section('content')
<section class="py-14">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

        {{-- Image --}}
        <div class="mb-10 overflow-hidden rounded-3xl bg-background-dark">
            <div class="h-72 w-full bg-cover bg-center"
                 style="background-image:url('{{ $restaurant->image ?? 'https://source.unsplash.com/1200x600/?restaurant' }}')">
            </div>
        </div>

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-4xl font-extrabold mb-3">
                {{ $restaurant->name }}
            </h1>

            <p class="text-text-secondary-light max-w-2xl">
                {{ $restaurant->address }}
            </p>

            <div class="mt-4 inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1 text-sm font-bold text-primary">
                <span class="material-symbols-outlined text-[18px]">verified</span>
                Terverifikasi
            </div>
        </div>

        {{-- Info --}}
        <div class="grid md:grid-cols-3 gap-6 mb-10">

            <div class="p-6 rounded-2xl bg-surface-light dark:bg-surface-dark border border-[#e7f3e7]">
                <p class="text-sm text-text-secondary-light mb-1">Jam Operasional</p>
                <p class="font-bold">
                    {{ $restaurant->open_time ?? '10:00' }} - {{ $restaurant->close_time ?? '22:00' }}
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-surface-light dark:bg-surface-dark border border-[#e7f3e7]">
                <p class="text-sm text-text-secondary-light mb-1">Kontak</p>
                <p class="font-bold">
                    {{ $restaurant->phone ?? '-' }}
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-surface-light dark:bg-surface-dark border border-[#e7f3e7]">
                <p class="text-sm text-text-secondary-light mb-1">Status</p>
                <p class="font-bold text-primary">
                    Buka
                </p>
            </div>
        </div>

        {{-- Description --}}
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-3">Tentang Restoran</h2>
            <p class="text-text-secondary-light leading-relaxed">
                {{ $restaurant->description ?? 'Deskripsi restoran belum tersedia.' }}
            </p>
        </div>

        {{-- CTA --}}
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ url('/reservasi/create?restaurant='.$restaurant->id) }}"
               class="flex h-12 items-center justify-center gap-2 rounded-lg bg-primary px-6 text-base font-bold text-[#0d1b0d] hover:bg-primary-dark transition-all hover:scale-105 shadow-sm">
                <span class="material-symbols-outlined">calendar_month</span>
                Reservasi Sekarang
            </a>

            <a href="/restaurants"
               class="flex h-12 items-center justify-center rounded-lg border border-[#e7f3e7] px-6 font-bold hover:bg-black/5 transition-colors">
                Kembali
            </a>
        </div>

    </div>
</section>
@endsection
