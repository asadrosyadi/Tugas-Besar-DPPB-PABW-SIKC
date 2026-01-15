@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border p-6">

        {{-- Error --}}
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-red-700">
                <div class="font-semibold mb-1">Periksa input kamu:</div>
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('admin.kategoris.update', $kategori) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama', $kategori->nama) }}"
                       class="w-full rounded-lg border-gray-300
                              focus:border-blue-500 focus:ring-blue-200">
                @error('nama')
                    <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Deskripsi (opsional)
                </label>
                <textarea name="deskripsi"
                          rows="4"
                          class="w-full rounded-lg border-gray-300
                                 focus:border-blue-500 focus:ring-blue-200">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- Thumbnail --}}
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Thumbnail (opsional)
                </label>

                @if ($kategori->thumbnail)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$kategori->thumbnail) }}"
                             class="h-24 rounded-lg border object-cover">
                    </div>
                @endif

                <input type="file"
                       name="thumbnail"
                       accept="image/*"
                       class="w-full rounded-lg border-gray-300
                              focus:border-blue-500 focus:ring-blue-200">

                <p class="text-xs text-gray-500 mt-1">
                    Kosongkan jika tidak ingin mengganti gambar
                </p>

                @error('thumbnail')
                    <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex gap-2">
                <a href="{{ route('admin.kategoris.index') }}"
                   class="px-4 py-2 rounded-lg border hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
