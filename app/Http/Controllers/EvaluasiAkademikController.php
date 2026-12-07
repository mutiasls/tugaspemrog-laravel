<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EvaluasiAkademikController extends Controller
{
    private $data_perkuliahan = [
        '2510115001' => [
            'nama' => 'Ahmad Fauzi',
            'matkul' => 'Pemrograman Web Lanjut',
            'total_pertemuan' => 16,
            'jumlah_hadir' => 14, // 87.50% (Memenuhi syarat)
            'nilai_tugas' => 85,
            'nilai_uts' => 80,
            'nilai_uas' => 90
        ],
        '2510115002' => [
            'nama' => 'Nadia Putri',
            'matkul' => 'Pemrograman Web Lanjut',
            'total_pertemuan' => 16,
            'jumlah_hadir' => 10, // 62.50% (Di bawah syarat minimal 75%)
            'nilai_tugas' => 82,
            'nilai_uts' => 78,
            'nilai_uas' => 85
        ],
        '2510115003' => [
            'nama' => 'Bagas Saputra (Kelas Baru)',
            'matkul' => 'Pemrograman Web Lanjut',
            'total_pertemuan' => 0, // Simulasi pembagian dengan nol
            'jumlah_hadir' => 0,
            'nilai_tugas' => 0,
            'nilai_uts' => 0,
            'nilai_uas' => 0
        ]
    ];

    public function index()
    {
        return view('evaluasi_index', [
            'mahasiswa' => $this->data_perkuliahan
        ]);
    }

    public function prosesEvaluasi(Request $request, $nim)
    {
        // 1. Validasi keberadaan NIM (Trigger HTTP 404 Custom)
        if (!isset($this->data_perkuliahan[$nim])) {
            Log::warning("Percobaan akses NIM tidak terdaftar pada evaluasi kuliah: {$nim}");
            abort(404, "Mahasiswa dengan NIM {$nim} tidak ditemukan pada data perkuliahan.");
        }

        $mhs = $this->data_perkuliahan[$nim];

        // 2. Fitur Debugging dengan dd() melalui parameter ?debug=1
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Inspeksi data mentah presensi & nilai mahasiswa',
                'nim' => $nim,
                'data_perkuliahan' => $mhs
            ]);
        }

        // 3. Penanganan Error Perhitungan Kehadiran & Nilai Akhir dengan Try-Catch
        try {
            if ($mhs['total_pertemuan'] <= 0) {
                throw new \Exception("Total pertemuan bernilai 0. Tidak dapat menghitung persentase kehadiran karena perkuliahan belum dimulai.");
            }

            $persen_hadir = ($mhs['jumlah_hadir'] / $mhs['total_pertemuan']) * 100;

            if ($persen_hadir < 75) {
                $format_hadir = number_format($persen_hadir, 2);
                throw new \Exception("Persentase kehadiran hanya {$format_hadir}% (di bawah batas minimal 75%). Mahasiswa tidak memenuhi syarat kelulusan UAS.");
            }

            // Bobot: Tugas 20%, UTS 30%, UAS 50%
            $nilai_akhir = ($mhs['nilai_tugas'] * 0.20) + ($mhs['nilai_uts'] * 0.30) + ($mhs['nilai_uas'] * 0.50);

            if ($nilai_akhir >= 85) {
                $grade = 'A';
            } elseif ($nilai_akhir >= 75) {
                $grade = 'B';
            } elseif ($nilai_akhir >= 65) {
                $grade = 'C';
            } else {
                $grade = 'D';
            }

            Log::info("Evaluasi nilai akhir berhasil untuk NIM: {$nim}", [
                'persen_hadir' => $persen_hadir,
                'nilai_akhir' => $nilai_akhir,
                'grade' => $grade
            ]);

            return view('evaluasi_hasil', [
                'nim' => $nim,
                'mhs' => $mhs,
                'persen_hadir' => number_format($persen_hadir, 2),
                'nilai_akhir' => number_format($nilai_akhir, 2),
                'grade' => $grade,
                'pesan_error' => null
            ]);

        } catch (\Throwable $e) {
            Log::error("Gagal mengevaluasi nilai NIM {$nim}: " . $e->getMessage(), [
                'file' => $e->getFile(),
                'baris' => $e->getLine()
            ]);

            return view('evaluasi_hasil', [
                'nim' => $nim,
                'mhs' => $mhs,
                'persen_hadir' => '0.00',
                'nilai_akhir' => '0.00',
                'grade' => '-',
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}