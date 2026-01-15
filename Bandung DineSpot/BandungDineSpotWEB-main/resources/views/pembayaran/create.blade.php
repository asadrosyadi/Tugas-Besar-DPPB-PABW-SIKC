@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-12">

<h1 class="text-2xl font-extrabold mb-6">
    Pembayaran Reservasi
</h1>

<div class="bg-white rounded-xl shadow p-6">

<form method="POST"
      action="{{ route('pembayaran.store', $reservasi->id) }}"
      enctype="multipart/form-data">

@csrf

<div class="mb-4">
    <label class="block text-sm font-bold mb-1">Nama Pengirim</label>
    <input type="text" name="nama_pengirim"
           class="w-full border rounded-lg px-4 py-2" required>
</div>

<div class="mb-4">
    <label class="block text-sm font-bold mb-1">Bank</label>
    <input type="text" name="bank_pengirim"
           class="w-full border rounded-lg px-4 py-2" required>
</div>

<div class="mb-4">
    <label class="block text-sm font-bold mb-1">Jumlah</label>
    <input type="number" name="jumlah"
           class="w-full border rounded-lg px-4 py-2" required>
</div>

<div class="mb-6">
    <label class="block text-sm font-bold mb-1">Bukti Pembayaran</label>
    <input type="file" name="bukti_pembayaran"
           class="w-full border rounded-lg px-4 py-2" required>
</div>

<button class="w-full bg-primary text-black font-bold py-3 rounded-lg">
    Kirim Pembayaran
</button>

</form>
</div>
</div>
@endsection
