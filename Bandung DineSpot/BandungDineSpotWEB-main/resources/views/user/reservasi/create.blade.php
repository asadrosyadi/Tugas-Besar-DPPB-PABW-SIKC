@extends('layouts.app')

@section('title', 'Reservasi Restoran')

@section('content')
<section class="py-14">
    <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold mb-2">
                Reservasi di {{ $restaurant->name }}
            </h1>
            <p class="text-text-secondary-light">
                Isi detail reservasi Anda dengan benar.
            </p>
        </div>

        {{-- Form --}}
        <form method="POST" action="/reservasi"
              class="bg-surface-light dark:bg-surface-dark border border-[#e7f3e7] rounded-2xl p-6 space-y-6">
            @csrf

            <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">

            {{-- Waktu --}}
            <div>
                <label class="block text-sm font-bold mb-1">Tanggal & Jam</label>
                <input type="datetime-local" name="waktu_reservasi"
                       class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring-primary"
                       required>
            </div>

            {{-- Jumlah Tamu --}}
            <div>
                <label class="block text-sm font-bold mb-1">Jumlah Tamu</label>
                <input type="number" name="jumlah_tamu" min="1"
                       class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring-primary"
                       required>
            </div>

            {{-- Catatan --}}
            <div>
                <label class="block text-sm font-bold mb-1">Catatan (Opsional)</label>
                <textarea name="catatan" rows="3"
                          class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring-primary"
                          placeholder="Contoh: meja dekat jendela"></textarea>
            </div>

            {{-- Action --}}
            <div class="flex gap-4 pt-4">
                <button type="submit"
                        class="flex-1 h-11 rounded-lg bg-primary font-bold text-[#0d1b0d] hover:bg-primary-dark transition-colors">
                    Konfirmasi Reservasi
                </button>

                <a href="/restaurants/{{ $restaurant->id }}"
                   class="flex-1 h-11 rounded-lg border border-[#e7f3e7] flex items-center justify-center font-bold hover:bg-black/5 transition-colors">
                    Batal
                </a>
            </div>
        </form>

    </div>
</section>
@endsection
