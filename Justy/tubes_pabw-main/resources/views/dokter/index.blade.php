@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">

        {{-- HEADER --}}
        <div class="dashboard-header">
            <div>
                <h1>Dokter</h1>
                <p style="color:#fff; opacity:.95">Daftar dokter yang terdaftar di sistem</p>
            </div>

            <div>
                @if (session('success'))
                    <div style="color:#fff; opacity:.9; margin-bottom:8px">
                        {{ session('success') }}
                    </div>
                @endif

                @if(auth()->user() && auth()->user()->isAdmin())
                    <a href="{{ route('dokter.create') }}" class="tombol"
                           style="background:#fff; color:#F4A261; font-weight:600">
                        Tambah Dokter
                    </a>
                @endif
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="card">
            <div style="overflow-x:auto">
                <table class="table" style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th width="50" style="text-align: left; padding: 15px;">No</th>
                            <th style="text-align: left; padding: 15px;">Nama Dokter</th>
                            <th style="text-align: left; padding: 15px;">No Telp</th>
                            <th style="text-align: left; padding: 15px;">Jenis Kelamin</th>
                            <th style="text-align: left; padding: 15px;">Puskesmas</th>
                            <th style="text-align: left; padding: 15px;">Poli</th>
                            {{-- Set Aksi ke tengah --}}
                            <th width="220" style="text-align: center; padding: 15px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($allDokter as $index => $dokter)
                            <tr>
                                <td style="padding: 15px;">{{ $index + 1 }}</td>
                                <td style="padding: 15px;">{{ $dokter->nama_dokter }}</td>
                                <td style="padding: 15px;">{{ $dokter->No_Telp }}</td>
                                <td style="padding: 15px;">{{ $dokter->jenis_kelamin }}</td>
                                <td style="padding: 15px;">{{ optional($dokter->puskesmas)->nama_puskesmas ?? '-' }}</td>
                                <td style="padding: 15px;">{{ optional($dokter->poli)->nama_poli ?? '-' }}</td>
                                <td style="padding: 15px;">
                                    {{-- justify-content: center agar tombol sejajar ke tengah --}}
                                    <div class="actions" style="display:flex; gap:6px; align-items:center; justify-content: center;">
                                        <a href="{{ route('dokter.show', $dokter->id) }}"
                                           class="tombol small">
                                            Detail
                                        </a>

                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('dokter.edit', $dokter->id) }}"
                                               class="tombol small">
                                                Edit
                                            </a>

                                            <form action="{{ route('dokter.destroy', $dokter->id) }}"
                                                  method="POST" style="margin:0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="tombol small danger"
                                                        onclick="return confirm('Hapus data dokter ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="muted"
                                    style="text-align:center;padding:20px">
                                    Data dokter belum tersedia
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