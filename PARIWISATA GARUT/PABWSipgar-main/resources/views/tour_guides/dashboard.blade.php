@extends('layouts.dashboard')

@section('title', 'Dashboard Tour Guide')
@section('page_title', 'Selamat datang, ' . Auth::user()->name)
@section('page_subtitle', 'Ringkasan aktivitas dan pendapatan Anda')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="card p-3 mb-3">
            <h6>Total Guides</h6>
            <h3>{{ $stats['total_guides'] }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 mb-3">
            <h6>Active Guides</h6>
            <h3>{{ $stats['active_guides'] }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 mb-3">
            <h6>Bookings</h6>
            <h3>{{ $stats['bookings'] }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 mb-3">
            <h6>Total Revenue</h6>
            <h3>Rp {{ number_format($revenue['total'], 0, ',', '.') }}</h3>
        </div>
    </div>
</div>

<div class="card p-3 mb-3">
    <h5>Recent Orders</h5>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Pemesan</th>
                <th>Layanan</th>
                <th>Subtotal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>
                        @foreach($order->items as $item)
                            {{ $item->service_type }} - {{ $item->service->name ?? '-' }} <br>
                        @endforeach
                    </td>
                    <td>Rp {{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}</td>
                    <td>{{ $order->status }}</td>
                    <td>
                        <a href="{{ route('tourGuide.orders.show', $order->id) }}" class="btn btn-sm btn-primary">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada order</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
