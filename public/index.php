<?php
// ================================
// WEBSITE ARTIKEL SEDERHANA
// 1 FILE SAJA - index.php
// ================================

// Data artikel statis (sesuai tugas: data array di controller/PHP)
$artikelList = [
    [
        'id' => 1,
        'judul' => 'Belajar CodeIgniter untuk Pemula',
        'penulis' => 'Kelompok 4',
        'tanggal' => '2026-04-24',
        'kategori' => 'Framework',
        'gambar' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
        'isi' => 'CodeIgniter adalah framework PHP yang ringan, cepat, dan mudah dipelajari. Framework ini menggunakan konsep MVC yaitu Model, View, dan Controller. Dengan CodeIgniter, developer dapat membangun aplikasi web dengan struktur yang lebih rapi dan terorganisir.'
    ],
    [
        'id' => 2,
        'judul' => 'Memahami Konsep MVC dalam Pengembangan Web',
        'penulis' => 'Kelompok 4',
        'tanggal' => '2026-04-24',
        'kategori' => 'Pemrograman Web',
        'gambar' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80',
        'isi' => 'MVC adalah singkatan dari Model, View, dan Controller. Model bertugas mengelola data, View bertugas menampilkan antarmuka, sedangkan Controller bertugas menghubungkan logika aplikasi dengan tampilan. Pola ini membantu pengembangan aplikasi menjadi lebih terstruktur.'
    ],
    [
        'id' => 3,
        'judul' => 'Controller dan View pada Aplikasi Artikel Sederhana',
        'penulis' => 'Kelompok 4',
        'tanggal' => '2026-04-24',
        'kategori' => 'Tugas Kuliah',
        'gambar' => 'https://images.unsplash.com/photo-1504639725590-34d0984388bd?auto=format&fit=crop&w=1200&q=80',
        'isi' => 'Pada tugas ini, fokus utama implementasi adalah penggunaan Controller dan View untuk menampilkan data artikel kepada pengguna. Data artikel dapat dibuat dalam bentuk array statis, kemudian ditampilkan pada halaman Home, Detail Artikel, Tentang Website, dan Form Tambah Artikel.'
    ]
];

// Routing sederhana berbasis parameter URL
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$id   = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Cari artikel berdasarkan id
function cariArtikelById($list, $id) {
    foreach ($list as $item) {
        if ($item['id'] === $id) {
            return $item;
        }
    }
    return null;
}

$artikelDetail = cariArtikelById($artikelList, $id);

// Data simulasi form
$pesanSukses = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_artikel'])) {
    $judul   = htmlspecialchars($_POST['judul'] ?? '');
    $penulis = htmlspecialchars($_POST['penulis'] ?? '');
    $tanggal = htmlspecialchars($_POST['tanggal'] ?? '');
    $isi     = htmlspecialchars($_POST['isi'] ?? '');

    $pesanSukses = "Simulasi berhasil! Artikel dengan judul <strong>{$judul}</strong> atas nama <strong>{$penulis}</strong> berhasil diinput (simulasi, belum disimpan ke database).";
}

