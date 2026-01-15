@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <h1 class="text-3xl font-bold mb-2">Form Penilaian Program FloodSense</h1>
                <p class="text-gray-600">Kelompok 4 - Program Berbasis Aplikasi Web (PABW)</p>
            </div>
        </div>

        <!-- Form Penilaian -->
        <form action="{{ route('assessment.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Informasi Penilai -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-xl font-semibold mb-4">Informasi Penilai</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="penilai_nama" class="block text-sm font-medium text-gray-700">Nama Penilai</label>
                            <input type="text" name="penilai_nama" id="penilai_nama"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                required>
                        </div>
                        <div>
                            <label for="penilai_nip" class="block text-sm font-medium text-gray-700">NIP/NIK Penilai</label>
                            <input type="text" name="penilai_nip" id="penilai_nip"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="tanggal_penilaian" class="block text-sm font-medium text-gray-700">Tanggal Penilaian</label>
                            <input type="date" name="tanggal_penilaian" id="tanggal_penilaian"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kriteria Penilaian -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-xl font-semibold mb-4">Kriteria Penilaian (Bobot: 25%)</h2>

                    <!-- 1. UML sesuai requirement -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">1. UML sesuai Requirement / Use Case</h3>
                                <p class="text-sm text-gray-600 mt-1">Diagram UML sesuai dengan requirement dan use case yang telah ditetapkan</p>
                            </div>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">5 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 5; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_1" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_1_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 2. Use Case, Class, Sequence, dsb -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">2. Use Case, Class, Sequence, dsb</h3>
                                <p class="text-sm text-gray-600 mt-1">Diagram lengkap sesuai kebutuhan (Use Case, Class, Sequence, Component, State, dsb)</p>
                            </div>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">5 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 5; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_2" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_2_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 3. Notasi benar, hubungan antar elemen konsisten -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">3. Notasi Benar & Hubungan Antar Elemen Konsisten</h3>
                                <p class="text-sm text-gray-600 mt-1">Penggunaan notasi standar UML yang benar dan hubungan antar elemen konsisten</p>
                            </div>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">5 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 5; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_3" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_3_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 4. Fitur berjalan sesuai spesifikasi -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">4. Fitur Berjalan Sesuai Spesifikasi / UML</h3>
                                <p class="text-sm text-gray-600 mt-1">Implementasi fitur berjalan sesuai dengan spesifikasi dan diagram UML</p>
                            </div>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">10 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 10; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_4" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_4_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 5. Struktur rapi, modular, efisien -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">5. Struktur Rapi, Modular, Efisien & Mudah Dipelihara</h3>
                                <p class="text-sm text-gray-600 mt-1">Kode terstruktur dengan baik, modular, efisien, dan mudah untuk dipelihara</p>
                            </div>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">10 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 10; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_5" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_5_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 6. Memisahkan Layout -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">6. Memisahkan Layout (MVC - View)</h3>
                                <p class="text-sm text-gray-600 mt-1">Pemisahan layout dari business logic dengan baik (Template/View terpisah)</p>
                            </div>
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">10 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 10; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_6" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_6_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 7. Menerapkan model asynchronous -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">7. Menerapkan Model Asynchronous</h3>
                                <p class="text-sm text-gray-600 mt-1">Implementasi asynchronous programming (AJAX, Fetch API, dll)</p>
                            </div>
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">10 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 10; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_7" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_7_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 8. Menerapkan HMVC -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">8. Menerapkan HMVC (Hierarchical Model-View-Controller)</h3>
                                <p class="text-sm text-gray-600 mt-1">Implementasi arsitektur HMVC atau modular MVC yang terstruktur</p>
                            </div>
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">10 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 10; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_8" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_8_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 9. Menerapkan RESTful API -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">9. Menerapkan RESTful API</h3>
                                <p class="text-sm text-gray-600 mt-1">Implementasi API yang mengikuti prinsip-prinsip RESTful</p>
                            </div>
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">10 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 10; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_9" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_9_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 10. Multi Autentikasi & Role -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">10. Menerapkan Multi Autentikasi & Role-Based Access Control</h3>
                                <p class="text-sm text-gray-600 mt-1">Implementasi multiple authentication methods dan role-based access control</p>
                            </div>
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">10 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 10; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_10" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_10_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <!-- 11. Integrasi Materi Diluar Kelas -->
                    <div class="pb-6">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-lg font-semibold">11. Mengintegrasikan Materi Diluar dari Materi Kelas</h3>
                                <p class="text-sm text-gray-600 mt-1">Implementasi teknologi, library, atau konsep tambahan di luar materi kelas</p>
                            </div>
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">15 Poin</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Penilaian:</label>
                                <div class="flex gap-4">
                                    @for($i = 0; $i <= 15; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="kriteria_11" value="{{ $i }}" class="h-4 w-4" required>
                                            <span class="ml-2 text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <textarea name="kriteria_11_catatan" placeholder="Catatan penilaian..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 mt-2"
                                rows="2"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Nilai -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-xl font-semibold mb-4">Ringkasan Penilaian</h2>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg">
                            <p class="text-sm text-gray-600">Nilai Kategori 1-3</p>
                            <p class="text-2xl font-bold text-blue-600" id="nilai_kategori_123">0</p>
                            <p class="text-xs text-gray-500 mt-1">(Max: 15)</p>
                        </div>
                        <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-lg">
                            <p class="text-sm text-gray-600">Nilai Kategori 4-5</p>
                            <p class="text-2xl font-bold text-green-600" id="nilai_kategori_45">0</p>
                            <p class="text-xs text-gray-500 mt-1">(Max: 20)</p>
                        </div>
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-lg">
                            <p class="text-sm text-gray-600">Nilai Kategori 6-10</p>
                            <p class="text-2xl font-bold text-purple-600" id="nilai_kategori_610">0</p>
                            <p class="text-xs text-gray-500 mt-1">(Max: 50)</p>
                        </div>
                        <div class="bg-gradient-to-br from-red-50 to-red-100 p-4 rounded-lg">
                            <p class="text-sm text-gray-600">Nilai Kategori 11</p>
                            <p class="text-2xl font-bold text-red-600" id="nilai_kategori_11">0</p>
                            <p class="text-xs text-gray-500 mt-1">(Max: 15)</p>
                        </div>
                    </div>

                    <div class="bg-indigo-50 border-2 border-indigo-200 rounded-lg p-4 mb-6">
                        <div class="flex justify-between items-center">
                            <p class="text-lg font-semibold text-gray-800">Total Nilai Program:</p>
                            <p class="text-3xl font-bold text-indigo-600" id="total_nilai">0</p>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">Bobot Program: 25% × Total Nilai = <span class="font-semibold" id="nilai_bobot">0</span></p>
                    </div>

                    <div>
                        <label for="kesimpulan" class="block text-sm font-medium text-gray-700 mb-2">Kesimpulan Umum</label>
                        <textarea name="kesimpulan" id="kesimpulan" placeholder="Masukkan kesimpulan umum dari penilaian..."
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            rows="4"></textarea>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex gap-4 justify-end">
                <button type="reset" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-semibold">
                    Reset Form
                </button>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                    Simpan Penilaian
                </button>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript untuk perhitungan otomatis -->
<script>
    function hitungTotal() {
        let total = 0;
        let kategori123 = 0;
        let kategori45 = 0;
        let kategori610 = 0;
        let kategori11 = 0;

        // Ambil nilai dari setiap kriteria
        for (let i = 1; i <= 11; i++) {
            const radio = document.querySelector(`input[name="kriteria_${i}"]:checked`);
            if (radio) {
                const nilai = parseInt(radio.value);
                total += nilai;

                // Kategorisasi
                if (i <= 3) {
                    kategori123 += nilai;
                } else if (i <= 5) {
                    kategori45 += nilai;
                } else if (i <= 10) {
                    kategori610 += nilai;
                } else {
                    kategori11 += nilai;
                }
            }
        }

        // Update tampilan
        document.getElementById('nilai_kategori_123').textContent = kategori123;
        document.getElementById('nilai_kategori_45').textContent = kategori45;
        document.getElementById('nilai_kategori_610').textContent = kategori610;
        document.getElementById('nilai_kategori_11').textContent = kategori11;
        document.getElementById('total_nilai').textContent = total;

        // Hitung bobot (25%)
        const nilaiBobot = (total * 0.25).toFixed(2);
        document.getElementById('nilai_bobot').textContent = nilaiBobot;

        // Warna indikator berdasarkan nilai
        const totalElement = document.getElementById('total_nilai').parentElement.parentElement;
        if (total >= 80) {
            totalElement.className = 'bg-green-50 border-2 border-green-200 rounded-lg p-4 mb-6';
        } else if (total >= 60) {
            totalElement.className = 'bg-yellow-50 border-2 border-yellow-200 rounded-lg p-4 mb-6';
        } else {
            totalElement.className = 'bg-red-50 border-2 border-red-200 rounded-lg p-4 mb-6';
        }
    }

    // Tambahkan event listener untuk semua radio button
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', hitungTotal);
    });

    // Hitung total saat halaman dimuat
    document.addEventListener('DOMContentLoaded', hitungTotal);
</script>
@endsection
