@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card" style="max-width:600px;margin:0 auto">

        {{-- HEADER --}}
        <div class="dashboard-header" style="margin-bottom:20px; background: linear-gradient(135deg, #F4A261, #E76F51); padding: 20px; border-radius: 15px; color: white;">
            <div>
                <h1>Detail Rekam Medis</h1>
                <p style="opacity:0.9">Informasi lengkap rekam medis</p>
            </div>
        </div>

        {{-- DETAIL --}}
        <div class="card" style="padding:20px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05);">
            <table style="width:100%; border-collapse: separate; border-spacing: 0 10px;">
                <tr>
                    <td class="muted" style="width:160px; padding:10px 0">Pasien</td>
                    <td style="padding:10px 0"><strong>{{ $rekam->patient->name ?? '-' }}</strong></td>
                </tr>
                <tr>
                    <td class="muted" style="padding:10px 0">Dokter</td>
                    <td style="padding:10px 0"><strong>{{ $rekam->dokter->nama_dokter ?? '-' }}</strong></td>
                </tr>
                <tr>
                    <td class="muted" style="padding:10px 0">Tanggal</td>
                    <td style="padding:10px 0"><strong>{{ \Carbon\Carbon::parse($rekam->visit_date)->format('d M Y') }}</strong></td>
                </tr>
                <tr>
                    <td class="muted" style="padding:10px 0; vertical-align: top;">Diagnosis</td>
                    <td style="padding:10px 0"><strong>{{ $rekam->diagnosis }}</strong></td>
                </tr>
                <tr>
                    <td class="muted" style="padding:10px 0; vertical-align: top;">Tindakan</td>
                    <td style="padding:10px 0"><strong>{{ $rekam->treatment ?? '-' }}</strong></td>
                </tr>
            </table>

            {{-- TOMBOL --}}
            <div style="margin-top:20px; display:flex; gap:10px; justify-content:flex-end">
                <a href="{{ route('rekam_medises.index') }}" class="tombol">
                    Kembali
                </a>
            </div>
        </div>

    </div>
</div>

@include('layout.footer')