<?php
// ---------- DATA ----------
$programs = [
    [
        'title' => 'Informatika',
        'img' => 'https://images.unsplash.com/photo-1518779578993-ec3579fee39f?q=80&w=1200&auto=format&fit=crop',
        'desc' => 'Ngoding full-stack, AI dasar, dan DevOps praktis bareng dosen praktisi.',
        'tags' => ['Full-stack', 'AI', 'DevOps'],
        'akreditasi' => 'Baik Sekali',
    ],
    [
        'title' => 'Sistem Informasi',
        'img' => 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?q=80&w=1200&auto=format&fit=crop',
        'desc' => 'Analisis bisnis-IT, ERP, dan data untuk optimalisasi proses.',
        'tags' => ['Bisnis-IT', 'ERP', 'Data'],
        'akreditasi' => 'Baik',
    ],
    [
        'title' => 'Desain Komunikasi Visual',
        'img' => 'https://images.unsplash.com/photo-1456081101716-74e616ab23d8?q=80&w=1200&auto=format&fit=crop',
        'desc' => 'Branding, UI/UX, dan motion grafik untuk industri kreatif.',
        'tags' => ['UI/UX', 'Branding', 'Motion'],
        'akreditasi' => 'Baik Sekali',
    ],
];

$fasilitas = [
    [
        'title' => 'Laboratorium Terapan',
        'desc' => 'Ruang praktik modern untuk coding, network, & desain.',
        'icon' => 'lab',
    ],
    [
        'title' => 'Internet Kencang',
        'desc' => 'Wi-Fi kampus stabil untuk riset & kolaborasi.',
        'icon' => 'wifi',
    ],
    [
        'title' => 'Perpustakaan Digital',
        'desc' => 'Akses e-journal & koleksi buku terbaru.',
        'icon' => 'library',
    ],
    [
        'title' => 'Career Center',
        'desc' => 'CV clinic, magang, dan job fair rutin.',
        'icon' => 'career',
    ],
];

$carouselImages = [
    [
        'src' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?q=80&w=1200&auto=format&fit=crop',
        'name' => 'Rani — UI/UX Designer',
        'role' => 'Alumni DKV 2022',
        'quote' => 'Proyek real dengan brand lokal bikin portofolio cepat kebentuk. Lulus langsung kerja.',
    ],
    [
        'src' => 'https://images.unsplash.com/photo-1519764622345-23439dd774f0?q=80&w=1200&auto=format&fit=crop',
        'name' => 'Dimas — Software Engineer',
        'role' => 'Alumni Informatika 2021',
        'quote' => 'Kurikulumnya relevan, dosennya praktisi. Referral magang bantu masuk industri.',
    ],
    [
        'src' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1200&auto=format&fit=crop',
        'name' => 'Nadia — Business Analyst',
        'role' => 'Alumni SI 2020',
        'quote' => 'Banyak studi kasus nyata. Skills analitik kepake banget di kantor.',
    ],
];

$faq = [
    [
        'q' => 'Berapa biaya kuliah per semester?',
        'a' => 'Ada skema UKT fleksibel & beasiswa. Rata-rata lebih hemat dibanding kampus swasta sejenis.',
    ],
    [
        'q' => 'Apakah ada kelas malam/karyawan?',
        'a' => 'Ada. Jadwal dibuat adaptif untuk pekerja dengan dukungan materi online.',
    ],
    [
        'q' => 'Magang & penyaluran kerja?',
        'a' => 'Tersedia program magang terstruktur dan career center yang aktif menjembatani ke industri.',
    ],
    [
        'q' => 'Apakah bisa pindahan?',
        'a' => 'Bisa, dengan konversi SKS sesuai ketentuan program studi.',
    ],
];

