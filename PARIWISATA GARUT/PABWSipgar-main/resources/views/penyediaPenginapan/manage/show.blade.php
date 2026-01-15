@extends('layouts.dashboard')

@section('title', 'Detail Penginapan')
@section('page_title', $penginapan->name)
@section('page_subtitle', 'Kelola kamar untuk penginapan ini')

@section('header_actions')
<a href="{{ route('penyediaPenginapan.manage.kamars.create', $penginapan->id) }}" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i> Tambah Kamar
</a>
@endsection

@section('content')

<div class="card mb-4 p-3">
    <h5>Informasi Penginapan</h5>
    <p>{{ $penginapan->description }}</p>
    <p>Lokasi: {{ $penginapan->location }}</p>
    <p>Fasilitas: {{ $penginapan->facilities }}</p>
    <p>Status: 
        @if($penginapan->is_active)
            <span class="badge bg-success">Aktif</span>
        @else
            <span class="badge bg-secondary">Nonaktif</span>
        @endif
    </p>
</div>

<div class="card p-3">
    <h5>Daftar Kamar</h5>
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nama Kamar</th>
                <th>Tipe</th>
                <th>Harga / Malam</th>
                <th>Kapasitas</th>
                <th>Stock</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penginapan->kamars as $index => $kamar)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $kamar->name }}</td>
                <td>{{ $kamar->type }}</td>
                <td>Rp {{ number_format($kamar->price_per_night,0,',','.') }}</td>
                <td>{{ $kamar->capacity }}</td>
                <td>{{ $kamar->stock }}</td>
                <td>
                    @if($kamar->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </td>
                <td class="text-center">
                    <a href="{{ route('penyediaPenginapan.manage.kamars.show', [$penginapan->id, $kamar->id]) }}" class="btn btn-info btn-sm">Detail</a>

                    <a href="{{ route('penyediaPenginapan.manage.kamars.edit', [$penginapan->id, $kamar->id]) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('penyediaPenginapan.manage.kamars.destroy', [$penginapan->id, $kamar->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted">Belum ada kamar</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
