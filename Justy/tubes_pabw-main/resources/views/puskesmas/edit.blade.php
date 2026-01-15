@include('layout.header')

<div class="dashboard-container">
    {{-- BATASI LEBAR & CENTER --}}
    <div class="dashboard-card" style="max-width:600px;margin:0 auto">

        {{-- HEADER --}}
        <div class="dashboard-header" style="margin-bottom:20px">
            <div>
                <h1>Edit Puskesmas</h1>
                <p style="color:#fff; opacity:.95">Perbarui data puskesmas</p>
            </div>
        </div>

        {{-- FORM --}}
        <div class="card">
            <form action="{{ route('puskesmas.update', $puskesma) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px">
                    <label class="muted">Nama Puskesmas</label>
                    <input
                        type="text"
                        name="nama_puskesmas"
                        class="form-control"
                        value="{{ old('nama_puskesmas', $puskesma->nama_puskesmas) }}"
                        required
                    >

                    @error('nama_puskesmas')
                        <div class="muted" style="color:red;margin-top:4px">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div style="display:flex; gap:10px; justify-content:flex-end">
                    <a href="{{ route('puskesmas.index') }}" class="tombol">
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
