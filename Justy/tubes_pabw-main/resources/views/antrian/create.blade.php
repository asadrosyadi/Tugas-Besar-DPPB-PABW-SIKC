@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-card">

        <div class="dashboard-header">
            <h1>Daftar Antrian Baru</h1>
        </div>

        <div class="card">
            <form action="{{ route('antrian.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Tanggal Kunjungan</label>
                    <input type="date" name="queue_date" class="input" required>
                </div>

                <div class="form-group">
                    <label>Puskesmas</label>
                    <select name="puskesmas_id" class="input" required>
                        <option value="">-- Pilih Puskesmas --</option>
                        @foreach($puskesmas as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Poli</label>
                    <select name="poli_id" class="input" required>
                        <option value="">-- Pilih Poli --</option>
                        @foreach($polis as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Dokter</label>
                    <select name="dokter_id" class="input" required>
                        <option value="">-- Pilih Dokter --</option>
                        @foreach($dokters as $d)
                            <option value="{{ $d->id }}">{{ $d->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-top:20px;display:flex;gap:10px">
                    <button type="submit" class="tombol">
                        Simpan
                    </button>
                    <a href="{{ route('antrian.index') }}" class="tombol secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
