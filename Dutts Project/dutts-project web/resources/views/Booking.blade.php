@extends('layouts.index')

@section('titlePages', 'Blog Page')

@section('content')

@section('alert')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

<nav class="fixed top-0 left-0 right-0 z-50 backdrop-blur">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-center items-center">
        <div class="flex gap-8 text-sm">
            <a href="/user/homepage" class="text-gray-300 hover:text-white transition">Home</a>
            <a href="/blog" class="text-gray-300 hover:text-white transition">Blog</a>
            <a href="/booking" class="text-yellow-400 hover:text-yellow-300 transition">Booking</a>

            <div class="relative">
                        @auth
                            <button id="userMenuButton"
                                class="flex items-center gap-2 text-gray-300 hover:text-white transition focus:outline-none">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            {{-- DROPDOWN --}}
                            <div id="userDropdown"
                                class="hidden absolute right-0 mt-2 w-48 bg-black/30 rounded-md shadow-lg overflow-hidden">

                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-2 text-sm text-gray-400 hover:bg-gray-900">
                                    Profile
                                </a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-gray-400 hover:bg-gray-900">
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="flex gap-4 text-sm">
                                <a href="{{ route('login') }}"
                                    class="text-gray-300 hover:text-white transition">
                                    Login
                                </a>
                                <a href="{{ route('register') }}"
                                    class="text-yellow-400 hover:text-yellow-300 transition">
                                    Register
                                </a>
                            </div>
                        @endauth
                    </div>
        </div>
    </div>
</nav>
<div
class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center p-4">


            <div class="max-w-2xl w-full my-12">
                <div class="text-center mb-10">

                    <div class="bg-gradient-to-r from-amber-400 to-amber-300 rounded-lg p-6 mb-6 shadow-lg ">
                        <h2 class="text-slate-900 text-2xl md:text-3xl font-bold tracking-wide mb-4">
                            Bingung Cari Konveksi buat keperluan bisnis dan juga instansi?
                        </h2>
                        <p class="text-slate-900 text-lg font-semibold tracking-wide">
                            Ayo booking konsultasi dengan kami
                        </p>
                        <p class="text-slate-900 text-lg font-semibold tracking-wide">
                            Agar kami bantu keperluan anda
                        </p>
                    </div>
                </div>

                <div
                    class="bg-gradient-to-b from-amber-400 via-amber-350 to-amber-400 rounded-2xl p-8 md:p-12 shadow-2xl border-4 border-amber-500 relative overflow-hidden">

                    <h3 class="text-center text-3xl md:text-4xl font-black mb-10 tracking-widest text-slate-900 drop-shadow-lg">
                        Form Booking Konsultasi
                    </h3>

                    <form id="consultationForm" method="POST" action="{{ route('booking.store') }}" class="space-y-6">
                        @csrf
                        <div class="relative">
                            <div class="flex items-center gap-3 mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="w-5 h-5 text-slate-700">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <label for="nama" class="text-slate-800 font-bold text-sm tracking-wide">Nama
                                    Lengkap</label>
                            </div>
                            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap anda"
                                required
                                class="w-full px-5 py-4 border-3 border-slate-900 bg-white text-slate-900 placeholder-slate-400 font-semibold rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-inner" />
                        </div>

                        <div class="relative">
                            <div class="flex items-center gap-3 mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="w-5 h-5 text-slate-700">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                <label for="alamat" class="text-slate-800 font-bold text-sm tracking-wide">Alamat</label>
                            </div>
                            <input type="text" id="alamat" name="alamat" placeholder="Masukkan alamat anda" required
                                class="w-full px-5 py-4 border-3 border-slate-900 bg-white text-slate-900 placeholder-slate-400 font-semibold rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-inner" />
                        </div>

                        <div class="relative">
                            <div class="flex items-center gap-3 mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="w-5 h-5 text-slate-700">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-5.6-5.6C2.26 6.84 4.39 2 6.56 2l1.87.49a1 1 0 0 1 .64.65l1 4a1 1 0 0 1-.3.97l-3.23 3.23a12 12 0 0 0 5.6 5.6l3.23-3.23a1 1 0 0 1 .97-.3l4 1a1 1 0 0 1 .65.64l.49 1.87z" />
                                </svg>
                                <label for="kontak" class="text-slate-800 font-bold text-sm tracking-wide">Kontak</label>
                            </div>
                            <input type="tel" id="kontak" name="kontak" placeholder="Nomor telepon atau email" required
                                class="w-full px-5 py-4 border-3 border-slate-900 bg-white text-slate-900 placeholder-slate-400 font-semibold rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-inner" />
                        </div>

                        <div>
                            <label for="detail" class="text-slate-800 font-bold text-sm tracking-wide block mb-2">
                                Detail Kebutuhan Konveksi
                            </label>
                            <textarea id="detail" name="detail" placeholder="Jelaskan detail kebutuhan konveksi anda..." rows="6" required
                                class="w-full px-5 py-4 border-3 border-slate-900 bg-white text-slate-900 placeholder-slate-400 font-semibold rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 resize-none shadow-inner"></textarea>
                        </div>

                        <div>
                            <label for="waktu" class="text-slate-800 font-bold text-sm tracking-wide block mb-2">
                                Waktu & Tanggal Konsultasi
                            </label>
                            <input type="datetime-local" id="waktu" name="waktu" required
                                class="w-full px-5 py-4 border-3 border-slate-900 bg-white text-slate-900 font-semibold rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-inner" />
                        </div>

                        <div>
                            <label for="catatan" class="text-slate-800 font-bold text-sm tracking-wide block mb-2">
                                Catatan Tambahan
                            </label>
                            <textarea id="catatan" name="catatan" placeholder="Catatan atau pertanyaan tambahan..." rows="3"
                                class="w-full px-5 py-4 border-3 border-slate-900 bg-white text-slate-900 placeholder-slate-400 font-semibold rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 resize-none shadow-inner"></textarea>
                        </div>

                        <div class="flex justify-center pt-6">
                            <button type="submit"
                                class="bg-gradient-to-r cursor-pointer from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-black px-16 py-4 rounded-full text-xl tracking-widest transition-all duration-300 shadow-2xl shadow-blue-500/50 hover:scale-105 active:scale-95 border-2 border-blue-800">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-8 text-center ">
                    <span class="text-amber-400 text-sm font-semibold tracking-wide">Hubungi kami untuk konsultasi
                        gratis</span>
                    <p class="text-amber-400 text-sm font-semibold tracking-wide">&copy;2025 dutts.project</p>
                </div>
            </div>
    </div>

    @section('scripts')
@push('scripts')
    <!-- SweetAlert2 CDN hanya dimuat di halaman ini -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const form = document.getElementById('consultationForm');

        // Function to handle form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Kumpulkan data form
            const formData = {
                nama: form.nama.value,
            };

            Swal.fire({
                icon: 'success',
                title: 'Booking Berhasil!',
                text: `Terima kasih, ${formData.nama}. Kami akan segera menghubungi Anda.`,
                confirmButtonText: 'OK',
                customClass: {
                    confirmButton: 'bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-all duration-150'
                },
                buttonsStyling: false // Penting agar customClass Tailwind bekerja
            }).then(() => {
                form.submit();
            });
        });

    const btn = document.getElementById('userMenuButton');
    const dropdown = document.getElementById('userDropdown');

    if (btn) {
        btn.addEventListener('click', () => {
            dropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    }
    </script>
@endpush
