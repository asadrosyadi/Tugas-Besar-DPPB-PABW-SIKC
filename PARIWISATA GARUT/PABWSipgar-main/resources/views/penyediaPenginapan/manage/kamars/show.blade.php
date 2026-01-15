@extends('layouts.dashboard')

@section('title', 'Detail Kamar')
@section('page_title', 'Detail Kamar: ' . $kamar->name)
@section('page_subtitle', 'Penginapan: ' . $kamar->penginapan->name)

@section('header_actions')
<a href="{{ route('penyediaPenginapan.manage.show', $kamar->penginapan->id) }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Kembali ke Penginapan
</a>
<a href="{{ route('penyediaPenginapan.manage.kamars.edit', [$kamar->penginapan->id, $kamar->id]) }}" class="btn btn-warning">
    <i class="bi bi-pencil"></i> Edit Kamar
</a>
@endsection

@section('content')
<div class="row g-4">
    {{-- Info Kamar --}}
    <div class="col-md-6">
        <div class="card p-3">
            <h5>Informasi Kamar</h5>
            <p><strong>Nama:</strong> {{ $kamar->name }}</p>
            <p><strong>Tipe:</strong> {{ $kamar->type ?? '-' }}</p>
            <p><strong>Harga / Malam:</strong> Rp {{ number_format($kamar->price_per_night,0,',','.') }}</p>
            <p><strong>Kapasitas:</strong> {{ $kamar->capacity }} orang</p>
            <p><strong>Jumlah Tempat Tidur:</strong> {{ $kamar->total_beds ?? '-' }}</p>
            <p><strong>Stock Kamar:</strong> {{ $kamar->stock }}</p>
            <p><strong>Status:</strong>
                @if($kamar->is_active)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Nonaktif</span>
                @endif
            </p>
        </div>
    </div>

    {{-- Fasilitas dan Gambar --}}
    <div class="col-md-6">
        <div class="card p-3 mb-3">
            <h5>Fasilitas</h5>
            <p>{{ $kamar->facilities ?? '-' }}</p>
        </div>

        <div class="card p-3">
            <h5>Gambar Kamar</h5>
            @if($kamar->image)
                <img src="{{ asset('storage/' . $kamar->image) }}" alt="Gambar Kamar" class="img-fluid rounded">
            @else
                <img src="{{ asset('images/placeholder.png') }}" alt="Tidak ada gambar" class="img-fluid rounded">
            @endif
        </div>
    </div>
</div>
@endsection
