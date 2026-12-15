<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Login Mahasiswa</h4>
        <?= form_open('auth/login'); ?>

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control" value="<?= set_value('nim'); ?>">
            <?= form_error('nim', '<div class="text-danger small">', '</div>'); ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control">
            <?= form_error('password', '<div class="text-danger small">', '</div>'); ?>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
        <?= form_close(); ?>

        <div class="mt-3 d-flex justify-content-between small">
            <a href="<?= base_url('auth/register'); ?>">Belum punya akun? Register</a>
            <a href="<?= base_url('auth/forgot'); ?>">Lupa password?</a>
        </div>
    </div>
</div>