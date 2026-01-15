@extends('layouts.admin')

@section('title','Pemesanan')
@section('page_title','Pemesanan')

@section('content')
<div class="bg-white rounded-xl shadow border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-3 text-left">Pemesan</th>
            <th class="px-4 py-3 text-left">Paket</th>
            <th class="px-4 py-3">Tanggal</th>
            <th class="px-4 py-3">Orang</th>
            <th class="px-4 py-3">Total</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
        </thead>

        <tbody class="divide-y">
        @foreach($pemesanans as $p)
            <tr>
                <td class="px-4 py-3">
                    <div class="font-semibold">{{ $p->nama_pemesan }}</div>
                    <div class="text-xs text-gray-500">{{ $p->no_hp }}</div>
                </td>
                <td class="px-4 py-3">{{ $p->paket->nama }}</td>
                <td class="px-4 py-3">{{ $p->tanggal_berangkat->format('d M Y') }}</td>
                <td class="px-4 py-3 text-center">{{ $p->jumlah_orang }}</td>
                <td class="px-4 py-3">
                    Rp {{ number_format($p->total_harga,0,',','.') }}
                </td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $p->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $p->status === 'diproses' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $p->status === 'selesai' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $p->status === 'batal' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ strtoupper($p->status) }}
                    </span>
                </td>
                <td class="px-4 py-3 text-right">
                    <form method="POST"
                          action="{{ route('admin.pemesanans.status', $p) }}">
                        @csrf
                        @method('PATCH')

                        <select name="status"
                                onchange="this.form.submit()"
                                class="rounded border text-sm">
                            @foreach(['pending','diproses','selesai','batal'] as $s)
                                <option value="{{ $s }}" @selected($p->status==$s)>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $pemesanans->links() }}
</div>
@endsection
