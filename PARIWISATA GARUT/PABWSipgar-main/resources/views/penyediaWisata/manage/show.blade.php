@extends('layouts.dashboard')

@section('title', 'Detail Wisata')
@section('page_title', 'Detail Wisata')
@section('page_subtitle', 'Informasi lengkap wisata Anda')

@section('header_actions')
<a href="{{ route('penyediaWisata.manage.edit', $wisata->id) }}"
   class="btn btn-outline-primary btn-sm">
    <i class="bi bi-pencil"></i> Edit
</a>
<a href="{{ route('penyediaWisata.manage.index') }}"
   class="btn btn-outline-secondary btn-sm ms-2">
    Kembali
</a>
@endsection

@section('content')
<div class="row g-4">

    {{-- FOTO --}}
    <div class="col-lg-5">
        <div class="card shadow-sm border-0">
            @if($wisata->image)
                <img src="{{ asset('storage/'.$wisata->image) }}"
                     class="img-fluid rounded"
                     alt="{{ $wisata->name }}">
            @else
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-image fs-1"></i>
                    <p class="mt-2">Tidak ada gambar</p>
                </div>
            @endif
        </div>
    </div>

    {{-- INFO UTAMA --}}
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">

                <h4 class="fw-bold mb-1">{{ $wisata->name }}</h4>
                <span class="badge bg-primary mb-3">
                    {{ $wisata->category }}
                </span>

                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item px-0">
                        <strong>Harga:</strong>
                        Rp {{ number_format($wisata->price, 0, ',', '.') }}
                        <small class="text-muted">/ {{ $wisata->price_type }}</small>
                    </li>

                    <li class="list-group-item px-0">
                        <strong>Kuota:</strong> {{ $wisata->quota }} orang
                    </li>

                    <li class="list-group-item px-0">
                        <strong>Lokasi:</strong>
                        {{ $wisata->location ?? '-' }}
                    </li>

                    <li class="list-group-item px-0">
                        <strong>Status:</strong>
                        @if($wisata->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </li>
                </ul>

            </div>
        </div>
    </div>

    {{-- DESKRIPSI --}}
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Deskripsi Wisata</h6>
                <p class="text-muted mb-0">
                    {{ $wisata->description }}
                </p>
            </div>
        </div>
    </div>

    {{-- INFORMASI BUKA --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Informasi Buka</h6>
                <p class="text-muted mb-0">
                    {{ $wisata->opening_info ?? 'Tidak tersedia' }}
                </p>
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="col-12">
        <div class="row g-3">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-people fs-3 text-primary"></i>
                        <h5 class="fw-bold mt-2">{{ $totalPengunjung }}</h5>
                        <small class="text-muted">Total Pengunjung</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-cash-coin fs-3 text-success"></i>
                        <h5 class="fw-bold mt-2">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </h5>
                        <small class="text-muted">Total Pendapatan</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-star-fill fs-3 text-warning"></i>
                        <h5 class="fw-bold mt-2">
                            {{ number_format($avgRating ?? 0, 1) }}
                        </h5>
                        <small class="text-muted">Rating Rata-rata</small>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
