<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1><?= esc($title) ?></h1>

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Nomor</th>
            <th>Perihal</th>
            <th>Tanggal</th>
            <th>Pengirim/Penerima</th>
            <th>Jenis</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($surats)): ?>
        <?php foreach ($surats as $s): ?>
            <tr>
                <td><?= esc($s['id']) ?></td>
                <td><?= esc($s['nomor']) ?></td>
                <td><?= esc($s['perihal']) ?></td>
                <td><?= esc($s['tanggal']) ?></td>
                <td><?= esc($s['pengirim_penerima']) ?></td>
                <td><?= esc($s['jenis']) ?></td>
                <td>
                    <a class="btn btn-sm btn-primary" href="<?= site_url('surat/view/'.$s['id']) ?>">Lihat</a>
                    <a class="btn btn-sm btn-warning" href="<?= site_url('surat/edit/'.$s['id']) ?>">Edit</a>
                    <a class="btn btn-sm btn-danger" href="<?= site_url('surat/delete/'.$s['id']) ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7">Belum ada data surat.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<?= $this->endSection() ?>
