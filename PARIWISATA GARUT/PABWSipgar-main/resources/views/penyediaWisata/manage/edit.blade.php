@extends('layouts.dashboard')

@section('title', 'Edit Wisata')
@section('panel_subtitle', 'Penyedia Wisata Panel')
@section('page_title', 'Edit Wisata')
@section('page_subtitle', 'Perbarui informasi wisata')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-body">
            @include('penyediaWisata.manage._form')
        </div>
    </div>
</div>
@endsection
