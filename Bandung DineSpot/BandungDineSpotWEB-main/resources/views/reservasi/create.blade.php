@extends('layouts.app')

@section('content')
<div class="bg-background-light dark:bg-background-dark py-12">

    <div class="max-w-3xl mx-auto px-4">

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-text-main-light dark:text-text-main-dark">
                Reservasi Meja
            </h1>
            <p class="text-text-secondary-light mt-1">
                Lengkapi detail reservasi Anda untuk <span class="font-semibold">{{ $restaurant->nama }}</span>
            </p>
        </div>

        {{-- CARD --}}
        <form method="POST" action="{{ url('/reservasi') }}"
              class="bg-white dark:bg-surface-dark rounded-2xl p-6 shadow border border-[#e7f3e7] dark:border-white/5 space-y-5">
            @csrf

            <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">

            {{-- TANGGAL --}}
            <div>
                <label class="font-semibold block mb-1">Tanggal & Waktu</label>
                <input type="datetime-local" name="waktu_reservasi" required
                       class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring-primary">
            </div>

            {{-- JUMLAH TAMU --}}
            <div>
                <label class="font-semibold block mb-1">Jumlah Tamu</label>
                <input type="number" name="jumlah_tamu" min="1" required
                       class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring-primary">
            </div>

            {{-- CATATAN --}}
            <div>
                <label class="font-semibold block mb-1">Catatan (opsional)</label>
                <textarea name="catatan" rows="3"
                          placeholder="Contoh: ulang tahun, dekat jendela, dll"
                          class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring-primary"></textarea>
            </div>

            {{-- CTA --}}
            <button
                class="w-full flex items-center justify-center gap-2 bg-primary text-[#0d1b0d]
                       py-3 rounded-lg font-bold hover:bg-primary-dark transition-all hover:scale-[1.02]">
                Kirim Reservasi
                <span class="material-symbols-outlined">send</span>
            </button>

        </form>

    </div>
</div>
@endsection
