@extends('layouts.app')

@section('content')
<div class="bg-background-light dark:bg-background-dark min-h-screen py-12">

    <div class="max-w-7xl mx-auto px-6">

        {{-- ================= HEADER ================= --}}
        <div class="mb-12 flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-text-main-light dark:text-text-main-dark">
                    Dashboard Admin
                </h1>
                <p class="mt-2 text-text-secondary-light">
                    Kontrol utama sistem, verifikasi restoran, dan moderasi konten
                </p>
            </div>

            <div class="mt-4 md:mt-0">
                <span class="inline-flex items-center gap-2 px-4 py-2
                             rounded-full bg-indigo-100 text-indigo-700
                             text-sm font-bold">
                    <span class="material-symbols-outlined text-base">
                        admin_panel_settings
                    </span>
                    Administrator
                </span>
            </div>
        </div>

        {{-- ================= STATISTICS ================= --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-14">

            {{-- TOTAL USER --}}
            <div class="bg-white dark:bg-surface-dark rounded-2xl p-6 shadow border">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-text-secondary-light">
                            Total User
                        </p>
                        <p class="mt-2 text-4xl font-extrabold">
                            {{ $totalUsers }}
                        </p>
                    </div>
                    <div class="h-12 w-12 rounded-xl bg-blue-100
                                flex items-center justify-center">
                        <span class="material-symbols-outlined text-blue-600">
                            group
                        </span>
                    </div>
                </div>
            </div>

            {{-- TOTAL RESTORAN --}}
            <div class="bg-white dark:bg-surface-dark rounded-2xl p-6 shadow border">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-text-secondary-light">
                            Total Restoran
                        </p>
                        <p class="mt-2 text-4xl font-extrabold">
                            {{ $totalRestaurants }}
                        </p>
                    </div>
                    <div class="h-12 w-12 rounded-xl bg-green-100
                                flex items-center justify-center">
                        <span class="material-symbols-outlined text-green-600">
                            restaurant
                        </span>
                    </div>
                </div>
            </div>

            {{-- MENUNGGU VERIFIKASI --}}
            <div class="bg-white dark:bg-surface-dark rounded-2xl p-6 shadow border">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-text-secondary-light">
                            Menunggu Verifikasi
                        </p>
                        <p class="mt-2 text-4xl font-extrabold text-yellow-600">
                            {{ $pendingRestaurants }}
                        </p>
                    </div>
                    <div class="h-12 w-12 rounded-xl bg-yellow-100
                                flex items-center justify-center">
                        <span class="material-symbols-outlined text-yellow-600">
                            hourglass_top
                        </span>
                    </div>
                </div>
            </div>

            {{-- TOTAL ULASAN --}}
            <div class="bg-white dark:bg-surface-dark rounded-2xl p-6 shadow border">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-text-secondary-light">
                            Total Ulasan
                        </p>
                        <p class="mt-2 text-4xl font-extrabold text-indigo-600">
                            {{ $totalUlasan ?? 0 }}
                        </p>
                    </div>
                    <div class="h-12 w-12 rounded-xl bg-indigo-100
                                flex items-center justify-center">
                        <span class="material-symbols-outlined text-indigo-600">
                            reviews
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= QUICK ACTION ================= --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- KELOLA RESTORAN --}}
            <a href="{{ route('dashboard.admin.restoran') }}"
               class="group bg-white dark:bg-surface-dark rounded-2xl p-6 shadow
                      border hover:border-primary transition h-full">

                <div class="flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-primary/10
                                flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary">
                            verified
                        </span>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold mb-1 group-hover:text-primary">
                            Kelola & Verifikasi Restoran
                        </h3>
                        <p class="text-sm text-text-secondary-light leading-relaxed">
                            Verifikasi restoran agar dapat tampil di halaman publik
                            dan digunakan oleh pengguna.
                        </p>
                    </div>
                </div>
            </a>

            {{-- MODERASI ULASAN --}}
            <a href="{{ route('dashboard.admin.ulasan') }}"
               class="group bg-white dark:bg-surface-dark rounded-2xl p-6 shadow
                      border hover:border-indigo-500 transition h-full">

                <div class="flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-indigo-100
                                flex items-center justify-center">
                        <span class="material-symbols-outlined text-indigo-600">
                            report
                        </span>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold mb-1 group-hover:text-indigo-600">
                            Moderasi Ulasan
                        </h3>
                        <p class="text-sm text-text-secondary-light leading-relaxed">
                            Hapus ulasan kasar, spam, atau konten yang melanggar
                            kebijakan platform.
                        </p>
                    </div>
                </div>
            </a>

            {{-- INFORMASI SISTEM --}}
            <div class="bg-white dark:bg-surface-dark rounded-2xl p-6 shadow border h-full">

                <div class="flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-gray-100
                                flex items-center justify-center">
                        <span class="material-symbols-outlined text-gray-600">
                            info
                        </span>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold mb-2">
                            Informasi Sistem
                        </h3>
                        <ul class="text-sm text-text-secondary-light space-y-2">
                            <li>• Restoran wajib diverifikasi admin</li>
                            <li>• Ulasan dapat dimoderasi oleh admin</li>
                            <li>• Admin tidak terlibat dalam reservasi</li>
                        </ul>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection
