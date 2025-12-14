<?php
// ---------------------------
// News data structure
// ---------------------------
$news = [
    [
        'id' => 1,
        'title' => 'Mahasiswi BSI Raih Penghargaan Inovasi Digital 2025',
        'date' => '2025-11-02',
        'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?q=80&w=1200&auto=format&fit=crop',
        'excerpt' => 'Mahasiswi Universitas BSI berhasil meraih penghargaan bergengsi dalam ajang Inovasi Digital Nasional 2025.',
        'content' => 'Dalam ajang Inovasi Digital Nasional 2025, tim mahasiswa Universitas BSI berhasil mengembangkan aplikasi berbasis AI untuk membantu masyarakat dalam mengelola sampah secara efisien. 
    Aplikasi ini dinilai memiliki potensi besar untuk diterapkan di berbagai kota di Indonesia. 
    Acara penganugerahan ini diselenggarakan di Jakarta Convention Center dan dihadiri oleh berbagai universitas serta lembaga penelitian terkemuka.'
    ],
    [
        'id' => 2,
        'title' => 'Kuliah Umum: Tantangan Dunia Kerja di Era AI',
        'date' => '2025-10-27',
        'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1200&auto=format&fit=crop',
        'excerpt' => 'Program Studi Teknologi Informasi BSI menggelar kuliah umum membahas tantangan dunia kerja di era kecerdasan buatan.',
        'content' => 'Dalam kuliah umum yang diadakan di Auditorium Kampus BSI, para pembicara dari industri IT membahas pentingnya kemampuan adaptasi di era kecerdasan buatan. 
    Para mahasiswa diajak memahami tren teknologi terbaru serta cara membangun karier yang relevan dengan kebutuhan masa depan. 
    Acara ini juga menjadi ajang networking bagi mahasiswa dengan profesional dari berbagai perusahaan teknologi.'
    ],
    [
        'id' => 3,
        'title' => 'Kegiatan Donor Darah: BSI Peduli Sesama',
        'date' => '2025-10-15',
        'image' => 'https://images.unsplash.com/photo-1579154204601-01588f351e67?q=80&w=1200&auto=format&fit=crop',
        'excerpt' => 'Kegiatan sosial bertajuk “BSI Peduli Sesama” sukses diselenggarakan oleh Unit Kegiatan Mahasiswa.',
        'content' => 'Dalam rangka memperingati Hari Kesehatan Nasional, Universitas BSI bekerja sama dengan Palang Merah Indonesia mengadakan kegiatan donor darah. 
    Lebih dari 150 mahasiswa turut berpartisipasi, menunjukkan semangat kepedulian sosial yang tinggi. 
    Kegiatan ini juga menjadi bentuk kontribusi nyata civitas akademika terhadap masyarakat sekitar.'
    ]
];


// Get article ID if set
$selectedId = isset($_GET['id']) ? $_GET['id'] : null;
$article = null;

