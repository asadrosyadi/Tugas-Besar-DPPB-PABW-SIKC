@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">
        <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1 style="margin:0">User Dashboard</h1>
                <p style="margin:5px 0 0 0">Welcome, <strong>{{ auth()->user()->name }}</strong>.</p>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="tombol" style="background: #e74c3c; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; display: flex; align-items: center; gap: 8px;">
                    Logout
                </button>
            </form>
        </div>

        <div class="stats-grid">
            <div class="stat-card card">
                <div class="meta">
                    <div class="icon" style="background:#e8f8f5; color:#16a085">🏥</div>
                    <div>
                        <h4 style="margin:0">Available Puskesmas</h4>
                        <div class="big">{{ \App\Models\puskesmas::count() }}</div>
                    </div>
                </div>
                <div style="margin-top:8px"><a href="{{ route('puskesmas.index') }}" class="tombol small">lihat</a></div>
            </div>

            <div class="stat-card card">
                <div class="meta">
                    <div class="icon" style="background:#f0f7ff; color:#2a67b4">🩺</div>
                    <div>
                        <h4 style="margin:0">Available Poli</h4>
                        <div class="big">{{ \App\Models\poli::count() }}</div>
                    </div>
                </div>
                <div style="margin-top:8px"><a href="{{ route('poli.index') }}" class="tombol small">lihat</a></div>
            </div>

            <div class="stat-card card">
                <div class="meta">
                    <div class="icon" style="background:#fff5f5; color:#c0392b">👨‍⚕️</div>
                    <div>
                        <h4 style="margin:0">Available Dokter</h4>
                        <div class="big">{{ \App\Models\dokter::count() }}</div>
                    </div>
                </div>
                <div style="margin-top:8px"><a href="{{ route('dokter.index') }}" class="tombol small">lihat</a></div>
            </div>

            <div class="stat-card card">
                <div class="meta">
                    <div class="icon" style="background:#f9f7e8; color:#b08900">🔢</div>
                    <div>
                        <h4 style="margin:0">My Antrian</h4>
                        <div class="big">{{ \App\Models\Antrian::where('user_id', auth()->id())->count() }}</div>
                    </div>
                </div>
                <div style="margin-top:8px">
                    <a href="{{ route('antrian.index') }}" class="tombol small">lihat</a>
                    <button id="openAntrianModal" class="tombol small" style="margin-left:6px;background:#F4A261;color:#fff">Daftar Antrian</button>

                </div>
            </div>

            <div class="stat-card card">
                <div class="meta">
                    <div class="icon" style="background:#eef7ff; color:#0b5cff">📋</div>
                    <div>
                        <h4 style="margin:0">My Rekam Medis</h4>
                        <div class="big">{{ \App\Models\RekamMedis::where('patient_id', auth()->id())->count() }}</div>
                    </div>
                </div>
                <div style="margin-top:8px"><a href="{{ route('rekam_medises.index') }}" class="tombol small">lihat</a></div>
            </div>
        </div>

        <h3 style="margin-top:10px;">Recent</h3>
        <div class="recent-grid" style="margin-top:8px">
            <div class="col card">
                <h4>Latest Puskesmas</h4>
                @php $latestP = \App\Models\puskesmas::latest()->take(5)->get(); @endphp
                @if($latestP->count())
                    <ul>
                        @foreach($latestP as $p)
                            <li>{{ $p->nama_puskesmas }} <small style="color:#999">• {{ $p->created_at->format('Y-m-d') }}</small></li>
                        @endforeach
                    </ul>
                @else
                    <p class="muted">No data</p>
                @endif
            </div>

            <div class="col card">
                <h4>Latest Poli</h4>
                @php $latestPoli = \App\Models\poli::latest()->take(5)->get(); @endphp
                @if($latestPoli->count())
                    <ul>
                        @foreach($latestPoli as $pp)
                            <li>{{ $pp->nama_poli }} <small style="color:#999">• {{ $pp->created_at->format('Y-m-d') }}</small></li>
                        @endforeach
                    </ul>
                @else
                    <p class="muted">No data</p>
                @endif
            </div>

            <div class="col card">
                <h4>Latest Dokter</h4>
                @php $latestD = \App\Models\dokter::latest()->take(5)->get(); @endphp
                @if($latestD->count())
                    <ul>
                        @foreach($latestD as $d)
                            <li>{{ $d->nama_dokter }} <small style="color:#999">• {{ $d->created_at->format('Y-m-d') }}</small></li>
                        @endforeach
                    </ul>
                @else
                    <p class="muted">No data</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div id="antrianModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center;">
    <div style="background:#fff; padding:20px; width:90%; max-width:600px; margin:auto; border-radius:6px; position:relative;">
        <h3>Daftar Cepat Antrian</h3>

        <form method="POST" action="{{ route('antrian.store') }}">
            @csrf
            <input type="hidden" name="via_modal" value="1">

            <div style="margin-bottom:8px">
                <label>Puskesmas</label>
                <select name="puskesmas_id" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    @foreach(\App\Models\Puskesmas::all() as $pk)
                        <option value="{{ $pk->id }}" {{ old('puskesmas_id') == $pk->id ? 'selected' : '' }}>{{ $pk->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:8px">
                <label>Poli</label>
                <select name="poli_id" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    @foreach(\App\Models\Poli::all() as $pl)
                        <option value="{{ $pl->id }}" {{ old('poli_id') == $pl->id ? 'selected' : '' }}>{{ $pl->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:8px">
                <label>Dokter (opsional)</label>
                <select name="dokter_id" class="form-control">
                    <option value="">-- Pilih --</option>
                    @foreach(\App\Models\Dokter::all() as $d)
                        <option value="{{ $d->id }}" {{ old('dokter_id') == $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:8px">
                <label>Tanggal (opsional)</label>
                <input type="date" name="queue_date" class="form-control" value="{{ old('queue_date') }}">
            </div>

            <div style="margin-bottom:8px">
                <label>Catatan</label>
                <textarea name="notes" class="form-control">{{ old('notes') }}</textarea>
            </div>

            <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:10px">
                <button type="button" id="closeAntrianModal" class="tombol small" style="background:#ccc">Tutup</button>
                <button type="submit" class="tombol small" style="background:#16a085;color:#fff">Daftar</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function(){
        var openBtn = document.getElementById('openAntrianModal');
        var modal = document.getElementById('antrianModal');
        var closeBtn = document.getElementById('closeAntrianModal');
        if(openBtn){
            openBtn.addEventListener('click', function(e){
                e.preventDefault();
                modal.style.display = 'flex';
            });
        }
        if(closeBtn){
            closeBtn.addEventListener('click', function(){
                modal.style.display = 'none';
            });
        }
        window.addEventListener('click', function(e){ if(e.target === modal){ modal.style.display = 'none'; } });
    })();
</script>

@include('layout.footer')