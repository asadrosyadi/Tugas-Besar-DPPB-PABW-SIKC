@extends('layouts.app')

@section('content')
<div class="bg-background-light py-12">
    <div class="max-w-7xl mx-auto px-4">

        {{-- ================= HEADER ================= --}}
        <div class="mb-10">
            <h1 class="text-3xl font-extrabold text-text-main-light">
                Reservasi Saya
            </h1>
            <p class="mt-1 text-text-secondary-light">
                Riwayat reservasi, pembayaran, perubahan jadwal, dan ulasan
            </p>
        </div>

        {{-- ================= PROFIL USER ================= --}}
        <div class="bg-white rounded-2xl p-6 shadow border mb-10">
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-full bg-primary/20
                            flex items-center justify-center
                            font-bold text-primary">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-lg font-bold">
                        {{ auth()->user()->name }}
                    </h2>
                    <p class="text-sm text-text-secondary-light">
                        {{ auth()->user()->email }}
                    </p>
                </div>
            </div>
        </div>

        {{-- ================= TABEL RESERVASI ================= --}}
        <div class="bg-white rounded-2xl shadow border overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4 text-left">Restoran</th>
                        <th class="p-4 text-center">Waktu</th>
                        <th class="p-4 text-center">Tamu</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Pembayaran</th>
                        <th class="p-4 text-center">Reschedule</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($reservasis as $r)

                    @php
                        $reschedule = $r->rescheduleRequests->first();
                        $sudahDatang = $r->status_kedatangan === 'datang';
                    @endphp

                    <tr class="border-t hover:bg-gray-50">

                        {{-- RESTORAN --}}
                        <td class="p-4 font-semibold">
                            {{ $r->restaurant->name }}
                        </td>

                        {{-- WAKTU --}}
                        <td class="p-4 text-center">
                            {{ \Carbon\Carbon::parse($r->waktu_reservasi)->format('d M Y, H:i') }}
                        </td>

                        {{-- TAMU --}}
                        <td class="p-4 text-center">
                            {{ $r->jumlah_tamu }} orang
                        </td>

                        {{-- STATUS --}}
                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                {{ $r->status === 'diterima' ? 'bg-green-100 text-green-700' :
                                   ($r->status === 'ditolak' ? 'bg-red-100 text-red-700' :
                                   'bg-yellow-100 text-yellow-700') }}">
                                {{ ucfirst($r->status) }}
                            </span>

                            @if ($sudahDatang)
                                <div class="mt-1 text-xs text-green-600 font-semibold">
                                    Sudah Datang
                                </div>
                            @endif
                        </td>

                        {{-- PEMBAYARAN --}}
                        <td class="p-4 text-center text-xs">
                            @if ($r->pembayaran)
                                @if ($r->pembayaran->status === 'paid')
                                    <span class="text-green-600 font-semibold">Sudah Dibayar</span>
                                @elseif ($r->pembayaran->status === 'refunded')
                                    <span class="text-blue-600 font-semibold">Direfund</span>
                                @else
                                    <span class="text-yellow-600 font-semibold">Menunggu Konfirmasi</span>
                                @endif
                            @else
                                <span class="text-gray-400">Belum Bayar</span>
                            @endif
                        </td>

                        {{-- RESCHEDULE --}}
                        <td class="p-4 text-center text-xs">
                            @if ($reschedule)
                                <span class="px-2 py-1 rounded-full font-semibold
                                    {{ $reschedule->status === 'approved' ? 'bg-green-100 text-green-700' :
                                       ($reschedule->status === 'rejected' ? 'bg-red-100 text-red-700' :
                                       'bg-yellow-100 text-yellow-700') }}">
                                    {{ ucfirst($reschedule->status) }}
                                </span>
                            @else
                                —
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td class="p-4 text-center space-y-2">

                            {{-- BAYAR --}}
                            @if ($r->status === 'pending' && !$r->pembayaran)
                                <a href="{{ route('pembayaran.create', $r->id) }}"
                                   class="inline-block px-4 py-1 rounded-lg
                                          bg-primary text-black text-xs font-bold">
                                    Bayar
                                </a>
                            @endif

                            {{-- RESCHEDULE --}}
                            @if ($r->status === 'diterima' && !$sudahDatang && !$reschedule)
                                <a href="{{ route('reschedule.form', $r->id) }}"
                                   class="block text-xs text-primary font-semibold">
                                    Ajukan Ubah Jadwal
                                </a>
                            @endif

                            {{-- ULASAN --}}
                            @if ($r->status === 'diterima' && $sudahDatang && !$r->ulasan)
                                <button
                                    onclick="document.getElementById('ulasan-{{ $r->id }}').classList.toggle('hidden')"
                                    class="px-3 py-1 rounded-lg bg-yellow-500 text-white text-xs font-bold">
                                    Beri Ulasan
                                </button>
                            @endif

                            {{-- UNDUH BUKTI RESERVASI --}}
                            @if ($r->status === 'diterima'
                                && $r->pembayaran
                                && $r->pembayaran->status === 'paid')
                                <a href="{{ route('reservasi.bukti.download', $r->id) }}"
                                   class="inline-flex items-center gap-1
                                          text-xs font-bold text-blue-600">
                                    <span class="material-symbols-outlined text-[18px]">
                                        download
                                    </span>
                                    Unduh Bukti
                                </a>
                            @endif
                        </td>
                    </tr>

                    {{-- FORM ULASAN --}}
                    @if ($r->status === 'diterima' && $sudahDatang && !$r->ulasan)
                    <tr id="ulasan-{{ $r->id }}" class="hidden bg-gray-50">
                        <td colspan="7" class="p-6">
                            <form method="POST" action="{{ route('ulasan.store') }}"
                                  class="max-w-xl mx-auto">
                                @csrf
                                <input type="hidden" name="restaurant_id" value="{{ $r->restaurant->id }}">

                                <label class="text-xs font-semibold">Rating</label>
                                <select name="rating" class="w-full border rounded px-3 py-2 mb-3">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}">{{ $i }} ⭐</option>
                                    @endfor
                                </select>

                                <textarea name="komentar" rows="3"
                                          class="w-full border rounded px-3 py-2"
                                          placeholder="Bagaimana pengalaman Anda?"></textarea>

                                <button class="mt-3 px-4 py-2 bg-primary text-black text-xs font-bold rounded">
                                    Kirim Ulasan
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endif

                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">
                            Anda belum memiliki reservasi.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
