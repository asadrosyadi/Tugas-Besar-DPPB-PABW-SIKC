@extends('layouts.dashboard')

@section('title', 'Daftar Pesanan')
@section('page_title', 'Pesanan')
@section('page_subtitle', 'Daftar pesanan untuk penginapan Anda')

@section('content')
<div class="card p-3">
    <h5>Filter Pesanan</h5>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="paid" {{ request('status')=='paid' ? 'selected' : '' }}>Dibayar</option>
                <option value="processing" {{ request('status')=='processing' ? 'selected' : '' }}>Diproses</option>
                <option value="ready_pickup" {{ request('status')=='ready_pickup' ? 'selected' : '' }}>Siap Diambil</option>
                <option value="completed" {{ request('status')=='completed' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nomor Order</th>
                <th>Pembeli</th>
                <th>Total Item</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $index => $order)
            <tr>
                <td>{{ $index + $orders->firstItem() }}</td>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->items->count() }}</td>
                <td>
                    @if($order->status == 'paid')
                        <span class="badge bg-primary">Dibayar</span>
                    @elseif($order->status == 'processing')
                        <span class="badge bg-warning">Diproses</span>
                    @elseif($order->status == 'ready_pickup')
                        <span class="badge bg-info">Siap Diambil</span>
                    @elseif($order->status == 'completed')
                        <span class="badge bg-success">Selesai</span>
                    @else
                        <span class="badge bg-secondary">{{ $order->status }}</span>
                    @endif
                </td>
                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                <td class="text-center">
                    <a href="{{ route('penyediaPenginapan.orders.show', $order->id) }}" class="btn btn-sm btn-primary">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted">Belum ada pesanan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
</div>
@endsection
