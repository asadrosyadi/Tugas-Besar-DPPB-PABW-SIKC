@extends('layouts.dashboard')

@section('title', 'Detail Pesanan')
@section('panel_subtitle', 'Penyedia Wisata Panel')
@section('page_title', 'Detail Pesanan')
@section('page_subtitle', 'Informasi lengkap pesanan wisata')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pesanan #{{ $order->code ?? $order->id }}</h4>
            <span class="badge bg-info text-dark text-capitalize">
                {{ $order->status }}
            </span>
        </div>

        <a href="{{ route('penyediaWisata.orders.index') }}"
           class="btn btn-outline-primary">
            ← Kembali
        </a>
    </div>

    <div class="row g-4">

        {{-- INFO PEMESAN --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-semibold">
                    Informasi Pemesan
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Nama</strong></p>
                    <p class="text-muted">{{ $order->user->name ?? '-' }}</p>

                    <p class="mb-1"><strong>Email</strong></p>
                    <p class="text-muted">{{ $order->user->email ?? '-' }}</p>

                    <p class="mb-1"><strong>Tanggal Pesan</strong></p>
                    <p class="text-muted">
                        {{ $order->created_at->format('d M Y H:i') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- DETAIL ITEM WISATA --}}
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold border-bottom">
                    Detail Wisata Dipesan
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Wisata</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $item->service->name ?? '-' }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $item->service->category ?? '' }}
                                        </small>
                                    </td>

                                    <td>
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ $item->quantity }}
                                    </td>

                                    <td class="fw-semibold text-primary">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-primary">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- STATUS & CATATAN --}}
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <p class="mb-1 fw-semibold">Catatan Pesanan</p>
                    <p class="text-muted mb-0">
                        {{ $order->note ?? 'Tidak ada catatan' }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
