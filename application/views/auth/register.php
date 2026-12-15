<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Register Akun Baru</h4>
        <?= form_open('auth/register'); ?>

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control" value="<?= set_value('nim'); ?>">
            <?= form_error('nim', '<div class="text-danger small">', '</div>'); ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= set_value('nama'); ?>">
            <?= form_error('nama', '<div class="text-danger small">', '</div>'); ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= set_value('email'); ?>">
            <?= form_error('email', '<div class="text-danger small">', '</div>'); ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Password (min. 6 karakter)</label>
            <input type="password" name="password" class="form-control">
            <?= form_error('password', '<div class="text-danger small">', '</div>'); ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirm" class="form-control">
            <?= form_error('password_confirm', '<div class="text-danger small">', '</div>'); ?>
        </div>

        <button type="submit" class="btn btn-primary w-100">Register</button>
        <?= form_close(); ?>

        <div class="mt-3 small">
            Sudah punya akun? <a href="<?= base_url('auth/login'); ?>">Login di sini</a>
        </div>
    </div>
</div>