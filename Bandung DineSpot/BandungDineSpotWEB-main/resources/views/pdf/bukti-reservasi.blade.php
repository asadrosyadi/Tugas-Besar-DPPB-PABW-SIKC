<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
        h1 { text-align: center; }
        table { width:100%; margin-top:20px; }
        td { padding:6px; }
    </style>
</head>
<body>

<h1>Bukti Reservasi</h1>

<table>
    <tr><td>Nama</td><td>: {{ $reservasi->user->name }}</td></tr>
    <tr><td>Restoran</td><td>: {{ $reservasi->restaurant->name }}</td></tr>
    <tr><td>Waktu</td><td>: {{ $reservasi->waktu_reservasi }}</td></tr>
    <tr><td>Jumlah Tamu</td><td>: {{ $reservasi->jumlah_tamu }}</td></tr>
    <tr><td>Status</td><td>: {{ ucfirst($reservasi->status) }}</td></tr>
    <tr><td>Pembayaran</td><td>: PAID</td></tr>
</table>

<p style="margin-top:40px;font-size:12px">
    Bukti ini sah dan dihasilkan oleh sistem.
</p>

</body>
</html>
