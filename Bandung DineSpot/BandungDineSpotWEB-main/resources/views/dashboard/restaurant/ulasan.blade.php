@extends('layouts.app')

@section('content')
<div class="bg-background-light py-12">
    <div class="max-w-7xl mx-auto px-4">

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-text-main-light">
                Ulasan Pelanggan
            </h1>
            <p class="mt-2 text-sm text-text-secondary-light">
                Kelola dan balas ulasan dari pelanggan
            </p>
        </div>

        {{-- LIST ULASAN --}}
        <div class="space-y-6">
        @forelse ($ulasans as $u)

            <div class="bg-white rounded-2xl p-6 shadow border border-[#e7f3e7]">

                {{-- USER + RATING --}}
                <div class="flex items-center justify-between mb-3">
                    <div class="font-semibold">
                        {{ $u->user->name }}
                    </div>
                    <div class="flex gap-1 text-yellow-400 text-sm">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="material-symbols-outlined text-[18px]">
                                {{ $i <= $u->rating ? 'star' : 'star_outline' }}
                            </span>
                        @endfor
                    </div>
                </div>

                {{-- KOMENTAR --}}
                <p class="text-sm text-gray-700 mb-4">
                    {{ $u->komentar }}
                </p>

                {{-- BALASAN --}}
                @if ($u->balasan)
                    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mt-4">
                        <p class="text-xs text-green-700 font-bold mb-1">
                            Balasan Restoran
                        </p>
                        <p class="text-sm text-gray-700">
                            {{ $u->balasan->balasan }}
                        </p>
                    </div>
                @else
                    {{-- FORM BALAS --}}
                    <form method="POST"
                          action="{{ route('ulasan.balas', $u->id) }}"
                          class="mt-4">
                        @csrf
                        <textarea name="balasan"
                                  rows="3"
                                  class="w-full rounded-xl border-gray-300 text-sm
                                         focus:ring-primary focus:border-primary"
                                  placeholder="Tulis balasan profesional untuk pelanggan..."></textarea>
                        <div class="mt-3 text-right">
                            <button
                                class="px-5 py-2 rounded-lg bg-primary text-black
                                       text-sm font-bold hover:bg-primary-dark transition">
                                Kirim Balasan
                            </button>
                        </div>
                    </form>
                @endif

            </div>

        @empty
            <div class="text-center text-gray-500 py-12">
                Belum ada ulasan masuk.
            </div>
        @endforelse
        </div>

    </div>
</div>
@endsection
