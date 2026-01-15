@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 text-green-700 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold">Pesanan Saya</h1>
            <p class="text-sm text-gray-600">Riwayat pemesanan paket wisata kamu.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg border hover:bg-gray-50">
            Lihat Paket
        </a>
    </div>

    <div class="bg-white border rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left px-4 py-3">Paket</th>
                    <th class="text-left px-4 py-3">Tanggal</th>
                    <th class="text-left px-4 py-3">Orang</th>
                    <th class="text-left px-4 py-3">Total</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-left px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($pemesanans as $p)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="font-semibold">{{ $p->paket->nama }}</div>
                            <div class="text-xs text-gray-500">{{ $p->paket->kategori?->nama }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $p->tanggal_berangkat->format('d M Y') }}</td>
                        <td class="px-4 py-3">{{ $p->jumlah_orang }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($p->total_harga,0,',','.') }}</td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match($p->status) {
                                    'pending' => 'bg-yellow-50 text-yellow-700',
                                    'diproses' => 'bg-blue-50 text-blue-700',
                                    'selesai' => 'bg-green-50 text-green-700',
                                    'batal' => 'bg-red-50 text-red-700',
                                    default => 'bg-gray-100 text-gray-700'
                                };
                            @endphp
                            <span class="text-xs px-2 py-1 rounded font-semibold {{ $badge }}">
                                {{ strtoupper($p->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @if($p->status === 'selesai')
                                @if(!$p->ulasan)
                                    <a href="{{ route('ulasan.create', $p) }}" class="text-blue-600 hover:text-blue-500 font-medium">
                                        Beri Ulasan
                                    </a>
                                @else
                                    <span class="text-gray-400">Selesai diulas</span>
                                @endif
                            @else
                                <span class="text-gray-300">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                            Belum ada pesanan. Silakan pesan paket dari halaman paket.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pemesanans->links() }}
    </div>
</div>
@endsection
