@extends('layouts.app')

@section('title', 'Penginapan')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <h4 class="fw-bold mb-3">Ayo Tentukan Lokasi Penginapan Mu!</h4>

    {{-- Search --}}
    <form method="GET"
          action="{{ route('pengunjung.penginapan.index') }}"
          class="mb-4">
        <div class="input-group">
            <select name="location" class="form-select" style="max-width:180px">
                <option value="">Pilih Lokasi</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc }}"
                        {{ request('location') == $loc ? 'selected' : '' }}>
                        {{ $loc }}
                    </option>
                @endforeach
            </select>

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari Penginapan..."
                   value="{{ request('search') }}">

            <button class="btn btn-primary">
                🔍
            </button>
        </div>
    </form>

    {{-- Rekomendasi --}}
    <h6 class="fw-semibold mb-3">
        Rekomendasi Penginapan Untuk Kamu
    </h6>

    {{-- Location Chips --}}
    <div class="mb-4 d-flex flex-wrap gap-2">
        @foreach ($locations as $loc)
            <a href="{{ route('pengunjung.penginapan.index', ['location' => $loc]) }}"
               class="btn btn-sm
               {{ request('location') == $loc ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $loc }}
            </a>
        @endforeach
    </div>

    {{-- Grid Card --}}
    <div class="row g-4">
        @forelse ($penginapans as $item)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm border-0">

                    {{-- Image --}}
                    <div class="ratio ratio-4x3 bg-light">
                        <img src="{{ $item->thumbnail
                            ? asset($item->thumbnail)
                            : asset('images/placeholder.png') }}"
                             class="card-img-top object-fit-cover"
                             alt="{{ $item->name }}">
                    </div>

                    {{-- Body --}}
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-semibold mb-1">
                            {{ $item->name }}
                        </h6>

                        <small class="text-muted mb-2">
                            <i class="bi bi-geo-alt"></i>
                            {{ $item->location }}
                        </small>

                        <div class="mt-auto">
                            <a href="{{ route('pengunjung.penginapan.show', $item) }}"
                               class="btn btn-success btn-sm w-100">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                Penginapan tidak ditemukan
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $penginapans->withQueryString()->links() }}
    </div>

</div>
@endsection
