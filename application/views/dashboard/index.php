<div class="card shadow-sm">
    <div class="card-body">
        <h4>Selamat datang, <?= $this->session->userdata('nama'); ?> 👋</h4>
       
        <table class="table table-bordered mt-3">
            <tr><th>NIM</th><td><?= $this->session->userdata('nim'); ?></td></tr>
            <tr><th>Nama</th><td><?= $this->session->userdata('nama'); ?></td></tr>
            <tr><th>Email</th><td><?= $this->session->userdata('email'); ?></td></tr>
            <tr><th>Role</th><td><?= $this->session->userdata('role'); ?></td></tr>
        </table>

        <a href="<?= base_url('auth/logout'); ?>" class="btn btn-danger">Logout</a>
    </div>
</div