@extends('layouts.dashboard')

@section('title', 'Tambah Penginapan')
@section('page_title', 'Tambah Penginapan')

@section('content')
<div class="card shadow-sm p-3">
    <form action="{{ route('penyediaPenginapan.manage.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nama Penginapan</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label>Lokasi</label>
            <input type="text" name="location" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Fasilitas</label>
            <input type="text" name="facilities" class="form-control">
        </div>
        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" class="form-check-input" checked>
            <label class="form-check-label">Aktif</label>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('penyediaPenginapan.manage.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
