@extends('layouts.app')

@section('content')
<div class="bg-background-light dark:bg-background-dark py-12">
    <div class="max-w-7xl mx-auto px-4">

        {{-- ================= HEADER ================= --}}
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-text-main-light dark:text-text-main-dark">
                    Reservasi Masuk
                </h1>
                <p class="mt-2 text-sm text-text-secondary-light">
                    Kelola reservasi, pembayaran, kedatangan, dan perubahan jadwal
                </p>
            </div>

            {{-- MENU RESCHEDULE --}}
            <a href="{{ route('reschedule.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2 rounded-lg
                      bg-primary text-black text-sm font-bold
                      hover:bg-primary-dark transition shadow">
                <span class="material-symbols-outlined text-base">schedule</span>
                Permintaan Ubah Jadwal
            </a>
        </div>

        {{-- ================= TABLE ================= --}}
        <div class="bg-white dark:bg-surface-dark rounded-2xl
                    border border-[#e7f3e7] dark:border-white/10
                    overflow-x-auto shadow">

            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-white/5">
                    <tr class="text-left">
                        <th class="px-6 py-4 font-semibold">Pemesan</th>
                        <th class="px-6 py-4">Waktu Reservasi</th>
                        <th class="px-6 py-4 text-center">Tamu</th>
                        <th class="px-6 py-4 text-center">Status Reservasi</th>
                        <th class="px-6 py-4 text-center">Pembayaran</th>
                        <th class="px-6 py-4 text-center">Kedatangan</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($reservasis as $r)

                    @php
                        $pembayaran = $r->pembayaran;
                        $reschedule = $r->rescheduleRequests()
                            ->where('status', 'pending')
                            ->first();
                    @endphp

                    <tr class="border-t dark:border-white/10">

                        {{-- PEMESAN --}}
                        <td class="px-6 py-4 font-semibold">
                            {{ $r->user->name }}
                        </td>

                        {{-- WAKTU --}}
                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($r->waktu_reservasi)->format('d M Y, H:i') }}
                        </td>

                        {{-- TAMU --}}
                        <td class="px-6 py-4 text-center">
                            {{ $r->jumlah_tamu }}
                        </td>

                        {{-- STATUS RESERVASI --}}
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                {{ $r->status === 'diterima' ? 'bg-green-100 text-green-700' :
                                   ($r->status === 'ditolak' ? 'bg-red-100 text-red-700' :
                                   'bg-yellow-100 text-yellow-700') }}">
                                {{ ucfirst($r->status) }}
                            </span>

                            @if ($reschedule)
                                <div class="mt-2 flex justify-center">
                                    <span class="inline-flex items-center gap-1
                                                px-2 py-0.5 rounded-full
                                                bg-blue-50 text-blue-700
                                                text-[11px] font-semibold">
                                        <span class="material-symbols-outlined text-[14px]">
                                            schedule
                                        </span>
                                        Ada permintaan ubah jadwal
                                    </span>
                                </div>
                            @endif
                        </td>

                        {{-- PEMBAYARAN --}}
                        <td class="px-6 py-4 text-center">
                            @if ($pembayaran)
                                @if ($pembayaran->status === 'paid')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold
                                                 bg-green-100 text-green-700">
                                        Sudah Dibayar
                                    </span>
                                @elseif ($pembayaran->status === 'refunded')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold
                                                 bg-gray-200 text-gray-700">
                                        Direfund
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold
                                                 bg-yellow-100 text-yellow-700">
                                        Menunggu Konfirmasi
                                    </span>
                                @endif
                            @else
                                <span class="text-gray-400 text-xs italic">
                                    Belum Bayar
                                </span>
                            @endif
                        </td>

                        {{-- KEDATANGAN --}}
                        <td class="px-6 py-4 text-center">
                            @if ($r->status_kedatangan === 'datang')
                                <span class="text-green-600 font-semibold">
                                    Datang
                                </span>
                            @else
                                <span class="text-gray-500">
                                    Belum
                                </span>
                            @endif
                        </td>

                        {{-- ================= AKSI ================= --}}
                        <td class="px-6 py-4 text-center space-y-2 whitespace-nowrap">

                            {{-- PRIORITAS: RESCHEDULE --}}
                            @if ($reschedule)
                                <div class="flex flex-col gap-1">
                                    <form method="POST"
                                          action="{{ route('reschedule.approve', $reschedule->id) }}">
                                        @csrf
                                        <button class="w-full px-3 py-1 text-xs
                                                       bg-green-600 text-white
                                                       rounded hover:bg-green-700 transition">
                                            Setujui Jadwal
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('reschedule.reject', $reschedule->id) }}">
                                        @csrf
                                        <button class="w-full px-3 py-1 text-xs
                                                       bg-red-600 text-white
                                                       rounded hover:bg-red-700 transition">
                                            Tolak Jadwal
                                        </button>
                                    </form>
                                </div>

                            @else
                                {{-- TERIMA / TOLAK --}}
                                @if ($r->status === 'pending')
                                    <form method="POST"
                                          action="{{ route('reservasi.approve', $r->id) }}"
                                          class="inline">
                                        @csrf
                                        <button class="px-3 py-1 text-xs
                                                       bg-green-600 text-white
                                                       rounded hover:bg-green-700 transition">
                                            Terima
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('reservasi.reject', $r->id) }}"
                                          class="inline">
                                        @csrf
                                        <button class="px-3 py-1 text-xs
                                                       bg-red-600 text-white
                                                       rounded hover:bg-red-700 transition">
                                            Tolak
                                        </button>
                                    </form>
                                @endif

                                {{-- REFUND --}}
                                @if ($r->status === 'ditolak'
                                    && $pembayaran
                                    && $pembayaran->status === 'paid')
                                    <form method="POST"
                                          action="{{ route('pembayaran.refund', $pembayaran->id) }}"
                                          class="inline">
                                        @csrf
                                        <button class="px-3 py-1 text-xs
                                                       bg-gray-600 text-white
                                                       rounded hover:bg-gray-700 transition">
                                            Refund
                                        </button>
                                    </form>
                                @endif

                                {{-- TANDAI DATANG --}}
                                @if ($r->status === 'diterima'
                                    && $r->status_kedatangan !== 'datang')
                                    <form method="POST"
                                          action="{{ route('reservasi.datang', $r->id) }}"
                                          class="inline">
                                        @csrf
                                        <button class="px-3 py-1 text-xs
                                                       bg-blue-600 text-white
                                                       rounded hover:bg-blue-700 transition">
                                            Tandai Datang
                                        </button>
                                    </form>
                                @endif
                            @endif

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7"
                            class="px-6 py-12 text-center text-gray-500">
                            Belum ada reservasi masuk.
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>
    </div>
</div>
@endsection
