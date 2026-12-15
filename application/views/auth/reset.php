<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Reset Password</h4>
        <?= form_open('auth/reset?token=' . $token); ?>

        <div class="mb-3">
            <label class="form-label">Password Baru (min. 6 karakter)</label>
            <input type="password" name="password" class="form-control">
            <?= form_error('password', '<div class="text-danger small">', '</div>'); ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirm" class="form-control">
            <?= form_error('password_confirm', '<div class="text-danger small">', '</div>'); ?>
        </div>

        <button type="submit" class="btn btn-primary w-100">Simpan Password Baru</button>
        <?= form_close(); ?>
    </div>
</div>