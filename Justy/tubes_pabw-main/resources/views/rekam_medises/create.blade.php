@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">

        <div style="max-width:700px;margin:0 auto">

            {{-- HEADER --}}
            <div class="dashboard-header">
                <h1>Buat Rekam Medis</h1>
                <p style="color:#fff; opacity:.95">
                    Tambahkan data rekam medis pasien
                </p>
            </div>

            {{-- FORM --}}
            <div class="card">
                @if($errors->any())
                    <div class="muted" style="color:red;margin-bottom:12px">
                        <ul style="margin-left:18px">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('rekam_medises.store') }}" method="POST">
                    @csrf

                    <div style="margin-bottom:16px">
                        <label>Pasien</label>
                        <select name="patient_id" class="form-control" required>
                            <option value="">-- Pilih Pasien --</option>
                            @foreach(App\Models\User::all() as $u)
                                <option value="{{ $u->id }}"
                                    @selected(old('patient_id') == $u->id)>
                                    {{ $u->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom:16px">
                        <label>Dokter</label>
                        <select name="dokter_id" class="form-control" required>
                            <option value="">-- Pilih Dokter --</option>
                            @foreach(App\Models\Dokter::all() as $d)
                                <option value="{{ $d->id }}"
                                    @selected(old('dokter_id') == $d->id)>
                                    {{ $d->nama_dokter }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom:16px">
                        <label>Tanggal Kunjungan</label>
                        <input type="datetime-local"
                               name="visit_date"
                               class="form-control"
                               value="{{ old('visit_date') }}"
                               required>
                    </div>

                    <div style="margin-bottom:16px">
                        <label>Diagnosis</label>
                        <textarea name="diagnosis"
                                  class="form-control"
                                  rows="3"
                                  required>{{ old('diagnosis') }}</textarea>
                    </div>

                    <div style="margin-bottom:16px">
                        <label>Tindakan / Terapi</label>
                        <textarea name="treatment"
                                  class="form-control"
                                  rows="3"
                                  required>{{ old('treatment') }}</textarea>
                    </div>

                    <div style="margin-bottom:16px">
                        <label>Resep (Opsional)</label>
                        <textarea name="prescriptions"
                                  class="form-control"
                                  rows="2">{{ old('prescriptions') }}</textarea>
                    </div>

                    <div style="margin-bottom:20px">
                        <label>Tanggal Follow Up (Opsional)</label>
                        <input type="date"
                               name="follow_up_date"
                               class="form-control"
                               value="{{ old('follow_up_date') }}">
                    </div>

                    <div style="display:flex;gap:10px">
                        <button class="tombol primary">
                            Simpan
                        </button>
                        <a href="{{ route('rekam_medises.index') }}" class="tombol">
                            Batal
                        </a>
                    </div>

                </form>
            </div>

        </div>

    </div>
</div>

@include('layout.footer')
