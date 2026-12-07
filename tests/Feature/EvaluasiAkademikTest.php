<?php

namespace Tests\Feature;

use Tests\TestCase;

class EvaluasiAkademikTest extends TestCase
{
    // 1. Uji Skenario Normal (Positive Test - Halaman Utama)
    public function test_halaman_utama_evaluasi_kuliah_dapat_diakses(): void
    {
        $response = $this->get('/evaluasi-kuliah');

        $response->assertStatus(200);
        $response->assertSee('Panel Simulasi Evaluasi Kehadiran & Nilai Akhir');
        $response->assertSee('Ahmad Fauzi');
    }

    // 2. Uji Skenario Normal (Positive Test - Perhitungan Kehadiran & Nilai Akhir Akurat)
    public function test_perhitungan_kehadiran_dan_nilai_akhir_akurat(): void
    {
        $response = $this->get('/evaluasi-kuliah/cek/2510115001');

        $response->assertStatus(200);
        $response->assertSee('87.50%');
        $response->assertSee('86.00');
        $response->assertSee('Nilai Huruf (Grade): A (LULUS)');
    }

    // 3. Uji Skenario Penanganan Error (Exception Test - Kehadiran < 75% & Pertemuan 0)
    public function test_error_handling_kehadiran_kurang_dan_pertemuan_nol(): void
    {
        // Skenario kehadiran di bawah 75% (Nadia Putri - 62.50%)
        $responseKurang = $this->get('/evaluasi-kuliah/cek/2510115002');
        $responseKurang->assertStatus(200);
        $responseKurang->assertSee('di bawah batas minimal 75%');

        // Skenario total pertemuan bernilai 0 (Bagas Saputra)
        $responseNol = $this->get('/evaluasi-kuliah/cek/2510115003');
        $responseNol->assertStatus(200);
        $responseNol->assertSee('Total pertemuan bernilai 0');
    }

    // 4. Uji Skenario Data Tidak Ditemukan (Negative Test - NIM Palsu)
    public function test_nim_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->get('/evaluasi-kuliah/cek/88888888');

        $response->assertStatus(404);
    }
}