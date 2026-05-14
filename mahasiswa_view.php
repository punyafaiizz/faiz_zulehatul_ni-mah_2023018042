<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - CRUD AJAX</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 30px; }
        h2 { color: #1F3864; margin-bottom: 20px; }
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .form-row { display: flex; gap: 12px; flex-wrap: wrap; }
        input[type="text"] {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border 0.2s;
        }
        input[type="text"]:focus { border-color: #2E74B5; }
        button {
            padding: 10px 22px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }
        #btnSimpan { background: #1F3864; color: #fff; }
        #btnSimpan:hover { background: #2E74B5; }
        .btn-hapus { background: #ef4444; color: #fff; padding: 6px 14px; font-size: 12px; }
        .btn-hapus:hover { background: #dc2626; }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #1F3864;
            color: #fff;
            padding: 12px 14px;
            text-align: left;
            font-size: 14px;
        }
        td { padding: 11px 14px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        tr:hover td { background: #EEF2FF; }
        #loading { color: #6b7280; font-style: italic; padding: 16px 14px; }
        .alert {
            padding: 10px 16px;
            border-radius: 6px;
            margin-bottom: 12px;
            font-size: 13px;
            display: none;
        }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    </style>
</head>
<body>

<h2>&#127979; Data Mahasiswa</h2>

<!-- Form Input -->
<div class="card">
    <h3 style="margin-bottom:16px; color:#374151; font-size:15px;">Tambah Data Mahasiswa</h3>
    <div id="alertBox" class="alert"></div>
    <div class="form-row">
        <input type="text" id="nama"  placeholder="Nama Mahasiswa">
        <input type="text" id="prodi" placeholder="Program Studi">
        <button id="btnSimpan">+ Simpan</button>
    </div>
</div>

<!-- Tabel Data -->
<div class="card">
    <h3 style="margin-bottom:16px; color:#374151; font-size:15px;">Daftar Mahasiswa</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Program Studi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tbody">
            <tr><td colspan="4" id="loading">Memuat data...</td></tr>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // PERBAIKAN 2: Gunakan base_url() dari CodeIgniter, bukan hardcoded localhost
    var BASE_URL = '<?= base_url() ?>';

    $(document).ready(function () {

        // Panggil loadData saat halaman siap
        loadData();

        // =====================
        // Fungsi: Tampilkan Data
        // =====================
        function loadData() {
            $.ajax({
                url: BASE_URL + 'mahasiswa/getData', // PERBAIKAN 2: URL dinamis
                method: 'GET',
                dataType: 'json',
                success: function (response) {
                    var html = '';
                    if (response.length === 0) {
                        html = '<tr><td colspan="4" style="color:#6b7280; font-style:italic;">Belum ada data.</td></tr>';
                    } else {
                        response.forEach(function (row) {
                            html += '<tr>';
                            html += '<td>' + row.id + '</td>';
                            html += '<td>' + row.nama + '</td>';
                            html += '<td>' + row.prodi + '</td>';
                            html += '<td><button class="btn-hapus" onclick="hapusData(' + row.id + ')">Hapus</button></td>';
                            html += '</tr>';
                        });
                    }
                    $('#tbody').html(html);
                },
                error: function (xhr) {
                    console.error('Error loadData:', xhr.responseText);
                    $('#tbody').html('<tr><td colspan="4" style="color:red;">Gagal memuat data.</td></tr>');
                }
            });
        }

        // =====================
        // Fungsi: Simpan Data
        // =====================
        $('#btnSimpan').click(function () {
            var nama  = $('#nama').val().trim();
            var prodi = $('#prodi').val().trim();

            if (!nama || !prodi) {
                showAlert('Nama dan Program Studi wajib diisi!', 'error');
                return;
            }

            $.ajax({
                url: BASE_URL + 'mahasiswa/simpan', // PERBAIKAN 2: URL dinamis
                method: 'POST',
                data: { nama: nama, prodi: prodi },
                dataType: 'json',
                success: function (res) {
                    if (res.status === 'success') {
                        showAlert('Data berhasil disimpan!', 'success');
                        $('#nama').val('');
                        $('#prodi').val('');
                        loadData(); // PERBAIKAN 1: Tambahkan () untuk memanggil fungsi
                    }
                },
                error: function (xhr) {
                    console.error('Error simpan:', xhr.responseText);
                    showAlert('Gagal menyimpan data.', 'error');
                }
            });
        });

        // =====================
        // Helper: Tampilkan Alert
        // =====================
        function showAlert(msg, type) {
            var alertBox = $('#alertBox');
            alertBox.removeClass('alert-success alert-error').addClass('alert-' + type);
            alertBox.text(msg).show();
            setTimeout(function () { alertBox.hide(); }, 3000);
        }
    });

    // =====================
    // Fungsi: Hapus Data
    // =====================
    function hapusData(id) {
        if (!confirm('Yakin ingin menghapus data ini?')) return;

        $.ajax({
            url: BASE_URL + 'mahasiswa/hapus/' + id,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    loadData();
                }
            }
        });
    }
</script>

</body>
</html>
