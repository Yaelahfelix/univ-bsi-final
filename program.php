<?php
// ===================== DATA =====================
$favoritePrograms = [
  [
    'title' => 'Informatika',
    'desc' => 'Ngoding full-stack, AI dasar, dan DevOps praktis bareng dosen praktisi.',
    'tags' => ['Full-Stack', 'AI', 'DevOps'],
    'image' => 'https://images.unsplash.com/photo-1763568258492-7c006595375a?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8c3lzdGVtJTIwaW5mb3JtYXRpb258ZW58MHx8MHx8fDA%3D',
  ],
  [
    'title' => 'Sistem Informasi',
    'desc' => 'Analisis bisnis-IT, ERP, dan data untuk optimalisasi proses.',
    'tags' => ['Bisnis-IT', 'ERP', 'Data'],
    'image' => 'https://plus.unsplash.com/premium_photo-1661515344184-5c0b72ded4bd?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8aW5mb3JtYXRpa2F8ZW58MHx8MHx8fDA%3D',
  ],
  [
    'title' => 'Desain Komunikasi Visual',
    'desc' => 'Branding, UI/UX, dan motion untuk industri kreatif.',
    'tags' => ['UI/UX', 'Branding', 'Motion'],
    'image' => 'https://images.unsplash.com/photo-1605606722649-39761c5a3397?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8ZGVzaWduJTIwdmlzdWFsJTIwY29tdW5pY2F0aW9ufGVufDB8fDB8fHww',
  ],
];

$levels = [
  ['name' => 'd3', 'title' => 'Diploma (D3)'],
  ['name' => 's1', 'title' => 'Sarjana (S1)'],
  ['name' => 's2', 'title' => 'Magister (S2)'],
];

