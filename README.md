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

<<<<<<< HEAD
## Cara Menjalankan Proyek di Komputer Lokal
1. Clone repositori ini ke folder web server (misal `C:\laragon\www`):
   ```bash
   git clone [https://github.com/mutiasls/tugaspemrog-laravel.git](https://github.com/mutiasls/tugaspemrog-laravel.git)
   cd tugaspemrog-laravel
=======
- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

**Status Proyek:** Selesai Uji Coba & Audit Keamanan
>>>>>>> fitur-update-dokumentasi
