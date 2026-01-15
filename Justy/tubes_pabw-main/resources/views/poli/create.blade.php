@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card" style="max-width:600px;margin:0 auto">

        {{-- HEADER --}}
        <div class="dashboard-header">
            <div>
                <h1>Tambah Poli</h1>
                <p style="color:#fff; opacity:.95">Tambahkan data poli baru</p>
            </div>
        </div>

        {{-- FORM --}}
        <div class="card">
            <form action="{{ route('poli.store') }}" method="POST">
                @csrf

                <div style="margin-bottom:16px">
                    <label class="muted">Nama Poli</label>
                    <input
                        type="text"
                        name="nama_poli"
                        class="form-control"
                        value="{{ old('nama_poli') }}"
                        placeholder="Masukkan nama poli"
                        required
                    >

                    @error('nama_poli')
                        <div class="muted" style="color:red;margin-top:4px">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div style="display:flex; gap:10px; justify-content:flex-end">
                    <a href="{{ route('poli.index') }}" class="tombol">
                        Batal
                    </a>

                    <button type="submit" class="tombol primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@include('layout.footer')
