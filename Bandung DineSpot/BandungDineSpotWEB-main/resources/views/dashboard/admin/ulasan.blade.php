@extends('layouts.app')

@section('content')
<div class="bg-background-light dark:bg-background-dark min-h-screen py-12">

    <div class="max-w-7xl mx-auto px-6">

        {{-- ================= HEADER ================= --}}
        <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-text-main-light dark:text-text-main-dark">
                    Moderasi Ulasan
                </h1>
                <p class="mt-2 text-text-secondary-light">
                    Kelola dan hapus ulasan yang tidak pantas atau melanggar aturan
                </p>
            </div>

            <a href="{{ route('dashboard.admin') }}"
               class="mt-4 md:mt-0 inline-flex items-center gap-2
                      px-5 py-2 rounded-lg border
                      text-sm font-semibold hover:bg-gray-50 transition">
                ← Kembali ke Dashboard
            </a>
        </div>

        {{-- ================= TABLE ================= --}}
        <div class="bg-white dark:bg-surface-dark rounded-2xl shadow border overflow-x-auto">

            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-white/5 text-text-secondary-light">
                    <tr>
                        <th class="px-6 py-4 text-left">User</th>
                        <th class="px-6 py-4 text-left">Restoran</th>
                        <th class="px-6 py-4 text-center">Rating</th>
                        <th class="px-6 py-4 text-left">Ulasan</th>
                        <th class="px-6 py-4 text-center">Tanggal</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($ulasans as $ulasan)

                    <tr class="border-t hover:bg-gray-50 dark:hover:bg-white/5 transition">

                        {{-- USER --}}
                        <td class="px-6 py-4 font-semibold">
                            {{ $ulasan->user->name }}
                        </td>

                        {{-- RESTORAN --}}
                        <td class="px-6 py-4">
                            {{ $ulasan->restaurant->nama }}
                        </td>

                        {{-- RATING --}}
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center gap-1
                                         px-2 py-1 rounded-full
                                         bg-yellow-100 text-yellow-700
                                         text-xs font-bold">
                                ⭐ {{ $ulasan->rating }}
                            </span>
                        </td>

                        {{-- ISI ULASAN --}}
                        <td class="px-6 py-4 max-w-md">
                            <p class="text-sm text-gray-700 leading-relaxed">
                                {{ $ulasan->isi }}
                            </p>
                        </td>

                        {{-- TANGGAL --}}
                        <td class="px-6 py-4 text-center text-xs text-gray-500">
                            {{ $ulasan->created_at->format('d M Y') }}
                        </td>

                        {{-- AKSI --}}
                        <td class="px-6 py-4 text-center">

                            <form method="POST"
                                  action="{{ route('admin.ulasan.destroy', $ulasan->id) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                                @csrf
                                @method('DELETE')

                                <button
                                    class="px-3 py-1 rounded-lg
                                           bg-red-600 text-white
                                           text-xs font-bold
                                           hover:bg-red-700 transition">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6"
                            class="px-6 py-12 text-center text-gray-500">
                            Tidak ada ulasan untuk dimoderasi.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

        </div>

    </div>
</div>
@endsection
