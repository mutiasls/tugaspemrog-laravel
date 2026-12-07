<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Evaluasi Kehadiran & Nilai Akhir Mahasiswa</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; padding: 30px; }
        .container { max-width: 920px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #1a5276; margin-top: 0; border-bottom: 2px solid #2980b9; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #1a5276; color: white; }
        .btn { padding: 6px 12px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 5px; }
        .btn-debug { background: #8e44ad; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Panel Simulasi Evaluasi Kehadiran & Nilai Akhir</h2>
        <p>Pilih mahasiswa untuk menguji perhitungan nilai akhir, validasi kehadiran minimal 75%, serta debugging:</p>

        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Kehadiran</th>
                    <th>Tugas / UTS / UAS</th>
                    <th>Aksi Uji Coba</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mahasiswa as $nim => $item)
                <tr>
                    <td><b>{{ $nim }}</b></td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['jumlah_hadir'] }} / {{ $item['total_pertemuan'] }} Pertemuan</td>
                    <td>{{ $item['nilai_tugas'] }} / {{ $item['nilai_uts'] }} / {{ $item['nilai_uas'] }}</td>
                    <td>
                        <a href="{{ url('/evaluasi-kuliah/cek/' . $nim) }}" class="btn">Evaluasi Nilai</a>
                        <a href="{{ url('/evaluasi-kuliah/cek/' . $nim . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin-top: 20px; font-size: 14px;">
            <b>Uji Error 404:</b>
            <a href="{{ url('/evaluasi-kuliah/cek/88888888') }}">Klik di sini untuk menguji NIM yang tidak terdaftar (88888888)</a>
        </p>
    </div>
</body>
</html>