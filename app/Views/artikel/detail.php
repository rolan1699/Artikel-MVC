<h1>Detail Artikel</h1>

<div class="card">
    <h2><?= $artikel['judul']; ?></h2>
    <p><strong>Penulis:</strong> <?= $artikel['penulis']; ?></p>
    <p><strong>Tanggal:</strong> <?= $artikel['tanggal']; ?></p>
    <p><?= $artikel['isi']; ?></p>

    <a href="<?= base_url('/'); ?>" class="btn btn-kembali">Kembali</a>
</div>