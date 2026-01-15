@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">

        {{-- CENTER WRAPPER --}}
        <div style="max-width:600px;margin:0 auto">

            {{-- HEADER --}}
            <div class="dashboard-header">
                <h1>Tambah Dokter</h1>
                <p style="color:#fff; opacity:.95">
                    Tambahkan data dokter baru
                </p>
            </div>

            {{-- FORM --}}
            <div class="card">
                <form action="{{ route('dokter.store') }}" method="POST">
                    @csrf

                    <div style="margin-bottom:16px">
                        <label>Nama Dokter</label>
                        <input type="text"
                               name="nama_dokter"
                               class="form-control"
                               value="{{ old('nama_dokter') }}"
                               required>
                    </div>

                    <div style="margin-bottom:16px">
                        <label>No Telp</label>
                        <input type="text"
                               name="No_Telp"
                               class="form-control"
                               value="{{ old('No_Telp') }}">
                    </div>

                    <div style="margin-bottom:16px">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div style="margin-bottom:16px">
                        <label>Puskesmas</label>
                        <select name="puskesmas_id" class="form-control">
                            <option value="">-- Pilih --</option>
                            @foreach($puskesmas as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->nama_puskesmas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom:20px">
                        <label>Poli</label>
                        <select name="poli_id" class="form-control">
                            <option value="">-- Pilih --</option>
                            @foreach($poli as $pl)
                                <option value="{{ $pl->id }}">
                                    {{ $pl->nama_poli }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display:flex;gap:10px">
                        <button class="tombol primary">Simpan</button>
                        <a href="{{ route('dokter.index') }}" class="tombol">Batal</a>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>

@include('layout.footer')
