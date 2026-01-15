@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card" style="max-width:600px;margin:0 auto">

        {{-- HEADER --}}
        <div class="dashboard-header">
            <div>
                <h1>Edit Poli</h1>
                <p style="color:#fff; opacity:.95">Perbarui data poli</p>
            </div>
        </div>

        {{-- FORM --}}
        <div class="card">
            <form action="{{ route('poli.update', $poli) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px">
                    <label class="muted">Nama Poli</label>
                    <input
                        type="text"
                        name="nama_poli"
                        class="form-control"
                        value="{{ old('nama_poli', $poli->nama_poli) }}"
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
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@include('layout.footer')
