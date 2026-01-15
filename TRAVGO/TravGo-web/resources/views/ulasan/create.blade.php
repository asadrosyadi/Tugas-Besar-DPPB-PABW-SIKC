@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Berikan Ulasan</h2>

        <div class="mb-8 flex items-start space-x-4 bg-gray-50 p-4 rounded-xl">
            @if($pemesanan->paket->thumbnail)
                <img src="{{ asset('storage/'.$pemesanan->paket->thumbnail) }}" class="w-16 h-16 object-cover rounded-lg">
            @else
                <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center text-blue-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            @endif
            <div>
                <h3 class="font-bold text-gray-900">{{ $pemesanan->paket->nama }}</h3>
                <p class="text-sm text-gray-500">{{ $pemesanan->tanggal_berangkat->format('d M Y') }}</p>
            </div>
        </div>

        <form action="{{ route('ulasan.store', $pemesanan) }}" method="POST" class="space-y-6">
            @csrf

            <!-- Rating -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                <div class="flex items-center space-x-2">
                    @for($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer">
                            <input type="radio" name="rating" value="{{ $i }}" class="hidden peer">
                            <svg class="w-8 h-8 text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-300 transition" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </label>
                    @endfor
                </div>
                @error('rating')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Komentar -->
            <div>
                <label for="komentar" class="block text-sm font-medium text-gray-700 mb-2">Komentar (Opsional)</label>
                <textarea name="komentar" id="komentar" rows="4" 
                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 placeholder-gray-400"
                    placeholder="Ceritakan pengalaman Anda saat liburan..."></textarea>
                @error('komentar')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                Kirim Ulasan
            </button>
        </form>
    </div>
</div>

<script>
    // Simple script to highlight stars on hover/select
    const stars = document.querySelectorAll('input[name="rating"]');
    stars.forEach(star => {
        star.addEventListener('change', function() {
            const val = this.value;
            stars.forEach(s => {
                const svg = s.nextElementSibling;
                if(s.value <= val) {
                   svg.classList.add('text-yellow-400');
                   svg.classList.remove('text-gray-300');
                } else {
                   svg.classList.remove('text-yellow-400');
                   svg.classList.add('text-gray-300');
                }
            });
        });
    });
</script>
@endsection
