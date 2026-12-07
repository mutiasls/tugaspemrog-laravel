<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Keamanan - Sistem Inventaris &amp; Logbook Laboratorium</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f6; padding: 24px; color: #1e293b; }
        .wrapper { max-width: 1020px; margin: auto; }
        .header { background: #0f4c81; color: #fff; padding: 18px 24px; border-radius: 8px; margin-bottom: 20px; }
        .section { background: #fff; padding: 22px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); margin-bottom: 22px; }
        h3 { margin-top: 0; color: #0f4c81; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
        .filter-bar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
        .filter-bar input, .filter-bar select { flex: 1; min-width: 180px; padding: 9px; border: 1px solid #cbd5e1; border-radius: 5px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .form-grid .full { grid-column: 1 / -1; }
        input, select, textarea { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
        button { background: #0f4c81; color: #fff; border: none; padding: 9px 18px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 9px 10px; text-align: left; font-size: 14px; }
        th { background: #0f4c81; color: #fff; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; color: #fff; }
        .bg-baik { background: #16a34a; }
        .bg-perbaikan { background: #dc2626; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 5px; margin-bottom: 12px; font-size: 14px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 12px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h2 style="margin:0;">Sistem Inventaris &amp; Logbook Laboratorium Terpadu</h2>
            <p style="margin:6px 0 0; font-size:13px; opacity:0.9;">Audit Mitigasi Keamanan Web: Eloquent Parameter Binding, Whitelist Kolom, CSRF &amp; Blade Auto-Escaping</p>
        </div>

        <!-- BAGIAN 1: PENCARIAN & FILTER INVENTARIS ALAT LAB (ANTI-SQL INJECTION) -->
        <div class="section">
            <h3>1. Pencarian &amp; Filter Perangkat Laboratorium</h3>
            <form method="GET" action="{{ url('/inventaris-lab') }}" class="filter-bar">
                <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari Kode/Nama Alat (Uji SQLi: ' OR '1'='1)">
                <select name="ruang">
                    <option value="">-- Semua Ruang Lab --</option>
                    <option value="Lab Rekayasa Perangkat Lunak" {{ $ruang === 'Lab Rekayasa Perangkat Lunak' ? 'selected' : '' }}>Lab Rekayasa Perangkat Lunak</option>
                    <option value="Lab Jaringan Komputer" {{ $ruang === 'Lab Jaringan Komputer' ? 'selected' : '' }}>Lab Jaringan Komputer</option>
                    <option value="Lab Sistem Tertanam" {{ $ruang === 'Lab Sistem Tertanam' ? 'selected' : '' }}>Lab Sistem Tertanam</option>
                </select>
                <select name="sort">
                    <option value="kode_alat" {{ $sort === 'kode_alat' ? 'selected' : '' }}>Urut: Kode Alat</option>
                    <option value="nama_perangkat" {{ $sort === 'nama_perangkat' ? 'selected' : '' }}>Urut: Nama Perangkat</option>
                    <option value="lokasi_ruang" {{ $sort === 'lokasi_ruang' ? 'selected' : '' }}>Urut: Lokasi Ruang</option>
                </select>
                <button type="submit">Cari &amp; Filter</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Kode Alat</th>
                        <th>Nama Perangkat</th>
                        <th>Lokasi Ruang</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inventaris as $alat)
                        <tr>
                            <td><b>{{ $alat->kode_alat }}</b></td>
                            <td>{{ $alat->nama_perangkat }}</td>
                            <td>{{ $alat->lokasi_ruang }}</td>
                            <td>
                                @if ($alat->kondisi === 'Baik')
                                    <span class="badge bg-baik">Baik</span>
                                @else
                                    <span class="badge bg-perbaikan">{{ $alat->kondisi }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Data perangkat tidak ditemukan (Payload SQL Injection berhasil ditangkal).</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- BAGIAN 2: LOGBOOK & LAPORAN KENDALA PRAKTIKUM (ANTI-XSS & CSRF) -->
        <div class="section">
            <h3>2. Input &amp; Riwayat Logbook Kendala Alat Praktikum</h3>

            @if (session('sukses'))
                <div class="alert-ok">{{ session('sukses') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-err">
                    @foreach ($errors->all() as $err)
                        <div>- {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ url('/inventaris-lab/catatan') }}" class="form-grid">
                @csrf
                <div>
                    <input type="text" name="nim_praktikan" value="{{ old('nim_praktikan') }}" placeholder="NIM Praktikan" required>
                </div>
                <div>
                    <input type="text" name="nama_praktikan" value="{{ old('nama_praktikan') }}" placeholder="Nama Praktikan" required>
                </div>
                <div class="full">
                    <input type="text" name="tautan_dokumentasi" value="{{ old('tautan_dokumentasi') }}" placeholder="Tautan Bukti Foto/Log (Opsional, wajib awalan http:// atau https://)">
                </div>
                <div class="full">
                    <textarea name="laporan_kendala" rows="3" placeholder="Tulis kendala perangkat lab (Uji XSS: <script>alert('XSS')</script>)" required>{{ old('laporan_kendala') }}</textarea>
                </div>
                <div class="full">
                    <button type="submit">Simpan Laporan Logbook</button>
                </div>
            </form>

            <table style="margin-top: 18px;">
                <thead>
                    <tr>
                        <th style="width: 24%;">Praktikan</th>
                        <th>Catatan Kendala Alat (Auto-Escaped)</th>
                        <th style="width: 18%;">Dokumentasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($catatan as $c)
                        <tr>
                            <td>
                                <b>{{ $c->nama_praktikan }}</b><br>
                                <small>NIM: {{ $c->nim_praktikan }}</small>
                            </td>
                            {{-- AMAN: Sintaks {{ }} otomatis menjalankan htmlspecialchars() --}}
                            <td>{{ $c->laporan_kendala }}</td>
                            <td>
                                @if ($c->tautan_dokumentasi)
                                    <a href="{{ $c->tautan_dokumentasi }}" target="_blank" rel="noopener noreferrer">Buka Tautan</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Belum ada catatan kendala praktikum yang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>