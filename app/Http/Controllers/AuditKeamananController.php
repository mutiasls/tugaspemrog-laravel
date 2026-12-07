<?php

// Audit Keamanan Web (Tugas 19.5): Terverifikasi Anti-XSS & Anti-SQL Injection
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Diskusi;

class AuditKeamananController extends Controller
{
    public function index(Request $request)
    {
        // Mengisi 3 data awal secara otomatis & aman jika tabel masih kosong
        if (Mahasiswa::count() === 0) {
            $dataAwal = [
                ['nim' => 'MHS-001', 'nama' => 'Rizky Pratama', 'email' => 'rizky@kampus.ac.id', 'status' => 'Aktif'],
                ['nim' => 'MHS-002', 'nama' => 'Siti Nabila', 'email' => 'siti@kampus.ac.id', 'status' => 'Aktif'],
                ['nim' => 'MHS-003', 'nama' => 'Budi Hartono', 'email' => 'budi@kampus.ac.id', 'status' => 'Aktif'],
            ];

            foreach ($dataAwal as $row) {
                Mahasiswa::firstOrCreate(['nim' => $row['nim']], $row);
            }
        }

        // 1. WHITELIST KOLOM PENGURUTAN (Mencegah SQLi pada nama kolom dinamis)
        $kolomDiizinkan = ['nim', 'nama'];
        $sortInput = $request->query('sort', 'nim');
        $sort = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'nim';

        // 2. PENCARIAN AMAN ANTI-SQL INJECTION (Eloquent ORM Parameter Binding)
        $keyword = $request->query('q');
        $query = Mahasiswa::query();

        if (!empty($keyword)) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('nim', 'like', '%' . $keyword . '%')
                         ->orWhere('nama', 'like', '%' . $keyword . '%');
            });
        }

        $mahasiswa = $query->orderBy($sort, 'asc')->get();

        // 3. Mengambil daftar diskusi terbaru
        $diskusi = Diskusi::latest()->get();

        return view('audit_keamanan', [
            'mahasiswa' => $mahasiswa,
            'diskusi' => $diskusi,
            'keyword' => $keyword,
            'sort' => $sort,
        ]);
    }

    public function simpanDiskusi(Request $request)
    {
        // Validasi input ketat di sisi server sebelum menyimpan
        $validated = $request->validate([
            'pengirim' => 'required|string|max:60',
            'isi_diskusi' => 'required|string|max:300',
        ]);

        // Menyimpan hanya data yang lolos validasi (Anti Mass Assignment)
        Diskusi::create($validated);

        return redirect('/audit-keamanan')
            ->with('sukses', 'Pesan diskusi berhasil disimpan dan ditampilkan aman dengan Blade Escaping!');
    }
}