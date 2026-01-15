@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Admin')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-sm border p-5">
            <div class="text-sm text-gray-500">Total Categories</div>
            <div class="text-3xl font-extrabold mt-2">0</div>
            <div class="text-xs text-gray-400 mt-2">Akan terisi setelah CRUD Category diisi.</div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-5">
            <div class="text-sm text-gray-500">Total Packages</div>
            <div class="text-3xl font-extrabold mt-2">0</div>
            <div class="text-xs text-gray-400 mt-2">Akan terisi setelah CRUD Package diisi.</div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-5">
            <div class="text-sm text-gray-500">Total Bookings</div>
            <div class="text-3xl font-extrabold mt-2">0</div>
            <div class="text-xs text-gray-400 mt-2">Akan terisi setelah fitur booking diisi.</div>
        </div>
    </div>
@endsection
