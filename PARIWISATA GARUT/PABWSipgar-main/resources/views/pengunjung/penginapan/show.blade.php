@extends('layouts.app')

@section('content')
<div class="container my-4">

    @if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    title: 'Booking Berhasil!',
    text: '{{ session("success") }}',
    icon: 'success',
    confirmButtonColor: '#0d6efd',
    confirmButtonText: 'Oke'
});
</script>
@endif


    {{-- ================= GALERI ================= --}}
    <div class="row g-2 mb-4">
        <div class="col-md-6">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                 style="height:320px">
                <span class="text-white">Foto Utama</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="row g-2">
                @for ($i = 0; $i < 4; $i++)
                    <div class="col-6">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                             style="height:154px">
                            <span class="text-white">Foto</span>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    {{-- ================= TAB NAV ================= --}}
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item"><a class="nav-link active" href="#info">Informasi</a></li>
        <li class="nav-item"><a class="nav-link" href="#review">Review</a></li>
        <li class="nav-item"><a class="nav-link" href="#kamar">Kamar</a></li>
        <li class="nav-item"><a class="nav-link" href="#fasilitas">Fasilitas</a></li>
        <li class="nav-item"><a class="nav-link" href="#lokasi">Lokasi</a></li>
        <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
    </ul>

    {{-- ================= INFORMASI ================= --}}
    <div id="info" class="row mb-4">
        <div class="col-md-8">
            <h4 class="fw-bold">{{ $penginapan->name }}</h4>

            <div class="text-warning mb-1">
                {{ str_repeat('★', floor($avgRating)) }}
                {{ str_repeat('☆', 5 - floor($avgRating)) }}
                <small class="text-muted">({{ $reviewCount }} ulasan)</small>
            </div>

            <p class="text-muted mb-2">
                <i class="bi bi-geo-alt"></i> {{ $penginapan->location }}
            </p>
        </div>

        <div class="col-md-4 text-end">
            <div class="fs-5 fw-bold text-success">
                IDR {{ number_format($penginapan->price ?? 0, 0, ',', '.') }}
            </div>
            <small class="text-muted">per malam</small>

            <div class="mt-2">
                <a href="#kamar" class="btn btn-primary w-100">
                    Lihat Kamar
                </a>
            </div>
        </div>
    </div>

    {{-- ================= REVIEW ================= --}}
    <div id="review" class="mb-5">
        <h5 class="fw-semibold mb-3">Review Pengunjung</h5>

        <div class="mb-3">
            <strong class="fs-4">{{ number_format($avgRating, 1) }}</strong>/5
            <small class="text-muted">({{ $reviewCount }} ulasan)</small>
        </div>

        <div class="row g-3">
            @forelse ($penginapan->reviews->take(4) as $review)
                <div class="col-md-3">
                    <div class="border rounded p-3 h-100">
                        <strong>{{ $review->user->name ?? 'User' }}</strong>

                        <div class="text-warning">
                            {{ str_repeat('★', $review->rating) }}
                        </div>

                        <small class="text-muted d-block mb-2">
                            {{ $review->created_at->format('d M Y') }}
                        </small>

                        <small>{{ $review->comment }}</small>
                    </div>
                </div>
            @empty
                <p class="text-muted">Belum ada ulasan.</p>
            @endforelse
        </div>
    </div>

    {{-- ================= KAMAR ================= --}}
    <div id="kamar" class="mb-5">
        <h4 class="mb-3">Daftar Kamar</h4>

        @forelse ($penginapan->kamars as $kamar)
            <div class="card mb-3 shadow-sm">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img
                            src="{{ $kamar->image
                                ? asset('storage/' . $kamar->image)
                                : asset('images/sentosa.jpg') }}"
                            class="img-fluid rounded-start"
                            alt="{{ $kamar->name }}">
                    </div>

                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">{{ $kamar->name }}</h5>

                            <p class="text-muted mb-1">
                                {{ $kamar->type }} • {{ $kamar->capacity }} Orang
                            </p>

                            <p class="mb-1">
                                <strong>Fasilitas:</strong> {{ $kamar->facilities }}
                            </p>

                            <p class="fw-bold text-primary mb-3">
                                Rp {{ number_format($kamar->price_per_night, 0, ',', '.') }}/malam
                            </p>

                           <form action="{{ route('pengunjung.kamar.order', $kamar->id) }}" method="POST">
                        @csrf

                        <div class="mb-2">
                            <label>Check-in</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Jumlah Malam</label>
                            <input type="number" name="nights" class="form-control" min="1" value="1" required>
                        </div>

                        <div class="mb-2">
                            <label>Jumlah Kamar</label>
                            <input type="number" name="rooms" class="form-control" min="1" value="1" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm mt-1">
                            Booking Sekarang
                        </button>
                    </form>

                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-warning">
                Belum ada kamar tersedia.
            </div>
        @endforelse
    </div>

    {{-- ================= FASILITAS ================= --}}
    <div id="fasilitas" class="mb-5">
        <h5>Fasilitas Populer</h5>
        <div class="row">
            <div class="col-md-3">✔ WiFi</div>
            <div class="col-md-3">✔ Parkir Gratis</div>
            <div class="col-md-3">✔ AC</div>
            <div class="col-md-3">✔ Resepsionis 24 Jam</div>
        </div>
    </div>

    {{-- ================= LOKASI ================= --}}
    <div id="lokasi" class="mb-5">
        <h5>Lokasi</h5>
        <p class="text-muted">{{ $penginapan->location }}</p>
        <div class="bg-secondary rounded" style="height:200px"></div>
    </div>

    {{-- ================= TENTANG ================= --}}
    <div id="tentang" class="mb-5">
        <h5>Tentang Penginapan</h5>
        <p>{{ $penginapan->description }}</p>
    </div>

</div>
@endsection
