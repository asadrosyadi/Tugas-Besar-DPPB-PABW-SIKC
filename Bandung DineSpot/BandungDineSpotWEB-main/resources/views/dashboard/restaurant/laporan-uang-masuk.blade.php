@extends('layouts.app')

@section('content')
<div class="bg-background-light py-12">
    <div class="max-w-7xl mx-auto px-4">

        {{-- HEADER --}}
        <div class="mb-10">
            <h1 class="text-3xl font-extrabold text-text-main-light">
                Laporan Uang Masuk
            </h1>
            <p class="mt-1 text-text-secondary-light">
                Ringkasan pemasukan restoran dari reservasi yang berhasil dibayar
            </p>
        </div>

        {{-- SUMMARY --}}
        <div class="bg-white rounded-2xl shadow border border-[#e7f3e7] p-6 mb-10">
            <p class="text-sm text-text-secondary-light mb-1">
                Total Uang Masuk
            </p>
            <p class="text-4xl font-extrabold text-green-600">
                Rp {{ number_format($totalUangMasuk, 0, ',', '.') }}
            </p>
        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-2xl shadow border border-[#e7f3e7] overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left">Tanggal</th>
                        <th class="px-6 py-4 text-left">Pemesan</th>
                        <th class="px-6 py-4 text-center">Jumlah</th>
                        <th class="px-6 py-4 text-center">Metode</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($pembayarans as $p)
                    <tr class="border-t hover:bg-gray-50">

                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($p->paid_at)->format('d M Y') }}
                        </td>

                        <td class="px-6 py-4 font-semibold">
                            {{ $p->reservasi->user->name }}
                        </td>

                        <td class="px-6 py-4 text-center font-bold text-green-600">
                            Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            {{ $p->bank_pengirim ?? 'Transfer' }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                bg-green-100 text-green-700">
                                Paid
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            Belum ada pemasukan.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
