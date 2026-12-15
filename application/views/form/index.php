<?php
// Helper kecil: kembalikan class state validasi Bootstrap per field.
function state($field) {
    if (! isset($_POST[$field])) return '';
    return form_error($field) ? 'is-invalid' : 'is-valid';
}
$prodi_list = ['Informatika', 'Sistem Informasi', 'Teknik Elektro', 'Teknik Sipil'];
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <h1 class="h3 mb-4">Form Mahasiswa</h1>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Data mahasiswa berhasil divalidasi dan disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <?= form_open('form', ['novalidate' => 'novalidate']); ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" id="nim" name="nim" class="form-control <?= state('nim'); ?>"
                           value="<?= set_value('nim'); ?>" placeholder="contoh: 23007">
                    <div class="invalid-feedback"><?= form_error('nim'); ?></div>
                </div>
                <div class="col-md-8">
                    <label for="nama" class="form-label">Nama mahasiswa</label>
                    <input type="text" id="nama" name="nama" class="form-control <?= state('nama'); ?>"
                           value="<?= set_value('nama'); ?>" placeholder="Nama lengkap">
                    <div class="invalid-feedback"><?= form_error('nama'); ?></div>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" id="email" name="email" class="form-control <?= state('email'); ?>"
                           value="<?= set_value('email'); ?>" placeholder="nama@email.com">
                    <div class="invalid-feedback"><?= form_error('email'); ?></div>
                </div>
                <div class="col-md-6">
                    <label for="prodi" class="form-label">Program studi</label>
                    <select id="prodi" name="prodi" class="form-select <?= state('prodi'); ?>">
                        <option value="">-- Pilih prodi --</option>
                        <?php foreach ($prodi_list as $p): ?>
                            <option value="<?= $p; ?>" <?= set_select('prodi', $p); ?>><?= $p; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= form_error('prodi'); ?></div>
                </div>
                <div class="col-12">
                    <label class="form-label d-block">Status</label>
                    <?php foreach (['Aktif', 'Cuti'] as $s): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input <?= state('status'); ?>" type="radio" name="status"
                                   id="status<?= $s; ?>" value="<?= $s; ?>" <?= set_radio('status', $s); ?>>
                            <label class="form-check-label" for="status<?= $s; ?>"><?= $s; ?></label>
                        </div>
                    <?php endforeach; ?>
                    <?php if (form_error('status')): ?>
                        <div class="text-danger small mt-1"><?= form_error('status'); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
