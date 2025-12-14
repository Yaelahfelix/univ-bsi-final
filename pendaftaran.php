<?php
// daftar jurusan dan agama
$jurusan = [
  'Akuntansi',
  'Manajemen',
  'Teknik Industri',
  'Sistem Informasi',
  'Ilmu Komunikasi',
  'Teknologi Informasi'
];

$agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulir Pendaftaran Mahasiswa Baru - Kampus BSI</title>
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
      <a href="jadwal.php">Jadwal</a>
      <a href="login.php">Masuk</a>
      <a href="pendaftaran.php" style="margin-top:8px;font-weight:900">Daftar Sekarang</a>
    </div>
  </nav>

  <div class="form-container">
    <div class="form-header">
      <h2>Isi Data Pendaftaran</h2>
      <p style="color:var(--slate-600)">Lengkapi formulir di bawah ini dengan data yang valid.</p>
    </div>

    <form method="post" action="proses-pendaftaran.php">
      <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
      </div>

      <div class="form-group">
        <label for="nik">NIK</label>
        <input type="text" id="nik" name="nik" class="form-control"
          placeholder="Masukkan NIK (Nomor Induk Kependudukan)" required>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="contoh: nama@email.com" required>
      </div>

      <div class="form-group">
        <label for="telepon">Nomor HP</label>
        <input type="text" id="telepon" name="telepon" class="form-control" placeholder="Masukkan nomor HP aktif"
          required>
      </div>

      <div class="form-group">
        <label for="alamat">Alamat Lengkap</label>
        <textarea id="alamat" name="alamat" class="form-control" placeholder="Masukkan alamat tempat tinggal"
          required></textarea>
      </div>

      <div class="form-group">
        <label for="asal_sekolah">Asal Sekolah</label>
        <input type="text" id="asal_sekolah" name="asal_sekolah" class="form-control" placeholder="Nama SMA/SMK/MA asal"
          required>
      </div>

      <div class="form-group">
        <label for="jurusan">Program Studi Pilihan</label>
        <select id="jurusan" name="jurusan" class="form-control" required>
          <option value="">-- Pilih Program Studi --</option>
          <?php foreach ($jurusan as $j): ?>
            <option value="<?= htmlspecialchars($j) ?>"><?= htmlspecialchars($j) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="jenis_kelamin">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
          <option value="">-- Pilih Jenis Kelamin --</option>
          <option value="Laki-laki">Laki-laki</option>
          <option value="Perempuan">Perempuan</option>
        </select>
      </div>

      <div class="form-group">
        <label for="agama">Agama</label>
        <select id="agama" name="agama" class="form-control" required>
          <option value="">-- Pilih Agama --</option>
          <?php foreach ($agama as $a): ?>
            <option value="<?= htmlspecialchars($a) ?>"><?= htmlspecialchars($a) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:10px">Kirim
        Pendaftaran</button>
    </form>
  </div>

  <footer>
    <div class="container text-center">
      &copy; <?= date('Y') ?> Kampus BSI | Pendaftaran Mahasiswa Baru
    </div>
  </footer>

</body>

</html>