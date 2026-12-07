<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Evaluasi Kuliah - {{ $mhs['nama'] }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; padding: 40px; }
        .card { max-width: 560px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1a5276; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 15px; border-radius: 5px; margin-top: 15px; }
        .btn { display: inline-block; margin-top: 20px; padding: 8px 16px; background: #1a5276; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Hasil Evaluasi Kelulusan Mata Kuliah</h2>

        @if ($pesan_error)
            <div class="alert-error">
                <b>Peringatan Sistem (Tertangkap Blok Try-Catch):</b><br>
                {{ $pesan_error }}
            </div>
        @endif

        <p><b>NIM:</b> {{ $nim }}</p>
        <p><b>Nama Mahasiswa:</b> {{ $mhs['nama'] }}</p>
        <p><b>Mata Kuliah:</b> {{ $mhs['matkul'] }}</p>
        <p><b>Rekap Kehadiran:</b> {{ $mhs['jumlah_hadir'] }} dari {{ $mhs['total_pertemuan'] }} pertemuan</p>

        @if (!$pesan_error)
            <div class="alert-sukses">
                Persentase Kehadiran: <b>{{ $persen_hadir }}%</b> <br>
                Nilai Akhir Angka: <b>{{ $nilai_akhir }}</b> <br>
                <b>Nilai Huruf (Grade): {{ $grade }} (LULUS)</b>
            </div>
        @endif

        <a href="{{ url('/evaluasi-kuliah') }}" class="btn">&laquo; Kembali ke Panel Evaluasi</a>
    </div>
</body>
</html>