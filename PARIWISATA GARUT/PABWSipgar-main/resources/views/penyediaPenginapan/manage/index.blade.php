@extends('layouts.dashboard')

@section('title', 'Daftar Penginapan')
@section('page_title', 'Daftar Penginapan')
@section('page_subtitle', 'Kelola seluruh penginapan yang Anda sediakan')

@section('header_actions')
<a href="{{ route('penyediaPenginapan.manage.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
    <i class="bi bi-plus-circle"></i> Tambah Penginapan
</a>
@endsection

@section('content')

{{-- FILTER --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama penginapan..." value="{{ request('search') }}">
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-secondary"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('penyediaPenginapan.manage.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- TABLE --}}
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Penginapan</th>
                    <th>Lokasi</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penginapans as $index => $penginapan)
                    <tr>
                        <td>{{ $penginapans->firstItem() + $index }}</td>
                        <td><strong>{{ $penginapan->name }}</strong></td>
                        <td>{{ $penginapan->location }}</td>
                        <td>{{ $penginapan->facilities }}</td>
                        <td>
                            @if($penginapan->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('penyediaPenginapan.manage.show', $penginapan->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                <a href="{{ route('penyediaPenginapan.manage.edit', $penginapan->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('penyediaPenginapan.manage.destroy', $penginapan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus penginapan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada data penginapan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-end p-3">
        {{ $penginapans->links() }}
    </div>
</div>
@endsection
