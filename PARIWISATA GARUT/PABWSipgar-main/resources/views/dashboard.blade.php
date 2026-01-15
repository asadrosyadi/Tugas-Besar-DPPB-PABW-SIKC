@extends('layouts.dashboard')

@section('title', 'Dashboard Penyedia Penginapan')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan performa penginapan Anda')

@section('header_actions')
<a href="{{ route('penyediaPenginapan.manage.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i> Tambah Penginapan
</a>
@endsection

@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card card-dark p-4">
            <small class="text-muted">Total Penginapan</small>
            <h3 class="fw-bold text-primary mt-2">
                {{ $stats['total_penginapan'] ?? 0 }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-dark p-4">
            <small class="text-muted">Total Kamar</small>
            <h3 class="fw-bold text-info mt-2">
                {{ $stats['total_kamar'] ?? 0 }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-dark p-4">
            <small class="text-muted">Kamar Tersedia</small>
            <h3 class="fw-bold text-success mt-2">
                {{ $stats['available_kamar'] ?? 0 }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-dark p-4">
            <small class="text-muted">Kamar Terpesan</small>
            <h3 class="fw-bold text-warning mt-2">
                {{ $stats['booked_rooms'] ?? 0 }}
            </h3>
        </div>
    </div>
</div>

{{-- TABLE: Pesanan Terbaru --}}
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
                    <td>Rp {{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}</td>
                    <td>
                        <span class="badge 
                            @if($order->status === 'paid') bg-success
                            @elseif($order->status === 'processing') bg-info
                            @elseif($order->status === 'ready_pickup') bg-warning
                            @elseif($order->status === 'completed') bg-primary
                            @else bg-secondary
                            @endif
                        ">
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
