@extends('layouts.index')

@section('titlePages', 'Blog Page')

@section('content')

    <div class="min-h-screen bg-gradient-to-b from-[#171717] via-[#666666] to-[#171717]">
        <nav class="fixed top-0 left-0 right-0 z-50 backdrop-blur">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-center items-center">
                <div class="flex gap-8 text-sm">
                    <a href="/user/homepage" class="text-gray-300 hover:text-white transition">Home</a>
                    <a href="/blog" class="text-yellow-400 hover:text-yellow-300 transition">Blog</a>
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

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-6 mx-auto max-w-7xl px-6 py-32">
            @foreach ($uploads as $item)
                <div class=" p-4 rounded-lg">
                    <img src="{{ asset('storage/' . $item->filepath) }}"
                        class="w-full h-64 object-cover rounded-lg mb-3 hover:scale-105 transition-transform duration-300">

                    <p class="text-gray-300 text-sm">{{ $item->filename }}</p>
                </div>
            @endforeach
        </div>

        <div class="py-16">
            <h2 class="text-yellow-500 font-bold text-3xl text-center">In Collaboration With <br>
                Various Local Brands
            </h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10 mx-auto px-6 py-4  max-w-7xl">
            <img src="/images/colab/nike.png" alt="koleb" class="mx-auto mb-16 bg-cover h-32 w-48 object-cover">
            <img src="/images/colab/hammeshout.png" alt="koleb" class="mx-auto mb-16 bg-cover h-32 w-48 object-cover">
            <img src="/images/colab/harley.png" alt="koleb" class="mx-auto mb-16 bg-cover h-32 w-48 object-cover">
            <img src="/images/colab/housesmith.png" alt="koleb" class="mx-auto mb-16 bg-cover h-32 w-48 object-cover">
        </div>

    </div>

    @section('scripts')
@push('scripts')
<script>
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
