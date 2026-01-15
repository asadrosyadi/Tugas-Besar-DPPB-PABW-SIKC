@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-16">

    {{-- HEADER --}}
    <div class="mb-10 text-center">
        <h1 class="text-4xl font-extrabold mb-2">
            Beri Ulasan
        </h1>
        <p class="text-text-secondary-light">
            Bagikan pengalaman Anda setelah berkunjung
        </p>
    </div>

    {{-- INFO --}}
    <div class="mb-8 p-6 bg-white rounded-2xl border shadow-sm">
        <h2 class="text-xl font-bold mb-1">
            {{ $reservasi->restaurant->nama }}
        </h2>
        <p class="text-sm text-gray-500">
            {{ \Carbon\Carbon::parse($reservasi->waktu_reservasi)->format('d M Y H:i') }}
        </p>
    </div>

    {{-- FORM --}}
    <form method="POST" action="/ulasan" class="bg-white rounded-2xl border shadow-sm p-8 space-y-6">
        @csrf

        <input type="hidden" name="reservasi_id" value="{{ $reservasi->id }}">
        <input type="hidden" name="restaurant_id" value="{{ $reservasi->restaurant->id }}">

        {{-- RATING --}}
        <div>
            <label class="block font-bold mb-3">
                Rating
            </label>

            <div class="flex gap-3 text-3xl text-yellow-400">
                @for ($i = 1; $i <= 5; $i++)
                <label class="cursor-pointer">
                    <input type="radio" name="rating" value="{{ $i }}" class="hidden" required>
                    ⭐
                </label>
                @endfor
            </div>
        </div>

        {{-- KOMENTAR --}}
        <div>
            <label class="block font-bold mb-2">
                Ulasan
            </label>
            <textarea name="komentar" rows="4" required
                placeholder="Ceritakan pengalaman Anda di restoran ini..."
                class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring-primary"></textarea>
        </div>

        {{-- ACTION --}}
        <div class="pt-4">
            <button
                class="w-full h-12 rounded-lg bg-primary font-bold text-[#0d1b0d] hover:bg-primary-dark transition-all hover:scale-[1.02]">
                Kirim Ulasan
            </button>
        </div>

    </form>

</div>
@endsection
