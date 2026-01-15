@extends('layouts.admin')

@section('title', 'Edit Paket')
@section('page_title', 'Edit Paket')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <form method="POST" action="{{ route('admin.pakets.update', $paket) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>

                        <select name="kategori_id"
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                            <option value="">-- Pilih Kategori --</option>

                            @foreach($kategoris as $k)
                                <option value="{{ $k->id }}"
                                    @selected(old('kategori_id', $paket->kategori_id) == $k->id)>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('kategori_id')
                            <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Paket</label>
                        <input type="text" name="nama" value="{{ old('nama', $paket->nama) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                        @error('nama')
                            <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Durasi (hari)</label>
                        <input type="number" name="durasi_hari" min="1"
                               value="{{ old('durasi_hari', $paket->durasi_hari) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                        @error('durasi_hari')
                            <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" min="0"
                               value="{{ old('harga', $paket->harga) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                        @error('harga')
                            <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi (opsional)</label>
                        <textarea name="deskripsi" rows="4"
                                  class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Thumbnail (opsional)</label>

                        @if($paket->thumbnail)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$paket->thumbnail) }}" class="h-24 rounded-lg border">
                            </div>
                        @endif

                        <input type="file" name="thumbnail"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                        @error('thumbnail')
                            <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="aktif" value="1" class="rounded"
                                   @checked(old('aktif', $paket->aktif))>
                            <span class="text-sm text-gray-700 font-semibold">Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="flex gap-2 mt-6">
                    <a href="{{ route('admin.pakets.index') }}"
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
