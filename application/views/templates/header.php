<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? $title : 'ci3_auth'; ?> | ci3_auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('dashboard'); ?>">ci3_auth</a>
        <?php if ($this->session->userdata('logged_in')): ?>
        <div class="d-flex align-items-center text-white">
            <span class="me-3 small"><?= $this->session->userdata('nama'); ?> (<?= $this->session->userdata('nim'); ?>)</span>
            <a href="<?= base_url('auth/logout'); ?>" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
        <?php endif; ?>
    </div>
</nav>

<main class="container" style="max-width: 560px;">

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>