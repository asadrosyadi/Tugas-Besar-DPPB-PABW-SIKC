@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="fw-bold">{{ $kamar->name }}</h3>

    <p class="text-muted">
        {{ $kamar->type }} • Kapasitas {{ $kamar->capacity }} orang
    </p>

    <p>
        <strong>Fasilitas:</strong> {{ $kamar->facilities }}
    </p>

    <h5 class="text-success">
        Rp {{ number_format($kamar->price_per_night, 0, ',', '.') }}/malam
    </h5>

    <button onclick="konfirmasiBooking()" class="btn btn-primary mt-3">
        Booking Sekarang
    </button>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  function konfirmasiBooking() {
    Swal.fire({
      title: 'Booking Berhasil!',
      text: 'Terima kasih! Booking Anda di {{ $kamar->name }} telah diproses.',
      icon: 'success',
      confirmButtonColor: '#0d6efd', // Warna biru primer Bootstrap
      confirmButtonText: 'Oke'
    });
  }
</script>
@endsection