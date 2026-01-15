<x-app-layout>
    <x-slot name="header">Manajemen Lokasi</x-slot>
    <div class="space-y-6">
        <div class="flex justify-between items-center bg-white p-6 rounded-[30px] shadow-sm border border-gray-100">
            <div>
                <h3 class="font-black text-2xl text-gray-800">Daftar Lokasi Parkir</h3>
                <p class="text-gray-400 text-sm font-bold">Kelola titik parkir di Bogor</p>
            </div>
            <button x-data="" x-on:click="$dispatch('open-modal', 'tambah-lokasi')" class="px-6 py-3 bg-gray-900 text-white font-bold rounded-xl shadow-lg hover:bg-black transition flex items-center gap-2">
                <span>+ Tambah Lokasi</span>
            </button>
        </div>
        <div class="bg-white rounded-[30px] shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100 text-gray-400 uppercase text-[10px] tracking-widest font-black">
                    <tr>
                        <th class="p-6">Nama Lokasi</th>
                        <th class="p-6">Wilayah</th>
                        <th class="p-6">Slot/Kapasitas</th>
                        <th class="p-6">Harga/Jam</th>
                        <th class="p-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($lokasi as $l)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-6 font-bold text-gray-800">{{ $l->nama_lokasi }}</td>
                        <td class="p-6 font-bold text-gray-500 text-sm">{{ $l->alamat }}</td>
                        <td class="p-6">
                            <span class="px-3 py-1 rounded-full text-xs font-black {{ $l->slot_tersedia > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $l->slot_tersedia }} / {{ $l->total_kapasitas }}
                            </span>
                        </td>
                        <td class="p-6 font-bold text-gray-800">Rp{{ number_format($l->harga_per_jam) }}</td>
                        <td class="p-6 text-right flex justify-end gap-2">
                            <button x-data="" x-on:click="$dispatch('open-modal', 'edit-lokasi-{{ $l->id }}')" class="px-4 py-2 bg-yellow-400 text-white rounded-lg font-bold text-xs hover:bg-yellow-500">Edit</button>
                            <form action="{{ route('admin.lokasi.destroy', $l->id) }}" method="POST" onsubmit="return confirm('Hapus lokasi ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-100 text-red-500 rounded-lg font-bold text-xs hover:bg-red-200">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <x-modal name="edit-lokasi-{{ $l->id }}" focusable>
                        <form method="POST" action="{{ route('admin.lokasi.update', $l->id) }}" class="p-8">
                            @csrf @method('PATCH')
                            <h2 class="text-xl font-black mb-6 uppercase">Edit Lokasi</h2>
                            <div class="space-y-4">
                                <div>
                                    <label class="text-xs font-bold uppercase text-gray-400">Nama</label>
                                    <x-text-input name="nama_lokasi" value="{{ $l->nama_lokasi }}" class="w-full font-bold" />
                                </div>
                                <div>
                                    <label class="text-xs font-bold uppercase text-gray-400">Wilayah</label>
                                    <select name="alamat" class="w-full border-gray-300 rounded-md shadow-sm font-bold">
                                        <option value="Bogor Tengah" {{ $l->alamat == 'Bogor Tengah' ? 'selected' : '' }}>Bogor Tengah</option>
                                        <option value="Bogor Utara" {{ $l->alamat == 'Bogor Utara' ? 'selected' : '' }}>Bogor Utara</option>
                                        <option value="Bogor Selatan" {{ $l->alamat == 'Bogor Selatan' ? 'selected' : '' }}>Bogor Selatan</option>
                                        <option value="Bogor Barat" {{ $l->alamat == 'Bogor Barat' ? 'selected' : '' }}>Bogor Barat</option>
                                        <option value="Bogor Timur" {{ $l->alamat == 'Bogor Timur' ? 'selected' : '' }}>Bogor Timur</option>
                                    </select>
                                </div>
                            <div class="grid grid-cols-2 gap-4">
                                    <div><label class="text-xs font-bold uppercase text-gray-400">Kapasitas Total</label><x-text-input name="total_kapasitas" type="number" value="{{ $l->total_kapasitas }}" class="w-full font-bold" /></div>
                                    <div><label class="text-xs font-bold uppercase text-gray-400">Harga/Jam</label><x-text-input name="harga_per_jam" type="number" value="{{ $l->harga_per_jam }}" class="w-full font-bold" /></div>
                                </div>
                            </div>
                            <div class="mt-6 flex justify-end gap-2">
                                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                                <x-primary-button class="bg-gray-900">Simpan</x-primary-button>
                            </div>
                        </form>
                    </x-modal>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <x-modal name="tambah-lokasi" focusable>
        <form method="POST" action="{{ route('admin.lokasi.store') }}" class="p-8">
            @csrf
            <h2 class="text-xl font-black mb-6 uppercase">Tambah Lokasi Baru</h2>
            <div class="space-y-4">
                <div><label class="text-xs font-bold uppercase text-gray-400">Nama Lokasi</label><x-text-input name="nama_lokasi" class="w-full font-bold" placeholder="Contoh: Botani Square" /></div>
                <div><label class="text-xs font-bold uppercase text-gray-400">Wilayah</label><select name="alamat" class="w-full border-gray-300 rounded-md shadow-sm font-bold">
                    <option value="Bogor Tengah">Bogor Tengah</option>
                    <option value="Bogor Utara">Bogor Utara</option>
                    <option value="Bogor Selatan">Bogor Selatan</option>
                    <option value="Bogor Barat">Bogor Barat</option>
                    <option value="Bogor Timur">Bogor Timur</option>
                </select>
            </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="text-xs font-bold uppercase text-gray-400">Kapasitas</label><x-text-input name="total_kapasitas" type="number" class="w-full font-bold" placeholder="100" /></div>
                    <div><label class="text-xs font-bold uppercase text-gray-400">Harga/Jam</label><x-text-input name="harga_per_jam" type="number" class="w-full font-bold" placeholder="5000" /></div>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                <x-primary-button class="bg-gray-900">Simpan</x-primary-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>