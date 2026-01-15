@extends('layouts.app')

@section('content')
<div class="bg-background-light py-12">
    <div class="max-w-7xl mx-auto px-6">

        <h1 class="text-3xl font-extrabold mb-8">
            Bukti Reservasi
        </h1>

        <div class="bg-white rounded-2xl shadow border overflow-x-auto">

            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4">Restoran</th>
                        <th class="p-4 text-center">Waktu</th>
                        <th class="p-4 text-center">Tamu</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Bukti</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($reservasis as $r)
                    <tr class="border-t">
                        <td class="p-4 font-semibold">
                            {{ $r->restaurant->name }}
                        </td>

                        <td class="p-4 text-center">
                            {{ \Carbon\Carbon::parse($r->waktu_reservasi)->format('d M Y, H:i') }}
                        </td>

                        <td class="p-4 text-center">
                            {{ $r->jumlah_tamu }} orang
                        </td>

                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                Valid
                            </span>
                        </td>

                        <td class="p-4 text-center">
                            <a href="{{ route('reservasi.bukti.download', $r->id) }}"
                               class="inline-flex items-center gap-1
                                      text-sm font-bold text-primary hover:underline">
                                <span class="material-symbols-outlined text-[18px]">
                                    download
                                </span>
                                Unduh
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">
                            Belum ada bukti reservasi.
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>

    </div>
</div>
@endsection
