<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Tugas Pemrograman Web - Laravel</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; color: #1e293b; }
        .container { max-width: 780px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; color: #1b365d; border-bottom: 3px solid #2980b9; padding-bottom: 10px; }
        .menu-list { list-style: none; padding: 0; margin-top: 20px; }
        .menu-list li { margin-bottom: 12px; }
        .menu-list a { display: block; padding: 14px 18px; background: #f8fafc; border: 1px solid #cbd5e1; border-left: 5px solid #1b365d; border-radius: 6px; text-decoration: none; color: #1b365d; font-weight: bold; }
        .menu-list a:hover { background: #eef6ff; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Portal Aplikasi Web Laravel (Mutia Salsa Rizkyta)</h1>
        <p>Daftar modul praktikum dan tugas mandiri yang terintegrasi dalam proyek ini:</p>
        <ul class="menu-list">
            <li><a href="{{ url('/perpus/katalog-api') }}">1. Katalog Buku E-Perpustakaan (API)</a></li>
            <li><a href="{{ url('/evaluasi-kuliah') }}">2. Pertemuan 16 — Evaluasi Kehadiran &amp; Nilai Akhir</a></li>
            <li><a href="{{ url('/laporan-elektronik') }}">3. Pertemuan 17 — Laporan Keuangan Toko Elektronik (PDF &amp; Excel)</a></li>
            <li><a href="{{ url('/lab-keamanan') }}">4. Pertemuan 19 (Latihan) — Lab Keamanan Web</a></li>
            <li><a href="{{ url('/audit-keamanan') }}">5. Pertemuan 19 (Tugas 19.5) — Audit Keamanan Web (XSS &amp; SQLi)</a></li>
        </ul>
    </div>
</body>
</html>