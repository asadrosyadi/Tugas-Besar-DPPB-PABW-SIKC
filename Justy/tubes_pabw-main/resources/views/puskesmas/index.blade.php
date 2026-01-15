@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">

        {{-- HEADER --}}
        <div class="dashboard-header">
            <div>
                <h1>Puskesmas</h1>
                <p style="color:#fff; opacity:.95">
                    Daftar puskesmas yang terdaftar di sistem
                </p>
            </div>

            <div>
                @if (session('success'))
                    <div style="color:#fff; opacity:.9; margin-bottom:8px">
                        {{ session('success') }}
                    </div>
                @endif

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('puskesmas.create') }}"
                           class="tombol"
                           style="background:#fff; color:#F4A261; font-weight:600">
                            Tambah Puskesmas
                        </a>
                    @endif
                @endauth
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="card">
            <table class="table" style="width:100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th width="60" style="text-align: left; padding: 15px;">No</th>
                        <th style="text-align: left; padding: 15px;">Nama Puskesmas</th>
                        {{-- Teks Aksi dibuat center --}}
                        <th width="220" style="text-align: center; padding: 15px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($allPuskesmas as $index => $puskesmas)
                        <tr>
                            <td style="padding: 15px;">{{ $index + 1 }}</td>
                            <td style="padding: 15px;">{{ $puskesmas->nama_puskesmas }}</td>
                            <td style="padding: 15px;">
                                {{-- justify-content diubah ke center agar tombol ke tengah --}}
                                <div class="actions"
                                     style="display:flex; gap:6px; align-items:center; justify-content: center;">

                                    <a href="{{ route('puskesmas.show', $puskesmas->id) }}"
                                       class="tombol small aksi-btn">
                                        Detail
                                    </a>

                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('puskesmas.edit', $puskesmas->id) }}"
                                           class="tombol small aksi-btn">
                                            Edit
                                        </a>

                                        <form action="{{ route('puskesmas.destroy', $puskesmas->id) }}"
                                              method="POST" style="margin:0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="tombol small danger aksi-btn"
                                                    onclick="return confirm('Hapus puskesmas ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3"
                                class="muted"
                                style="text-align:center;padding:20px">
                                Data puskesmas belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@include('layout.footer')