@extends('layouts.dashboard')

@section('title', 'Tambah Wisata')
@section('panel_subtitle', 'Penyedia Wisata Panel')
@section('page_title', 'Tambah Wisata')
@section('page_subtitle', 'Tambahkan destinasi wisata baru')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-body">
            @include('penyediaWisata.manage._form')
        </div>
    </div>
</div>
@endsection
