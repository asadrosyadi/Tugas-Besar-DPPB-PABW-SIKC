@extends('layouts.app')

@section('content')
<div class="bg-background-light dark:bg-background-dark py-14">

<div class="max-w-5xl mx-auto px-6">

{{-- HEADER --}}
<div class="mb-10">
    <h1 class="text-3xl font-extrabold text-text-main-light dark:text-text-main-dark">
        Pembayaran Reservasi
    </h1>
    <p class="mt-2 text-text-secondary-light">
        Selesaikan pembayaran untuk melanjutkan reservasi Anda
    </p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

{{-- FORM PEMBAYARAN --}}
<div class="lg:col-span-2 bg-white dark:bg-surface-dark rounded-2xl shadow border border-[#e7f3e7] dark:border-white/5 p-8">

<h2 class="text-xl font-bold mb-6">
    Informasi Pembayaran
</h2>

<form method="POST" enctype="multipart/form-data">
@csrf

{{-- NAMA PENGIRIM --}}
<div class="mb-5">
    <label class="block text-sm font-semibold mb-2">
        Nama Pengirim
    </label>
    <input
        type="text"
        name="payment_name"
        required
        class="w-full rounded-lg border px-4 py-3 focus:ring-primary focus:border-primary"
        placeholder="Nama sesuai rekening"
    >
</div>

{{-- BANK --}}
<div class="mb-5">
    <label class="block text-sm font-semibold mb-2">
        Bank
    </label>
    <select
        name="payment_bank"
        required
        class="w-full rounded-lg border px-4 py-3 focus:ring-primary focus:border-primary"
    >
        <option value="">-- Pilih Bank --</option>
        <option value="BCA">BCA</option>
        <option value="BNI">BNI</option>
        <option value="BRI">BRI</option>
        <option value="Mandiri">Mandiri</option>
    </select>
</div>

{{-- NOMINAL --}}
<div class="mb-5">
    <label class="block text-sm font-semibold mb-2">
        Nominal Transfer
    </label>
    <input
        type="number"
        name="payment_amount"
        required
        class="w-full rounded-lg border px-4 py-3 focus:ring-primary focus:border-primary"
        placeholder="Contoh: 150000"
    >
</div>

{{-- BUKTI --}}
<div class="mb-6">
    <label class="block text-sm font-semibold mb-2">
        Bukti Transfer (opsional)
    </label>
    <input
        type="file"
        name="payment_proof"
        class="w-full text-sm"
    >
</div>

<button
    class="w-full rounded-xl bg-primary py-3 font-bold text-[#0d1b0d]
           hover:bg-primary-dark transition">
    Konfirmasi Pembayaran
</button>

</form>
</div>

{{-- RINGKASAN --}}
<div class="bg-white dark:bg-surface-dark rounded-2xl shadow border border-[#e7f3e7] dark:border-white/5 p-6 h-fit">

<h3 class="font-bold text-lg mb-4">
    Ringkasan Reservasi
</h3>

<div class="space-y-3 text-sm">

<div class="flex justify-between">
    <span class="text-text-secondary-light">Restoran</span>
    <span class="font-semibold">
        {{ $reservasi->restaurant->name }}
    </span>
</div>

<div class="flex justify-between">
    <span class="text-text-secondary-light">Tanggal</span>
    <span class="font-semibold">
        {{ \Carbon\Carbon::parse($reservasi->waktu_reservasi)->format('d M Y') }}
    </span>
</div>

<div class="flex justify-between">
    <span class="text-text-secondary-light">Jam</span>
    <span class="font-semibold">
        {{ \Carbon\Carbon::parse($reservasi->waktu_reservasi)->format('H:i') }}
    </span>
</div>

<div class="flex justify-between">
    <span class="text-text-secondary-light">Jumlah Tamu</span>
    <span class="font-semibold">
        {{ $reservasi->jumlah_tamu }} orang
    </span>
</div>

<hr class="my-4">

<div class="flex justify-between text-base">
    <span class="font-bold">Total Bayar</span>
    <span class="font-extrabold text-primary">
        Rp {{ number_format(150000, 0, ',', '.') }}
    </span>
</div>

<p class="text-xs text-text-secondary-light mt-3">
    * Pembayaran ini bersifat simulasi (dummy) untuk keperluan sistem
</p>

</div>
</div>

</div>
</div>
</div>
@endsection
