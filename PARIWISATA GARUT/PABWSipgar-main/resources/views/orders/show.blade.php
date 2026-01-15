@extends('layouts.app')

@section('content')
@php
    $statusColors = [
        'pending' => 'warning',
        'paid' => 'info',
        'completed' => 'success',
        'cancelled' => 'danger',
    ];
@endphp

<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Pesanan #{{ $order->id }}</h5>
                        <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold">Informasi Pesanan</h6>
                            <p class="mb-1"><small class="text-muted">Tanggal Pesanan:</small><br>{{ $order->created_at->format('d F Y H:i') }}</p>
                            <p class="mb-1"><small class="text-muted">Metode Pembayaran:</small><br>{{ $order->payment_method ?? 'Belum ditentukan' }}</p>
                            @if ($order->paid_at)
                                <p class="mb-0"><small class="text-muted">Tanggal Pembayaran:</small><br>{{ $order->paid_at->format('d F Y H:i') }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold">Informasi Pengiriman</h6>
                            <p class="mb-1"><small class="text-muted">Nama:</small><br>{{ auth()->user()->name }}</p>
                            <p class="mb-1"><small class="text-muted">Email:</small><br>{{ auth()->user()->email }}</p>
                            <p class="mb-0"><small class="text-muted">Telepon:</small><br>{{ $order->phone ?? auth()->user()->phone ?? 'Tidak tersedia' }}</p>
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Detail Pesanan</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Layanan</th>
                                    <th>Tipe</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->service_name }}</strong><br>
                                            @if ($item->start_date)
                                                <small class="text-muted">Tanggal: {{ $item->start_date->format('d M Y') }}</small>
                                                @if ($item->end_date)
                                                    <br><small class="text-muted">s/d {{ $item->end_date->format('d M Y') }}</small>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $item->service_type)) }}</span>
                                        </td>
                                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <div class="text-end">
                        <h5 class="fw-bold">
                            Total: Rp {{ number_format($order->total, 0, ',', '.') }}
                        </h5>
                    </div>

                    @if ($order->notes)
                        <hr>
                        <div class="alert alert-light">
                            <h6 class="fw-bold">Catatan</h6>
                            <p class="mb-0">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0 fw-bold">Aksi</h6>
                </div>
                <div class="card-body">
                    @if ($order->status === 'pending')
                        <form action="{{ route('orders.pay', $order->id) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 mb-2">
                                <i class="bi bi-credit-card"></i> Bayar Sekarang
                            </button>
                        </form>

                        <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                <i class="bi bi-x-circle"></i> Batalkan
                            </button>
                        </form>
                    @elseif ($order->status === 'paid')
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle"></i>
                            <strong>Pembayaran Diterima</strong>
                            <p class="mb-0 small mt-2">Terima kasih atas pembayaran Anda. Pesanan sedang diproses.</p>
                        </div>
                    @elseif ($order->status === 'completed')
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-double"></i>
                            <strong>Pesanan Selesai</strong>
                            <p class="mb-0 small mt-2">Pesanan telah berhasil diselesaikan.</p>
                        </div>
                    @endif
                </div>
            </div>

            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary w-100 mt-3">
                <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
            </a>
        </div>
    </div>
</div>

@endsection