if ($selectedId) {
    foreach ($news as $item) {
        if ($item['id'] == $selectedId) {
            $article = $item;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Kampus — Kampus BSI</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- ---------- NAVIGASI ---------- -->
    <nav class="nav" role="navigation" aria-label="Main Navigation">
        <div class="container nav-inner">
            <!-- Brand -->
            <div class="brand">
                <a href="index.php" aria-label="Kampus BSI home" style="display:flex;align-items:center;gap:12px">
                    <img src="https://bsi.today/wp-content/uploads/2021/05/logo-bsi.png" alt="BSI logo" />
                    <span>Kampus <span style="color:var(--accent)">BSI</span></span>
                </a>
            </div>

            <!-- Center links (hidden on mobile) -->
            <div class="nav-links" role="menubar" aria-label="Primary">
                <a href="index.php" role="menuitem">Beranda</a>
                <a href="program.php" role="menuitem">Program Studi</a>
                <a href="news.php" role="menuitem" style="color:var(--blue-600)">Berita</a>
                <a href="jadwal.php" role="menuitem">Jadwal</a>
            </div>

            <!-- Right side actions -->
            <div class="nav-actions">
                <!-- "Masuk" (login) desktop  -->
                <a class="btn-ghost nav-desktop-only" href="login.php">Masuk</a>
                <!-- CTA -->
                <a class="btn-primary" href="pendaftaran.php">Daftar Sekarang</a>

                <!-- Display Mobile -->
                <button class="hamburger" id="nav-toggle" aria-expanded="false" aria-controls="mobile-menu"
                    aria-label="Toggle menu">☰</button>
            </div>
        </div>

        <!-- Mobile collapsible menu -->
        <div id="mobile-menu" class="mobile-menu" aria-hidden="true">
            <a href="index.php">Beranda</a>
            <a href="program.php">Program Studi</a>
            <a href="news.php" style="color:var(--blue-600)">Berita</a>
            <a href="jadwal.php">Jadwal</a>
            <a href="login.php">Masuk</a>
            <a href="pendaftaran.php" style="margin-top:8px;font-weight:900">Daftar Sekarang</a>
        </div>
    </nav>

    <main class="container" style="margin-top:40px;min-height:60vh">

        <!-- ===== ARTICLE VIEW ===== -->
        <?php if ($article): ?>
            <section class="section" style="margin-top:0">
                <div style="max-width:800px;margin:0 auto">
                    <a href="news.php" class="btn btn--light btn--sm" style="margin-bottom:24px">← Kembali ke Berita</a>

                    <h1 style="font-size:2.5rem;margin-bottom:16px;line-height:1.2">
                        <?= htmlspecialchars($article['title']) ?>
                    </h1>
                    <p style="color:var(--slate-500);margin-bottom:24px">Diposting pada
                        <?= date('d F Y', strtotime($article['date'])) ?>
                    </p>

                    <img src="<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>"
                        style="width:100%;height:400px;object-fit:cover;border-radius:16px;margin-bottom:32px">

                    <div style="font-size:1.1rem;line-height:1.8;color:var(--slate-800)">
                        <?= nl2br(htmlspecialchars($article['content'])) ?>
                    </div>
                </div>
            </section>

            <!-- ===== NEWS GRID ===== -->
        <?php else: ?>
            <section class="section" style="margin-top:0">
                <div style="text-align:center;margin-bottom:40px">
                    <h1>Berita Kampus</h1>
                    <p style="color:var(--slate-600)">Dapatkan informasi dan kabar terbaru dari Kampus BSI</p>
                </div>

                <?php if (empty($news)): ?>
                    <p class="empty-msg" style="text-align:center;padding:40px;color:var(--slate-500)">Belum ada berita yang
                        ditambahkan.</p>
                <?php else: ?>

                    <!-- Featured Article (First item) -->
                    <div class="card" style="display:grid;grid-template-columns:1fr;gap:0;overflow:hidden;margin-bottom:40px">
                        <div class="grid grid-2" style="gap:0">
                            <img src="<?= htmlspecialchars($news[0]['image']) ?>"
                                alt="<?= htmlspecialchars($news[0]['title']) ?>"
                                style="width:100%;height:100%;min-height:300px;object-fit:cover">
                            <div style="padding:32px;display:flex;flex-direction:column;justify-content:center">
                                <div style="margin-bottom:8px"><span class="badge">Terbaru</span></div>
                                <h2 style="margin-bottom:12px;font-size:1.8rem"><?= htmlspecialchars($news[0]['title']) ?></h2>
                                <p style="color:var(--slate-600);margin-bottom:24px">
                                    <?= htmlspecialchars($news[0]['excerpt']) ?>
                                </p>
                                <div>
                                    <a href="news.php?id=<?= $news[0]['id'] ?>" class="btn btn-primary">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Other News -->
                    <div class="grid grid-3">
                        <?php foreach (array_slice($news, 1) as $item): ?>
                            <article class="card">
                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>"
                                    style="width:100%;height:200px;object-fit:cover;border-radius:12px 12px 0 0">
                                <div class="card-body">
                                    <div style="font-size:0.9rem;color:var(--slate-500);margin-bottom:8px">
                                        <?= date('d M Y', strtotime($item['date'])) ?>
                                    </div>
                                    <h3 style="font-size:1.25rem;font-weight:700;margin-bottom:8px;line-height:1.4">
                                        <a href="news.php?id=<?= $item['id'] ?>"
                                            style="color:inherit;text-decoration:none"><?= htmlspecialchars($item['title']) ?></a>
                                    </h3>
                                    <p style="color:var(--slate-600);font-size:0.95rem;line-height:1.6">
                                        <?= htmlspecialchars($item['excerpt']) ?>
                                    </p>
                                </div>
                                <div class="card-footer">
                                    <a href="news.php?id=<?= $item['id'] ?>" class="btn btn--light btn--sm">Baca Selengkapnya</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand">
                        <img src="https://bsi.today/wp-content/uploads/2021/05/logo-bsi.png" alt="BSI Logo"
                            style="height:32px">
                        <span>Kampus BSI</span>
                    </div>
                    <p style="margin-bottom:16px;line-height:1.6">
                        Mencetak generasi digital yang siap kerja, inovatif, dan berakhlak mulia.
                    </p>
                    <div class="socials" style="display:flex;gap:8px">
                        <a href="#">IG</a>
                        <a href="#">FB</a>
                        <a href="#">TW</a>
                        <a href="#">YT</a>
                    </div>
                </div>

                <div class="footer-links">
                    <h4>Akademik</h4>
                    <ul>
                        <li><a href="program.php">Program Studi</a></li>
                        <li><a href="#">Beasiswa</a></li>
                        <li><a href="#">Kalender Akademik</a></li>
                        <li><a href="#">Perpustakaan</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4>Tentang Kami</h4>
                    <ul>
                        <li><a href="#">Sejarah</a></li>
                        <li><a href="#">Visi Misi</a></li>
                        <li><a href="#">Struktur Organisasi</a></li>
                        <li><a href="#">Karir</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4>Hubungi Kami</h4>
                    <ul>
                        <li>Jl. Kramat Raya No. 98</li>
                        <li>Jakarta Pusat</li>
                        <li>(021) 1234-5678</li>
                        <li>info@bsi.ac.id</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div>&copy; <?= date('Y') ?> Universitas Bina Sarana Informatika. All rights reserved.</div>
                <div style="display:flex;gap:20px">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const btn = document.getElementById('nav-toggle');
        const menu = document.getElementById('mobile-menu');

        if (btn && menu) {
            btn.addEventListener('click', () => {
                const isExpanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', !isExpanded);
                menu.style.display = isExpanded ? 'none' : 'flex';
            });
        }
    </script>
</body>

</html>