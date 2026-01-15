@extends('layouts.app')

@section('content')
<section class="bg-[#f8fafc] min-h-screen py-12">

    <div class="max-w-7xl mx-auto px-6">

        {{-- ================= HEADER ================= --}}
        <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900">
                    Kelola Restoran
                </h1>
                <p class="mt-2 text-gray-500">
                    Verifikasi dan kelola restoran yang terdaftar di sistem
                </p>
            </div>

            <a href="{{ route('dashboard.admin') }}"
               class="mt-4 md:mt-0 inline-flex items-center gap-2
                      text-sm font-bold text-primary hover:underline">
                ← Kembali ke Dashboard Admin
            </a>
        </div>

        {{-- ================= TABLE CARD ================= --}}
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr class="text-left text-gray-600">
                        <th class="px-6 py-4 font-semibold">Nama Restoran</th>
                        <th class="px-6 py-4 font-semibold">Pemilik</th>
                        <th class="px-6 py-4 text-center font-semibold">Status</th>
                        <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse ($restaurants as $restaurant)
                        <tr class="hover:bg-gray-50 transition">

                            {{-- NAMA RESTORAN --}}
                            <td class="px-6 py-4 font-semibold text-gray-900">
                                {{ $restaurant->name }}
                            </td>

                            {{-- PEMILIK --}}
                            <td class="px-6 py-4 text-gray-700">
                                {{ $restaurant->user->name ?? '-' }}
                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4 text-center">
                                @if ($restaurant->is_verified)
                                    <span class="inline-flex items-center
                                                 px-3 py-1 rounded-full
                                                 bg-green-100 text-green-700
                                                 text-xs font-bold">
                                        Terverifikasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center
                                                 px-3 py-1 rounded-full
                                                 bg-yellow-100 text-yellow-700
                                                 text-xs font-bold">
                                        Menunggu Verifikasi
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                 <td class="px-6 py-4 text-center space-x-2">

                                {{-- VERIFIKASI --}}
                                @if (! $restaurant->is_verified)
                                    <form method="POST"
                                        action="{{ route('admin.restaurants.verify', $restaurant) }}"
                                        class="inline"
                                        onsubmit="return confirm('Verifikasi restoran ini?')">
                                        @csrf
                                        <button
                                            class="inline-flex items-center gap-1
                                                px-3 py-2 rounded-lg
                                                bg-primary text-[#0d1b0d]
                                                text-xs font-bold
                                                hover:bg-primary-dark transition shadow">
                                            <span class="material-symbols-outlined text-[16px]">verified</span>
                                            Verifikasi
                                        </button>
                                    </form>
                                @endif

                                {{-- HAPUS --}}
                                <form method="POST"
                                    action="{{ route('admin.restaurants.destroy', $restaurant) }}"
                                    class="inline"
                                    onsubmit="return confirm('YAKIN ingin menghapus restoran ini?\n\nSemua data reservasi & ulasan akan ikut terhapus!')">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="inline-flex items-center gap-1
                                            px-3 py-2 rounded-lg
                                            bg-red-600 text-white
                                            text-xs font-bold
                                            hover:bg-red-700 transition shadow">
                                        <span class="material-symbols-outlined text-[16px]">delete</span>
                                        Hapus
                                    </button>
                                </form>

                            </td>


                        </tr>
                    @empty
                        {{-- EMPTY STATE --}}
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <p class="text-gray-500 text-sm">
                                    Belum ada restoran yang terdaftar.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>
</section>
@endsection
