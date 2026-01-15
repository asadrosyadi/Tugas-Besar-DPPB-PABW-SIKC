@extends('layouts.admin')

@section('titlePages', 'Update | Admin')

@section('alert')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div id="sidebar"
        class="fixed backdrop-blur-3xl bg-white/5 lg:static inset-y-0 left-0 w-64 custom-sidebar-bg p-4 flex flex-col space-y-2 text-yellow-300 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out z-50">

        <div class="flex justify-between items-center mb-8">
            <div class="text-xl font-bold">Dutts Project</div>
            <button id="closeSidebar" class="lg:hidden text-white hover:text-yellow-300">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <a href="/admin/homepage" class="flex items-center space-x-2 p-3 hover:bg-blue-700 rounded-lg transition duration-150">
            <i class="fas fa-tachometer-alt"></i>
            <span>Home</span>
        </a>

        <a href="#" class="flex items-center space-x-2 p-3 rounded-lg bg-blue-700 text-white shadow-lg">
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

    <!-- Overlay Mobile -->
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

    <!-- Main Content -->
    <div class="flex-1 bg-gray-800 p-4 lg:p-6 space-y-6 w-full">

        <header class="flex flex-col lg:flex-row justify-between items-start lg:items-center pb-4 border-b border-gray-700 gap-4">
            <div class="flex items-center gap-4 w-full lg:w-auto">
                <button id="burgerMenu" class="lg:hidden text-white hover:text-yellow-300">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                <span class="text-2xl lg:text-3xl font-light text-white">Update</span>
            </div>

            <div class="flex items-center space-x-4 w-full lg:w-auto">
                <div class="relative flex-1 lg:flex-none">
                    <input type="text" placeholder="Search..."
                        class="bg-gray-700 text-white p-2 rounded-full w-full lg:w-64 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>

                <i class="fas fa-bell text-xl cursor-pointer hover:text-blue-400"></i>
                <div class="w-10 h-10 bg-gray-600 rounded-full cursor-pointer"></div>
            </div>
        </header>

        <!-- UPDATE PAGE -->
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-xl p-6 lg:p-8 text-center">

            <h2 class="text-yellow-400 text-xl lg:text-2xl mb-6">
                Update catalog biar banyak portofolio kita
            </h2>

            <div class="max-w-2xl mx-auto">

                <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" id="uploadFile">
                    @csrf

                    <label for="file" id="dropzone"
                        class="block border-2 border-dashed border-gray-400 rounded-xl p-12 hover:bg-gray-900 transition cursor-pointer relative">

                        <!-- Default Content -->
                        <div id="defaultContent" class="flex flex-col items-center justify-center">
                            <div class="mb-4">
                                <i class="fa-solid fa-cloud-arrow-up text-5xl text-gray-500"></i>
                            </div>
                            <p class="text-gray-500 text-sm mb-1">
                                Upload file disini (png, jpg, jpeg, mp4)
                            </p>

                            <div class="mt-4 bg-gray-700 text-white px-6 py-2 rounded-full text-sm">
                                Browse File
                            </div>
                        </div>

                        <!-- PREVIEW -->
                        <img id="imagePreview" class="hidden rounded-xl w-full h-auto object-cover" />
                        <video id="videoPreview" class="hidden rounded-xl w-full h-auto" controls></video>
                    </label>

                    <input type="file" name="file" id="file" class="hidden" accept=".png,.jpeg,.jpg,.mp4" required>

                    <button type="submit"
                        class="mt-6 bg-yellow-400 text-gray-900 px-6 py-2 rounded-full hover:bg-yellow-500 transition cursor-pointer">
                        Upload
                    </button>
                </form>
            </div>
        </div>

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

    // --- Sidebar Responsive ---
    const burgerMenu = document.getElementById('burgerMenu');
    const closeSidebar = document.getElementById('closeSidebar');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    burgerMenu?.addEventListener('click', () => {
        sidebar.classList.remove('-translate-x-full');
        // overlay.classList.remove('hidden');
    });

    closeSidebar?.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        // overlay.classList.add('hidden');
    });

    overlay?.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    });



    // --- Preview Upload ---
    const fileInput = document.getElementById('file');
    const defaultContent = document.getElementById('defaultContent');
    const imagePreview = document.getElementById('imagePreview');
    const videoPreview = document.getElementById('videoPreview');

    fileInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (e) {
            const result = e.target.result;

            defaultContent.classList.add('hidden');

            if (file.type.startsWith('image/')) {
                imagePreview.src = result;
                imagePreview.classList.remove('hidden');
                videoPreview.classList.add('hidden');
            } else if (file.type.startsWith('video/')) {
                videoPreview.src = result;
                videoPreview.classList.remove('hidden');
                imagePreview.classList.add('hidden');
            }
        };

        reader.readAsDataURL(file);
    });

    // --- Submit Success ---
    const uploadForm = document.getElementById('uploadFile');
    uploadForm.addEventListener('submit', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Success !',
            text: 'Your file has been uploaded.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        });

        setTimeout(() => {
            uploadForm.submit();
        }, 1600);
    });
</script>
@endsection
