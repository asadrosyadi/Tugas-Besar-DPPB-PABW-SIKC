@extends('layouts.dashboard')

@section('title', 'Tambah Kamar')
@section('page_title', 'Tambah Kamar')
@section('page_subtitle', 'Tambahkan kamar baru untuk penginapan: ' . $penginapan->name)

@section('content')
<div class="card p-4">
    <form action="{{ route('penyediaPenginapan.manage.kamars.store', $penginapan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Kamar</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe Kamar</label>
            <input type="text" name="type" class="form-control" value="{{ old('type') }}" placeholder="Deluxe, Standard, Suite">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga per Malam</label>
            <input type="number" name="price_per_night" class="form-control" value="{{ old('price_per_night') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kapasitas (jumlah orang)</label>
            <input type="number" name="capacity" class="form-control" value="{{ old('capacity') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah Tempat Tidur</label>
            <input type="number" name="total_beds" class="form-control" value="{{ old('total_beds') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Stock Kamar</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fasilitas</label>
            <textarea name="facilities" class="form-control">{{ old('facilities') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
            <label class="form-check-label">Aktif</label>
        </div>

        <button type="submit" class="btn btn-primary">Tambah Kamar</button>
        <a href="{{ route('penyediaPenginapan.manage.show', $penginapan->id) }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
