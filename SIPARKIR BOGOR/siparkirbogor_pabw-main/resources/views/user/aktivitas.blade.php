<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl uppercase">My Activities</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @forelse($riwayat as $r)
                <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100 flex items-center justify-between opacity-75 hover:opacity-100 transition">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ $r->created_at->format('d M Y') }}</p>
                        <h4 class="text-2xl font-black text-gray-800">{{ $r->lokasi->nama_lokasi }}</h4>
                        <p class="text-sm font-bold text-gray-500 mt-1">Selesai pada: {{ $r->updated_at->format('H:i') }} WIB</p>
                    </div>
                    <div class="text-right">
                        <span class="px-4 py-2 bg-gray-100 text-gray-500 rounded-full text-[10px] font-black uppercase tracking-widest">Completed</span>
                        <p class="mt-2 text-green-600 font-black">Rp{{ number_format($r->durasi * $r->lokasi->harga_per_jam) }}</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-20 font-black text-gray-300 uppercase tracking-widest text-xl">Belum ada riwayat parkir.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>