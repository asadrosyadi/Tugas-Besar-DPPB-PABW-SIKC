<x-app-layout>
    @if(auth()->user()->isAdmin())
        <x-slot name="header">Dashboard</x-slot>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-br from-green-600 to-green-800 rounded-[30px] p-6 text-white shadow-lg shadow-green-200 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                <p class="text-xs font-bold uppercase tracking-widest opacity-80">Income</p>
                <h3 class="text-4xl font-black mt-2 relative z-10">Rp{{ number_format(App\Models\Reservasi::where('status', 'completed')->count() * 5000) }}</h3>
            </div>
            <div class="bg-white rounded-[30px] p-6 border border-gray-100 shadow-sm">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Active Locations</p>
                        <h3 class="text-4xl font-black text-gray-800 mt-2">{{ App\Models\LokasiParkir::count() }} <span class="text-sm text-gray-400 font-bold">Spots</span></h3>
                    </div>
                    <div class="p-3 bg-green-50 text-green-500 rounded-xl"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>
                </div>
            </div>
            <div class="bg-white rounded-[30px] p-6 border border-gray-100 shadow-sm">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Total Transactions</p>
                        <h3 class="text-4xl font-black text-gray-800 mt-2">{{ App\Models\Reservasi::count() }} <span class="text-sm text-gray-400 font-bold">Bookings</span></h3>
                    </div>
                    <div class="p-3 bg-green-50 text-green-500 rounded-xl"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg></div>
                </div>
            </div>
        </div>
        <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h4 class="font-black text-xl text-gray-800 uppercase">Traffic Analytics</h4>
                <select class="text-xs font-bold border-gray-200 rounded-lg text-gray-500 focus:ring-green-500">
                    <option>Last 7 Days</option>
                    <option>This Month</option>
                </select>
            </div>
            <div class="relative h-80 w-full">
                <canvas id="trafficChart"></canvas>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('trafficChart');
            new Chart(ctx, {
                type: 'line', 
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Visitors',
                        data: [12, 19, 13, 15, 22, 30, 25], 
                        borderWidth: 3,
                        borderColor: '#16a34a', 
                        backgroundColor: 'rgba(22, 163, 74, 0.1)', 
                        fill: true,
                        tension: 0.4, 
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#16a34a',
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false 
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6' 
                            },
                            ticks: {
                                font: {
                                    weight: 'bold'
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false 
                            },
                            ticks: {
                                font: {
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        </script>
    @else
        <div class="py-8" x-data="{ selectedRegion: 'All' }">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
                <div class="bg-white p-4 rounded-[40px] shadow-lg border-2 border-gray-100">
                    <div class="relative w-full h-[400px] rounded-[30px] overflow-hidden group">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126829.282364743!2d106.72273614083354!3d-6.594773426732899!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c5b746860a3d%3A0x301576d14feb9b0!2sBogor%2C%20Bogor%20City%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1704170000000!5m2!1sen!2sid" 
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            class="grayscale hover:grayscale-0 transition duration-500">
                        </iframe>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-black uppercase text-gray-800 tracking-tighter">Find Parking Location</h3>
                    <div class="flex gap-2 overflow-x-auto pb-2 no-scrollbar">
                        @foreach(['All', 'Bogor Tengah', 'Bogor Utara', 'Bogor Selatan', 'Bogor Timur', 'Bogor Barat'] as $reg)
                            <button @click="selectedRegion = '{{ $reg }}'" 
                                :class="selectedRegion === '{{ $reg }}' ? 'bg-green-500 text-white shadow-green-200 ring-2 ring-green-300' : 'bg-white text-gray-500 border-gray-200 hover:bg-gray-50'"
                                class="px-6 py-2 rounded-full font-black border shadow-sm transition-all whitespace-nowrap uppercase text-[10px] tracking-widest">
                                {{ $reg }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($wilayah as $namaWilayah => $daftarLokasi)
                        @foreach($daftarLokasi as $item)
                        <div x-show="selectedRegion === 'All' || selectedRegion === '{{ $item->alamat }}'" 
                             class="bg-white p-8 rounded-[40px] shadow-sm border-2 border-gray-50 hover:border-green-400 transition-all group relative overflow-hidden">
                            <div class="absolute top-0 right-0 bg-green-100 px-6 py-4 rounded-bl-[40px]">
                                <p class="text-green-700 font-black text-lg">Rp{{ number_format($item->harga_per_jam/1000) }}k<span class="text-[10px] text-gray-400">/HOUR</span></p>
                            </div>
                            <h5 class="font-black text-2xl text-gray-900 mt-2">{{ $item->nama_lokasi }}</h5>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-6 text-left flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $namaWilayah }}
                            </p>
                            <div class="flex justify-between items-end mt-8">
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase">Available Slot</p>
                                    <p class="text-3xl font-black {{ $item->slot_tersedia > 10 ? 'text-gray-800' : 'text-red-500' }}">{{ $item->slot_tersedia }}</p>
                                </div>
                                <button @click="$dispatch('open-modal', 'flow-{{ $item->id }}')" class="px-8 py-3 bg-gray-900 text-white font-black rounded-2xl text-xs uppercase shadow-xl hover:bg-green-500 transition-colors duration-300">
                                    Book Now
                                </button>
                            </div>
                            <x-modal name="flow-{{ $item->id }}" focusable>
                                <div x-data="{ 
                                    step: 1, 
                                    jam: '07:00', 
                                    durasi: 1, 
                                    plat_nomor: '',
                                    tanggal: '{{ date('Y-m-d') }}',
                                    
                                    get jamSelesai() {
                                        if (!this.jam) return '-';
                                        let parts = this.jam.split(':');
                                        let jamMasuk = parseInt(parts[0]);
                                        let menit = parts[1];
                                        let jamKeluar = jamMasuk + parseInt(this.durasi);
                                        return (jamKeluar < 10 ? '0' : '') + jamKeluar + ':' + menit;
                                    }
                                }" class="p-10 text-left">
                                    <div x-show="step === 1" class="space-y-6">
                                        <h2 class="text-center font-black text-2xl uppercase tracking-tighter text-gray-800">Reservation</h2>
                                        <div class="p-4 bg-gray-50 border rounded-2xl">
                                            <p class="text-[10px] font-black uppercase">Location</p>
                                            <p class="font-black text-gray-700 text-lg">{{ $item->nama_lokasi }}</p>
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-black text-gray-800 uppercase">Vehicle Number</label>
                                            <x-text-input x-model="plat_nomor" type="text" class="w-full rounded-2xl font-bold uppercase" placeholder="B 1234 XYZ" />
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="text-[10px] font-black text-gray-800 uppercase">Date</label>
                                                <div class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-2xl font-bold text-gray-500 cursor-not-allowed">
                                                    Hari Ini ({{ date('d M') }})
                                                </div>
                                                <input type="hidden" x-model="tanggal">
                                            </div>
                                            <div>
                                                <label class="text-[10px] font-black text-gray-800 uppercase">Time In</label>
                                                <x-text-input x-model="jam" type="time" class="w-full rounded-2xl font-bold" />
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-black text-gray-800 uppercase">Duration</label>
                                            <select x-model="durasi" class="w-full border-gray-200 rounded-2xl font-bold">
                                                <option value="1">1 Hour</option>
                                                <option value="2">2 Hours</option>
                                                <option value="3">3 Hours</option>
                                                <option value="4">4 Hours</option>
                                                <option value="5">5 Hours</option>
                                            </select>
                                        </div>
                                        <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-200 flex justify-between items-center">
                                            <span class="text-xs font-bold text-yellow-600 uppercase">Estimasi Keluar:</span>
                                            <span class="text-xl font-black text-gray-800" x-text="jamSelesai + ' WIB'"></span>
                                        </div>
                                        <button @click="if(plat_nomor == '') { alert('Isi plat nomor dulu!'); } else { step = 2; }" class="w-full py-5 bg-green-500 text-white font-black rounded-[25px] uppercase shadow-xl hover:bg-green-600 transition">Next</button>
                                    </div>
                                    <div x-show="step === 2" class="space-y-6 text-center">
                                        <h2 class="font-black text-gray-400 uppercase tracking-widest mb-6 text-sm">Payment</h2>
                                        <div class="bg-white p-6 rounded-[35px] border-4 border-double border-gray-100 space-y-2 text-left">
                                            <p class="text-xs">Location: <b class="font-black uppercase">{{ $item->nama_lokasi }}</b></p>
                                            <p class="text-xs">Vehicle Number: <b class="font-black uppercase text-blue-600" x-text="plat_nomor"></b></p>
                                            <div class="flex justify-between items-center border-b pb-2 mb-2">
                                                <div><p class="text-[10px] text-gray-400 font-bold uppercase">In</p><p class="text-lg font-black text-gray-800" x-text="jam"></p></div>
                                                <div class="text-gray-300">→</div>
                                                <div class="text-right"><p class="text-[10px] text-gray-400 font-bold uppercase">Out</p><p class="text-lg font-black text-red-500" x-text="jamSelesai"></p></div>
                                            </div>
                                            <p class="text-xs">Duration: <b x-text="durasi + ' Hours'"></b></p>
                                            <p class="text-xl font-black text-green-600 border-t pt-2 mt-2 tracking-tighter">Total: <span x-text="'Rp' + (durasi * {{ $item->harga_per_jam }}).toLocaleString()"></span></p>
                                        </div>
                                        <div class="flex flex-col items-center bg-gray-50 p-4 rounded-3xl border-2 border-dashed border-gray-200">
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=PAY-SIPARKIR-{{ $item->id }}" class="rounded-xl shadow-sm">
                                            <p class="mt-2 text-[10px] font-black text-blue-500 uppercase tracking-widest">Scan QRIS to Pay</p>
                                        </div>
                                        <form method="POST" action="{{ route('reservasi.store') }}">
                                            @csrf
                                            <input type="hidden" name="lokasi_id" value="{{ $item->id }}">
                                            <input type="hidden" name="jam_mulai" :value="jam">
                                            <input type="hidden" name="durasi" :value="durasi">
                                            <input type="hidden" name="tanggal_reservasi" :value="tanggal">
                                            <input type="hidden" name="plat_nomor" :value="plat_nomor"> 
                                            <button type="submit" class="w-full py-5 bg-green-500 text-white font-black rounded-[25px] uppercase shadow-2xl shadow-green-100 hover:bg-green-600">Pay Now</button>
                                        </form>
                                        <button @click="step = 1" class="text-xs font-bold text-gray-400 uppercase">Cancel</button>
                                    </div>
                                </div>
                            </x-modal>
                        </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
            @if(session('success_reservasi'))
                @php $ticketBaru = App\Models\Reservasi::with('lokasi')->find(session('success_reservasi')); @endphp
                @if($ticketBaru)
                <div x-data="{ open: true }" x-show="open" class="fixed inset-0 z-[999] flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 transition-all">
                    <div class="bg-white w-full max-w-md rounded-[50px] p-8 relative shadow-2xl border-t-[10px] border-green-500 animate-bounce-in">
                        <button @click="open = false" class="absolute top-6 right-8 text-gray-300 hover:text-red-500 font-black text-xl transition">✕</button>
                        <div class="text-center mt-4">
                            <h2 class="text-3xl font-black uppercase tracking-tighter text-gray-800">Booking Success!</h2>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Ticket Created Successfully</p>
                        </div>
                        <div class="mt-8 bg-gray-50 p-6 rounded-[40px] border-4 border-dashed border-gray-200">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=TICKET-{{ $ticketBaru->id }}" class="w-48 h-48 mx-auto rounded-xl shadow-sm mix-blend-multiply">
                            <p class="text-center mt-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">Scan at Gate</p>
                        </div>
                        <div class="mt-6 bg-blue-50 p-6 rounded-[30px] text-left space-y-1">
                            <p class="text-[10px] font-black text-blue-400 uppercase tracking-widest">Location</p>
                            <p class="text-lg font-black text-gray-800 uppercase leading-none">{{ $ticketBaru->lokasi->nama_lokasi }}</p>
                            <p class="text-sm font-black text-gray-800 uppercase border p-2 rounded-lg bg-gray-100 inline-block mt-2">{{ $ticketBaru->plat_nomor }}</p>
                            <div class="flex gap-4 mt-2 pt-2 border-t border-blue-100">
                                <div><p class="text-[10px] font-bold text-gray-400 uppercase">Date</p><p class="font-bold text-gray-700 text-xs">{{ $ticketBaru->tanggal_reservasi }}</p></div>
                                <div><p class="text-[10px] font-bold text-gray-400 uppercase">Time</p><p class="font-bold text-gray-700 text-xs">{{ $ticketBaru->jam_mulai }} WIB</p></div>
                            </div>
                        </div>
                        <div class="mt-8 space-y-3">
                            <a href="{{ route('user.tiket') }}" class="block w-full py-4 bg-gray-900 text-white font-black text-center rounded-2xl uppercase text-xs tracking-widest shadow-xl hover:bg-black transition transform hover:-translate-y-1">Lihat Tiket</a>
                        </div>
                    </div>
                </div>
                @endif
            @endif
        </div>
    @endif
</x-app-layout>