<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Data Mahasiswa Tidak Ditemukan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; text-align: center; padding-top: 80px; color: #333; }
        .error-card { max-width: 520px; margin: auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #c0392b; }
        h1 { font-size: 64px; margin: 0; color: #c0392b; }
        h3 { margin-top: 10px; color: #1a252f; }
        p { color: #555; line-height: 1.6; }
        .pesan-khusus { background: #fdecea; color: #b03a2e; padding: 12px; border-radius: 6px; font-weight: bold; margin: 15px 0; }
        .btn { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #1a5276; color: white; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="error-card">
        <h1>404</h1>
        <h3>Data Akademik Tidak Ditemukan</h3>

        @if ($exception->getMessage())
            <div class="pesan-khusus">
                Detail: {{ $exception->getMessage() }}
            </div>
        @else
            <p>Halaman atau data perkuliahan yang kamu cari tidak tersedia di sistem.</p>
        @endif

        <a href="{{ url('/evaluasi-kuliah') }}" class="btn">&laquo; Kembali ke Panel Evaluasi Kuliah</a>
    </div>
</body>
</html>