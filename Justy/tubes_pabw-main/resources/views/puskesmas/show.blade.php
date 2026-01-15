@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card" style="max-width:600px;margin:0 auto">

        {{-- HEADER --}}
        <div class="dashboard-header" style="margin-bottom:20px">
            <div>
                <h1>Detail Puskesmas</h1>
                <p style="color:#fff; opacity:.95">Informasi lengkap puskesmas</p>
            </div>
        </div>

        {{-- DETAIL --}}
        <div class="card">
            <table style="width:100%">
                <tr>
                    <td class="muted" style="width:160px;padding:10px 0">
                        Nama Puskesmas
                    </td>
                    <td style="padding:10px 0">
                        <strong>{{ $puskesma->nama_puskesmas }}</strong>
                    </td>
                </tr>
            </table>

            <div style="margin-top:20px; display:flex; gap:10px; justify-content:flex-end">
                <a href="{{ route('puskesmas.index') }}" class="tombol">
                    Kembali
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('puskesmas.edit', $puskesma->id) }}" class="tombol primary">
                        Edit
                    </a>
                @endif
            </div>
        </div>

    </div>
</div>

@include('layout.footer')
