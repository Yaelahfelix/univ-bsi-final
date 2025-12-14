<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>New Student Registration & Schedule — Campus</title>
  <meta name="description" content="Register as a new student and check your registration schedule." />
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
        <a href="jadwal.php" role="menuitem" style="color:var(--blue-600)">Jadwal</a>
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
      <a href="news.php">Berita</a>
      <a href="jadwal.php" style="color:var(--blue-600)">Jadwal</a>
      <a href="login.php">Masuk</a>
      <a href="pendaftaran.php" style="margin-top:8px;font-weight:900">Daftar Sekarang</a>
    </div>
  </nav>

  <div class="container">
    <div class="schedule-layout">

      <!-- Main Content -->
      <main class="schedule-main">
        <div style="margin-bottom:24px">
          <h2 style="font-size:24px;color:var(--blue-800);margin-bottom:8px">Jadwal Registrasi Mahasiswa Baru</h2>
          <p style="color:var(--slate-600)">Cek jadwal wawancara dan tes online kamu di sini.</p>
        </div>

        <div class="controls" style="display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap">
          <select id="facultySelect" class="form-control" style="width:auto">
            <option value="all">Semua fakultas</option>
            <option value="Tekdus">Teknik industri</option>
            <option value="SI">Sistem informasi</option>
            <option value="TI">Teknologi informasi</option>
            <option value="Management">Management</option>
          </select>
          <select id="sessionSelect" class="form-control" style="width:auto">
            <option value="all">Semua sesi</option>
            <option value="morning">Pagi (08:00 - 11:00)</option>
            <option value="afternoon">Siang (12:00 - 15:00)</option>
          </select>
          <div style="display:flex;gap:8px;flex:1">
            <input id="search" type="text" class="form-control" placeholder="Cari nama atau NIM..." />
            <button class="btn" onclick="filterTable()">Cari</button>
          </div>
        </div>

        <div style="overflow-x:auto">
          <table id="scheduleTable" class="schedule-table">
            <thead>
              <tr>
                <th>Mahasiswa/Mahasiswi</th>
                <th>Fakultas</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <!-- Example rows; replace with server data -->
              <tr data-faculty="Tekdus" data-session="Pagi">
                <td>
                  <div style="font-weight:600;color:var(--slate-800)">Alvito Deannoval</div>
                  <div style="font-size:12px;color:var(--slate-500)">NIM: 17260184</div>
                </td>
                <td>Teknik industri</td>
                <td>10 Jan 2026</td>
                <td>09:00</td>
                <td><span class="badge" style="background:#dcfce7;color:#166534">Tatap muka</span></td>
              </tr>
              <tr data-faculty="SI" data-session="Siang">
                <td>
                  <div style="font-weight:600;color:var(--slate-800)">Rafli Firdaus</div>
                  <div style="font-size:12px;color:var(--slate-500)">NIM: 17261010</div>
                </td>
                <td>Sistem Informasi</td>
                <td>11 Jan 2026</td>
                <td>13:30</td>
                <td><span class="badge" style="background:#e0f2fe;color:#075985">Online</span></td>
              </tr>
              <tr data-faculty="TI" data-session="Pagi">
                <td>
                  <div style="font-weight:600;color:var(--slate-800)">Ferdinand Felix</div>
                  <div style="font-size:12px;color:var(--slate-500)">NIM: 17268888</div>
                </td>
                <td>Teknologi Informasi</td>
                <td>12 Jan 2026</td>
                <td>10:00</td>
                <td><span class="badge" style="background:#dcfce7;color:#166534">Tatap muka</span></td>
              </tr>
              <tr data-faculty="Management" data-session="Siang">
                <td>
                  <div style="font-weight:600;color:var(--slate-800)">Lintang</div>
                  <div style="font-size:12px;color:var(--slate-500)">NIM: 17246767</div>
                </td>
                <td>Management</td>
                <td>13 Jan 2026</td>
                <td>14:00</td>
                <td><span class="badge" style="background:#dcfce7;color:#166534">Tatap muka</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </main>

      <!-- Sidebar -->
      <aside class="schedule-sidebar">
        <h3 style="margin-bottom:20px;color:var(--blue-800)">Tata Cara Registrasi</h3>
        <div class="step-list">
          <div class="step-item">
            <div class="step-num">1</div>
            <div class="step-content">
              <h4>Isi Formulir Online</h4>
              <p>Lengkapi data diri dan detail akademis melalui website.</p>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">2</div>
            <div class="step-content">
              <h4>Upload Dokumen</h4>
              <p>Siapkan foto 4x6, KTP, Ijazah/SKL, dan KK.</p>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">3</div>
            <div class="step-content">
              <h4>Pembayaran</h4>
              <p>Lakukan pembayaran biaya pendaftaran & upload bukti.</p>
            </div>
          </div>
          <div class="step-item">
            <div class="step-num">4</div>
            <div class="step-content">
              <h4>Ujian Seleksi</h4>
              <p>Ikuti ujian online sesuai jadwal yang ditentukan.</p>
            </div>
          </div>
        </div>

        <div style="margin-top:32px;padding-top:24px;border-top:1px solid #e5e7eb">
          <h4 style="margin-bottom:12px">Butuh Bantuan?</h4>
          <div class="faq-item">
            <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
              Dokumen apa saja? <span style="font-size:16px">+</span>
            </div>
            <div class="faq-answer">
              Pas foto 4x6, Fotocopy KTP, Surat Kelulusan/Transcript nilai, Akta kelahiran dan Kartu Keluarga.
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
              Bisa reschedule? <span style="font-size:16px">+</span>
            </div>
            <div class="faq-answer">
              Saat ini belum bisa reschedule. Pastikan hadir sesuai jadwal.
            </div>
          </div>
        </div>
      </aside>

    </div>
  </div>

  <footer>
    <div class="container text-center">
      © <span id="year"></span> Registrasi Mahasiswa • Support: <a href="mailto:info@bsi.ac.id"
        style="color:var(--blue-600)">info@bsi.ac.id</a>
    </div>
  </footer>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();

    // Simple filtering (client-side)
    function filterTable() {
      const fac = document.getElementById('facultySelect').value;
      const sess = document.getElementById('sessionSelect').value;
      const q = (document.getElementById('search').value || '').toLowerCase();
      const rows = document.querySelectorAll('#scheduleTable tbody tr');

      rows.forEach(r => {
        const rowFac = r.dataset.faculty || 'all';
        const rowSess = r.dataset.session || 'all';
        const text = r.textContent.toLowerCase();

        const facMatch = fac === 'all' || rowFac === fac;
        const sessMatch = sess === 'all' || rowSess === sess;
        const qMatch = q === '' || text.indexOf(q) !== -1;

        r.style.display = (facMatch && sessMatch && qMatch) ? '' : 'none';
      });
    }

    // Optional: quick filter when selects change
    document.getElementById('facultySelect').addEventListener('change', filterTable);
    document.getElementById('sessionSelect').addEventListener('change', filterTable);
  </script>
</body>

</html>