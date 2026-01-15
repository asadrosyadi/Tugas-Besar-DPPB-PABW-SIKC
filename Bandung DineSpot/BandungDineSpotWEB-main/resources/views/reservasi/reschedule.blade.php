@extends('layouts.app')

@section('content')
<div class="bg-background-light dark:bg-background-dark py-12">
    <div class="max-w-3xl mx-auto px-4">

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-text-main-light">
                Ajukan Perubahan Jadwal
            </h1>
            <p class="mt-2 text-sm text-text-secondary-light">
                Permintaan ini akan dikirim ke restoran untuk disetujui
            </p>
        </div>

        {{-- INFO RESERVASI --}}
        <div class="bg-white rounded-2xl shadow border border-[#e7f3e7] p-6 mb-8">
            <h2 class="font-bold mb-4">Detail Reservasi</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Restoran</p>
                    <p class="font-semibold">{{ $reservasi->restaurant->name }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Jadwal Saat Ini</p>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($reservasi->waktu_reservasi)->format('d M Y, H:i') }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Jumlah Tamu</p>
                    <p class="font-semibold">{{ $reservasi->jumlah_tamu }} orang</p>
                </div>

                <div>
                    <p class="text-gray-500">Status</p>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold
                        {{ $reservasi->status === 'diterima' ? 'bg-green-100 text-green-700' :
                           ($reservasi->status === 'ditolak' ? 'bg-red-100 text-red-700' :
                           'bg-yellow-100 text-yellow-700') }}">
                        {{ ucfirst($reservasi->status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- FORM RESCHEDULE --}}
        <form method="POST"
              action="{{ route('reschedule.store', $reservasi) }}"
              class="bg-white rounded-2xl shadow border border-[#e7f3e7] p-6 space-y-6">

            @csrf

            {{-- JADWAL BARU --}}
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Jadwal Baru
                </label>
                <input type="datetime-local"
                       name="jadwal_baru"
                       required
                       class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring-primary">
                @error('jadwal_baru')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ALASAN --}}
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Alasan Perubahan Jadwal
                </label>
                <textarea name="alasan"
                          rows="4"
                          required
                          class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring-primary"
                          placeholder="Contoh: ada keperluan mendadak, perubahan jam kerja, dll"></textarea>
                @error('alasan')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- INFO --}}
            <div class="text-sm text-gray-500 bg-gray-50 rounded-lg p-4">
                ⓘ Catatan:
                <ul class="list-disc ml-5 mt-1">
                    <li>Permintaan akan diproses oleh restoran</li>
                    <li>Jadwal tidak berubah sebelum disetujui</li>
                    <li>Pembayaran tidak terpengaruh</li>
                </ul>
            </div>

            {{-- SUBMIT --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('dashboard.user') }}"
                   class="px-4 py-2 rounded-lg border text-sm font-semibold">
                    Batal
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-lg bg-primary text-black text-sm font-bold hover:bg-primary-dark transition">
                    Kirim Permintaan
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
