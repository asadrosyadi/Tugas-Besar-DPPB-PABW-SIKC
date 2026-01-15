@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Hasil Penilaian FloodSense</h1>
                        <p class="text-gray-600">Kelompok 4 - Program Berbasis Aplikasi Web (PABW)</p>
                    </div>
                    <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full text-lg font-semibold">
                        ✓ Tersimpan
                    </span>
                </div>
            </div>
        </div>

        <!-- Informasi Penilai -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-sm text-gray-600">Penilai</p>
                    <p class="text-xl font-semibold">{{ $data['penilai_nama'] }}</p>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-sm text-gray-600">NIP/NIK</p>
                    <p class="text-xl font-semibold">{{ $data['penilai_nip'] ?? '-' }}</p>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-sm text-gray-600">Tanggal Penilaian</p>
                    <p class="text-xl font-semibold">{{ \Carbon\Carbon::parse($data['tanggal_penilaian'])->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Ringkasan Nilai -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-semibold mb-6">Ringkasan Penilaian</h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg">
                        <p class="text-sm text-gray-600">Kategori 1-3</p>
                        <p class="text-3xl font-bold text-blue-600">{{ ($data['kriteria_1'] ?? 0) + ($data['kriteria_2'] ?? 0) + ($data['kriteria_3'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 mt-1">Max: 15 poin</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-lg">
                        <p class="text-sm text-gray-600">Kategori 4-5</p>
                        <p class="text-3xl font-bold text-green-600">{{ ($data['kriteria_4'] ?? 0) + ($data['kriteria_5'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 mt-1">Max: 20 poin</p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-lg">
                        <p class="text-sm text-gray-600">Kategori 6-10</p>
                        <p class="text-3xl font-bold text-purple-600">{{ ($data['kriteria_6'] ?? 0) + ($data['kriteria_7'] ?? 0) + ($data['kriteria_8'] ?? 0) + ($data['kriteria_9'] ?? 0) + ($data['kriteria_10'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 mt-1">Max: 50 poin</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-50 to-red-100 p-4 rounded-lg">
                        <p class="text-sm text-gray-600">Kategori 11</p>
                        <p class="text-3xl font-bold text-red-600">{{ $data['kriteria_11'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Max: 15 poin</p>
                    </div>
                </div>

                @php
                    $nilaiKategori123 = ($data['kriteria_1'] ?? 0) + ($data['kriteria_2'] ?? 0) + ($data['kriteria_3'] ?? 0);
                    $nilaiKategori45 = ($data['kriteria_4'] ?? 0) + ($data['kriteria_5'] ?? 0);
                    $nilaiKategori610 = ($data['kriteria_6'] ?? 0) + ($data['kriteria_7'] ?? 0) + ($data['kriteria_8'] ?? 0) + ($data['kriteria_9'] ?? 0) + ($data['kriteria_10'] ?? 0);
                    $nilaiKategori11 = $data['kriteria_11'] ?? 0;
                    $totalNilai = $nilaiKategori123 + $nilaiKategori45 + $nilaiKategori610 + $nilaiKategori11;
                    $nilaiBobot = $totalNilai * 0.25;
                    $statusClass = $totalNilai >= 80 ? 'bg-green-50 border-green-200' : ($totalNilai >= 60 ? 'bg-yellow-50 border-yellow-200' : 'bg-red-50 border-red-200');
                    $statusColor = $totalNilai >= 80 ? 'text-green-600' : ($totalNilai >= 60 ? 'text-yellow-600' : 'text-red-600');
                @endphp

                <div class="{{ $statusClass }} border-2 rounded-lg p-6">
                    <div class="flex justify-between items-center mb-3">
                        <p class="text-lg font-semibold text-gray-800">Total Nilai Program:</p>
                        <p class="text-4xl font-bold {{ $statusColor }}">{{ $totalNilai }}</p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-300">
                        <p class="text-gray-700">Nilai dengan Bobot (25%):</p>
                        <p class="text-3xl font-bold {{ $statusColor }}">{{ number_format($nilaiBobot, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Penilaian per Kriteria -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-semibold mb-6">Detail Penilaian</h2>

                @php
                    $kriteria = [
                        1 => ['nama' => 'UML sesuai Requirement / Use Case', 'max' => 5, 'kategori' => 'blue'],
                        2 => ['nama' => 'Use Case, Class, Sequence, dsb', 'max' => 5, 'kategori' => 'blue'],
                        3 => ['nama' => 'Notasi Benar & Hubungan Antar Elemen Konsisten', 'max' => 5, 'kategori' => 'blue'],
                        4 => ['nama' => 'Fitur Berjalan Sesuai Spesifikasi / UML', 'max' => 10, 'kategori' => 'green'],
                        5 => ['nama' => 'Struktur Rapi, Modular, Efisien & Mudah Dipelihara', 'max' => 10, 'kategori' => 'green'],
                        6 => ['nama' => 'Memisahkan Layout (MVC - View)', 'max' => 10, 'kategori' => 'purple'],
                        7 => ['nama' => 'Menerapkan Model Asynchronous', 'max' => 10, 'kategori' => 'purple'],
                        8 => ['nama' => 'Menerapkan HMVC', 'max' => 10, 'kategori' => 'purple'],
                        9 => ['nama' => 'Menerapkan RESTful API', 'max' => 10, 'kategori' => 'purple'],
                        10 => ['nama' => 'Multi Autentikasi & Role-Based Access Control', 'max' => 10, 'kategori' => 'purple'],
                        11 => ['nama' => 'Mengintegrasikan Materi Diluar dari Materi Kelas', 'max' => 15, 'kategori' => 'red'],
                    ];
                @endphp

                <div class="space-y-4">
                    @foreach($kriteria as $num => $detail)
                        @php
                            $nilai = $data["kriteria_$num"] ?? 0;
                            $catatan = $data["kriteria_${num}_catatan"] ?? '';
                            $persentase = ($nilai / $detail['max']) * 100;
                            $warna = [
                                'blue' => 'bg-blue-50 border-blue-200',
                                'green' => 'bg-green-50 border-green-200',
                                'purple' => 'bg-purple-50 border-purple-200',
                                'red' => 'bg-red-50 border-red-200',
                            ][$detail['kategori']];
                            $warnaProgress = [
                                'blue' => 'bg-blue-500',
                                'green' => 'bg-green-500',
                                'purple' => 'bg-purple-500',
                                'red' => 'bg-red-500',
                            ][$detail['kategori']];
                        @endphp

                        <div class="{{ $warna }} border-2 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $num }}. {{ $detail['nama'] }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">Max: {{ $detail['max'] }} poin</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-gray-900">{{ $nilai }}</p>
                                    <p class="text-xs text-gray-600">{{ number_format($persentase, 1) }}%</p>
                                </div>
                            </div>

                            <div class="w-full bg-gray-300 rounded-full h-2 mb-3">
                                <div class="{{ $warnaProgress }} h-2 rounded-full transition-all" style="width: {{ $persentase }}%"></div>
                            </div>

                            @if($catatan)
                                <div class="bg-white p-3 rounded text-sm text-gray-700 border-l-4" style="border-left-color: currentColor;">
                                    <strong>Catatan:</strong> {{ $catatan }}
                                </div>
                            @else
                                <p class="text-sm text-gray-500 italic">Tidak ada catatan</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Kesimpulan -->
        @if($data['kesimpulan'] ?? null)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-semibold mb-4">Kesimpulan Umum</h2>
                    <div class="bg-gray-50 p-4 rounded-lg text-gray-800 whitespace-pre-wrap">
                        {{ $data['kesimpulan'] }}
                    </div>
                </div>
            </div>
        @endif

        <!-- Aksi -->
        <div class="flex gap-4 justify-end mb-6">
            <a href="{{ route('assessment.index') }}" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-semibold">
                Buat Penilaian Baru
            </a>
            <a href="{{ route('assessment.list') }}" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                Lihat Semua Penilaian
            </a>
            <button onclick="window.print()" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
                Cetak / PDF
            </button>
        </div>
    </div>
</div>

<!-- Print Styles -->
<style media="print">
    body {
        margin: 0;
        padding: 20px;
    }
    .py-12, .px-6, .lg:px-8 {
        padding: 0 !important;
    }
    button, a {
        display: none !important;
    }
    .shadow-sm {
        box-shadow: none !important;
    }
</style>
@endsection
