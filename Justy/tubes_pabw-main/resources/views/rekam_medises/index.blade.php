@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">

        {{-- HEADER --}}
        <div class="dashboard-header">
            <div>
                <h1>Rekam Medis</h1>
                <p style="color:#fff; opacity:.95">
                    Daftar rekam medis pasien
                </p>
            </div>

            <div>
                @if(session('success'))
                    <div style="color:#fff; opacity:.9; margin-bottom:8px">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Tombol Tambah tetap dipertahankan jika admin, hapus blok ini jika tidak perlu --}}
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('rekam_medises.create') }}"
                       class="tombol"
                       style="background:#fff;color:#F4A261;font-weight:600">
                        Tambah Rekam Medis
                    </a>
                @endif
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="card">
            <div style="overflow-x:auto">
                <table class="table" style="width:100%; border-collapse: collapse; vertical-align:middle">
                    <thead>
                        <tr>
                            <th width="50" style="text-align: left; padding: 15px;">No</th>
                            <th style="text-align: left; padding: 15px;">Pasien</th>
                            <th style="text-align: left; padding: 15px;">Dokter</th>
                            <th style="text-align: left; padding: 15px;">Tanggal</th>
                            <th style="text-align: left; padding: 15px;">Diagnosis</th>
                            <th width="100" style="text-align: center; padding: 15px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rekams as $index => $r)
                        <tr>
                            <td style="vertical-align:middle; padding: 15px;">
                                {{ $index + 1 }}
                            </td>
                            <td style="vertical-align:middle; padding: 15px;">
                                {{ optional($r->patient)->name ?? '-' }}
                            </td>
                            <td style="vertical-align:middle; padding: 15px;">
                                {{ optional($r->dokter)->nama_dokter ?? '-' }}
                            </td>
                            <td style="vertical-align:middle; padding: 15px;">
                                {{ $r->visit_date }}
                            </td>
                            <td style="vertical-align:middle; padding: 15px;">
                                {{ Str::limit($r->diagnosis, 50) }}
                            </td>
                            <td style="vertical-align:middle; padding: 15px;">
                                <div class="actions"
                                     style="display:flex; gap:6px; align-items:center; justify-content: center;">
                                    
                                    {{-- Hanya menyisakan tombol Detail --}}
                                    <a href="{{ route('rekam_medises.show', $r->id) }}"
                                       class="tombol small"
                                       style="height:32px; display:flex; align-items:center">
                                        Detail
                                    </a>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6"
                                class="muted"
                                style="text-align:center; padding:20px">
                                Data rekam medis belum tersedia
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