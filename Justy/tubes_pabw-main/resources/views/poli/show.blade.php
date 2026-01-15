@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card" style="max-width:600px;margin:0 auto">

        {{-- HEADER --}}
        <div class="dashboard-header">
            <div>
                <h1>Detail Poli</h1>
                <p style="color:#fff; opacity:.95">Informasi detail poli</p>
            </div>
        </div>

        {{-- DETAIL --}}
        <div class="card">
            <table style="width:100%">
                <tr>
                    <td class="muted" style="width:160px;padding:10px 0">
                        Nama Poli
                    </td>
                    <td style="padding:10px 0">
                        <strong>{{ $poli->nama_poli }}</strong>
                    </td>
                </tr>
            </table>

            <div style="margin-top:20px; display:flex; gap:10px; justify-content:flex-end">
                <a href="{{ route('poli.index') }}" class="tombol">
                    Kembali
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('poli.edit', $poli->id) }}" class="tombol primary">
                        Edit
                    </a>
                @endif
            </div>
        </div>

    </div>
</div>

@include('layout.footer')
