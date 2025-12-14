<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Kampus BSI</title>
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
                <a href="news.php" role="menuitem">Berita</a>
                <a href="jadwal.php" role="menuitem">Jadwal</a>
            </div>

            <!-- Right side actions -->
            <div class="nav-actions">
                <!-- "Masuk" (login) desktop  -->
                <a class="btn-ghost nav-desktop-only" href="login.php"
                    style="color:var(--blue-600);border-color:var(--blue-200);background:var(--blue-50)">Masuk</a>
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
            <a href="news.php">Berita</a>
            <a href="jadwal.php">Jadwal</a>
            <a href="login.php" style="color:var(--blue-600)">Masuk</a>
            <a href="pendaftaran.php" style="margin-top:8px;font-weight:900">Daftar Sekarang</a>
        </div>
    </nav>

    <main class="container"
        style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:40px 16px">

        <div class="form-container" style="width:100%;max-width:420px;margin:0">
            <div class="form-header" style="text-align:center;margin-bottom:32px">
                <h1 style="font-size:1.8rem;margin-bottom:8px">Selamat Datang</h1>
                <p style="color:var(--slate-600)">Masuk untuk mengakses portal mahasiswa.</p>
            </div>

            <form action="#" method="POST">
                <div class="form-group">
                    <label for="email">Email / NIM</label>
                    <input type="text" id="email" name="email" class="form-control"
                        placeholder="Masukkan email atau NIM" required>
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="Masukkan kata sandi" required>
                </div>

                <div
                    style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;font-size:0.9rem">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin:0">
                        <input type="checkbox" style="width:auto;margin:0"> Ingat saya
                    </label>
                    <a href="#" style="color:var(--blue-600);text-decoration:none">Lupa sandi?</a>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Masuk</button>
            </form>

            <div style="text-align:center;margin-top:24px;font-size:0.9rem;color:var(--slate-600)">
                Belum punya akun? <a href="pendaftaran.php" style="color:var(--blue-600);font-weight:600">Daftar
                    Mahasiswa Baru</a>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer style="margin-top:auto">
        <div class="container text-center">
            &copy; <?= date('Y') ?> Kampus BSI | Portal Mahasiswa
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