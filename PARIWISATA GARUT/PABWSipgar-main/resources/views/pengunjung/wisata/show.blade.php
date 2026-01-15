@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pengunjung.wisata.index') }}">Wisata</a></li>
            <li class="breadcrumb-item active">{{ $wisata->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Gambar Wisata --}}
        <div class="col-md-6">
            <div class="card shadow-sm">
                <img
                    src="{{ $wisata->image ? asset('storage/'.$wisata->image) : asset('images/wisata-default.jpg') }}"
                    class="img-fluid rounded"
                    alt="{{ $wisata->name }}"
                >
            </div>
        </div>

        {{-- Info Wisata --}}
        <div class="col-md-6">
            <h2 class="fw-bold">{{ $wisata->name }}</h2>

            <span class="badge bg-success mb-2">{{ $wisata->category }}</span>

            <p class="text-muted mt-2">
                <i class="bi bi-geo-alt"></i> {{ $wisata->location }}
            </p>

            <h4 class="text-primary fw-bold">
                Rp {{ number_format($wisata->price, 0, ',', '.') }}
                <small class="text-muted">/{{ $wisata->price_type }}</small>
            </h4>

            <p class="mt-3">
                {{ $wisata->description }}
            </p>

            <ul class="list-group list-group-flush my-3">
                <li class="list-group-item">
                    <strong>Kuota Tersedia:</strong> {{ $wisata->quota }}
                </li>
                <li class="list-group-item">
                    <strong>Jam Operasional:</strong>
                    {{ $wisata->opening_info ?? 'Tidak tersedia' }}
                </li>
                <li class="list-group-item">
                    <strong>Terjual:</strong> {{ $soldCount ?? 0 }} tiket
                </li>
            </ul>

            {{-- Tombol Pesan --}}
            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="service_type" value="wisata">
                <input type="hidden" name="wisata_id" value="{{ $wisata->id }}">
                
                <div class="mb-3">
                    <label for="date" class="form-label">Tanggal Kunjungan</label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        class="form-control @error('date') is-invalid @enderror"
                        value="{{ old('date') }}"
                        required
                    >
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="row g-2 align-items-end">
                    <div class="col-4">
                        <label for="quantity" class="form-label">Jumlah Tiket</label>
                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            class="form-control @error('quantity') is-invalid @enderror"
                            min="1"
                            max="{{ $wisata->quota }}"
                            value="{{ old('quantity', 1) }}"
                            required
                        >
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-8">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-ticket-perforated"></i>
                            Pesan Tiket
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Wisata Terkait --}}
    @if ($relatedWisata->count())
        <hr class="my-5">

        <h4 class="fw-bold mb-4">Wisata Terkait</h4>

        <div class="row g-4">
            @foreach ($relatedWisata as $item)
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <img
                            src="{{ $item->image ? asset('storage/'.$item->image) : asset('images/wisata-default.jpg') }}"
                            class="card-img-top"
                            alt="{{ $item->name }}"
                        >
                        <div class="card-body">
                            <h6 class="fw-bold">{{ $item->name }}</h6>
                            <p class="text-muted small mb-1">{{ $item->location }}</p>
                            <p class="fw-semibold text-primary mb-2">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>
                            <a
                                href="{{ route('pengunjung.wisata.show', $item->id) }}"
                                class="btn btn-outline-primary btn-sm w-100"
                            >
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
