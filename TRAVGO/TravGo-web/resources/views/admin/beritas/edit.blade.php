@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page_title', 'Edit Berita')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-sm border p-6">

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

        <form method="POST" action="{{ route('admin.beritas.update', $berita) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Judul</label>
                <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $berita->slug) }}"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Ringkasan</label>
                <textarea name="ringkasan" rows="3"
                          class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Konten</label>
                <textarea name="konten" rows="6"
                          class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">{{ old('konten', $berita->konten) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Thumbnail</label>

                @if($berita->thumbnail)
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ asset('storage/'.$berita->thumbnail) }}" class="h-20 rounded-lg border">
                        <label class="inline-flex items-center gap-2 text-sm text-red-600">
                            <input type="checkbox" name="hapus_thumbnail" value="1" class="rounded">
                            Hapus thumbnail
                        </label>
                    </div>
                @endif

                <input type="file" name="thumbnail"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Publish</label>
                    <input type="date" name="published_at"
                           value="{{ old('published_at', optional($berita->published_at)->format('Y-m-d')) }}"
                           class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                </div>

                <div class="flex items-end">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="published" value="1" class="rounded"
                               @checked(old('published', $berita->published))>
                        <span class="text-sm text-gray-700 font-semibold">Published</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.beritas.index') }}"
                   class="px-4 py-2 rounded-lg border hover:bg-gray-50">Batal</a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
