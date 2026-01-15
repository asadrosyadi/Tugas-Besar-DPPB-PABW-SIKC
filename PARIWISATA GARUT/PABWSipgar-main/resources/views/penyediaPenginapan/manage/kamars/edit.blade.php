@extends('layouts.dashboard')

@section('title', 'Edit Kamar')
@section('page_title', 'Edit Kamar')
@section('page_subtitle', 'Edit kamar: ' . $kamar->name . ' - Penginapan: ' . $kamar->penginapan->name)

@section('content')
<div class="card p-4">
    <form action="{{ route('penyediaPenginapan.manage.kamars.update', [$kamar->penginapan->id, $kamar->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Kamar</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $kamar->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe Kamar</label>
            <input type="text" name="type" class="form-control" value="{{ old('type', $kamar->type) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga per Malam</label>
            <input type="number" name="price_per_night" class="form-control" value="{{ old('price_per_night', $kamar->price_per_night) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kapasitas</label>
            <input type="number" name="capacity" class="form-control" value="{{ old('capacity', $kamar->capacity) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah Tempat Tidur</label>
            <input type="number" name="total_beds" class="form-control" value="{{ old('total_beds', $kamar->total_beds) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Stock Kamar</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock', $kamar->stock) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fasilitas</label>
            <textarea name="facilities" class="form-control">{{ old('facilities', $kamar->facilities) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file" name="image" class="form-control">
            @if($kamar->image)
                <img src="{{ asset('storage/' . $kamar->image) }}" width="100" class="mt-2 rounded">
            @endif
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $kamar->is_active ? 'checked' : '' }}>
            <label class="form-check-label">Aktif</label>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('penyediaPenginapan.manage.show', $kamar->penginapan->id) }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
