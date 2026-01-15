@extends('layouts.index')

@section('titlePages', 'Landing Page')

@section('aos')
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
@endsection

@section('content')

    <div class="min-h-screen bg-[#000000]">
        <!-- {/* Navigasi */} -->
        <nav class="fixed top-0 left-0 right-0 z-50 backdrop-blur">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-center items-center">
                <div class="flex gap-8 text-sm">
                        <a href="/user/homepage" class="text-yellow-400 hover:text-yellow-300 transition">Home</a>
                        <a href="/blog" class="text-gray-300 hover:text-white transition">Blog</a>
                        <a href="/booking" class="text-gray-300 hover:text-white transition">Booking</a>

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




        <!-- {/* Hero Section */} -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
            <!-- {/* gambar duts */} -->
            <div class="absolute inset-0 opacity-10 bg-center bg-cover"
                style="background-image: url('{{ asset('/images/bg-home.jpg') }}')">
            </div>


            <div class=" z-10 max-w-7xl mx-auto px-6 flex flex-col lg:flex-row lg:gap-20 gap-5 mt-10 lg:mt-0 items-center justify-center">
                <div>
                    <p class="text-[#FFDE59] text-lg mb-4">Hi SobatDutts</p>
                    <h1 class=" text-4xl lg:text-5xl xl:text-6xl font-bold text-white mb-8 leading-tight">
                        YOUR BUSINESS<br />
                        FASHION WILL BE<br />
                        GROWTH WITH US
                    </h1>
                </div>
                <div class="flex">
                    <div class="text-right">
                        <img src="/images/icon.png" alt="logo" class="w-full h-full">
                    </div>
                </div>
            </div>
        </section>

        <!-- {/* Company Profile Section */} -->
        <section class="py-48 px-6 bg-gradient-to-b from-[#171717] via-[#666666] to-[#171717] "  >
            <div class="max-w-4xl mx-auto" data-aos="fade-up">
                <h2 class="text-yellow-400 text-3xl font-bold text-center mb-8">COMPANY PROFILE</h2>
                <p class="text-gray-300 text-center leading-relaxed">
                    Dutts.Project adalah perusahaan konveksi yang berfokus pada pemberdayaan UMKM
                    , brand lokal, dan komunitas kreatif melalui produk fashion berkualitas tinggi dan layanan
                    yang fleksibel. Kami menyediakan berbagai layanan konveksi, dari pembuatan kaos, hoodie,
                    sweater, kemeja, celana, hingga seragam untuk sekolah, kantor, dan instansi. Dengan pengalaman
                    dan teknologi terbaru, Dutts.Project berkomitmen untuk membantu Anda mewujudkan desain unik dan
                    memenuhi segala kebutuhan apparel, baik untuk kebutuhan massal maupun custom.
                </p>
            </div>
        </section>

        <!-- {/* Professional Quality Section */} -->
        <section class="py-20 px-6 bg-[#171717]">
            <div class="max-w-6xl mx-auto" data-aos="fade-up">
                <h2 class="text-yellow-400 text-3xl font-bold text-center mb-12">PROFESSIONAL QUALITY</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="aspect-square bg-gray-700 rounded-lg overflow-hidden">
                        <img src="/images/pict1.jpg"
                            alt="gambar 1" class="w-full h-full object-cover" />
                    </div>
                    <div class="aspect-square bg-gray-700 rounded-lg overflow-hidden">
                        <img src="/images/pict2.jpg"
                            alt="gambar 2" class="w-full h-full object-cover" />
                    </div>
                    <div class="aspect-square bg-gray-700 rounded-lg overflow-hidden">
                        <img src="/images/pict3.jpg"
                            alt="gambar 3" class="w-full h-full object-cover" />
                    </div>
                </div>
            </div>
        </section>

        <!-- {/* Our Service Section */} -->
        <section class="py-20 px-6 bg-[#171717]" >
            <div class="max-w-4xl mx-auto" data-aos="fade-up">
                <h2 class="text-yellow-400 text-3xl font-bold text-center mb-12">OUR SERVICE</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <button class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-3 px-6 rounded transition">
                        Tshirt
                    </button>
                    <button class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-3 px-6 rounded transition">
                        Hoodie
                    </button>
                    <button class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-3 px-6 rounded transition">
                        Jacket
                    </button>
                    <button class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-3 px-6 rounded transition">
                        Kemeja
                    </button>
                    <button class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-3 px-6 rounded transition">
                        Jersey
                    </button>
                    <button class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-3 px-6 rounded transition">
                        Pants
                    </button>
                </div>

                <div class="mt-16 text-center" data-aos="fade-up">
                    <p class="text-white text-lg md:text-xl font-bold mb-6 leading-relaxed">
                        MARI KONSULTASIKAN INOVASI ANDA<br />
                        DENGAN KAMI UNTUK DIREALISASIKAN
                    </p>
                    <a href="/booking"
                        class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-3 px-8 rounded-full transition">
                        Booking Konsultasi
                    </a>
                </div>
            </div>
        </section>

        <!-- {/* Quote Section */} -->
        <section class="py-20 px-6 ">
            <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
                <h2 class="text-white text-3xl md:text-4xl font-bold leading-relaxed">
                    "EXPLORE YOUR WORLD OF <span class="text-yellow-400">FASHION</span><br />
                    AND CREATE YOUR DREAM <span class="text-yellow-400">FASHION</span><br />
                    BUSINESS"
                </h2>
            </div>
        </section>

        <!-- {/* Footer */} -->
        <footer class="bg-yellow-400 py-8 px-6">
            <div class="max-w-4xl mx-auto text-center">
                <p class="text-gray-900 font-bold text-sm">
                    © 2025 DUTTS PROJECT<br />
                    Instagram @duttss.project | Email: duttssproject@gmail.com<br />
                    Telegram @Dutts_project | Phone: +62 812-3456-7890
                </p>
            </div>
        </footer>
    </div>
@endsection

@push('scripts')
    @section('scripts')
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
    AOS.init({
        duration: 1000, // durasi animasi dalam ms
        once: false,     // animasi hanya jalan sekali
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
        {{-- <script>

        </script> --}}
    @endsection
