<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Keamanan Web - XSS &amp; SQL Injection</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 24px; color: #1e293b; }
        .banner { max-width: 1080px; margin: 0 auto 20px; background: #1b365d; color: #fff; padding: 16px 22px; border-radius: 8px; }
        .grid { display: flex; gap: 20px; max-width: 1080px; margin: auto; flex-wrap: wrap; align-items: flex-start; }
        .card { flex: 1; min-width: 320px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h3 { margin-top: 0; color: #1b365d; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
        input, select, textarea { width: 100%; padding: 8px; margin: 6px 0 12px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
        button { background: #1b365d; color: #fff; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; font-size: 14px; }
        th { background: #1b365d; color: #fff; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 5px; margin-bottom: 12px; font-size: 14px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 12px; font-size: 14px; }
        .komen { background: #f8fafc; border: 1px solid #cbd5e1; padding: 10px; border-radius: 6px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="banner">
        <h2 style="margin:0;">Audit Pengujian Keamanan Web Laravel (Anti-XSS &amp; Anti-SQL Injection)</h2>
    </div>

    <div class="grid">
        <!-- PANEL 1: PENCARIAN ANTI-SQL INJECTION -->
        <div class="card">
            <h3>1. Pencarian Mahasiswa (Eloquent Parameter Binding)</h3>
            <form method="GET" action="{{ url('/audit-keamanan') }}">
                <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari NIM/Nama (Coba: ' OR '1'='1)">
                <select name="sort">
                    <option value="nim" {{ $sort === 'nim' ? 'selected' : '' }}>Urutkan: NIM Mahasiswa</option>
                    <option value="nama" {{ $sort === 'nama' ? 'selected' : '' }}>Urutkan: Nama Mahasiswa</option>
                </select>
                <button type="submit">Cari Data</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Email Kampus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswa as $m)
                        <tr>
                            <td>{{ $m->nim }}</td>
                            <td>{{ $m->nama }}</td>
                            <td>{{ $m->email }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Data tidak ditemukan (Payload SQLi berhasil ditangkal).</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PANEL 2: FORUM DISKUSI ANTI-XSS -->
        <div class="card">
            <h3>2. Forum Diskusi (Blade &#123;&#123; &#125;&#125; &amp; Proteksi CSRF)</h3>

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

            <form method="POST" action="{{ url('/audit-keamanan/diskusi') }}">
                @csrf
                <input type="text" name="pengirim" value="{{ old('pengirim') }}" placeholder="Nama Pengirim" required>
                <textarea name="isi_diskusi" rows="3" placeholder="Coba payload: <script>alert('XSS')</script>" required>{{ old('isi_diskusi') }}</textarea>
                <button type="submit">Kirim Diskusi</button>
            </form>

            @foreach ($diskusi as $d)
                <div class="komen">
                    <b>{{ $d->pengirim }}</b><br>
                    {{-- AMAN: Blade {{ }} otomatis melakukan HTML Entity Escaping --}}
                    {{ $d->isi_diskusi }}
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>