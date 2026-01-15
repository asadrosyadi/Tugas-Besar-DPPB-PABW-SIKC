@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">

        {{-- CENTER WRAPPER --}}
        <div style="max-width:600px;margin:0 auto">

            <div class="dashboard-header">
                <h1>Detail Dokter</h1>
                <p style="color:#fff; opacity:.95">
                    Informasi lengkap dokter
                </p>
            </div>

            <div class="card">
                <table style="width:100%">
                    <tr>
                        <td class="muted">Nama Dokter</td>
                        <td>{{ $dokter->nama_dokter }}</td>
                    </tr>
                    <tr>
                        <td class="muted">No Telp</td>
                        <td>{{ $dokter->No_Telp }}</td>
                    </tr>
                    <tr>
                        <td class="muted">Jenis Kelamin</td>
                        <td>{{ $dokter->jenis_kelamin }}</td>
                    </tr>
                    <tr>
                        <td class="muted">Puskesmas</td>
                        <td>{{ optional($dokter->puskesmas)->nama_puskesmas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="muted">Poli</td>
                        <td>{{ optional($dokter->poli)->nama_poli ?? '-' }}</td>
                    </tr>
                </table>

                <div style="margin-top:20px">
                    <a href="{{ route('dokter.index') }}" class="tombol">
                        Kembali
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>

@include('layout.footer')
