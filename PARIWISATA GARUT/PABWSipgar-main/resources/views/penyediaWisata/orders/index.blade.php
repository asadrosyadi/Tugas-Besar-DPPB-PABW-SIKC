@extends('layouts.dashboard')

@section('title', 'Kelola Pesanan')
@section('panel_subtitle', 'Penyedia Wisata Panel')
@section('page_title', 'Kelola Pesanan')
@section('page_subtitle', 'Pantau dan kelola pesanan wisata Anda')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Pesanan</h4>
            <p class="text-muted mb-0">
                Pesanan yang berisi wisata milik Anda
            </p>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                        <option value="paid" {{ request('status')=='paid'?'selected':'' }}>Paid</option>
                        <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
                        <option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Cancelled</option>
                    </select>
                </div>

                <div class="col-md-auto">
                    <a href="{{ route('penyediaWisata.orders.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card shadow-sm">
        <div class="table-responsive">
            @include('penyediaWisata.orders.partials.table')
        </div>
    </div>

</div>
@endsection
