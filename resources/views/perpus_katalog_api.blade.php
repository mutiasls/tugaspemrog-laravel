<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku E-Perpustakaan Kampus (RESTful API)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 920px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .header-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 12px; }
        h2 { margin: 0; color: #2c3e50; }
        .badge-status { background: #27ae60; color: white; padding: 6px 14px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-error { background: #e74c3c; }
        .alert { display: none; padding: 10px 14px; border-radius: 5px; font-size: 13px; margin-top: 15px; line-height: 1.5; }
        .alert-sukses { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .form-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
        .form-row input { flex: 1; min-width: 150px; padding: 9px; border: 1px solid #ccc; border-radius: 5px; }
        .btn-simpan { background: #3498db; color: white; border: none; padding: 9px 18px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .btn-batal { background: #7f8c8d; color: white; border: none; padding: 9px 14px; border-radius: 5px; font-weight: bold; cursor: pointer; display: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background: #2c3e50; color: white; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .btn-edit { background: #f39c12; color: white; border: none; padding: 6px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer; margin-right: 4px; }
        .btn-hapus { background: #e74c3c; color: white; border: none; padding: 6px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header-row">
            <h2>Katalog Buku E-Perpustakaan Kampus</h2>
            <span class="badge-status" id="indikatorApi">API STATUS: MEMUAT...</span>
        </div>

        <div id="kotakPesan" class="alert"></div>

        <!-- Form Tambah / Ubah Buku (POST & PUT /api/buku) -->
        <form id="formApiBuku" class="form-row">
            <input type="hidden" id="editId">
            <input type="text" id="kode_buku" placeholder="Kode Buku (Contoh: BK-001)" required>
            <input type="text" id="judul_buku" placeholder="Judul Buku" required>
            <input type="text" id="penulis" placeholder="Nama Penulis" required>
            <input type="number" min="0" id="stok" placeholder="Stok" required>
            <button type="submit" class="btn-simpan" id="btnSubmit">+ Simpan Buku</button>
            <button type="button" class="btn-batal" id="btnBatal" onclick="resetFormMode()">Batal</button>
        </form>

        <!-- Tabel Daftar Buku (GET /api/buku) -->
        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi API</th>
                </tr>
            </thead>
            <tbody id="tabelBodyApi">
                <tr><td colspan="5">Memuat data katalog dari endpoint /api/buku...</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        const API_URL = '/api/buku';

        function tampilkanPesan(teks, sukses = true, errors = null) {
            const box = document.getElementById('kotakPesan');
            box.style.display = 'block';
            box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');

            let detailError = '';
            if (errors) {
                const daftar = Object.values(errors).flat().join(' | ');
                detailError = ` (${daftar})`;
            }

            box.innerText = (sukses ? '✓ ' : '✕ ') + teks + detailError;
        }

        // 1. Mengkonsumsi Endpoint GET /api/buku
        async function muatDataBuku() {
            const indikator = document.getElementById('indikatorApi');
            const tbody = document.getElementById('tabelBodyApi');

            try {
                const res = await fetch(API_URL, {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();

                indikator.innerText = `API STATUS: ${res.status} OK`;
                indikator.classList.remove('badge-error');
                tbody.innerHTML = '';

                if (!json.data || json.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5">Belum ada data buku di dalam katalog API.</td></tr>';
                    return;
                }

                json.data.forEach(buku => {
                    const bukuEncoded = encodeURIComponent(JSON.stringify(buku));
                    tbody.innerHTML += `
                        <tr>
                            <td><strong>${buku.kode_buku}</strong></td>
                            <td>${buku.judul_buku}</td>
                            <td>${buku.penulis}</td>
                            <td>${buku.stok} eks</td>
                            <td>
                                <button class="btn-edit" onclick="masukModeEdit('${bukuEncoded}')">Edit (PUT)</button>
                                <button class="btn-hapus" onclick="hapusBukuViaApi(${buku.id})">Hapus (DELETE)</button>
                            </td>
                        </tr>
                    `;
                });
            } catch (err) {
                indikator.innerText = 'API STATUS: ERROR';
                indikator.classList.add('badge-error');
                tbody.innerHTML = '<tr><td colspan="5">Gagal terhubung ke server RESTful API.</td></tr>';
            }
        }

        // 2. Mengkonsumsi Endpoint POST /api/buku atau PUT /api/buku/{id}
        document.getElementById('formApiBuku').addEventListener('submit', async function (e) {
            e.preventDefault();

            const editId = document.getElementById('editId').value;
            const isEdit = editId !== '';
            const url = isEdit ? `${API_URL}/${editId}` : API_URL;
            const method = isEdit ? 'PUT' : 'POST';

            const payload = {
                kode_buku: document.getElementById('kode_buku').value,
                judul_buku: document.getElementById('judul_buku').value,
                penulis: document.getElementById('penulis').value,
                stok: parseInt(document.getElementById('stok').value, 10)
            };

            const res = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const json = await res.json();

            if (res.status === 201 || res.status === 200) {
                tampilkanPesan(json.pesan, true);
                resetFormMode();
                muatDataBuku();
            } else {
                tampilkanPesan(json.pesan, false, json.errors || null);
            }
        });

        function masukModeEdit(bukuEncoded) {
            const buku = JSON.parse(decodeURIComponent(bukuEncoded));
            document.getElementById('editId').value = buku.id;
            document.getElementById('kode_buku').value = buku.kode_buku;
            document.getElementById('judul_buku').value = buku.judul_buku;
            document.getElementById('penulis').value = buku.penulis;
            document.getElementById('stok').value = buku.stok;

            document.getElementById('btnSubmit').innerText = 'Update Buku (PUT)';
            document.getElementById('btnBatal').style.display = 'inline-block';
        }

        function resetFormMode() {
            document.getElementById('formApiBuku').reset();
            document.getElementById('editId').value = '';
            document.getElementById('btnSubmit').innerText = '+ Simpan Buku';
            document.getElementById('btnBatal').style.display = 'none';
        }

        // 3. Mengkonsumsi Endpoint DELETE /api/buku/{id}
        async function hapusBukuViaApi(id) {
            if (!confirm('Yakin ingin menghapus buku ini dari katalog API?')) return;

            const res = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            });

            const json = await res.json();
            tampilkanPesan(json.pesan, res.ok);
            muatDataBuku();
        }

        // Muat data katalog otomatis saat halaman dibuka
        muatDataBuku();
    </script>
</body>
</html>