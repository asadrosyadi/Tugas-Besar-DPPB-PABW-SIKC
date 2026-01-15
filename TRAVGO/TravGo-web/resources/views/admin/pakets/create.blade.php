@extends('layouts.admin')

@section('title', 'Tambah Paket')
@section('page_title', 'Tambah Paket')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <form method="POST" action="{{ route('admin.pakets.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                        <select name="kategori_id"
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id }}" @selected(old('kategori_id') == $k->id)>{{ $k->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Paket</label>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200"
                               placeholder="Contoh: Tour Bromo 2D1N">
                        @error('nama') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Durasi (hari)</label>
                        <input type="number" name="durasi_hari" value="{{ old('durasi_hari', 1) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200" min="1">
                        @error('durasi_hari') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" value="{{ old('harga', 0) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200" min="0">
                        @error('harga') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi (opsional)</label>
                        <textarea name="deskripsi" rows="4"
                                  class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200"
                                  placeholder="Keterangan paket...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Thumbnail (opsional)</label>
                        <input type="file" name="thumbnail"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                        @error('thumbnail') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="aktif" value="1" class="rounded"
                                   @checked(old('aktif', true))>
                            <span class="text-sm text-gray-700 font-semibold">Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="flex gap-2 mt-6">
                    <a href="{{ route('admin.pakets.index') }}"
                       class="px-4 py-2 rounded-lg border hover:bg-gray-50">Batal</a>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
