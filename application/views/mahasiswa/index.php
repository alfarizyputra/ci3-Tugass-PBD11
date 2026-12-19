<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f1f4fc;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            background: linear-gradient(180deg, #172554, #6d28d9);
            min-height: 100vh;
            padding: 25px 18px;
            color: white;
        }

        .sidebar h4 {
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            padding: 13px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,.2);
        }

        .main-content {
            padding: 30px;
        }

        .header {
            background: linear-gradient(120deg, #2563eb, #7c3aed);
            color: white;
            padding: 30px;
            border-radius: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            padding: 22px;
            color: white;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .blue { background: linear-gradient(120deg,#2563eb,#60a5fa); }
        .purple { background: linear-gradient(120deg,#7c3aed,#a78bfa); }
        .green { background: linear-gradient(120deg,#059669,#34d399); }
        .orange { background: linear-gradient(120deg,#ea580c,#fb923c); }

        .stat-card h3 {
            font-size: 30px;
            font-weight: bold;
        }

        .stat-card i {
            font-size: 32px;
        }

        .card {
            border: none;
            border-radius: 15px;
            margin-bottom: 24px;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(120deg,#2563eb,#6366f1);
            color: white;
            padding: 16px;
            font-weight: bold;
        }

        .card-body {
            padding: 22px;
        }

        .form-control, .form-select {
            border-radius: 9px;
            padding: 11px;
        }

        .btn {
            border-radius: 8px;
        }

        .table thead th {
            background: #e8edff;
            color: #293b83;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        @media(max-width:768px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar">

        <h4><i class="bi bi-mortarboard-fill"></i> SIM MAHASISWA</h4>

        <a href="#dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="#tambah"><i class="bi bi-person-plus"></i> Tambah Mahasiswa</a>
        <a href="#data"><i class="bi bi-people"></i> Data Mahasiswa</a>
        <a href="#edit"><i class="bi bi-pencil-square"></i> Edit Mahasiswa</a>

    </div>


    <!-- KONTEN -->
    <div class="col-md-10 main-content">

        <div class="header" id="dashboard">
            <h2><i class="bi bi-grid-fill"></i> Dashboard Mahasiswa</h2>
            <p class="mb-0">Sistem Informasi Pengelolaan Data Mahasiswa</p>
        </div>


        <!-- STATISTIK -->
        <div class="row">

            <div class="col-md-3 col-6">
                <div class="stat-card blue">
                    <i class="bi bi-people-fill"></i>
                    <p>Total Mahasiswa</p>
                    <h3 id="totalMahasiswa">0</h3>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card purple">
                    <i class="bi bi-mortarboard-fill"></i>
                    <p>Program Studi</p>
                    <h3>4</h3>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card green">
                    <i class="bi bi-person-check-fill"></i>
                    <p>Mahasiswa Aktif</p>
                    <h3 id="totalAktif">0</h3>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card orange">
                    <i class="bi bi-person-x-fill"></i>
                    <p>Mahasiswa Cuti</p>
                    <h3 id="totalCuti">0</h3>
                </div>
            </div>

        </div>


        <!-- TAMBAH -->
        <div class="card" id="tambah">

            <div class="card-header">
                <i class="bi bi-person-plus-fill"></i> Tambah Mahasiswa
            </div>

            <div class="card-body">

                <form id="formTambah">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>NIM</label>
                            <input type="text" name="nim" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Program Studi</label>
                            <select name="prodi" class="form-select" required>
                                <option value="">Pilih Prodi</option>
                                <option>Informatika</option>
                                <option>Sistem Informasi</option>
                                <option>Teknik Elektro</option>
                                <option>Teknik Sipil</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-select" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Cuti">Cuti</option>
                            </select>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Tambah Data
                    </button>

                    <button type="reset" class="btn btn-secondary">Reset</button>

                </form>

            </div>
        </div>


        <!-- PENCARIAN -->
        <div class="card" id="data">

            <div class="card-header">
                <i class="bi bi-search"></i> Pencarian dan Filter
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Cari Nama atau NIM</label>
                        <input type="text" id="keyword" class="form-control" placeholder="Masukkan nama atau NIM">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Filter Program Studi</label>
                        <select id="filterProdi" class="form-select">
                            <option value="">Semua Program Studi</option>
                            <option>Informatika</option>
                            <option>Sistem Informasi</option>
                            <option>Teknik Elektro</option>
                            <option>Teknik Sipil</option>
                        </select>
                    </div>

                </div>

            </div>
        </div>


        <!-- TABEL -->
        <div class="card">

            <div class="card-header">
                <i class="bi bi-table"></i> Data Mahasiswa
            </div>

            <div class="card-body table-responsive">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Prodi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelMahasiswa">
                        <tr>
                            <td colspan="7" class="text-center">Memuat data...</td>
                        </tr>
                    </tbody>

                </table>

            </div>
        </div>


        <!-- CARI ID -->
        <div class="card">

            <div class="card-header">
                <i class="bi bi-search"></i> Cari Mahasiswa Berdasarkan ID
            </div>

            <div class="card-body">

                <div class="input-group">
                    <input type="number" id="cariId" class="form-control" placeholder="Masukkan ID mahasiswa">

                    <button type="button" id="btnCariId" class="btn btn-primary">
                        Cari ID
                    </button>
                </div>

            </div>
        </div>


        <!-- EDIT DATA -->
        <div class="card" id="edit">

            <div class="card-header">
                <i class="bi bi-pencil-square"></i> Edit Data Mahasiswa
            </div>

            <div class="card-body">

                <form id="formUpdate">

                    <input type="hidden" name="id" id="editId">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>NIM</label>
                            <input type="text" name="nim" id="editNim" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama" id="editNama" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" id="editEmail" class="form-control" required>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>

                    <button type="reset" class="btn btn-secondary">
                        Reset
                    </button>

                </form>

            </div>
        </div>


        <div class="text-center text-muted p-3">
            © 2026 Sistem Informasi Data Mahasiswa | CodeIgniter 3 + AJAX
        </div>

    </div>
</div>
</div>


<!-- JAVASCRIPT -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
const AJAX_URL = {
    data: "<?php echo site_url('mahasiswa/ajax_data'); ?>",
    tambah: "<?php echo site_url('mahasiswa/ajax_tambah'); ?>",
    cari: "<?php echo site_url('mahasiswa/get_mahasiswa'); ?>",
    update: "<?php echo site_url('mahasiswa/update'); ?>",
    hapus: "<?php echo site_url('mahasiswa/ajax_hapus'); ?>"
};
</script>

<script src="<?php echo base_url('assets/js/app.js'); ?>"></script>

</body>
</html>