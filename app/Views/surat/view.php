<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1><?= esc($title) ?></h1>

<table class="table table-bordered">
  <tr><th>Nomor</th><td><?= esc($surat['nomor']) ?></td></tr>
  <tr><th>Perihal</th><td><?= esc($surat['perihal']) ?></td></tr>
  <tr><th>Tanggal</th><td><?= esc($surat['tanggal']) ?></td></tr>
  <tr><th>Pengirim / Penerima</th><td><?= esc($surat['pengirim_penerima']) ?></td></tr>
  <tr><th>Jenis</th><td><?= esc($surat['jenis']) ?></td></tr>
  <tr><th>Keterangan</th><td><?= esc($surat['keterangan']) ?></td></tr>
</table>

<a class="btn btn-secondary" href="<?= site_url('surat') ?>">Kembali</a>
<a class="btn btn-warning" href="<?= site_url('surat/edit/'.$surat['id']) ?>">Edit</a>

<?= $this->endSection() ?>
