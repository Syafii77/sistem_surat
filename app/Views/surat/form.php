<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1><?= esc($title) ?></h1>

<?php $errors = session()->getFlashdata('errors') ?? (isset($errors) ? $errors : []); ?>

<?php if(!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul>
    <?php foreach ($errors as $e): ?>
      <li><?= esc($e) ?></li>
    <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" action="<?= current_url() ?>">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Nomor</label>
    <input type="text" name="nomor" class="form-control" value="<?= old('nomor', $surat['nomor'] ?? '') ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Perihal</label>
    <input type="text" name="perihal" class="form-control" value="<?= old('perihal', $surat['perihal'] ?? '') ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" class="form-control" value="<?= old('tanggal', $surat['tanggal'] ?? date('Y-m-d')) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Pengirim / Penerima</label>
    <input type="text" name="pengirim_penerima" class="form-control" value="<?= old('pengirim_penerima', $surat['pengirim_penerima'] ?? '') ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Jenis</label>
    <select name="jenis" class="form-select">
      <?php $sel = old('jenis', $surat['jenis'] ?? 'masuk'); ?>
      <option value="masuk" <?= $sel == 'masuk' ? 'selected' : '' ?>>Masuk</option>
      <option value="keluar" <?= $sel == 'keluar' ? 'selected' : '' ?>>Keluar</option>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Keterangan (opsional)</label>
    <textarea name="keterangan" class="form-control"><?= old('keterangan', $surat['keterangan'] ?? '') ?></textarea>
  </div>

  <button class="btn btn-primary" type="submit">Simpan</button>
  <a class="btn btn-secondary" href="<?= site_url('surat') ?>">Kembali</a>
</form>

<?= $this->endSection() ?>
