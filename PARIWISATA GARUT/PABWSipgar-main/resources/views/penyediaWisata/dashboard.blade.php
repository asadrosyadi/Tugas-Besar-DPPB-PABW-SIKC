@extends('layouts.dashboard')

@section('title', 'Dashboard Penyedia Wisata')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan performa wisata Anda')

@section('header_actions')
<a href="{{ route('penyediaWisata.manage.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i> Tambah Wisata
</a>
@endsection

@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card card-dark p-4">
            <small class="text-muted">Total Pendapatan</small>
            <h3 class="fw-bold text-primary mt-2">
                Rp {{ number_format($revenue['total'] ?? 0, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-dark p-4">
            <small class="text-muted">Bulan Ini</small>
            <h3 class="fw-bold text-info mt-2">
                Rp {{ number_format($revenue['this_month'] ?? 0, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-dark p-4">
            <small class="text-muted">Hari Ini</small>
            <h3 class="fw-bold text-success mt-2">
                Rp {{ number_format($revenue['today'] ?? 0, 0, ',', '.') }}
            </h3>
        </div>
    </div>
</div>

{{-- TABLE --}}
<div class="card card-dark">
    <div class="card-header bg-transparent border-0">
        <strong>Pesanan Terbaru</strong>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#Order</th>
                    <th>Pembeli</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Belum ada pesanan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
