@extends('layouts.admin')

@section('title', 'Paket')
@section('page_title', 'Paket')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-bold text-gray-800">Daftar Paket Wisata</h2>
            <p class="text-sm text-gray-500">Kelola paket berdasarkan kategori.</p>
        </div>

        <a href="{{ route('admin.pakets.create') }}"
           class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
            + Tambah Paket
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="text-left px-4 py-3">Paket</th>
                <th class="text-left px-4 py-3">Kategori</th>
                <th class="text-left px-4 py-3">Durasi</th>
                <th class="text-left px-4 py-3">Harga</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-right px-4 py-3">Aksi</th>
            </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($pakets as $paket)
                <tr class="hover:bg-gray-50">
                    {{-- KOLOM PAKET --}}
                    <td class="px-4 py-3">
                        <div class="flex items-start gap-3">
                            <div class="h-12 w-12 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                @if($paket->thumbnail)
                                    <img src="{{ asset('storage/'.$paket->thumbnail) }}"
                                         class="h-full w-full object-cover">
                                @endif
                            </div>

                            <div>
                                <div class="font-semibold text-gray-800">
                                    {{ $paket->nama }}
                                </div>

                                <div class="text-xs text-gray-500">
                                    {{ $paket->slug }}
                                </div>

                                {{-- DESKRIPSI DITAMPILKAN DI SINI --}}
                                @if(!empty($paket->deskripsi))
                                    <div class="text-xs text-gray-600 mt-1">
                                        {{ \Illuminate\Support\Str::limit($paket->deskripsi, 100) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>

                    {{-- KATEGORI --}}
                    <td class="px-4 py-3">
                        {{ $paket->kategori?->nama ?? '-' }}
                    </td>

                    {{-- DURASI --}}
                    <td class="px-4 py-3">
                        {{ $paket->durasi_hari }} hari
                    </td>

                    {{-- HARGA --}}
                    <td class="px-4 py-3">
                        Rp {{ number_format($paket->harga, 0, ',', '.') }}
                    </td>

                    {{-- STATUS --}}
                    <td class="px-4 py-3">
                        @if($paket->aktif)
                            <span class="text-xs px-2 py-1 rounded bg-green-50 text-green-700 font-semibold">
                                Aktif
                            </span>
                        @else
                            <span class="text-xs px-2 py-1 rounded bg-gray-100 text-gray-600 font-semibold">
                                Nonaktif
                            </span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.pakets.edit', $paket) }}"
                               class="px-3 py-1.5 rounded-lg border text-gray-700 hover:bg-gray-50">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('admin.pakets.destroy', $paket) }}"
                                  onsubmit="return confirm('Yakin hapus paket ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                        Belum ada paket. Klik <b>Tambah Paket</b> untuk membuat.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pakets->links() }}
    </div>
@endsection
