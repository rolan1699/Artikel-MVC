<h1>Halaman Home</h1>
<p>Selamat datang di website manajemen artikel sederhana.</p>

<?php foreach ($artikel as $a): ?>
    <div class="card">
        <h2><?= $a['judul']; ?></h2>
        <p><strong>Penulis:</strong> <?= $a['penulis']; ?></p>
        <p><strong>Tanggal:</strong> <?= $a['tanggal']; ?></p>
        <p><?= substr($a['isi'], 0, 100); ?>...</p>
        <a href="<?= base_url('artikel/detail/' . $a['id']); ?>" class="btn btn-detail">Lihat Detail</a>
    </div>
<?php endforeach; ?>