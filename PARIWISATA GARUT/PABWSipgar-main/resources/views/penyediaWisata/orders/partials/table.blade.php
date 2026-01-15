<table class="table table-hover align-middle mb-0">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Pemesan</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th class="text-end">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($orders as $order)
        <tr>
            <td>#{{ $order->id }}</td>

            <td>
                <div class="fw-semibold">{{ $order->user->name }}</div>
                <small class="text-muted">{{ $order->user->email }}</small>
            </td>

            <td class="fw-bold text-primary">
                Rp {{ number_format($order->total_price, 0, ',', '.') }}
            </td>

            <td>
                @php
                    $badges = [
                        'pending'   => 'secondary',
                        'paid'      => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                    ];
                @endphp
                <span class="badge bg-{{ $badges[$order->status] ?? 'secondary' }}">
                    {{ ucfirst($order->status) }}
                </span>
            </td>

            <td>
                {{ $order->created_at->format('d M Y') }}
            </td>

            <td class="text-end">
                <a href="{{ route('penyediaWisata.orders.show', $order) }}"
                   class="btn btn-sm btn-outline-primary">
                    Detail
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center py-5 text-muted">
                Tidak ada pesanan ditemukan
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@if ($orders->hasPages())
<div class="card-footer">
    {{ $orders->links() }}
</div>
@endif
