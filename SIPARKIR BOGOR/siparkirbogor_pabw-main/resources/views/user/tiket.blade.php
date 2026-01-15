<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl uppercase">My Tickets</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="flex justify-start"></div>
            @forelse($tiket as $t)
                <div class="bg-white p-10 rounded-[50px] shadow-2xl border-l-[20px] border-green-500 flex flex-col md:flex-row items-center gap-12 relative overflow-hidden">
                    <div class="flex-1">
                        <span class="text-[10px] font-black bg-green-100 text-green-700 px-4 py-1 rounded-full uppercase tracking-widest">Active Pass</span>
                        <h3 class="text-4xl font-black text-gray-900 mt-4 tracking-tighter">{{ $t->lokasi->nama_lokasi }}</h3>
                        <div class="grid grid-cols-2 gap-8 mt-10">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Date</p>
                                <p class="font-black text-gray-800 text-lg">{{ $t->tanggal_reservasi }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Entry Time</p>
                                <p class="font-black text-gray-800 text-lg">{{ $t->jam_mulai }} WIB</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-4 items-center">
                        <div class="p-6 bg-gray-50 rounded-[40px] border-4 border-dashed border-gray-200">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=ENTRY-PASS-{{ $t->id }}" alt="QR Ticket" class="rounded-xl shadow-sm">
                            <p class="text-center mt-4 text-[10px] font-black text-gray-300 uppercase tracking-widest">Scan to Gate</p>
                        </div>
                        <form action="{{ route('reservasi.finish', $t->id) }}" method="POST" class="w-full">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full py-3 bg-red-500 text-white font-black rounded-2xl uppercase text-xs shadow-lg hover:bg-red-600 transition">
                                Selesai Parkir
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-20 font-black text-gray-300 uppercase tracking-widest text-2xl">No Active Ticket Found</div>
            @endforelse
        </div>
    </div>
</x-app-layout>