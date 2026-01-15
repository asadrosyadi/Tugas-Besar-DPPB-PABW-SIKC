@include('layout.header')

<div class="dashboard-container">
    <div class="dashboard-card">
        <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h1 style="margin:0">Admin Dashboard</h1>
                <p style="margin:5px 0 0 0">Welcome, <strong>{{ auth()->user()->name }}</strong> — ringkasan sistem.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="tombol" style="background: #e74c3c; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; display: flex; align-items: center; gap: 8px; transition: 0.3s;">
                    Logout
                </button>
            </form>
        </div>

        <div class="stats-grid">
            <div class="stat-card card">
                <div class="meta">
                    <div class="icon" style="background:#e8f8f5; color:#16a085">🏥</div>
                    <div>
                        <h4 style="margin:0">Puskesmas</h4>
                        <div class="big">{{ \App\Models\puskesmas::count() }}</div>
                    </div>
                </div>
                <div style="margin-top:8px"><a href="{{ route('puskesmas.index') }}" class="tombol small">Manage</a></div>
            </div>

            <div class="stat-card card">
                <div class="meta">
                    <div class="icon" style="background:#f0f7ff; color:#2a67b4">🩺</div>
                    <div>
                        <h4 style="margin:0">Poli</h4>
                        <div class="big">{{ \App\Models\poli::count() }}</div>
                    </div>
                </div>
                <div style="margin-top:8px"><a href="{{ route('poli.index') }}" class="tombol small">Manage</a></div>
            </div>

            <div class="stat-card card">
                <div class="meta">
                    <div class="icon" style="background:#fff5f5; color:#c0392b">👨‍⚕️</div>
                    <div>
                        <h4 style="margin:0">Dokter</h4>
                        <div class="big">{{ \App\Models\dokter::count() }}</div>
                    </div>
                </div>
                <div style="margin-top:8px"><a href="{{ route('dokter.index') }}" class="tombol small">Manage</a></div>
            </div>

            <div class="stat-card card">
                <div class="meta">
                    <div class="icon" style="background:#f3f6ff; color:#1f4b99">🔢</div>
                    <div>
                        <h4 style="margin:0">Antrian (Hari ini)</h4>
                        <div class="big">{{ \App\Models\Antrian::whereDate('queue_date', now())->count() }}</div>
                    </div>
                </div>
                <div style="margin-top:8px"><a href="{{ route('antrian.index') }}" class="tombol small">Manage</a></div>
            </div>

            <div class="stat-card card">
                <div class="meta">
                    <div class="icon" style="background:#fef8ff; color:#8a2be2">📁</div>
                    <div>
                        <h4 style="margin:0">Rekam Medis</h4>
                        <div class="big">{{ \App\Models\RekamMedis::count() }}</div>
                    </div>
                </div>
                <div style="margin-top:8px"><a href="{{ route('rekam_medises.index') }}" class="tombol small">Manage</a></div>
            </div>
        </div>

        <h3 style="margin-top:10px;">Recent Items</h3>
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

@include('layout.footer')