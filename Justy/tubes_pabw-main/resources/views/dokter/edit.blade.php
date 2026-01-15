@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">

        {{-- CENTER WRAPPER --}}
        <div style="max-width:600px;margin:0 auto">

            <div class="dashboard-header">
                <h1>Edit Dokter</h1>
                <p style="color:#fff; opacity:.95">
                    Perbarui data dokter
                </p>
            </div>

            <div class="card">
                <form action="{{ route('dokter.update', $dokter) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom:16px">
                        <label>Nama Dokter</label>
                        <input type="text"
                               name="nama_dokter"
                               class="form-control"
                               value="{{ old('nama_dokter', $dokter->nama_dokter) }}">
                    </div>

                    <div style="margin-bottom:16px">
                        <label>No Telp</label>
                        <input type="text"
                               name="No_Telp"
                               class="form-control"
                               value="{{ old('No_Telp', $dokter->No_Telp) }}">
                    </div>

                    <div style="margin-bottom:16px">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="Laki-laki" @selected($dokter->jenis_kelamin=='Laki-laki')>
                                Laki-laki
                            </option>
                            <option value="Perempuan" @selected($dokter->jenis_kelamin=='Perempuan')>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    <div style="margin-bottom:16px">
                        <label>Puskesmas</label>
                        <select name="puskesmas_id" class="form-control">
                            @foreach($puskesmas as $p)
                                <option value="{{ $p->id }}"
                                    @selected($dokter->puskesmas_id == $p->id)>
                                    {{ $p->nama_puskesmas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom:20px">
                        <label>Poli</label>
                        <select name="poli_id" class="form-control">
                            @foreach($poli as $pl)
                                <option value="{{ $pl->id }}"
                                    @selected($dokter->poli_id == $pl->id)>
                                    {{ $pl->nama_poli }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display:flex;gap:10px">
                        <button class="tombol primary">Simpan Perubahan</button>
                        <a href="{{ route('dokter.index') }}" class="tombol">Batal</a>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>

@include('layout.footer')
