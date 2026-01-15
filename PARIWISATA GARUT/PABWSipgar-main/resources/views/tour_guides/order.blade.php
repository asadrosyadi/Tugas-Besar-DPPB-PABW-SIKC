<form action="{{ route('pengunjung.tour_guide.order.submit', $tourGuide->id) }}" method="POST">
    @csrf

    <label>Tanggal:</label>
    <input type="date" name="date" required>

    <label>Jumlah Hari:</label>
    <input type="number" name="days" min="1" required>

    <button type="submit">Pesan Tour Guide</button>
</form>
