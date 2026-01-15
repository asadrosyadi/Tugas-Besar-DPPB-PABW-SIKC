@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Daftar Penilaian Program FloodSense</h1>
                        <p class="text-gray-600">Kelompok 4 - Program Berbasis Aplikasi Web (PABW)</p>
                    </div>
                    <a href="{{ route('assessment.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                        + Penilaian Baru
                    </a>
                </div>
            </div>
        </div>

        @if(count($assessments) > 0)
            <!-- Tabel Penilaian -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Penilai</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Tanggal</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Total Nilai</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Nilai Bobot (25%)</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($assessments as $assessment)
                                @php
                                    $total = $assessment['total'];
                                    $status = $total >= 80 ? 'Sangat Baik' : ($total >= 60 ? 'Baik' : 'Perlu Perbaikan');
                                    $statusClass = $total >= 80 ? 'bg-green-100 text-green-800' : ($total >= 60 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $assessment['penilai'] }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($assessment['tanggal'])->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-center">
                                        <span class="{{ $statusClass }} px-3 py-1 rounded-full font-semibold text-sm">
                                            {{ $assessment['total'] }} <small class="text-xs">({{ $status }})</small>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-center font-semibold text-indigo-600">{{ number_format($assessment['bobot'], 2) }}</td>
                                    <td class="px-6 py-4 text-sm text-center space-x-2">
                                        <a href="{{ route('assessment.show', $assessment['fileName']) }}"
                                            class="text-indigo-600 hover:text-indigo-900 font-semibold">Lihat</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Ringkasan Statistik -->
                <div class="p-6 bg-gray-50 border-t border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Ringkasan Statistik</h3>

                    @php
                        $totalAssessments = count($assessments);
                        $rataRata = array_sum(array_column($assessments, 'total')) / $totalAssessments;
                        $maksimum = max(array_column($assessments, 'total'));
                        $minimum = min(array_column($assessments, 'total'));
                        $totalBobotSemua = array_sum(array_column($assessments, 'bobot'));
                    @endphp

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-600">Total Penilaian</p>
                            <p class="text-3xl font-bold text-indigo-600">{{ $totalAssessments }}</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-600">Rata-Rata Nilai</p>
                            <p class="text-3xl font-bold text-green-600">{{ number_format($rataRata, 2) }}</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-600">Nilai Maksimum</p>
                            <p class="text-3xl font-bold text-blue-600">{{ $maksimum }}</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-600">Total Bobot Semua</p>
                            <p class="text-3xl font-bold text-purple-600">{{ number_format($totalBobotSemua, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-12 text-center">
                    <div class="text-6xl mb-4">📋</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Penilaian</h3>
                    <p class="text-gray-600 mb-6">Mulai dengan membuat penilaian pertama untuk program FloodSense</p>
                    <a href="{{ route('assessment.index') }}" class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                        Buat Penilaian Pertama
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
