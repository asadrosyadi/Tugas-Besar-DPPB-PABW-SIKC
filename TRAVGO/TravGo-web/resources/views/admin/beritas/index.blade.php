@extends('layouts.admin')

@section('title', 'Berita')
@section('page_title', 'Berita')

@section('content')
<div class="flex items-center justify-between mb-4">
    <div>
        <h2 class="text-lg font-bold text-gray-800">Daftar Berita</h2>
        <p class="text-sm text-gray-500">Kelola berita & promo yang tampil di pengunjung.</p>
    </div>

    <a href="{{ route('admin.beritas.create') }}"
       class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
        + Tambah Berita
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border p-4 mb-4">
    <form method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}"
               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200"
               placeholder="Cari judul / ringkasan...">
        <button class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold">Cari</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
        <tr>
            <th class="text-left px-4 py-3">Berita</th>
            <th class="text-left px-4 py-3">Status</th>
            <th class="text-left px-4 py-3">Publish</th>
            <th class="text-right px-4 py-3">Aksi</th>
        </tr>
        </thead>
        <tbody class="divide-y">
        @forelse($beritas as $b)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                            @if($b->thumbnail)
                                <img src="{{ asset('storage/'.$b->thumbnail) }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800">{{ $b->judul }}</div>
                            <div class="text-xs text-gray-500">{{ $b->slug }}</div>
                        </div>
                    </div>
                </td>

                <td class="px-4 py-3">
                    @if($b->published)
                        <span class="text-xs px-2 py-1 rounded bg-green-50 text-green-700 font-semibold">Published</span>
                    @else
                        <span class="text-xs px-2 py-1 rounded bg-gray-100 text-gray-600 font-semibold">Draft</span>
                    @endif
                </td>

                <td class="px-4 py-3 text-gray-600">
                    {{ $b->published_at?->format('d M Y') ?? '-' }}
                </td>

                <td class="px-4 py-3">
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.beritas.edit', $b) }}"
                           class="px-3 py-1.5 rounded-lg border text-gray-700 hover:bg-gray-50">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('admin.beritas.destroy', $b) }}"
                              onsubmit="return confirm('Yakin hapus berita ini?')">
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
                <td colspan="4" class="px-4 py-10 text-center text-gray-500">
                    Belum ada berita.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $beritas->links() }}
</div>
@endsection
