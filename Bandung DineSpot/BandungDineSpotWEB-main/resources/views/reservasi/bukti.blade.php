<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Reservasi</title>
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        .title { font-size: 20px; font-weight: bold; margin-bottom: 20px; }
        .box { border: 1px solid #ccc; padding: 15px; }
        table { width: 100%; margin-top: 10px; }
        td { padding: 6px; }
    </style>
</head>
<body>

<div class="title">BUKTI RESERVASI</div>

<div class="box">
    <table>
        <tr>
            <td>Nama Restoran</td>
            <td>: {{ $reservasi->restaurant->name }}</td>
        </tr>
        <tr>
            <td>Nama Pemesan</td>
            <td>: {{ $reservasi->user->name }}</td>
        </tr>
        <tr>
            <td>Waktu Reservasi</td>
            <td>: {{ \Carbon\Carbon::parse($reservasi->waktu_reservasi)->format('d M Y, H:i') }}</td>
        </tr>
        <tr>
            <td>Jumlah Tamu</td>
            <td>: {{ $reservasi->jumlah_tamu }} orang</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>: DITERIMA & LUNAS</td>
        </tr>
        <tr>
            <td>ID Reservasi</td>
            <td>: #{{ $reservasi->id }}</td>
        </tr>
    </table>
</div>

<p style="margin-top:30px;">
    Dicetak pada: {{ now()->format('d M Y H:i') }}
</p>

</body>
</html>
