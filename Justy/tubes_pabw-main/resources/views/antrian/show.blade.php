@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card" style="max-width:600px; margin:0 auto">

        {{-- HEADER --}}
        <div class="dashboard-header">
            <div>
                <h1>Detail Antrian</h1>
                <p style="color:#fff; opacity:.95">
                    Informasi lengkap mengenai antrian
                </p>
            </div>
        </div>

        {{-- DETAIL --}}
        <div class="card">
            <table style="width:100%">
                <tr>
                    <td class="muted" style="width:160px; padding:10px 0">Nomor Antrian</td>
                    <td style="padding:10px 0"><strong>{{ $antrian->queue_number }}</strong></td>
                </tr>
                <tr>
                    <td class="muted" style="width:160px; padding:10px 0">Tanggal</td>
                    <td style="padding:10px 0"><strong>{{ $antrian->queue_date }}</strong></td>
                </tr>
                <tr>
                    <td class="muted" style="width:160px; padding:10px 0">Puskesmas</td>
                    <td style="padding:10px 0"><strong>{{ optional($antrian->puskesmas)->nama ?? '-' }}</strong></td>
                </tr>
                <tr>
                    <td class="muted" style="width:160px; padding:10px 0">Poli</td>
                    <td style="padding:10px 0"><strong>{{ optional($antrian->poli)->nama ?? '-' }}</strong></td>
                </tr>
                <tr>
                    <td class="muted" style="width:160px; padding:10px 0">Dokter</td>
                    <td style="padding:10px 0"><strong>{{ optional($antrian->dokter)->nama ?? '-' }}</strong></td>
                </tr>
                <tr>
                    <td class="muted" style="width:160px; padding:10px 0">Status</td>
                    <td style="padding:10px 0"><strong>{{ ucfirst($antrian->status) }}</strong></td>
                </tr>
            </table>

            <div style="margin-top:20px; display:flex; gap:10px; justify-content:flex-end">
                <a href="{{ route('antrian.index') }}" class="tombol">
                    Kembali
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('antrian.edit', $antrian->id) }}" class="tombol primary">
                        Edit
                    </a>
                @endif
            </div>
        </div>

    </div>
</div>

@include('layout.footer')
