<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= esc($title ?? 'Sistem Informasi Surat') ?></title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?= site_url('surat') ?>">SISURAT</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('surat?jenis=semua') ?>">Semua</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('surat?jenis=masuk') ?>">Surat Masuk</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('surat?jenis=keluar') ?>">Surat Keluar</a></li>
      </ul>
      <a class="btn btn-light" href="<?= site_url('surat/create') ?>">Tambah Surat</a>
    </div>
  </div>
</nav>

<div class="container">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
