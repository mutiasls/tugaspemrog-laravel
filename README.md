# Sistem Informasi Web Terpadu (Proyek Praktikum Laravel)

Aplikasi web berbasis framework **Laravel** yang mengintegrasikan berbagai modul pengembangan web modern, mulai dari penanganan kesalahan (*Error Handling & Automated Testing*), pelaporan dokumen (*Export PDF & Excel/CSV*), pengelolaan versi dengan Git, hingga audit keamanan web (*Mitigasi XSS & SQL Injection*).

## Identitas Pembuat
- **Nama Lengkap:** Mutia Salsa Rizkyta
- **NIM:** 231011402279
- **Program Studi:** Teknik Informatika

## Daftar Fitur Utama
1. **Katalog E-Perpustakaan (`/perpus/katalog-api`):** Integrasi tampilan katalog buku berbasis API.
2. **Evaluasi Akademik (`/evaluasi-kuliah`):** Implementasi `try-catch`, `Log::error()`, halaman kustom `404.blade.php`, *debugging* `dd()`, dan *Automated Feature Testing*.
3. **Laporan Keuangan Toko Elektronik (`/laporan-elektronik`):** Filter data kategori, cetak langsung (`@media print`), ekspor PDF (`barryvdh/laravel-dompdf`), dan ekspor Excel/CSV UTF-8 BOM.
4. **Audit Keamanan Web (`/audit-keamanan`):** Pencegahan *SQL Injection* dengan Eloquent Parameter Binding & Whitelist kolom, serta mitigasi *XSS* dengan Blade Auto-Escaping (`{{ }}`) dan proteksi `@csrf`.

## Cara Menjalankan Proyek di Komputer Lokal
1. Clone repositori ini ke folder web server (misal `C:\laragon\www`):
   ```bash
   git clone [https://github.com/mutiasls/tugaspemrog-laravel.git](https://github.com/mutiasls/tugaspemrog-laravel.git)
   cd tugaspemrog-laravel