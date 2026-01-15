@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">

        {{-- HEADER --}}
        <div class="dashboard-header">
            <div>
                <h1>Poli</h1>
                <p style="color:#fff; opacity:.95">Daftar poli yang tersedia di puskesmas</p>
            </div>

            <div>
                @if (session('success'))
                    <div style="color:#fff; opacity:.9; margin-bottom:8px">
                        {{ session('success') }}
                    </div>
                @endif

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('poli.create') }}" class="tombol"
                           style="background:#fff; color:#F4A261; font-weight:600">
                            Tambah Poli
                        </a>
                    @endif
                @endauth
            </div>
        </div>

        {{-- TABLE --}}
        <div class="card">
            <table class="table" style="width:100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th width="60" style="text-align: left; padding: 15px;">No</th>
                        <th style="text-align: left; padding: 15px;">Nama Poli</th>
                        {{-- Set ke center agar tulisan Aksi di tengah --}}
                        <th width="220" style="text-align: center; padding: 15px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($allPoli as $index => $poli)
                        <tr>
                            <td style="padding: 15px;">{{ $index + 1 }}</td>
                            <td style="padding: 15px;">{{ $poli->nama_poli }}</td>
                            <td style="padding: 15px;">
                                {{-- justify-content: center agar tombol sejajar ke tengah --}}
                                <div class="actions" 
                                     style="display:flex; gap:6px; align-items:center; justify-content: center;">
                                    
                                    <a href="{{ route('poli.show', $poli->id) }}" class="tombol small">
                                        Detail
                                    </a>

                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('poli.edit', $poli->id) }}" class="tombol small">
                                            Edit
                                        </a>

                                        <form action="{{ route('poli.destroy', $poli->id) }}" method="POST" style="margin:0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="tombol small danger"
                                                    onclick="return confirm('Hapus poli ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="muted" style="text-align:center;padding:20px">
                                Data poli belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@include('layout.footer')