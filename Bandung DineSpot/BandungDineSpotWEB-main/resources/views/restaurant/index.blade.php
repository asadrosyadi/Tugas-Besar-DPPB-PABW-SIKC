@extends('layouts.app')

@section('content')
<div class="bg-background-light dark:bg-background-dark min-h-screen">

    {{-- HERO + SEARCH --}}
    <section class="relative py-20 bg-gradient-to-br from-primary/10 to-white dark:to-background-dark">
        <div class="max-w-6xl mx-auto px-4 text-center">

            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                Temukan Rasa Terbaik di Sekitarmu
            </h1>

            <p class="text-text-secondary-light mb-8">
                Cari dan reservasi restoran favorit dengan mudah
            </p>

            {{-- SEARCH BAR --}}
            <form method="GET" action="{{ route('restaurants.index') }}"
                  class="max-w-3xl mx-auto bg-white dark:bg-surface-dark
                         rounded-2xl shadow flex flex-col md:flex-row gap-3 p-4">

                <input type="text"
       id="searchInput"
       name="q"
       value="{{ request('q') }}"
       placeholder="Cari restoran, lokasi, atau menu favorit"
       class="flex-1 rounded-xl border px-4 py-3
              focus:ring-primary focus:border-primary">


                <button type="submit"
                        class="rounded-xl bg-primary px-8 py-3
                               font-bold text-[#0d1b0d]
                               hover:bg-primary-dark transition">
                    Cari
                </button>
            </form>

        </div>
    </section>

    {{-- QUICK FILTER (UI SAJA, OPSIONAL LOGIC NANTI) --}}
    <section class="py-8">
        <div class="max-w-6xl mx-auto px-4 flex gap-3 overflow-x-auto">

            <span class="px-4 py-2 rounded-full bg-primary/10 text-primary font-semibold whitespace-nowrap">
                Terverifikasi
            </span>
            <span class="px-4 py-2 rounded-full bg-gray-100 dark:bg-white/10 font-semibold whitespace-nowrap">
                Cafe
            </span>
            <span class="px-4 py-2 rounded-full bg-gray-100 dark:bg-white/10 font-semibold whitespace-nowrap">
                Kuliner Lokal
            </span>
            <span class="px-4 py-2 rounded-full bg-gray-100 dark:bg-white/10 font-semibold whitespace-nowrap">
                Hits
            </span>
            <span class="px-4 py-2 rounded-full bg-gray-100 dark:bg-white/10 font-semibold whitespace-nowrap">
                Populer
            </span>

        </div>
    </section>

    {{-- LIST RESTORAN --}}
    <section class="py-12">
        <div class="max-w-6xl mx-auto px-4">

            {{-- JUDUL --}}
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-extrabold">
                    @if(request('q'))
                        Hasil pencarian: "{{ request('q') }}"
                    @else
                        Rekomendasi Restoran
                    @endif
                </h2>
            </div>

            {{-- GRID --}}
            <div id="restaurantGrid"
     class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">


                @forelse ($restaurants as $restaurant)
                    <div class="bg-white dark:bg-surface-dark
                                rounded-2xl shadow hover:shadow-lg
                                transition overflow-hidden">

                        {{-- IMAGE --}}
                        <div class="h-44 bg-gray-100 dark:bg-white/10 overflow-hidden">
                            @if($restaurant->gambar)
                                <img src="{{ asset('storage/'.$restaurant->gambar) }}"
                                     class="w-full h-full object-cover
                                            hover:scale-105 transition">
                            @else
                                <div class="h-full flex items-center justify-center
                                            text-gray-400 text-sm">
                                    Tidak ada foto
                                </div>
                            @endif
                        </div>

                        {{-- CONTENT --}}
                        <div class="p-5 space-y-2">

                            <h3 class="font-bold text-lg leading-tight">
                                {{ $restaurant->name }}
                            </h3>

                            <p class="text-sm text-text-secondary-light line-clamp-2">
                                {{ $restaurant->address }}
                            </p>

                            <div class="pt-3">
                                <a href="{{ route('restaurants.show', $restaurant) }}"
                                   class="inline-block w-full text-center
                                          rounded-xl bg-primary px-4 py-2
                                          text-sm font-bold text-[#0d1b0d]
                                          hover:bg-primary-dark transition">
                                    Lihat & Reservasi
                                </a>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="col-span-full text-center py-16 text-text-secondary-light">
                        Tidak ada restoran ditemukan.
                    </div>
                @endforelse

            </div>

            {{-- PAGINATION --}}
            <div class="mt-10">
                {{ $restaurants->withQueryString()->links() }}
            </div>

        </div>
    </section>





</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    loadRekomendasi();

    $('#searchInput').on('keyup', function () {
        let q = $(this).val();

        if (q.length === 0) {
            loadRekomendasi();
            return;
        }

        $.get("{{ route('ajax.restaurants.search') }}", { q: q }, function (data) {
            render(data);
        });
    });

    function loadRekomendasi() {
        $.get("{{ route('ajax.restaurants.rekomendasi') }}", function (data) {
            render(data);
        });
    }

    function render(data) {
        let html = '';

        if (data.length === 0) {
            html = `
                <div class="col-span-full text-center py-16 text-text-secondary-light">
                    Tidak ada restoran ditemukan.
                </div>`;
        }

        data.forEach(r => {
            html += `
            <div class="bg-white dark:bg-surface-dark
                        rounded-2xl shadow hover:shadow-lg
                        transition overflow-hidden">

                <div class="h-44 bg-gray-100 dark:bg-white/10 overflow-hidden">
                    ${r.gambar 
                        ? `<img src="/storage/${r.gambar}" class="w-full h-full object-cover hover:scale-105 transition">`
                        : `<div class="h-full flex items-center justify-center text-gray-400 text-sm">
                            Tidak ada foto
                           </div>`
                    }
                </div>

                <div class="p-5 space-y-2">
                    <h3 class="font-bold text-lg leading-tight">${r.name}</h3>
                    <p class="text-sm text-text-secondary-light line-clamp-2">
                        ${r.address ?? '-'}
                    </p>

                    <div class="pt-3">
                        <a href="/restaurants/${r.id}"
                           class="inline-block w-full text-center
                                  rounded-xl bg-primary px-4 py-2
                                  text-sm font-bold text-[#0d1b0d]
                                  hover:bg-primary-dark transition">
                            Lihat & Reservasi
                        </a>
                    </div>
                </div>
            </div>`;
        });

        $('#restaurantGrid').html(html);
    }
});
</script>


@endsection
