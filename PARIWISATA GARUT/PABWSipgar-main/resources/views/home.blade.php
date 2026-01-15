@extends('layouts.app')

@section('content')
<div class="container my-4">

    <!-- HERO -->
    <div class="hero mb-4">
        <div class="hero-overlay"></div>
        <div class="hero-content h-100 d-flex align-items-center justify-content-center">
            <h2 class="fw-bold">Explore Garut’s Wonders</h2>
        </div>
    </div>

    <!-- PROMO BANNER -->
    <div class="promo-card p-4 mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">GARUT ADVENTURE SALE</h5>
            <small>Diskon hingga Rp50rb & Cashback Rp1,2jt</small>
        </div>
        <button class="btn btn-light btn-sm fw-bold">Ambil Promo</button>
    </div>

    <!-- INFO KUPON -->
    <div class="alert alert-primary rounded-3 mb-4">
        🎉 <strong>Selamat!</strong> Kamu mendapatkan kupon diskon sebagai pengguna baru.
    </div>

    <!-- KATEGORI -->
    <h5 class="section-title">Temukan Destinasi yang Kamu Suka di Garut!</h5>
    <div class="row g-3 mb-4">
        @php
            $categories = $wisatas->pluck('category')->unique();
        @endphp
        @foreach ($categories->take(6) as $category)
        <div class="col-4 col-md-2 text-center">
            <div class="category-card">
                <img src="https://www.bing.com/th/id/OIP.JJ8DbSsD-WbToAvBiuT7eAHaE8?w=267&h=211&c=8&rs=1&qlt=90&o=6&cb=defcachec1&dpr=1.1&pid=3.1&rm=2" class="w-100">
                <small class="d-block mt-1 fw-semibold">{{ $category }}</small>
            </div>
        </div>
        @endforeach
    </div>

    <!-- REKOMENDASI -->
    <h5 class="section-title">Rekomendasi Liburan Untuk Kamu!</h5>
    <div class="row g-3 mb-4">
        @forelse ($wisatas->take(4) as $wisata)
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 h-100 cursor-pointer" onclick="window.location='{{ route('pengunjung.wisata.show', $wisata->id) }}'">
                <img src="{{ $wisata->image ? asset('storage/'.$wisata->image) : asset('https://www.bing.com/th/id/OIP.owkz8U6K8PsiHU7C6Vzy0AHaFj?w=254&h=211&c=8&rs=1&qlt=90&o=6&cb=defcachec1&dpr=1.1&pid=3.1&rm=2') }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                <div class="card-body">
                    <h6 class="fw-semibold mb-1">{{ $wisata->name }}</h6>
                    <small class="text-muted">{{ $wisata->location }}</small>
                    <p class="fw-bold text-primary mt-1 mb-0">Rp {{ number_format($wisata->price, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <p class="text-center text-muted">Belum ada wisata yang tersedia</p>
        </div>
        @endforelse
    </div>

    <!-- PROMO AWAL TAHUN -->
    <h5 class="section-title">Penginapan Rekomendasi</h5>
    <div class="row g-3">
        @forelse ($penginapans->take(4) as $penginapan)
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 h-100 cursor-pointer" onclick="window.location='{{ route('pengunjung.penginapan.show', $penginapan->id) }}'">
                <img src="{{ $penginapan->image ? asset('storage/'.$penginapan->image) : asset('https://www.bing.com/th/id/OIP.12oTVhD5QcQULp9butVWkgHaEK?w=240&h=211&c=8&rs=1&qlt=90&o=6&cb=defcachec1&dpr=1.1&pid=3.1&rm=2') }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                <div class="card-body">
                    <h6 class="fw-semibold mb-1">{{ $penginapan->name }}</h6>
                    <small class="text-muted">{{ $penginapan->location }}</small>
                    <p class="fw-bold text-danger mt-1 mb-0">{{ $penginapan->description }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <p class="text-center text-muted">Belum ada penginapan yang tersedia</p>
        </div>
        @endforelse
    </div>

</div>
@endsection
