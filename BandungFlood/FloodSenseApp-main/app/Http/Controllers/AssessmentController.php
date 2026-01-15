<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssessmentController extends Controller
{
    /**
     * Tampilkan form penilaian
     */
    public function index()
    {
        return view('assessment.form-penilaian');
    }

    /**
     * Simpan hasil penilaian
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'penilai_nama' => 'required|string|max:255',
            'penilai_nip' => 'nullable|string|max:50',
            'tanggal_penilaian' => 'required|date',
            'kriteria_1' => 'required|integer|between:0,5',
            'kriteria_1_catatan' => 'nullable|string',
            'kriteria_2' => 'required|integer|between:0,5',
            'kriteria_2_catatan' => 'nullable|string',
            'kriteria_3' => 'required|integer|between:0,5',
            'kriteria_3_catatan' => 'nullable|string',
            'kriteria_4' => 'required|integer|between:0,10',
            'kriteria_4_catatan' => 'nullable|string',
            'kriteria_5' => 'required|integer|between:0,10',
            'kriteria_5_catatan' => 'nullable|string',
            'kriteria_6' => 'required|integer|between:0,10',
            'kriteria_6_catatan' => 'nullable|string',
            'kriteria_7' => 'required|integer|between:0,10',
            'kriteria_7_catatan' => 'nullable|string',
            'kriteria_8' => 'required|integer|between:0,10',
            'kriteria_8_catatan' => 'nullable|string',
            'kriteria_9' => 'required|integer|between:0,10',
            'kriteria_9_catatan' => 'nullable|string',
            'kriteria_10' => 'required|integer|between:0,10',
            'kriteria_10_catatan' => 'nullable|string',
            'kriteria_11' => 'required|integer|between:0,15',
            'kriteria_11_catatan' => 'nullable|string',
            'kesimpulan' => 'nullable|string',
        ]);

        // Hitung total nilai
        $totalNilai = 0;
        for ($i = 1; $i <= 11; $i++) {
            $totalNilai += $validated["kriteria_$i"];
        }

        // Hitung bobot (25%)
        $nilaiBobot = $totalNilai * 0.25;

        // Tambahkan data calculated
        $validated['total_nilai'] = $totalNilai;
        $validated['nilai_bobot'] = $nilaiBobot;
        $validated['timestamp'] = now();

        // Simpan ke file JSON (untuk keperluan logging/arsip)
        $fileName = 'penilaian_' . date('Y-m-d_H-i-s') . '_' . str_slug($validated['penilai_nama']) . '.json';
        Storage::disk('public')->put('penilaian/' . $fileName, json_encode($validated, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Redirect dengan pesan sukses
        return redirect()->route('assessment.show', ['fileName' => $fileName])
            ->with('success', 'Penilaian berhasil disimpan!');
    }

    /**
     * Tampilkan hasil penilaian
     */
    public function show($fileName)
    {
        $filePath = 'penilaian/' . $fileName;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File penilaian tidak ditemukan');
        }

        $data = json_decode(Storage::disk('public')->get($filePath), true);

        return view('assessment.hasil-penilaian', ['data' => $data, 'fileName' => $fileName]);
    }

    /**
     * Download hasil penilaian sebagai PDF
     */
    public function downloadPdf($fileName)
    {
        $filePath = 'penilaian/' . $fileName;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File penilaian tidak ditemukan');
        }

        return Storage::disk('public')->download($filePath);
    }

    /**
     * List semua penilaian
     */
    public function listAssessments()
    {
        $assessments = [];
        $files = Storage::disk('public')->files('penilaian');

        foreach ($files as $file) {
            if (str_ends_with($file, '.json')) {
                $data = json_decode(Storage::disk('public')->get($file), true);
                $assessments[] = [
                    'fileName' => basename($file),
                    'penilai' => $data['penilai_nama'],
                    'tanggal' => $data['tanggal_penilaian'],
                    'total' => $data['total_nilai'],
                    'bobot' => $data['nilai_bobot'],
                ];
            }
        }

        return view('assessment.list-penilaian', ['assessments' => $assessments]);
    }
}
