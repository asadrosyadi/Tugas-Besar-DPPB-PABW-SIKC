<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk menyimpan data penilaian program
 *
 * @property int $id
 * @property string $penilai_nama Nama penilai
 * @property string $penilai_nip NIP/NIK penilai
 * @property date $tanggal_penilaian Tanggal pelaksanaan penilaian
 * @property integer $kriteria_1 Nilai UML sesuai requirement
 * @property string $kriteria_1_catatan Catatan untuk kriteria 1
 * @property integer $kriteria_2 Nilai Use Case, Class, Sequence, dsb
 * @property string $kriteria_2_catatan Catatan untuk kriteria 2
 * @property integer $kriteria_3 Nilai Notasi benar, hubungan konsisten
 * @property string $kriteria_3_catatan Catatan untuk kriteria 3
 * @property integer $kriteria_4 Nilai Fitur berjalan sesuai spesifikasi
 * @property string $kriteria_4_catatan Catatan untuk kriteria 4
 * @property integer $kriteria_5 Nilai Struktur rapi, modular, efisien
 * @property string $kriteria_5_catatan Catatan untuk kriteria 5
 * @property integer $kriteria_6 Nilai Memisahkan Layout
 * @property string $kriteria_6_catatan Catatan untuk kriteria 6
 * @property integer $kriteria_7 Nilai Model asynchronous
 * @property string $kriteria_7_catatan Catatan untuk kriteria 7
 * @property integer $kriteria_8 Nilai HMVC
 * @property string $kriteria_8_catatan Catatan untuk kriteria 8
 * @property integer $kriteria_9 Nilai RESTful API
 * @property string $kriteria_9_catatan Catatan untuk kriteria 9
 * @property integer $kriteria_10 Nilai Multi Autentikasi & Role
 * @property string $kriteria_10_catatan Catatan untuk kriteria 10
 * @property integer $kriteria_11 Nilai Integrasi Materi Tambahan
 * @property string $kriteria_11_catatan Catatan untuk kriteria 11
 * @property integer $total_nilai Total nilai penilaian
 * @property decimal $nilai_bobot Nilai dengan bobot 25%
 * @property text $kesimpulan Kesimpulan umum penilaian
 * @property timestamp $created_at
 * @property timestamp $updated_at
 */
class Assessment extends Model
{
    use HasFactory;

    protected $table = 'assessments';

    protected $fillable = [
        'penilai_nama',
        'penilai_nip',
        'tanggal_penilaian',
        'kriteria_1', 'kriteria_1_catatan',
        'kriteria_2', 'kriteria_2_catatan',
        'kriteria_3', 'kriteria_3_catatan',
        'kriteria_4', 'kriteria_4_catatan',
        'kriteria_5', 'kriteria_5_catatan',
        'kriteria_6', 'kriteria_6_catatan',
        'kriteria_7', 'kriteria_7_catatan',
        'kriteria_8', 'kriteria_8_catatan',
        'kriteria_9', 'kriteria_9_catatan',
        'kriteria_10', 'kriteria_10_catatan',
        'kriteria_11', 'kriteria_11_catatan',
        'total_nilai',
        'nilai_bobot',
        'kesimpulan',
    ];

    protected $casts = [
        'tanggal_penilaian' => 'date',
        'total_nilai' => 'integer',
        'nilai_bobot' => 'decimal:2',
    ];

    /**
     * Hitung total nilai dari semua kriteria
     */
    public function calculateTotal()
    {
        $total = 0;
        for ($i = 1; $i <= 11; $i++) {
            $total += $this->{"kriteria_$i"} ?? 0;
        }
        return $total;
    }

    /**
     * Hitung nilai bobot (25%)
     */
    public function calculateBobot($total = null)
    {
        if ($total === null) {
            $total = $this->calculateTotal();
        }
        return $total * 0.25;
    }

    /**
     * Dapatkan kategori nilai berdasarkan total
     */
    public function getGrade()
    {
        $total = $this->total_nilai;

        if ($total >= 90) return 'A';
        if ($total >= 80) return 'B';
        if ($total >= 70) return 'C';
        if ($total >= 60) return 'D';
        return 'E';
    }

    /**
     * Dapatkan status penilaian
     */
    public function getStatus()
    {
        $total = $this->total_nilai;

        if ($total >= 90) return 'Sempurna/Excellent';
        if ($total >= 80) return 'Sangat Baik/Very Good';
        if ($total >= 70) return 'Baik/Good';
        if ($total >= 60) return 'Cukup/Satisfactory';
        return 'Kurang/Insufficient';
    }

    /**
     * Dapatkan ringkasan kategori penilaian
     */
    public function getSummaryCategoryValues()
    {
        return [
            'kategori_1_3' => ($this->kriteria_1 ?? 0) + ($this->kriteria_2 ?? 0) + ($this->kriteria_3 ?? 0),
            'kategori_4_5' => ($this->kriteria_4 ?? 0) + ($this->kriteria_5 ?? 0),
            'kategori_6_10' => ($this->kriteria_6 ?? 0) + ($this->kriteria_7 ?? 0) + ($this->kriteria_8 ?? 0) + ($this->kriteria_9 ?? 0) + ($this->kriteria_10 ?? 0),
            'kategori_11' => $this->kriteria_11 ?? 0,
        ];
    }
}
