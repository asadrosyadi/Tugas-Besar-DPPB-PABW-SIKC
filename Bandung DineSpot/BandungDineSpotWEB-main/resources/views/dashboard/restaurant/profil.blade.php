@extends('layouts.app')

@section('content')
<div class="bg-background-light py-12">
    <div class="max-w-4xl mx-auto px-4">

        <h1 class="text-3xl font-extrabold mb-8">
            Profil Restoran
        </h1>

        {{-- SAFETY CHECK --}}
        @if(!$restaurant)
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                <p class="font-bold text-yellow-700">
                    Data restoran belum tersedia.
                </p>
            </div>
        @else

        <form method="POST"
              action="{{ route('dashboard.restoran.profil.update') }}"
              enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow-sm border p-8 space-y-6">

            @csrf

            {{-- NAMA RESTORAN --}}
            <div>
                <label class="block font-bold mb-1">
                    Nama Restoran
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $restaurant->name) }}"
                       required
                       class="w-full rounded-lg border px-4 py-2">
            </div>

            {{-- ALAMAT --}}
            <div>
                <label class="block font-bold mb-1">
                    Alamat
                </label>
                <input type="text"
                       name="address"
                       value="{{ old('address', $restaurant->address) }}"
                       required
                       class="w-full rounded-lg border px-4 py-2">
            </div>

            {{-- NO TELEPON --}}
            <div>
                <label class="block font-bold mb-1">
                    Nomor Telepon
                </label>
                <input type="text"
                       name="phone"
                       value="{{ old('phone', $restaurant->phone) }}"
                       required
                       class="w-full rounded-lg border px-4 py-2">
            </div>

            {{-- DESKRIPSI --}}
            <div>
                <label class="block font-bold mb-1">
                    Deskripsi
                </label>
                <textarea name="deskripsi"
                          rows="4"
                          class="w-full rounded-lg border px-4 py-2">{{ old('deskripsi', $restaurant->deskripsi) }}</textarea>
            </div>

            {{-- GAMBAR --}}
            <div>
                <label class="block font-bold mb-2">
                    Foto Restoran
                </label>

                @if($restaurant->gambar)
                    <img src="{{ asset('storage/'.$restaurant->gambar) }}"
                         class="h-40 rounded-lg mb-3 object-cover">
                @endif

                <input type="file" name="gambar" class="w-full">
            </div>

            <button type="submit"
                    class="rounded-lg bg-primary px-6 py-3 font-bold text-[#0d1b0d]">
                Simpan Perubahan
            </button>

        </form>
        @endif

    </div>
</div>
@endsection