function activeMenu($current, $name) {
    return $current === $name ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Artikel Sederhana</title>
    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #0f172a;
            --bg-soft: #111827;
            --card: #ffffff;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --accent: #22c55e;
            --text: #0f172a;
            --muted: #64748b;
            --light: #f8fafc;
            --border: #e2e8f0;
            --danger: #ef4444;
            --shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
            --radius: 18px;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(180deg, #eaf2ff 0%, #f8fbff 35%, #f8fafc 100%);
            color: var(--text);
        }

        .navbar {
            background: rgba(15, 23, 42, 0.96);
            backdrop-filter: blur(8px);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 8px 24px rgba(0,0,0,.15);
        }

        .nav-container {
            width: min(1120px, 92%);
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
        }

        .brand {
            color: #fff;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .brand span {
            color: #60a5fa;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .nav-links a {
            color: #e5e7eb;
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 12px;
            transition: .25s ease;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: rgba(37, 99, 235, .18);
            color: #fff;
        }

        .hero {
            width: min(1120px, 92%);
            margin: 28px auto 20px;
            background: linear-gradient(135deg, #1d4ed8, #2563eb, #38bdf8);
            color: white;
            border-radius: 26px;
            padding: 42px 32px;
            box-shadow: var(--shadow);
            overflow: hidden;
            position: relative;
        }

        .hero::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -20px;
            width: 220px;
            height: 220px;
            background: rgba(255,255,255,.12);
            border-radius: 50%;
        }

        .hero h1 {
            margin: 0 0 12px;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.15;
        }

        .hero p {
            margin: 0;
            max-width: 760px;
            font-size: 1.05rem;
            color: rgba(255,255,255,.95);
        }

        .container {
            width: min(1120px, 92%);
            margin: 24px auto 40px;
        }

        .section-title {
            font-size: 1.8rem;
            margin: 0 0 10px;
        }

        .section-subtitle {
            color: var(--muted);
            margin: 0 0 26px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 22px;
        }

        .card {
            background: var(--card);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid rgba(226,232,240,.8);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16);
        }

        .card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            display: block;
        }

        .card-body {
            padding: 20px;
        }

        .badge {
            display: inline-block;
            font-size: .8rem;
            font-weight: 700;
            color: #1d4ed8;
            background: #dbeafe;
            padding: 7px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .card h3 {
            margin: 0 0 10px;
            font-size: 1.2rem;
            line-height: 1.4;
        }

        .meta {
            font-size: .92rem;
            color: var(--muted);
            margin-bottom: 14px;
        }

        .excerpt {
            color: #334155;
            line-height: 1.7;
            min-height: 76px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: 700;
            transition: .25s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #0f172a;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .btn-success {
            background: var(--accent);
            color: white;
        }

        .btn-success:hover {
            background: #16a34a;
        }

        .detail-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .detail-card img {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            display: block;
        }

        .detail-content {
            padding: 28px;
        }

        .detail-content h2 {
            margin-top: 0;
            margin-bottom: 14px;
            font-size: clamp(1.8rem, 3vw, 2.4rem);
        }

        .detail-content p {
            line-height: 1.9;
            color: #334155;
        }

        .info-box {
            background: white;
            border-radius: 24px;
            padding: 28px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .info-box p, .info-box li {
            line-height: 1.9;
            color: #334155;
        }

        .info-box ul {
            padding-left: 22px;
        }

        .form-card {
            background: white;
            border-radius: 24px;
            padding: 28px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .alert {
            background: #ecfdf5;
            color: #166534;
            border: 1px solid #86efac;
            padding: 16px 18px;
            border-radius: 14px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            font-size: 1rem;
            outline: none;
            transition: .2s ease;
            background: #f8fafc;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        textarea:focus {
            border-color: #60a5fa;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(96,165,250,.15);
        }

        textarea {
            resize: vertical;
            min-height: 160px;
        }

        .note {
            margin-top: 16px;
            color: var(--muted);
            font-style: italic;
        }

        .not-found {
            background: #fff;
            padding: 32px;
            border-radius: 24px;
            box-shadow: var(--shadow);
            text-align: center;
        }

        footer {
            background: var(--bg);
            color: #cbd5e1;
            text-align: center;
            padding: 26px 16px;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .hero {
                padding: 30px 22px;
            }

            .detail-content,
            .form-card,
            .info-box {
                padding: 22px;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a class="brand" href="?page=home">Web<span>Artikel</span></a>
            <div class="nav-links">
                <a class="<?= activeMenu($page, 'home'); ?>" href="?page=home">Home</a>
                <a class="<?= activeMenu($page, 'tentang'); ?>" href="?page=tentang">Tentang Website</a>
                <a class="<?= activeMenu($page, 'tambah'); ?>" href="?page=tambah">Tambah Artikel</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <h1>Website Manajemen Artikel Sederhana</h1>
        <p>
            Implementasi halaman Home, Detail Artikel, Tentang Website, dan Form Tambah Artikel
            menggunakan HTML dan PHP dengan data artikel statis, sesuai tema tugas Pemrograman Web Lanjut. :contentReference[oaicite:1]{index=1}
        </p>
    </section>

    <main class="container">
        <?php if ($page === 'home'): ?>
            <h2 class="section-title">Daftar Artikel</h2>
            <p class="section-subtitle">Berikut adalah artikel yang tersedia pada website sederhana ini.</p>

            <div class="grid">
                <?php foreach ($artikelList as $artikel): ?>
                    <div class="card">
                        <img src="<?= htmlspecialchars($artikel['gambar']); ?>" alt="<?= htmlspecialchars($artikel['judul']); ?>">
                        <div class="card-body">
                            <span class="badge"><?= htmlspecialchars($artikel['kategori']); ?></span>
                            <h3><?= htmlspecialchars($artikel['judul']); ?></h3>
                            <div class="meta">
                                Penulis: <strong><?= htmlspecialchars($artikel['penulis']); ?></strong>
                                &nbsp;|&nbsp;
                                Tanggal: <strong><?= htmlspecialchars($artikel['tanggal']); ?></strong>
                            </div>
                            <p class="excerpt">
                                <?= htmlspecialchars(substr($artikel['isi'], 0, 135)); ?>...
                            </p>
                            <a class="btn btn-primary" href="?page=detail&id=<?= $artikel['id']; ?>">Lihat Detail</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php elseif ($page === 'detail'): ?>
            <?php if ($artikelDetail): ?>
                <div class="detail-card">
                    <img src="<?= htmlspecialchars($artikelDetail['gambar']); ?>" alt="<?= htmlspecialchars($artikelDetail['judul']); ?>">
                    <div class="detail-content">
                        <span class="badge"><?= htmlspecialchars($artikelDetail['kategori']); ?></span>
                        <h2><?= htmlspecialchars($artikelDetail['judul']); ?></h2>
                        <div class="meta">
                            Penulis: <strong><?= htmlspecialchars($artikelDetail['penulis']); ?></strong>
                            &nbsp;|&nbsp;
                            Tanggal: <strong><?= htmlspecialchars($artikelDetail['tanggal']); ?></strong>
                        </div>
                        <p><?= htmlspecialchars($artikelDetail['isi']); ?></p>
                        <a class="btn btn-secondary" href="?page=home">Kembali ke Home</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="not-found">
                    <h2>Artikel Tidak Ditemukan</h2>
                    <p>Maaf, artikel yang kamu cari tidak tersedia.</p>
                    <a class="btn btn-primary" href="?page=home">Kembali</a>
                </div>
            <?php endif; ?>

        <?php elseif ($page === 'tentang'): ?>
            <div class="info-box">
                <h2 class="section-title">Tentang Website</h2>
                <p>
                    Website ini adalah aplikasi sederhana untuk menampilkan informasi artikel/blog kepada pengguna.
                    Konsep yang diangkat menyesuaikan studi kasus tugas mata kuliah Pemrograman Web Lanjut. :contentReference[oaicite:2]{index=2}
                </p>
                <p>
                    Fitur utama pada website ini meliputi:
                </p>
                <ul>
                    <li>Halaman Home untuk menampilkan daftar artikel.</li>
                    <li>Halaman Detail Artikel untuk melihat isi artikel secara lengkap.</li>
                    <li>Halaman Tentang Website.</li>
                    <li>Halaman Form Tambah Artikel sebagai simulasi input data.</li>
                </ul>
                <p>
                    Data artikel disimpan dalam bentuk array statis dan ditampilkan menggunakan HTML dan PHP,
                    mengikuti kebutuhan inti dari tugas yang diberikan. :contentReference[oaicite:3]{index=3}
                </p>
            </div>

        <?php elseif ($page === 'tambah'): ?>
            <div class="form-card">
                <h2 class="section-title">Form Tambah Artikel</h2>
                <p class="section-subtitle">Halaman ini merupakan simulasi form input artikel.</p>

                <?php if ($pesanSukses): ?>
                    <div class="alert"><?= $pesanSukses; ?></div>
                <?php endif; ?>

                <form method="post" action="?page=tambah">
                    <div class="form-group">
                        <label for="judul">Judul Artikel</label>
                        <input type="text" id="judul" name="judul" placeholder="Masukkan judul artikel" required>
                    </div>

                    <div class="form-group">
                        <label for="penulis">Penulis</label>
                        <input type="text" id="penulis" name="penulis" placeholder="Masukkan nama penulis" required>
                    </div>

                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" required>
                    </div>

                    <div class="form-group">
                        <label for="isi">Isi Artikel</label>
                        <textarea id="isi" name="isi" placeholder="Masukkan isi artikel" required></textarea>
                    </div>

                    <button class="btn btn-success" type="submit" name="submit_artikel">Simpan</button>
                </form>

                <p class="note">Catatan: form ini hanya simulasi dan belum menyimpan data ke database.</p>
            </div>

        <?php else: ?>
            <div class="not-found">
                <h2>Halaman Tidak Ditemukan</h2>
                <p>Halaman yang kamu akses tidak tersedia.</p>
                <a class="btn btn-primary" href="?page=home">Kembali ke Home</a>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2026 Website Artikel Sederhana | Tugas Pemrograman Web Lanjut</p>
    </footer>

</body>
</html>