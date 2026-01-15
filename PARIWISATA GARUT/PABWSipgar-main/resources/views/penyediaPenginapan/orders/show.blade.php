@extends('layouts.dashboard')

@section('title', 'Detail Pesanan')
@section('page_title', 'Order #' . $order->id)
@section('page_subtitle', 'Detail pesanan pembeli')

@section('content')
<div class="card mb-4 p-3">
    <h5>Informasi Pembeli</h5>
    <p>Nama: {{ $order->user->name }}</p>
    <p>Email: {{ $order->user->email }}</p>
    <p>Tanggal Order: {{ $order->created_at->format('d M Y H:i') }}</p>
    <p>Status: 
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
    </p>
</div>

<div class="card p-3">
    <h5>Daftar Item</h5>
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Jenis Layanan</th>
                <th>Nama</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($order->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ ucfirst($item->service_type) }}</td>
                <td>
                    @if($item->service)
                        {{ $item->service->name }}
                    @else
                        <span class="text-muted">Data tidak tersedia</span>
                    @endif
                </td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted">Tidak ada item</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if(in_array($order->status, ['paid', 'processing']))
<div class="card p-3 mt-3">
    <h5>Proses Pesanan</h5>
    <form method="POST" action="{{ route('penyediaPenginapan.orders.readyPickup', $order->id) }}">
        @csrf
        <div class="mb-3">
            <label>Pilih Kurir</label>
            <select name="kurir_id" class="form-select" required>
                <option value="">-- Pilih Kurir --</option>
                @foreach($kurirs as $kurir)
                    <option value="{{ $kurir->id }}">{{ $kurir->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Siapkan untuk Pickup</button>
    </form>
</div>
@endif
@endsection
    