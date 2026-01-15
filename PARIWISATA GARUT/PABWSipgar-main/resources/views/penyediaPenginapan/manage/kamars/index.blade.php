@extends('layouts.dashboard')

@section('title', 'Edit Kamar')
@section('page_title', 'Edit Kamar')
@section('page_subtitle', 'Penginapan: ' . $kamar->penginapan->name)

@section('content')
<div class="card shadow-sm p-3">
    <form action="{{ route('penyediaPenginapan.kamars.update', $kamar->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Kamar</label>
            <input type="text" name="name" class="form-control" value="{{ $kamar->name }}" required>
        </div>

        <div class="mb-3">
            <label>Tipe</label>
            <input type="text" name="type" class="form-control" value="{{ $kamar->type }}">
        </div>

        <div class="mb-3">
            <label>Harga / Malam</label>
            <input type="number" name="price_per_night" class="form-control" step="0.01" value="{{ $kamar->price_per_night }}" required>
        </div>

        <div class="mb-3">
            <label>Kapasitas</label>
            <input type="number" name="capacity" class="form-control" value="{{ $kamar->capacity }}" required>
        </div>

        <div class="mb-3">
            <label>Total Tempat Tidur</label>
            <input type="number" name="total_beds" class="form-control" value="{{ $kamar->total_beds }}" required>
        </div>

        <div class="mb-3">
            <label>Fasilitas</label>
            <input type="text" name="facilities" class="form-control" value="{{ $kamar->facilities }}">
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="image" class="form-control">
            @if($kamar->image)
                <img src="{{ asset('storage/'.$kamar->image) }}" class="img-fluid mt-2" width="150">
            @endif
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" class="form-check-input" {{ $kamar->is_active ? 'checked' : '' }}>
            <label class="form-check-label">Aktif</label>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('penyediaPenginapan.manage.show', $kamar->penginapan_id) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