function icon_svg($name)
{
    $icons = [
        'lab' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" width="24" height="24"><path d="M10 2a1 1 0 0 0-1 1v3.586L4.293 11.293A1 1 0 0 0 5 13h14a1 1 0 0 0 .707-1.707L15 6.586V3a1 1 0 0 0-1-1h-4Z"/><path d="M4 15a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3H4Z"/></svg>',
        'wifi' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" width="24" height="24"><path d="M12 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm6.364-2.364a9 9 0 0 0-12.728 0l1.414 1.414a7 7 0 0 1 9.9 0l1.414-1.414ZM21.192 12.95a12 12 0 0 0-18.384 0l1.414 1.415a10 10 0 0 1 15.556 0l1.414-1.415Z"/></svg>',
        'library' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" width="24" height="24"><path d="M4 5a2 2 0 0 1 2-2h3v18H6a2 2 0 0 1-2-2V5Zm7-2h2a2 2 0 0 1 2 2v16h-4V3Zm7 0h1a2 2 0 0 1 2 2v16h-3V3Z"/></svg>',
        'career' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" width="24" height="24"><path d="M9 12V7h6v5h5v7H4v-7h5Zm2-7h2V3h-2v2Z"/></svg>',
    ];
    return $icons[$name] ?? '';
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kampus BSI — Landing</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- ---------- NAVIGASI ---------- -->
    <nav class="nav" role="navigation" aria-label="Main Navigation">
        <div class="container nav-inner">
            <!-- Brand -->
            <div class="brand">
                <a href="/" aria-label="Kampus BSI home" style="display:flex;align-items:center;gap:12px">
                    <img src="https://bsi.today/wp-content/uploads/2021/05/logo-bsi.png" alt="BSI logo" />
                    <span>Kampus <span style="color:var(--accent)">BSI</span></span>
                </a>
            </div>

            <!-- Center links (hidden on mobile) -->
            <div class="nav-links" role="menubar" aria-label="Primary">
                <a href="index.php" role="menuitem" style="color:var(--blue-600)">Beranda</a>
                <a href="program.php" role="menuitem">Program Studi</a>
                <a href="news.php" role="menuitem">Berita</a>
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
            <a href="index.php" style="color:var(--blue-600)">Beranda</a>
            <a href="program.php">Program Studi</a>
            <a href="news.php">Berita</a>
            <a href="jadwal.php">Jadwal</a>
            <a href="login.php">Masuk</a>
            <a href="pendaftaran.php" style="margin-top:8px;font-weight:900">Daftar Sekarang</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero section">
        <div class="container">
            <div class="grid grid-2" style="align-items:center">
                <div>
                    <h1>Kuliah murah & kekinian? <br> Di <span style="color:var(--indigo-600)">BSI</span> aja!</h1>
                    <p>Kampus praktis untuk karier digital: kurikulum up-to-date, dosen praktisi, UKT ramah kantong, dan
                        jaringan magang luas.</p>
                    <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:12px">
                        <a class="btn" href="pendaftaran.php">Ayo Gabung</a>
                        <a class="btn btn--light" href="#kontak">Kontak Kami</a>
                    </div>
                    <div class="hero-stats">
                        <div class="stat">
                            <div class="num">98%</div>
                            <div class="lbl">Lulusan Bekerja/Melanjutkan</div>
                        </div>
                        <div class="stat">
                            <div class="num">150+</div>
                            <div class="lbl">Mitra Industri</div>
                        </div>
                        <div class="stat">
                            <div class="num">20K+</div>
                            <div class="lbl">Mahasiswa Aktif</div>
                        </div>
                    </div>
                </div>
                <div style="position:relative">
                    <div
                        style="border:1px solid #e5e7eb;border-radius:24px;box-shadow:var(--shadow);background:#fff;padding:8px">
                        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?q=80&w=1400&auto=format&fit=crop"
                            alt="Suasana Kampus" style="border-radius:18px">
                    </div>
                    <div style="position:absolute;bottom:-16px;left:-16px;display:none" class="hero-note">
                        <div
                            style="border:1px solid #e5e7eb;border-radius:16px;background:rgba(255,255,255,.7);backdrop-filter:blur(6px);padding:12px;box-shadow:var(--shadow)">
                            <p style="margin:0;font-weight:700;font-size:14px">Beasiswa Hingga 100%</p>
                            <p style="margin:4px 0 0;color:var(--slate-600);font-size:12px">Cek syarat & ketentuan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROGRAM STUDI -->
    <section id="program" class="section">
        <div class="container">
            <div class="mb-10">
                <h2 class="title">Program Studi Favorit</h2>
                <p class="subtitle">Fokus pada kebutuhan industri masa kini</p>
            </div>
            <div class="grid grid-3">
                <?php foreach ($programs as $p): ?>
                    <article class="card">
                        <img src="<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['title']) ?>"
                            style="height:180px;width:100%;object-fit:cover">
                        <div class="card-body">
                            <h3 style="margin:0 0 4px;font-size:20px;font-weight:800;color:#0f172a">
                                <?= htmlspecialchars($p['title']) ?>
                            </h3>
                            <p style="margin:6px 0 0;color:var(--slate-600);font-size:14px">
                                <?= htmlspecialchars($p['desc']) ?>
                            </p>
                            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:12px">
                                <?php foreach ($p['tags'] as $t): ?>
                                    <span class="badge"><?= htmlspecialchars($t) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="card-footer">
                            <span style="font-size:14px;color:#6b7280">Akreditasi:
                                <?= htmlspecialchars($p['akreditasi']) ?></span>
                            <a class="btn btn--light btn--sm" href="#">Detail</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FASILITAS -->
    <section id="fasilitas" class="section section--muted">
        <div class="container">
            <div class="mb-10">
                <h2 class="title">Fasilitas Unggulan</h2>
                <p class="subtitle">Dukungan penuh untuk kenyamanan belajar</p>
            </div>
            <div class="grid grid-4">
                <?php foreach ($fasilitas as $f): ?>
                    <div class="card" style="padding:24px;text-align:center">
                        <div style="color:var(--blue-600);margin-bottom:16px;display:flex;justify-content:center">
                            <?= icon_svg($f['icon']) ?>
                        </div>
                        <h3 style="font-size:18px;font-weight:700;margin-bottom:8px"><?= htmlspecialchars($f['title']) ?>
                        </h3>
                        <p style="font-size:14px;color:var(--slate-600)"><?= htmlspecialchars($f['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- TESTIMONI -->
    <section id="testimoni" class="section">
        <div class="container">
            <div class="mb-10">
                <h2 class="title">Kata Alumni</h2>
                <p class="subtitle">Mereka yang sudah sukses berkarier</p>
            </div>

            <div class="grid grid-3">
                <?php foreach ($carouselImages as $c): ?>
                    <div class="card" style="padding:24px">
                        <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
                            <img src="<?= htmlspecialchars($c['src']) ?>" alt="<?= htmlspecialchars($c['name']) ?>"
                                style="width:56px;height:56px;border-radius:50%;object-fit:cover">
                            <div>
                                <div style="font-weight:700;color:#0f172a"><?= htmlspecialchars($c['name']) ?></div>
                                <div style="font-size:13px;color:var(--slate-500)"><?= htmlspecialchars($c['role']) ?></div>
                            </div>
                        </div>
                        <p style="font-style:italic;color:var(--slate-600)">"<?= htmlspecialchars($c['quote']) ?>"</p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="section section--muted">
        <div class="container" style="max-width:800px">
            <div class="mb-10">
                <h2 class="title">Pertanyaan Umum</h2>
            </div>
            <div>
                <?php foreach ($faq as $index => $f): ?>
                    <div class="faq-item">
                        <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                            <?= htmlspecialchars($f['q']) ?>
                            <span style="font-size:20px">+</span>
                        </div>
                        <div class="faq-answer">
                            <?= htmlspecialchars($f['a']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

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
                        <li><a href="#">Program Studi</a></li>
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

        btn.addEventListener('click', () => {
            const isExpanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', !isExpanded);
            menu.style.display = isExpanded ? 'none' : 'flex';
        });

        // minor: show hero note on md+
        if (window.matchMedia('(min-width: 768px)').matches) {
            const note = document.querySelector('.hero-note');
            if (note) note.style.display = 'block';
        }
    </script>
</body>

</html>