$programsByLevel = [
  'd3' => [
    [
      'code' => 'd3-si',
      'name' => 'D3 Sistem Informasi',
      'duration' => '3 Tahun',
      'degree' => 'Ahli Madya (A.Md.)',
      'summary' => 'Fokus analisis proses & implementasi ERP untuk bisnis.',
      'tags' => ['ERP', 'Bisnis-IT', 'Database'],
      'banner' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=1200&auto=format&fit=crop',
    ],
    [
      'code' => 'd3-ti',
      'name' => 'D3 Teknologi Informasi',
      'duration' => '3 Tahun',
      'degree' => 'Ahli Madya (A.Md.)',
      'summary' => 'Dasar pemrograman, jaringan, dan administrasi sistem.',
      'tags' => ['Networking', 'SysAdmin', 'Pemrograman'],
      'banner' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8aW5mb3JtYXRpb24lMjBUZWNobm9sb2d5fGVufDB8fDB8fHww',
    ],
  ],
  's1' => [
    [
      'code' => 'if',
      'name' => 'S1 Informatika',
      'duration' => '4 Tahun',
      'degree' => 'S.Kom.',
      'summary' => 'Full-stack, AI dasar, dan praktik DevOps bareng dosen praktisi.',
      'tags' => ['Full-Stack', 'AI', 'DevOps'],
      'banner' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1200&auto=format&fit=crop',
    ],
    [
      'code' => 'si',
      'name' => 'S1 Sistem Informasi',
      'duration' => '4 Tahun',
      'degree' => 'S.Kom.',
      'summary' => 'Bridging bisnis dan teknologi untuk optimasi proses.',
      'tags' => ['Bisnis-IT', 'ERP', 'Data'],
      'banner' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=1200&auto=format&fit=crop',
    ],
    [
      'code' => 'ti',
      'name' => 'S1 Teknologi Informasi',
      'duration' => '4 Tahun',
      'degree' => 'S.Kom.',
      'summary' => 'Arsitektur sistem, jaringan, keamanan, dan komputasi awan.',
      'tags' => ['Cloud', 'Security', 'Networking'],
      'banner' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8aW5mb3JtYXRpb24lMjBUZWNobm9sb2d5fGVufDB8fDB8fHww',
    ],
    [
      'code' => 'ik',
      'name' => 'S1 Ilmu Komunikasi',
      'duration' => '4 Tahun',
      'degree' => 'S.Ikom.',
      'summary' => 'Strategi komunikasi, public relations, media digital & content.',
      'tags' => ['PR', 'Content', 'Media'],
      'banner' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cHVibGljJTIwc3BlYWtpbmd8ZW58MHx8MHx8fDA%3D',
    ],
    [
      'code' => 'mnj',
      'name' => 'S1 Manajemen',
      'duration' => '4 Tahun',
      'degree' => 'S.M.',
      'summary' => 'Manajemen pemasaran, SDM, operasi, dan kewirausahaan.',
      'tags' => ['Marketing', 'HR', 'Operation'],
      'banner' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?q=80&w=1200&auto=format&fit=crop',
    ],
    [
      'code' => 'akt',
      'name' => 'S1 Akuntansi',
      'duration' => '4 Tahun',
      'degree' => 'S.Ak.',
      'summary' => 'Akuntansi keuangan, audit, perpajakan, dan sistem informasi akuntansi.',
      'tags' => ['Keuangan', 'Audit', 'Pajak'],
      'banner' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?q=80&w=1200&auto=format&fit=crop',
    ],
    [
      'code' => 'ti-ind',
      'name' => 'S1 Teknik Industri',
      'duration' => '4 Tahun',
      'degree' => 'S.T.',
      'summary' => 'Optimasi proses, supply chain, ergonomi, dan manajemen kualitas.',
      'tags' => ['Supply Chain', 'Lean', 'Quality'],
      'banner' => 'https://plus.unsplash.com/premium_photo-1661877094677-d153c2d2aac4?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8aW5kdXN0cmlhbCUyMEVuZ2luZWVyaW5nfGVufDB8fDB8fHww',
    ],
    [
      'code' => 'dkv',
      'name' => 'S1 Desain Komunikasi Visual',
      'duration' => '4 Tahun',
      'degree' => 'S.Ds.',
      'summary' => 'Branding, UI/UX, dan motion untuk industri kreatif.',
      'tags' => ['UI/UX', 'Branding', 'Motion'],
      'banner' => 'https://images.unsplash.com/photo-1759984782050-981de6a25d55?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8dmlzdWFsJTIwY29tbXVuaWNhdGlvbiUyMGRlc2lnbnxlbnwwfHwwfHx8MA%3D%3D',
    ],
  ],
  's2' => [
    [
      'code' => 'mi',
      'name' => 'S2 Magister Informatika',
      'duration' => '2 Tahun',
      'degree' => 'M.Kom.',
      'summary' => 'Riset terapan AI/ML dan arsitektur sistem skala besar.',
      'tags' => ['AI/ML', 'Big Data', 'Cloud'],
      'banner' => 'https://images.unsplash.com/photo-1617240016072-d92174e44171?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8aW5mb3JtYXRpY3N8ZW58MHx8MHx8fDA%3D',
    ],
  ],
];

$highlights = [
  [
    'code' => 'if',
    'title' => 'Informatika',
    'tags' => ['Full-Stack', 'AI', 'DevOps'],
    'courses' => ['Algoritma & Struktur Data', 'Web Full-Stack', 'Machine Learning Dasar', 'CI/CD & Cloud'],
  ],
  [
    'code' => 'si',
    'title' => 'Sistem Informasi',
    'tags' => ['ERP', 'Analis Proses', 'Data'],
    'courses' => ['Analisis & Perancangan SI', 'ERP & Business Process', 'Data Warehouse', 'Manajemen Proyek TI'],
  ],
  [
    'code' => 'dkv',
    'title' => 'Desain Komunikasi Visual',
    'tags' => ['UI/UX', 'Branding', 'Motion'],
    'courses' => ['Tipografi & Layout', 'Desain UI/UX', 'Brand Strategy', 'Motion Graphics'],
  ],
];

