@extends('layouts.app')

@section('content')
<div class="bg-background-light dark:bg-background-dark py-12">
    <div class="max-w-7xl mx-auto px-4">

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-text-main-light dark:text-text-main-dark">
                Permintaan Ubah Jadwal
            </h1>
            <p class="mt-2 text-sm text-text-secondary-light">
                Kelola permintaan perubahan jadwal dari pelanggan
            </p>
        </div>

        {{-- TABLE --}}
        <div class="bg-white dark:bg-surface-dark rounded-2xl
                    border border-[#e7f3e7] dark:border-white/10
                    overflow-x-auto shadow">

            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-white/5">
                    <tr class="text-left">
                        <th class="px-6 py-4 font-semibold">Pemesan</th>
                        <th class="px-6 py-4">Jadwal Lama</th>
                        <th class="px-6 py-4">Jadwal Baru</th>
                        <th class="px-6 py-4">Alasan</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($requests as $req)

                    <tr class="border-t dark:border-white/10">

                        {{-- PEMESAN --}}
                        <td class="px-6 py-4 font-semibold">
                            {{ $req->reservasi->user->name }}
                        </td>

                        {{-- JADWAL LAMA --}}
                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($req->jadwal_lama)->format('d M Y, H:i') }}
                        </td>

                        {{-- JADWAL BARU --}}
                        <td class="px-6 py-4 font-semibold text-primary">
                            {{ \Carbon\Carbon::parse($req->jadwal_baru)->format('d M Y, H:i') }}
                        </td>

                        {{-- ALASAN --}}
                        <td class="px-6 py-4 max-w-xs">
                            {{ $req->alasan }}
                        </td>

                        {{-- STATUS --}}
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                {{ $req->status === 'approved' ? 'bg-green-100 text-green-700' :
                                   ($req->status === 'rejected' ? 'bg-red-100 text-red-700' :
                                   'bg-yellow-100 text-yellow-700') }}">
                                {{ ucfirst($req->status) }}
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td class="px-6 py-4 text-center space-x-2">

                            @if ($req->status === 'pending')

                                <form method="POST"
                                      action="{{ route('reschedule.approve', $req->id) }}"
                                      class="inline">
                                    @csrf
                                    <button
                                        class="px-3 py-1 rounded-lg
                                               bg-green-600 text-white
                                               text-xs font-bold hover:bg-green-700 transition">
                                        Setujui
                                    </button>
                                </form>

                                <form method="POST"
                                      action="{{ route('reschedule.reject', $req->id) }}"
                                      class="inline">
                                    @csrf
                                    <button
                                        class="px-3 py-1 rounded-lg
                                               bg-red-600 text-white
                                               text-xs font-bold hover:bg-red-700 transition">
                                        Tolak
                                    </button>
                                </form>

                            @else
                                <span class="text-gray-400 text-xs italic">
                                    Sudah ditanggapi
                                </span>
                            @endif

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6"
                            class="px-6 py-12 text-center text-gray-500">
                            Tidak ada permintaan ubah jadwal.
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>
    </div>
</div>
@endsection
