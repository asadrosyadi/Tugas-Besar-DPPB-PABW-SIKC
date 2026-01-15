@extends('layouts.dashboard')

@section('title', 'Daftar Wisata')
@section('panel_subtitle', 'Penyedia Wisata Panel')
@section('page_title', 'Daftar Wisata')
@section('page_subtitle', 'Kelola seluruh destinasi wisata yang Anda sediakan')

@section('header_actions')
<a href="{{ route('penyediaWisata.manage.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
    <i class="bi bi-plus-circle"></i>
    Tambah Wisata
</a>
@endsection

@section('content')

{{-- FILTER --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-center">

            <div class="col-md-4">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama wisata..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-secondary">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('penyediaWisata.manage.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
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
                <th>Gambar</th>
                <th>Nama Wisata</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Kuota</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($wisatas as $index => $wisata)
                <tr>
                    <td>{{ $wisatas->firstItem() + $index }}</td>

                    <td>
                        <img src="{{ $wisata->image 
                            ? asset('storage/' . $wisata->image) 
                            : asset('images/placeholder.png') }}"
                             class="rounded"
                             width="70"
                             height="50"
                             style="object-fit: cover;">
                    </td>

                    <td>
                        <strong>{{ $wisata->name }}</strong>
                        <div class="text-muted small">{{ $wisata->location }}</div>
                    </td>

                    <td>
                        <span class="badge bg-info">
                            {{ $wisata->category }}
                        </span>
                    </td>

                    <td>
                        Rp {{ number_format($wisata->price, 0, ',', '.') }}
                        <div class="text-muted small">{{ $wisata->price_type }}</div>
                    </td>

                    <td>{{ $wisata->quota }}</td>

                    <td>
                        @if ($wisata->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>

                    <td class="text-center">
                        <div class="btn-group">
                            {{-- Detail --}}
                            <a href="{{ route('penyediaWisata.manage.show', $wisata->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('penyediaWisata.manage.edit', $wisata->id) }}"
                               class="btn btn-sm btn-outline-warning">
                                Edit
                            </a>

                            {{-- Hapus --}}
                            <form action="{{ route('penyediaWisata.manage.destroy', $wisata->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus wisata ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">
                        Tidak ada data wisata
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="d-flex justify-content-end">
    {{ $wisatas->links() }}
</div>
</div>

@endsection