$careers = [
  [
    'title' => 'Informatika',
    'desc' => 'Fokus pengembangan perangkat lunak dan infrastrukur modern.',
    'roles' => ['Software Engineer', 'Data Engineer', 'DevOps Engineer', 'QA Engineer'],
  ],
  [
    'title' => 'Sistem Informasi',
    'desc' => 'Penghubung kebutuhan bisnis dan solusi teknologi.',
    'roles' => ['System Analyst', 'ERP Consultant', 'Product Owner', 'Data Analyst'],
  ],
  [
    'title' => 'Desain Komunikasi Visual',
    'desc' => 'Desain pengalaman yang bernilai untuk brand & produk.',
    'roles' => ['UI/UX Designer', 'Visual Designer', 'Motion Designer', 'Art Director'],
  ],
];

$partnerLogos = [
  'https://dummyimage.com/300x120/ededed/0d0d0d&text=Partner+A',
  'https://dummyimage.com/300x120/ededed/0d0d0d&text=Partner+B',
  'https://dummyimage.com/300x120/ededed/0d0d0d&text=Partner+C',
  'https://dummyimage.com/300x120/ededed/0d0d0d&text=Partner+D',
  'https://dummyimage.com/300x120/ededed/0d0d0d&text=Partner+E',
  'https://dummyimage.com/300x120/ededed/0d0d0d&text=Partner+F',
];

$alumni = [
  ['name' => 'Rizal Pratama', 'role' => 'Software Engineer', 'company' => 'Startup Fintech', 'avatar' => 'https://i.pravatar.cc/150?img=12', 'quote' => 'Belajar full-stack & DevOps bikin transisi ke dunia kerja jadi mulus.'],
  ['name' => 'Nadia Putri', 'role' => 'UI/UX Designer', 'company' => 'Studio Kreatif', 'avatar' => 'https://i.pravatar.cc/150?img=5', 'quote' => 'Project real dengan mitra industri nambah portofolio yang kuat.'],
  ['name' => 'Adit W.', 'role' => 'ERP Consultant', 'company' => 'Konsultan TI', 'avatar' => 'https://i.pravatar.cc/150?img=23', 'quote' => 'Fondasi bisnis-IT di SI kepake banget pas handle implementasi ERP.'],
];

