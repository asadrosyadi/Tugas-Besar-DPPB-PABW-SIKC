@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    {{-- HERO --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl p-8 text-white shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <h1 class="text-3xl font-extrabold">Tentang TravGo</h1>
                <p class="mt-2 text-white/90 max-w-2xl">
                    TravGo membantu kamu menemukan dan memesan paket wisata dengan cepat, aman, dan praktis.
                    Cari paket sesuai kategori, lihat detail, lalu booking langsung dari dashboard.
                </p>

                <div class="mt-5 flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-full bg-white/15 text-sm">Paket Wisata</span>
                    <span class="px-3 py-1 rounded-full bg-white/15 text-sm">Booking Online</span>
                    <span class="px-3 py-1 rounded-full bg-white/15 text-sm">Riwayat Pesanan</span>
                    <span class="px-3 py-1 rounded-full bg-white/15 text-sm">Konfirmasi Admin</span>
                </div>
            </div>

            <div class="bg-white/10 rounded-2xl p-5 w-full md:w-[360px]">
                <div class="text-sm text-white/80">Ringkas</div>
                <div class="mt-2 space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-white/80">Fokus</span>
                        <span class="font-semibold">Travel & Wisata</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-white/80">Akses</span>
                        <span class="font-semibold">Pengunjung</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-white/80">Proses</span>
                        <span class="font-semibold">Booking → Konfirmasi</span>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}"
                   class="mt-4 inline-flex w-full justify-center px-4 py-2 rounded-xl bg-white text-blue-700 font-semibold hover:bg-blue-50 transition">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    {{-- SECTION: CARA KERJA --}}
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl border p-6 shadow-sm">
            <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-700 font-bold">1</div>
            <h3 class="mt-4 font-bold text-lg text-gray-800">Pilih Paket</h3>
            <p class="mt-2 text-sm text-gray-600">
                Jelajahi paket berdasarkan kategori dan lihat harga, durasi, serta deskripsi singkat.
            </p>
        </div>

        <div class="bg-white rounded-2xl border p-6 shadow-sm">
            <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-700 font-bold">2</div>
            <h3 class="mt-4 font-bold text-lg text-gray-800">Isi Form Booking</h3>
            <p class="mt-2 text-sm text-gray-600">
                Masukkan nama pemesan, nomor HP, tanggal berangkat, jumlah orang, dan catatan (opsional).
            </p>
        </div>

        <div class="bg-white rounded-2xl border p-6 shadow-sm">
            <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-700 font-bold">3</div>
            <h3 class="mt-4 font-bold text-lg text-gray-800">Tunggu Konfirmasi</h3>
            <p class="mt-2 text-sm text-gray-600">
                Pesanan akan berstatus <b>Pending</b>. Admin akan memproses sampai selesai atau dibatalkan.
            </p>
        </div>
    </div>

    {{-- SECTION: FITUR --}}
    <div class="mt-8 bg-white rounded-2xl border p-6 shadow-sm">
        <h2 class="text-xl font-extrabold text-gray-800">Fitur Utama</h2>
        <p class="mt-1 text-sm text-gray-600">Yang kamu dapatkan saat memakai TravGo:</p>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex gap-3">
                <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center">🧳</div>
                <div>
                    <div class="font-semibold text-gray-800">Daftar Paket Terstruktur</div>
                    <div class="text-sm text-gray-600">Paket tampil rapi dengan kategori, harga, dan status aktif.</div>
                </div>
            </div>

            <div class="flex gap-3">
                <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center">🧾</div>
                <div>
                    <div class="font-semibold text-gray-800">Riwayat Pesanan</div>
                    <div class="text-sm text-gray-600">Lihat semua pemesanan kamu dan statusnya dalam satu halaman.</div>
                </div>
            </div>

            <div class="flex gap-3">
                <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center">📅</div>
                <div>
                    <div class="font-semibold text-gray-800">Tanggal Berangkat</div>
                    <div class="text-sm text-gray-600">Validasi tanggal supaya tidak bisa memilih tanggal yang lewat.</div>
                </div>
            </div>

            <div class="flex gap-3">
                <div class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center">🔒</div>
                <div>
                    <div class="font-semibold text-gray-800">Akses Role</div>
                    <div class="text-sm text-gray-600">Pengunjung & admin terpisah supaya aman dan jelas alurnya.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION: FAQ --}}
    <div class="mt-8 bg-white rounded-2xl border p-6 shadow-sm">
        <h2 class="text-xl font-extrabold text-gray-800">FAQ</h2>

        <div class="mt-4 space-y-3">
            <div class="rounded-xl border p-4">
                <div class="font-semibold text-gray-800">Apakah setelah pesan langsung bayar?</div>
                <p class="mt-1 text-sm text-gray-600">
                    Saat ini alurnya <b>booking dulu</b> lalu menunggu <b>konfirmasi admin</b>.
                    Sistem pembayaran bisa ditambahkan setelah fitur admin & status pesanan stabil.
                </p>
            </div>

            <div class="rounded-xl border p-4">
                <div class="font-semibold text-gray-800">Kenapa status saya “Pending”?</div>
                <p class="mt-1 text-sm text-gray-600">
                    Artinya pesanan sudah masuk dan menunggu admin memproses. Setelah itu bisa berubah ke Diproses / Selesai / Batal.
                </p>
            </div>

            <div class="rounded-xl border p-4">
                <div class="font-semibold text-gray-800">Saya bisa membatalkan pesanan?</div>
                <p class="mt-1 text-sm text-gray-600">
                    Bisa, tapi biasanya hanya saat status masih <b>Pending</b> (sesuai aturan yang kamu buat di controller).
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
