@extends('layouts.admin')

@section('title', 'Kategori')
@section('page_title', 'Kategori')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-bold text-gray-800">Daftar Kategori</h2>
            <p class="text-sm text-gray-500">Kategori untuk mengelompokkan paket wisata.</p>
        </div>

        <a href="{{ route('admin.kategoris.create') }}"
           class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
            + Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="text-left px-4 py-3">Nama</th>
                <th class="text-left px-4 py-3">Deskripsi</th>
                <th class="text-right px-4 py-3">Aksi</th>
            </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($kategoris as $kategori)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $kategori->nama }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $kategori->deskripsi ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.kategoris.edit', $kategori) }}"
                               class="px-3 py-1.5 rounded-lg border text-gray-700 hover:bg-gray-50">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('admin.kategoris.destroy', $kategori) }}"
                                  onsubmit="return confirm('Yakin hapus kategori ini?')">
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
                    <td colspan="3" class="px-4 py-10 text-center text-gray-500">
                        Belum ada kategori. Klik <b>Tambah Kategori</b> untuk membuat.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $kategoris->links() }}
    </div>
@endsection