$activeLevel = 'd3';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Program Studi di Kampus BSI</title>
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
        <a href="program.php" role="menuitem" style="color:var(--blue-600)">Program Studi</a>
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
      <a href="index.php">Beranda</a>
      <a href="program.php" style="color:var(--blue-600)">Program Studi</a>
      <a href="news.php">Berita</a>
      <a href="jadwal.php">Jadwal</a>
      <a href="login.php">Masuk</a>
      <a href="pendaftaran.php" style="margin-top:8px;font-weight:900">Daftar Sekarang</a>
    </div>
  </nav>

  <main class="container">
    <!-- HERO -->
    <section class="center section" style="margin-top:40px">
      <h1
        style="font-size:3rem;margin-bottom:16px;background:linear-gradient(90deg, #1d4ed8, #4338ca);-webkit-background-clip:text;color:transparent">
        Program Studi di Kampus BSI</h1>
      <p class="muted" style="max-width:680px;margin:0 auto;font-size:1.1rem">Fokus pada kebutuhan industri masa kini
        dengan kurikulum
        up-to-date, dosen praktisi, dan ekosistem karier nyata.</p>
      <div style="margin-top:24px">
        <a href="pendaftaran.php" class="btn btn-primary">Daftar Sekarang</a>
      </div>
    </section>

    <!-- PROGRAM FAVORIT -->
    <section id="program-favorit" class="section">
      <h2 class="center">Program Studi Favorit</h2>
      <div class="grid grid-3">
        <?php foreach ($favoritePrograms as $program): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($program['image']) ?>" alt=""
              style="width:100%;height:180px;object-fit:cover;border-radius:12px 12px 0 0">
            <div class="card-body">
              <h3 style="font-size:1.125rem;font-weight:700;margin:4px 0 0"><?= htmlspecialchars($program['title']) ?>
              </h3>
              <p class="muted" style="font-size:.95rem;margin-top:6px"><?= htmlspecialchars($program['desc']) ?></p>
              <div class="badges mt-4" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px">
                <?php foreach ($program['tags'] as $tag): ?>
                  <span class="badge"><?= htmlspecialchars($tag) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="card-footer">
              <a href="pendaftaran.php" class="btn btn--sm btn-primary" style="width:100%;text-align:center">Daftar</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- DAFTAR LENGKAP PROGRAM -->
    <section id="daftar-program" class="section">
      <div style="text-align:center;margin-bottom:24px">
        <h2>Daftar Lengkap Program</h2>
        <p class="muted">Pilih jenjang untuk melihat semua program studi.</p>
      </div>

      <div class="tabs" style="display:flex;justify-content:center;gap:12px;margin-bottom:24px">
        <?php foreach ($levels as $l): ?>
          <button class="btn btn--light tab-btn <?= $l['name'] === $activeLevel ? 'active' : '' ?>"
            data-level="<?= $l['name'] ?>" style="border-radius:999px"><?= htmlspecialchars($l['title']) ?></button>
        <?php endforeach; ?>
      </div>

      <?php foreach ($programsByLevel as $levelName => $programs): ?>
        <div class="grid grid-3 level-pane" data-level-pane="<?= $levelName ?>"
          style="display:<?= $levelName === $activeLevel ? 'grid' : 'none' ?>">
          <?php foreach ($programs as $p): ?>
            <article class="card" style="display:flex;flex-direction:column">
              <img src="<?= htmlspecialchars($p['banner']) ?>" alt=""
                style="width:100%;height:160px;object-fit:cover;border-radius:12px 12px 0 0">
              <div class="card-body" style="flex:1">
                <h3 style="font-size:1.05rem;font-weight:600;"><?= htmlspecialchars($p['name']) ?></h3>
                <p class="muted" style="font-size:.95rem;margin-top:4px;"><?= htmlspecialchars($p['summary']) ?></p>
                <div class="badges mt-4" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px">
                  <span class="badge" style="background:#f3f4f6"><?= htmlspecialchars($p['duration']) ?></span>
                  <span class="badge" style="background:#eef2ff;color:#3730a3"><?= htmlspecialchars($p['degree']) ?></span>
                </div>
                <div class="badges mt-4" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px">
                  <?php foreach ($p['tags'] as $t): ?>
                    <span class="badge"><?= htmlspecialchars($t) ?></span>
                  <?php endforeach; ?>
                </div>
              </div>
              <div class="card-footer">
                <a class="btn btn-primary" href="pendaftaran.php" style="width:100%;text-align:center">Daftar</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </section>

    <!-- KURIKULUM -->
    <section id="kurikulum" class="section">
      <h2>Kurikulum Unggulan</h2>
      <p class="muted">Mata kuliah inti & kompetensi yang ditekankan di tiap program.</p>

      <div class="accordion mt-6" id="acc"
        style="border:1px solid var(--slate-200);border-radius:16px;overflow:hidden;margin-top:24px">
        <?php foreach ($highlights as $idx => $p):
          $panelId = 'acc-' . $idx; ?>
          <div class="acc-item" style="border-bottom:1px solid var(--slate-200)">
            <div class="acc-header" data-acc-toggle="<?= $panelId ?>"
              style="padding:16px 20px;display:flex;justify-content:space-between;align-items:center;cursor:pointer;background:#fff">
              <span class="acc-title" style="font-weight:600"><?= htmlspecialchars($p['title']) ?></span>
              <div class="acc-tags" style="display:flex;gap:8px">
                <?php foreach ($p['tags'] as $t): ?>
                  <span class="badge"><?= htmlspecialchars($t) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="acc-content" id="<?= $panelId ?>"
              style="max-height:0;overflow:hidden;transition:max-height .25s ease;background:#f8fafc">
              <ul style="padding:16px 32px;margin:0;color:var(--slate-700)">
                <?php foreach ($p['courses'] as $c): ?>
                  <li><?= htmlspecialchars($c) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- KARIER -->
    <section id="karier" class="section">
      <h2>Peluang Karier</h2>
      <p class="muted">Gambaran jalur karier lulusan sesuai kebutuhan industri.</p>

      <div class="grid grid-3 mt-6" style="margin-top:24px">
        <?php foreach ($careers as $k): ?>
          <article class="card">
            <div class="card-body">
              <h3 style="font-size:1.05rem;font-weight:600;"><?= htmlspecialchars($k['title']) ?></h3>
              <p class="muted" style="font-size:.95rem;margin-top:4px;"><?= htmlspecialchars($k['desc']) ?></p>
              <div class="badges mt-4" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px">
                <?php foreach ($k['roles'] as $r): ?>
                  <span class="badge"><?= htmlspecialchars($r) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- INDUSTRI -->
    <section id="industri" class="section">
      <h2>Kerjasama Industri & Magang</h2>
      <p class="muted">Akses ke 150+ mitra industri untuk magang, proyek real, dan rekrutmen.</p>

      <div class="partner-grid mt-6"
        style="display:grid;grid-template-columns:repeat(auto-fit, minmax(120px, 1fr));gap:16px;margin-top:24px">
        <?php foreach ($partnerLogos as $logo): ?>
          <div class="partner"
            style="background:#fff;border:1px solid var(--slate-200);border-radius:12px;padding:12px;display:flex;align-items:center;justify-content:center">
            <img src="<?= htmlspecialchars($logo) ?>" alt="partner" style="max-height:40px">
          </div>
        <?php endforeach; ?>
      </div>

      <article class="card mt-6" style="margin-top:24px;background:var(--blue-50);border-color:var(--blue-200)">
        <div class="card-body">
          <p style="color:var(--blue-800)">Program magang berlangsung 1–2 semester di akhir masa studi, dengan opsi
            <span style="font-weight:600">penempatan kerja</span> bagi mahasiswa berprestasi.
          </p>
        </div>
      </article>
    </section>

    <!-- ALUMNI -->
    <section id="testimoni" class="section">
      <h2>Cerita Alumni</h2>
      <div class="grid grid-3 mt-6" style="margin-top:24px">
        <?php foreach ($alumni as $a): ?>
          <article class="card alumni-card">
            <div class="card-body">
              <div class="alumni-head" style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                <img src="<?= htmlspecialchars($a['avatar']) ?>" alt=""
                  style="width:40px;height:40px;border-radius:50%;object-fit:cover">
                <div>
                  <p style="font-weight:700;line-height:1.1;margin:0;">
                    <?= htmlspecialchars($a['name']) ?>
                  </p>
                  <p class="muted" style="font-size:12px;margin-top:2px;">
                    <?= htmlspecialchars($a['role']) ?> • <?= htmlspecialchars($a['company']) ?>
                  </p>
                </div>
              </div>
              <p style="color:var(--slate-700);font-size:.95rem;line-height:1.6;font-style:italic">
                “<?= htmlspecialchars($a['quote']) ?>”
              </p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>


    <section class="center pt-6 border-t section"
      style="margin-top:64px;text-align:center;border-top:1px solid var(--slate-200);padding-top:24px">
      <p class="muted" style="font-size:.9rem;margin-top:8px">
        Belum yakin? <a class="underline" href="#" style="color:var(--blue-600)">Unduh brosur lengkap</a>.
      </p>
    </section>
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand">
            <img src="https://bsi.today/wp-content/uploads/2021/05/logo-bsi.png" alt="BSI Logo" style="height:32px">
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

    // Tabs
    const tabBtns = document.querySelectorAll('.tab-btn');
    const panes = document.querySelectorAll('[data-level-pane]');
    tabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        const lvl = btn.getAttribute('data-level');
        tabBtns.forEach(b => {
          b.classList.toggle('active', b === btn);
          if (b === btn) {
            b.classList.remove('btn--light');
            b.classList.add('btn-primary');
          } else {
            b.classList.add('btn--light');
            b.classList.remove('btn-primary');
          }
        });
        panes.forEach(p => { p.style.display = (p.getAttribute('data-level-pane') === lvl) ? 'grid' : 'none'; });
      });
    });

    // Accordion
    document.querySelectorAll('[data-acc-toggle]').forEach(h => {
      h.addEventListener('click', () => {
        const id = h.getAttribute('data-acc-toggle');
        const panel = document.getElementById(id);
        const isOpen = panel.style.maxHeight !== '0px' && panel.style.maxHeight !== '';

        panel.style.maxHeight = isOpen ? '0px' : (panel.scrollHeight + 20) + 'px';
      });
    });
  </script>
</body>

</html>