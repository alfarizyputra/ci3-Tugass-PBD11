<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h1 class="h3 mb-0">Data Mahasiswa</h1>
        <a href="<?= base_url('form'); ?>" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>#</th><th>NIM</th><th>Nama</th><th>Prodi</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($mahasiswa as $i => $m): ?>
                    <tr>
                        <td><?= $i + 1; ?></td>
                        <td><?= html_escape($m['nim']); ?></td>
                        <td><?= html_escape($m['nama']); ?></td>
                        <td><?= html_escape($m['prodi']); ?></td>
                        <td>
                            <span class="badge <?= $m['status'] == 'Aktif' ? 'bg-primary' : 'bg-secondary'; ?>">
                                <?= html_escape($m['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
