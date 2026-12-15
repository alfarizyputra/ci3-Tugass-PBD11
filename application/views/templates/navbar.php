<?php $seg = $this->uri->segment(1) ?: 'dashboard'; ?>
<nav class="navbar navbar-expand-md navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <button class="navbar-toggler d-md-none me-2 ms-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#sidebarMenu"
                aria-controls="sidebarMenu" aria-expanded="false" aria-label="Buka menu samping">
            <span class="navbar-toggler-icon"></span>
        </button>

        <a class="navbar-brand fw-semibold" href="<?= base_url('dashboard'); ?>">Manajemen Mahasiswa</a>

        <!-- Di layar < md, link atas disembunyikan; semua menu ada di sidebar (tombol di kiri). -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $seg == 'dashboard' ? 'active' : ''; ?>" href="<?= base_url('dashboard'); ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg == 'mahasiswa' ? 'active' : ''; ?>" href="<?= base_url('mahasiswa'); ?>">Data</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg == 'profil' ? 'active' : ''; ?>" href="<?= base_url('profil'); ?>">Profil</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
