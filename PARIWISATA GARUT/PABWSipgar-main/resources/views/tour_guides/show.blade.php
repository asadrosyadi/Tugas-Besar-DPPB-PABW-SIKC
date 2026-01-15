@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $tourGuide->name }}</h1>

    <p><strong>Lokasi:</strong> {{ $tourGuide->location }}</p>
    <p><strong>Deskripsi:</strong> {{ $tourGuide->description }}</p>
    <p><strong>Harga / hari:</strong> Rp {{ number_format($tourGuide->price_per_day, 0, ',', '.') }}</p>

    <hr>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div style="background:#d4edda; padding:10px; margin-bottom:10px;">
            {{ session('success') }}
        </div>
    @endif

    <h3>Pesan Tour Guide</h3>
    <form method="POST" action="{{ route('pengunjung.tour_guide.order.submit', $tourGuide->id) }}">
        @csrf

        <div>
            <label>Tanggal Mulai</label><br>
            <input type="date" name="date" required>
        </div>

        <br>

        <div>
            <label>Jumlah Hari</label><br>
            <input type="number" name="days" min="1" value="1" required>
        </div>

        <br>

        <button type="submit">
            Pesan Sekarang
        </button>
    </form>

    <hr>

    <h3>Rating</h3>
    <p>
        Rata-rata:
        {{ $rating->avg_rating ? number_format($rating->avg_rating, 1) : 'Belum ada' }}
        ({{ $rating->total_review ?? 0 }} ulasan)
    </p>

    <a href="{{ route('pengunjung.tour_guide.index') }}">
        ← Kembali
    </a>
</div>
@endsection
