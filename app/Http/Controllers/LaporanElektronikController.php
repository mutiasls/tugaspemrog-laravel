<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanElektronikController extends Controller
{
    // Data sumber simulasi transaksi keuangan toko elektronik
    private function ambilDataTransaksi($kategori = 'Semua')
    {
        $semua_data = [
            [
                'kode' => 'ELK-001',
                'tanggal' => '2026-12-01',
                'keterangan' => 'Penjualan 2 Unit Laptop ASUS VivoBook 14',
                'kategori' => 'Pemasukan',
                'nominal' => 15000000
            ],
            [
                'kode' => 'ELK-002',
                'tanggal' => '2026-12-02',
                'keterangan' => 'Pembelian Stok Mouse Wireless & Keyboard Mechanical',
                'kategori' => 'Pengeluaran',
                'nominal' => 3250000
            ],
            [
                'kode' => 'ELK-003',
                'tanggal' => '2026-12-03',
                'keterangan' => 'Penjualan 1 Unit Smart TV LED 43 Inch Samsung',
                'kategori' => 'Pemasukan',
                'nominal' => 4850000
            ],
            [
                'kode' => 'ELK-004',
                'tanggal' => '2026-12-04',
                'keterangan' => 'Biaya Listrik Toko & Pengiriman Kurir Elektronik',
                'kategori' => 'Pengeluaran',
                'nominal' => 950000
            ],
            [
                'kode' => 'ELK-005',
                'tanggal' => '2026-12-04',
                'keterangan' => 'Penjualan 3 Unit Monitor Gaming 24 Inch LG',
                'kategori' => 'Pemasukan',
                'nominal' => 5400000
            ]
        ];

        // Saring data jika filter bukan 'Semua'
        if ($kategori !== 'Semua') {
            return array_values(array_filter($semua_data, function ($item) use ($kategori) {
                return $item['kategori'] === $kategori;
            }));
        }

        return $semua_data;
    }

    // Fungsi pembantu untuk menghitung rekap pemasukan, pengeluaran, dan saldo akhir
    private function hitungRekap($transaksi)
    {
        $total_masuk = 0;
        $total_keluar = 0;

        foreach ($transaksi as $item) {
            if ($item['kategori'] === 'Pemasukan') {
                $total_masuk += $item['nominal'];
            } else {
                $total_keluar += $item['nominal'];
            }
        }

        return [
            'total_masuk' => $total_masuk,
            'total_keluar' => $total_keluar,
            'saldo_akhir' => $total_masuk - $total_keluar
        ];
    }

    // 1. Halaman Utama Laporan di Web (/laporan-elektronik)
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        return view('laporan_elektronik_index', [
            'transaksi' => $transaksi,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap
        ]);
    }

    // 2. Export ke Format PDF menggunakan DomPDF (/laporan-elektronik/pdf)
    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $mode = $request->query('mode', 'download'); // 'download' atau 'stream'
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        $pdf = Pdf::loadView('laporan_elektronik_pdf', [
            'transaksi' => $transaksi,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y')
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Elektronik-' . $kategori . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export ke Format Excel / CSV UTF-8 BOM (/laporan-elektronik/excel)
    public function exportExcel(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        $nama_file = 'Laporan-Elektronik-' . $kategori . '-' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($transaksi, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar terbaca rapi di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom (pemisah ';' untuk Excel Regional Setting Indonesia)
            fputcsv($handle, [
                'No',
                'Kode Transaksi',
                'Tanggal',
                'Keterangan Produk / Operasional',
                'Kategori',
                'Nominal (Rp)'
            ], ';');

            // Baris Isi Data
            $no = 1;
            foreach ($transaksi as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode'],
                    $row['tanggal'],
                    $row['keterangan'],
                    $row['kategori'],
                    $row['nominal']
                ], ';');
            }

            // Baris Kosong & Rekapitulasi Total di Bawah Tabel
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL PEMASUKAN PENJUALAN', '', $rekap['total_masuk']], ';');
            fputcsv($handle, ['', '', '', 'TOTAL PENGELUARAN STOK & OPERASIONAL', '', $rekap['total_keluar']], ';');
            fputcsv($handle, ['', '', '', 'SALDO AKHIR KAS TOKO', '', $rekap['saldo_akhir']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}