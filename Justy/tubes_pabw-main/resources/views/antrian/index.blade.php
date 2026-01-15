@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">

        {{-- HEADER --}}
        <div class="dashboard-header">
            <div>
                <h1>Daftar Antrian</h1>
                <p style="color:#fff; opacity:.95">
                    Daftar antrian pelayanan puskesmas
                </p>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="card">
            <div style="overflow-x:auto">
                <table class="table" style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th width="60" style="text-align: left; padding: 15px;">No</th>
                            <th style="text-align: left; padding: 15px;">Nomor</th>
                            <th style="text-align: left; padding: 15px;">Tanggal</th>
                            <th style="text-align: left; padding: 15px;">Puskesmas</th>
                            <th style="text-align: left; padding: 15px;">Poli</th>
                            <th style="text-align: left; padding: 15px;">Dokter</th>
                            <th style="text-align: left; padding: 15px;">Status</th>
                            {{-- Aksi sekarang hanya berisi Detail --}}
                            <th width="100" style="text-align: center; padding: 15px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($antrians as $index => $a)
                            <tr>
                                <td style="padding: 15px;">{{ $index + 1 }}</td>
                                <td style="padding: 15px;">{{ $a->queue_number }}</td>
                                <td style="padding: 15px;">{{ $a->queue_date }}</td>
                                <td style="padding: 15px;">{{ optional($a->puskesmas)->nama ?? '-' }}</td>
                                <td style="padding: 15px;">{{ optional($a->poli)->nama ?? '-' }}</td>
                                <td style="padding: 15px;">{{ optional($a->dokter)->nama ?? '-' }}</td>
                                <td style="padding: 15px;">{{ ucfirst($a->status) }}</td>
                                <td style="padding: 15px;">
                                    <div class="actions" style="display:flex; justify-content: center;">
                                        <a href="{{ route('antrian.show', $a->id) }}" class="tombol small">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="muted" style="text-align:center;padding:20px">
                                    Data antrian belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@include('layout.footer')