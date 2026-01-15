@extends('layouts.app')

@section('content')
<div class="bg-[#f8fafc] min-h-screen py-10">

    <div class="max-w-7xl mx-auto px-6">

        {{-- ================= HEADER ================= --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900">
                    Dashboard Restoran
                </h1>
                <p class="mt-2 text-gray-500">
                    Kelola reservasi, pembayaran, ulasan, dan laporan keuangan
                </p>
            </div>

            <div class="mt-4 md:mt-0">
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                    {{ $restaurant->is_verified ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ $restaurant->is_verified ? 'Terverifikasi' : 'Menunggu Verifikasi' }}
                </span>
            </div>
        </div>

        {{-- ================= SUMMARY CARDS ================= --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-12">

            @php
                $cards = [
                    ['label' => 'Total Reservasi', 'value' => $totalReservasi],
                    ['label' => 'Menunggu Konfirmasi', 'value' => $pending],
                    ['label' => 'Sudah Datang', 'value' => $datang ?? 0],
                    ['label' => 'Tidak Datang', 'value' => $tidakDatang ?? 0],
                ];
            @endphp

            @foreach ($cards as $card)
                <div class="bg-white rounded-2xl shadow-sm p-6 h-full">
                    <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                    <h3 class="text-3xl font-extrabold mt-3 text-gray-900">
                        {{ $card['value'] }}
                    </h3>
                </div>
            @endforeach

            {{-- UANG MASUK --}}
            <div class="bg-white rounded-2xl shadow-sm p-6 h-full
                        bg-gradient-to-br from-green-50 to-white">
                <p class="text-sm text-gray-500">Uang Masuk</p>
                <h3 class="text-2xl font-extrabold mt-3 text-green-700">
                    Rp {{ number_format($totalUangMasuk ?? 0, 0, ',', '.') }}
                </h3>
            </div>

        </div>

        {{-- ================= ULASAN & KEUANGAN ================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-12">

            {{-- ULASAN --}}
            <div class="bg-white rounded-2xl shadow-sm p-8 h-full border border-indigo-100">
                <h2 class="text-xl font-extrabold text-gray-900">
                    Ulasan Pelanggan
                </h2>
                <p class="mt-2 text-gray-600 text-sm leading-relaxed">
                    Pantau ulasan terbaru dari pelanggan dan berikan balasan
                    untuk meningkatkan kepercayaan.
                </p>

                <div class="mt-4 flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-indigo-100
                                flex items-center justify-center">
                        <span class="material-symbols-outlined text-indigo-600">
                            rate_review
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Ulasan</p>
                        <p class="text-xl font-extrabold text-gray-900">
                            {{ $totalUlasan ?? 0 }}
                        </p>
                    </div>
                </div>

                <a href="{{ route('dashboard.restoran.ulasan') }}"
                   class="inline-flex items-center gap-2 mt-6
                          px-5 py-3 rounded-xl
                          bg-indigo-600 text-white
                          text-sm font-bold
                          hover:bg-indigo-700 transition shadow">
                    <span class="material-symbols-outlined text-base">
                        forum
                    </span>
                    Kelola Ulasan
                </a>
            </div>

            {{-- LAPORAN KEUANGAN --}}
            <div class="bg-white rounded-2xl shadow-sm p-8 h-full">
                <h2 class="text-xl font-extrabold text-gray-900">
                    Laporan Keuangan
                </h2>
                <p class="mt-3 text-gray-600 leading-relaxed">
                    Pantau rekap uang masuk dari pembayaran reservasi,
                    termasuk detail transaksi dan status refund.
                </p>

                <a href="{{ route('laporan.uangmasuk') }}"
                   class="inline-flex items-center gap-2 mt-6
                          px-6 py-3 rounded-xl
                          bg-green-600 text-white
                          text-sm font-bold
                          hover:bg-green-700 transition shadow">
                    <span class="material-symbols-outlined text-base">
                        payments
                    </span>
                    Lihat Laporan Keuangan
                </a>
            </div>

            {{-- TOTAL PENDAPATAN --}}
            <div class="bg-gradient-to-br from-green-600 to-green-700
                        rounded-2xl shadow-sm p-8 h-full text-white
                        flex flex-col justify-between">
                <div>
                    <h3 class="text-xl font-extrabold">
                        Total Pendapatan
                    </h3>
                    <p class="mt-2 text-green-100 text-sm">
                        Pembayaran yang sudah diterima
                    </p>
                </div>

                <div class="mt-6">
                    <p class="text-3xl font-extrabold">
                        Rp {{ number_format($totalUangMasuk ?? 0, 0, ',', '.') }}
                    </p>
                </div>
            </div>

        </div>

        {{-- ================= QUICK ACTION ================= --}}
        <div class="bg-white rounded-2xl shadow-sm p-8">
            <h2 class="text-xl font-bold mb-6">Aksi Cepat</h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                <a href="{{ route('dashboard.restoran.reservasi') }}"
                   class="border rounded-xl p-6 hover:shadow-md transition h-full">
                    <h3 class="font-bold mb-1">Kelola Reservasi</h3>
                    <p class="text-sm text-gray-500">
                        Terima, tolak, dan update kedatangan
                    </p>
                </a>

                <a href="{{ route('reschedule.index') }}"
                   class="border rounded-xl p-6 hover:shadow-md transition h-full">
                    <h3 class="font-bold mb-1">Ubah Jadwal</h3>
                    <p class="text-sm text-gray-500">
                        Tinjau permintaan reschedule
                    </p>
                </a>

                <a href="{{ route('dashboard.restoran.ulasan') }}"
                   class="border rounded-xl p-6 hover:shadow-md transition h-full border-indigo-200">
                    <h3 class="font-bold mb-1 text-indigo-700">
                        Kelola Ulasan
                    </h3>
                    <p class="text-sm text-gray-500">
                        Balas & pantau ulasan pelanggan
                    </p>
                </a>

                <a href="{{ route('dashboard.restoran.profil') }}"
                   class="border rounded-xl p-6 hover:shadow-md transition h-full">
                    <h3 class="font-bold mb-1">Profil Restoran</h3>
                    <p class="text-sm text-gray-500">
                        Edit data & foto restoran
                    </p>
                </a>

            </div>
        </div>

    </div>
</div>
@endsection
