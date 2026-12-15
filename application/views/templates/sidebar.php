<?php
$seg   = $this->uri->segment(1) ?: 'dashboard';
$menus = [
    'dashboard' => 'Dashboard',
    'mahasiswa' => 'Mahasiswa',
    'form'      => 'Form',
    'profil'    => 'Profil',
];
?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar: tampil permanen di layar md ke atas, collapse di mobile -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <h6 class="sidebar-heading px-3 mb-2 text-muted text-uppercase">Menu</h6>
                <ul class="nav flex-column">
                    <?php foreach ($menus as $slug => $label): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $seg == $slug ? 'active' : ''; ?>"
                               <?= $seg == $slug ? 'aria-current="page"' : ''; ?>
                               href="<?= base_url($slug); ?>"><?= $label; ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </nav>
