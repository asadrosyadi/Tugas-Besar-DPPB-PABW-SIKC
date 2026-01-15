@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white border rounded-xl shadow-sm p-6">
    <h1 class="text-xl font-bold mb-1">Booking Paket</h1>
    <p class="text-gray-600 mb-6">
        Kamu akan memesan: <b>{{ $paket->nama }}</b>
        <span class="text-gray-500">({{ $paket->kategori?->nama }})</span>
    </p>

    <div class="mb-4 p-4 rounded-lg bg-blue-50 text-blue-800">
        Harga / orang: <b>Rp {{ number_format($paket->harga,0,',','.') }}</b>
    </div>

    <form method="POST" action="{{ route('pengunjung.pemesanans.store', $paket) }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Pemesan</label>
                <input type="text" name="nama_pemesan" value="{{ old('nama_pemesan', auth()->user()->name) }}"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                @error('nama_pemesan') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">No HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200"
                       placeholder="08xxxxxxxxxx">
                @error('no_hp') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Berangkat</label>
                <input type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat') }}"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                @error('tanggal_berangkat') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Orang</label>
                <input type="number" min="1" max="50" name="jumlah_orang" value="{{ old('jumlah_orang', 1) }}"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200">
                @error('jumlah_orang') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan (opsional)</label>
                <textarea name="catatan" rows="3"
                          class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-200"
                          placeholder="Contoh: minta penjemputan / preferensi hotel">{{ old('catatan') }}</textarea>
                @error('catatan') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

        </div>

        <div class="flex gap-2 mt-6">
            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 rounded-lg border hover:bg-gray-50">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700">
                Buat Pesanan
            </button>
        </div>
    </form>
</div>
@endsection
