<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Lupa Password</h4>
        <p class="small text-muted">Masukkan email terdaftar. Link reset berlaku 1 jam.</p>

        <?php if ($this->session->flashdata('reset_link')): ?>
            <div class="alert alert-info small">
                Buka link berikut untuk reset password:<br>
                <a href="<?= $this->session->flashdata('reset_link'); ?>">
                    <?= $this->session->flashdata('reset_link'); ?>
                </a>
            </div>
        <?php endif; ?>

        <?= form_open('auth/forgot'); ?>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= set_value('email'); ?>">
            <?= form_error('email', '<div class="text-danger small">', '</div>'); ?>
        </div>
        <button type="submit" class="btn btn-primary w-100">Kirim Link Reset</button>
        <?= form_close(); ?>

        <div class="mt-3 small">
            <a href="<?= base_url('auth/login'); ?>">Kembali ke Login</a>
        </div>
    </div>
</div>