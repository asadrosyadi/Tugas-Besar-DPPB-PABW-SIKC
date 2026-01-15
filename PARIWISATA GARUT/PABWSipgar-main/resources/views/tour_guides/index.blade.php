@extends('layouts.app')

@section('title', 'Daftar Tour Guide')

@section('content')
<div class="container my-4">
    <h4 class="mb-4">Daftar Tour Guide</h4>

    <div class="row">
        @forelse ($tourGuides as $tourGuide)
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $tourGuide->name }}</h6>
                        <small class="text-muted d-block">
                            📍 {{ $tourGuide->location }}
                        </small>

                        <small class="text-muted">
                            Penyedia: {{ $tourGuide->penyedia->name ?? '-' }}
                        </small>

                        <div class="mt-2">
                            <strong>
                                ⭐ {{ number_format($ratings[$tourGuide->id]->avg_rating ?? 0, 1) }}
                            </strong>
                            <small>
                                ({{ $ratings[$tourGuide->id]->total_review ?? 0 }} ulasan)
                            </small>
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('pengunjung.tour_guide.show', $tourGuide->id) }}"
                               class="btn btn-success btn-sm">
                                Lihat Detail
                            </a>

                            <a href="{{ route('pengunjung.tour_guide.order', $tourGuide->id) }}"
                               class="btn btn-primary btn-sm">
                                Pesan Tour Guide
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Tour guide tidak ditemukan.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $tourGuides->links() }}
    </div>
</div>
@endsection
