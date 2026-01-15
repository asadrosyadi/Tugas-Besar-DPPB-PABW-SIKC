@extends('layouts.admin')

@section('titlePages', 'Home | Admin')

@section('alert')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <div id="sidebar"
        class="fixed backdrop-blur-3xl  bg-white/5 lg:static inset-y-0 left-0 w-64 custom-sidebar-bg p-4 flex flex-col space-y-2 text-yellow-300 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out z-50">

        <div class="flex justify-between items-center mb-8">
            <div class="text-xl font-bold">Dutts Project</div>
            <button id="closeSidebar" class="lg:hidden text-white hover:text-yellow-300">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <a href="/admin/home" class="flex items-center space-x-2 p-3 bg-blue-700 rounded-lg text-white shadow-lg">
            <i class="fas fa-tachometer-alt"></i>
            <span>Home</span>
        </a>

        <a href="/admin/update" class="flex items-center space-x-2 p-3 rounded-lg hover:bg-blue-700 transition duration-150">
            <i class="fas fa-file-alt"></i>
            <span>Update</span>
        </a>

        <div class="mt-3 ml-2">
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

        <!-- Overlay untuk mobile -->
        <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

        <!-- Main Content -->
        <div class="flex-1 bg-gray-800 p-4 lg:p-6 space-y-6 w-full">

            <header class="flex flex-col lg:flex-row justify-between items-start lg:items-center pb-4 border-b border-gray-700 gap-4">
                <div class="flex items-center gap-4 w-full lg:w-auto">
                    <button id="burgerMenu" class="lg:hidden text-white hover:text-yellow-300">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                    <div class="text-2xl lg:text-3xl font-light text-white">Dashboard</div>
                </div>

                <div class="flex items-center space-x-4 w-full lg:w-auto">
                    <div class="relative flex-1 lg:flex-none">
                        <input type="text" placeholder="Search..." class="bg-gray-700 text-white p-2 rounded-full w-full lg:w-64 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    <i class="fas fa-bell text-xl cursor-pointer hover:text-blue-400"></i>
                    <div class="w-10 h-10 bg-gray-600 rounded-full cursor-pointer"></div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 p-2 lg:p-8">
                <!-- Home Page -->
                <div id="homePage">
                    <!-- Welcome Section -->
                    <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-xl p-4 lg:p-8 mb-8 text-center">
                        <h2 class="text-yellow-400 text-xl lg:text-2xl mb-6 lg:mb-8">welcome admin dutts!</h2>

                        <div class="flex flex-col sm:flex-row justify-center gap-4 lg:gap-8 mb-6 lg:mb-8">
                            <div class="bg-gray-700 rounded-2xl p-6 lg:p-8 w-full sm:w-40 h-32 flex items-center justify-center">
                                <div>
                                    <p class="text-xs text-gray-300 mb-2">JUMLAH CLIENT</p>
                                    <p class="text-4xl lg:text-5xl font-bold text-gray-300">
                                        {{ $bookings->count() }}
                                    </p>
                                </div>
                            </div>
                            <div class="bg-gray-700 rounded-2xl p-6 lg:p-8 w-full sm:w-40 h-32 flex items-center justify-center">
                                <div>
                                    <p class="text-xs text-gray-300 mb-2">TOTAL BOOKING</p>
                                    <p class="text-4xl lg:text-5xl font-bold text-gray-300">
                                        {{ $bookings->count() }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Tabel Responsive -->
                        <div class="overflow-x-auto">
                            <table class="w-full border border-gray-600 min-w-[600px]">
                                <thead class="bg-gray-700">
                                    <tr>
                                        <th class="p-2 lg:p-3 text-sm lg:text-base">Nama</th>
                                        <th class="p-2 lg:p-3 text-sm lg:text-base">Kontak</th>
                                        <th class="p-2 lg:p-3 text-sm lg:text-base">Waktu</th>
                                        <th class="p-2 lg:p-3 text-sm lg:text-base">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($bookings as $b)
                                        <tr class="border-t border-gray-600">
                                            <td class="p-2 lg:p-3 text-sm lg:text-base">{{ $b->nama }}</td>
                                            <td class="p-2 lg:p-3 text-sm lg:text-base">{{ $b->kontak }}</td>
                                            <td class="p-2 lg:p-3 text-sm lg:text-base">{{ $b->waktu }}</td>
                                            <td class="p-2 lg:p-3">
                                                <div class="flex gap-2 justify-center">
                                                    <button onclick='showDetail(@json($b))'
                                                        class="bg-blue-600 cursor-pointer hover:bg-blue-700 px-3 py-1 rounded text-sm lg:text-base transition">
                                                        <i class="fas fa-eye"></i> Detail
                                                    <button/>
                                                    <form action="{{ route('booking.destroy', $b->id) }}" method="POST" class="delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="bg-red-600 cursor-pointer hover:bg-red-700 px-3 py-1 rounded text-sm lg:text-base transition delete-btn">
                                                            <i class="fas fa-trash"></i> Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

@endsection

@section('scripts')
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
    // Burger Menu Toggle
    const burgerMenu = document.getElementById('burgerMenu');
    const closeSidebar = document.getElementById('closeSidebar');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    burgerMenu.addEventListener('click', () => {
        sidebar.classList.remove('-translate-x-full');
        // overlay.classList.remove('hidden');
    });

    closeSidebar.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        // overlay.classList.add('hidden');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    });

    // Show Detail Modal
    function showDetail(booking) {
        Swal.fire({
            title: '<strong>Detail Booking</strong>',
            html: `
                <div class="text-left space-y-3">
                    <div class="border-b pb-2">
                        <p class="text-gray-600 text-sm">Nama</p>
                        <p class="text-lg font-semibold">${booking.nama}</p>
                    </div>
                    <div class="border-b pb-2">
                        <p class="text-gray-600 text-sm">Alamat</p>
                        <p class="text-lg font-semibold">${booking.alamat}</p>
                    </div>
                    <div class="border-b pb-2">
                        <p class="text-gray-600 text-sm">Kontak</p>
                        <p class="text-lg font-semibold">${booking.kontak}</p>
                    </div>
                    <div class="border-b pb-2">
                        <p class="text-gray-600 text-sm">Waktu</p>
                        <p class="text-lg font-semibold">${booking.waktu}</p>
                    </div>
                    <div class="border-b pb-2">
                        <p class="text-gray-600 text-sm">Detail</p>
                        <p class="text-lg font-semibold">${booking.detail}</p>
                    </div>
                    ${booking.catatan ? `
                    <div class="border-b pb-2">
                        <p class="text-gray-600 text-sm">Catatan</p>
                        <p class="text-lg">${booking.catatan}</p>
                    </div>
                    ` : ''}
                </div>
            `,
            icon: 'info',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#3b82f6',
            width: '500px'
        });
    }

    // Delete Confirmation
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data booking ini akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(result => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Success/Error Messages
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            confirmButtonColor: '#3b82f6',
            timer: 3000
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '{{ session("error") }}',
            confirmButtonColor: '#dc2626'
        });
    @endif
</script>
@endsection
