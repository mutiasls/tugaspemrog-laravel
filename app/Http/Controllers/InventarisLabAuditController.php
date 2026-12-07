<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InventarisLab;
use App\Models\CatatanPraktikum;

class InventarisLabAuditController extends Controller
{
    public function index(Request $request)
    {
        // Isi 3 data inventaris laboratorium awal secara aman jika tabel masih kosong
        if (InventarisLab::count() === 0) {
            $dataAwal = [
                [
                    'kode_alat' => 'LAB-PC01',
                    'nama_perangkat' => 'PC Workstation Core i7 RAM 16GB',
                    'lokasi_ruang' => 'Lab Rekayasa Perangkat Lunak',
                    'kondisi' => 'Baik'
                ],
                [
                    'kode_alat' => 'LAB-RTR02',
                    'nama_perangkat' => 'Router Mikrotik RB4011iGS+',
                    'lokasi_ruang' => 'Lab Jaringan Komputer',
                    'kondisi' => 'Baik'
                ],
                [
                    'kode_alat' => 'LAB-OSC03',
                    'nama_perangkat' => 'Digital Storage Oscilloscope Rigol',
                    'lokasi_ruang' => 'Lab Sistem Tertanam',
                    'kondisi' => 'Perbaikan'
                ],
            ];

            foreach ($dataAwal as $row) {
                InventarisLab::firstOrCreate(['kode_alat' => $row['kode_alat']], $row);
            }
        }

        // 1. VALIDASI INPUT PENCARIAN & FILTER DI SERVER
        $request->validate([
            'q' => 'nullable|string|max:50',
            'ruang' => 'nullable|string|max:60',
        ]);

        // 2. WHITELIST KOLOM PENGURUTAN (Mencegah SQL Injection pada orderBy)
        $kolomDiizinkan = ['kode_alat', 'nama_perangkat', 'lokasi_ruang'];
        $sortInput = $request->query('sort', 'kode_alat');
        $sort = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'kode_alat';

        // 3. PENCARIAN & FILTER AMAN ANTI-SQL INJECTION (Eloquent Parameter Binding)
        $keyword = $request->query('q');
        $ruang = $request->query('ruang');
        $query = InventarisLab::query();

        if (!empty($keyword)) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('kode_alat', 'like', '%' . $keyword . '%')
                         ->orWhere('nama_perangkat', 'like', '%' . $keyword . '%');
            });
        }

        if (!empty($ruang)) {
            $query->where('lokasi_ruang', $ruang);
        }

        $inventaris = $query->orderBy($sort, 'asc')->get();
        $catatan = CatatanPraktikum::latest()->get();

        return view('audit_inventaris_lab', [
            'inventaris' => $inventaris,
            'catatan' => $catatan,
            'keyword' => $keyword,
            'ruang' => $ruang,
            'sort' => $sort,
        ]);
    }

    public function simpanCatatan(Request $request)
    {
        // Validasi ketat server-side + validasi protokol URL (Anti-XSS & Anti-Mass Assignment)
        $validated = $request->validate([
            'nim_praktikan' => 'required|string|max:20',
            'nama_praktikan' => 'required|string|max:60',
            'tautan_dokumentasi' => 'nullable|url:http,https|max:200',
            'laporan_kendala' => 'required|string|max:300',
        ]);

        CatatanPraktikum::create($validated);

        return redirect('/inventaris-lab')
            ->with('sukses', 'Logbook kendala praktikum berhasil disimpan dan diamankan dengan Blade Escaping!');
    }
}