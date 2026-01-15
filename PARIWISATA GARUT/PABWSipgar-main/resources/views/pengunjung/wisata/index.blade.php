@extends('layouts.app')

@section('title', 'Daftar Wisata')

@section('content')
<div class="container my-4">

    <!-- HEADER & SEARCH -->
    <div class="mb-4">
        <h5 class="fw-bold">Ayo Tentukan Destinasi Wisata Kamu!</h5>

        <form method="GET" action="{{ route('pengunjung.wisata.index') }}" class="mt-2">
            <div class="input-group" style="max-width: 420px;">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Cari Destinasi Wisata..."
                >
                <button class="btn btn-primary">
                    🔍
                </button>
            </div>
        </form>
    </div>

    <div class="row">
        <!-- SIDEBAR FILTER -->
        <div class="col-md-3">
            <form method="GET" action="{{ route('pengunjung.wisata.index') }}">
                <!-- keep search value -->
                <input type="hidden" name="search" value="{{ request('search') }}">

                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold">Kategori</h6>

                        @foreach ($categories as $category)
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="radio"
                                name="category"
                                value="{{ $category }}"
                                id="cat-{{ $loop->index }}"
                                {{ request('category') == $category ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="cat-{{ $loop->index }}">
                                {{ ucfirst($category) }}
                            </label>
                        </div>
                        @endforeach

                        <div class="mt-3 d-grid">
                            <button class="btn btn-success btn-sm">
                                Terapkan Filter
                            </button>
                        </div>

                        @if(request()->filled('category'))
                        <div class="mt-2 text-center">
                            <a href="{{ route('pengunjung.wisata.index') }}" class="text-decoration-none small">
                                Reset Filter
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- LIST WISATA -->
        <div class="col-md-9">
            <div class="row g-3">

                @forelse ($wisatas as $wisata)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">

                        <!-- IMAGE -->
                        @if($wisata->image)
                            <img
                                src="{{ asset('storage/' . $wisata->image) }}"
                                class="card-img-top"
                                style="height:140px; object-fit:cover;"
                            >
                        @else
                            <div class="bg-secondary" style="height:140px;"></div>
                        @endif

                        <div class="card-body">
                            <h6 class="fw-bold text-success mb-1">
                                {{ $wisata->name }}
                            </h6>

                            <small class="text-muted d-block">
                                📍 {{ $wisata->location ?? 'Garut' }}
                            </small>

                            <small class="text-muted">
                                Penyedia: {{ $wisata->penyedia_wisata->name ?? '-' }}
                            </small>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fw-bold text-primary">
                                    Rp {{ number_format($wisata->price, 0, ',', '.') }}
                                </span>

                                <a
                                    href="{{ route('pengunjung.wisata.show', $wisata->id) }}"
                                    class="btn btn-success btn-sm"
                                >
                                    Pesan Tiket
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        Wisata tidak ditemukan.
                    </div>
                </div>
                @endforelse

            </div>

            <!-- PAGINATION -->
            <div class="mt-4">
                {{ $wisatas->withQueryString()->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
