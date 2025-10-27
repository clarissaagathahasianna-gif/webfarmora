
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Kebun</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body>
  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar" aria-label="Navigasi utama">
      <div class="logo">
        <img src="assets/newlogo.svg" alt="Logo Farmora">
      </div>
      <nav>
        <a href="dashboard.php" class="active" aria-current="page">Beranda</a>
        <a href="dashboardProduk.php">Produk Saya</a>
        <a href="dashboardPesanan.php">Pesanan</a>
        <a href="#">Laporan Penjualan</a>
        <a href="dashboardUlasan.php">Ulasan & Rating</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <!-- Navbar -->
      <header class="navbar" role="banner">
        <h2>Dashboard</h2>
        <!-- Accessible search form -->
        <form class="search-bar" action="#" method="get" role="search" aria-label="Pencarian di dashboard">
          <button type="submit" class="search-btn" aria-label="Cari">
            <img src="assets/search.svg" alt="Icon cari">
          </button>
          <input type="search" name="q" placeholder="Cari di sini..." aria-label="Cari di sini" autocomplete="off">
          <button type="button" class="search-clear" aria-label="Hapus pencarian" hidden>&times;</button>
        </form>
        <nav class="top-actions" aria-label="Aksi cepat">
          <ul class="nav-icons">
            <li>
              <a href="#" class="nav-action" title="Pesan" aria-label="Pesan">
                <img src="assets/chatNav.svg" alt="Icon Pesan" aria-hidden="true">
                <span class="sr-only">Pesan</span>
              </a>
            </li>
            <li>
              <a href="#" class="nav-action nav-action--notif" title="Notifikasi" aria-label="Notifikasi">
                <img src="assets/notifikasiNav.svg" alt="Icon Notifikasi" aria-hidden="true">
                <span class="badge" aria-hidden="true">3</span>
                <span class="sr-only">Notifikasi (3)</span>
              </a>
            </li>
            <li>
              <a href="" class="nav-action" title="Pengaturan" aria-label="Pengaturan">
                <img src="assets/settingNav.svg" alt="Icon Pengaturan" aria-hidden="true">
                <span class="sr-only">Pengaturan</span>
              </a>
            </li>
            <li>
              <a href="" class="nav-action nav-action--user" title="Akun saya" aria-label="Akun saya">
                <img src="assets/profile.png" alt="Foto profil pengguna" aria-hidden="true">
                <span class="sr-only">Akun saya</span>
              </a>
            </li>
          </ul>
        </nav>
      </header>

      <!-- Welcome Section -->
      <section class="welcome" aria-label="Selamat datang">
        <div class="text">
          <h3>“Kelola <span style="color: #34A853;">Kebun,</span> <span style="color: #8FB776;">Nikmati</span> Hasil”</h3>
          <p>
            "Tanam hasil terbaikmu, jadikan produktif, dan disertai prosesnya.
            Dashboard memantau pemasaran, penjualan, dan perkembangan kebun secara real-time."
          </p>
        </div>
        <div class="image">
          <img src="assets/petaniDashboard.png" alt="Ilustrasi Petani">
        </div>
      </section>

      <!-- Summary Cards -->
      <section class="cards" aria-label="Ringkasan kebun">
        <div class="card">
          <div class="card-icon"><img src="assets/pendapatanTotal.svg" alt="Pendapatan"></div>
          <p>Total Pendapatan Bulan Ini</p>
          <h2>Rp12.000.000</h2>
        </div>

        <div class="card card--sold">
          <div class="card-icon"><img src="assets/produkTotal.svg" alt="Produk Terjual"></div>
          <p>Total Produk Terjual Bulan Ini</p>
          <h2>284 Produk Terjual</h2>
        </div>

        <div class="card card--orders">
          <div class="card-icon"><img src="assets/pesanan.svg" alt="Pesanan"></div>
          <p>Pesanan Hari Ini</p>
          <h2>3 Pesanan</h2>
        </div>
      </section>

      <!-- Chart Section -->
      <section class="chart-section" aria-label="Grafik produk kebun">
        <h3>Grafik Produk Kebun Anda</h3>
        <p>Minggu ini</p>
        <canvas id="chart"></canvas>
      </section>

      <!-- Button -->
      <div class="add-button">
        <a href="dashboardProduk.php">
        <button id="addProductBtn">Tambah Produk</button>
        </a>
      </div>
    </main>
  </div>

  <script src="assets/js/dashboard.js"></script>
  <script>
    // Script untuk tombol clear pada search box
    (function(){
      const form = document.querySelector('.search-bar');
      if (!form) return;
      const input = form.querySelector('input[name="q"]');
      const clear = form.querySelector('.search-clear');

      function updateClear(){
        if (!clear) return;
        clear.hidden = !(input.value && input.value.length > 0);
      }

      input && input.addEventListener('input', updateClear);
      clear && clear.addEventListener('click', function(){
        input.value = '';
        input.focus();
        updateClear();
      });
      updateClear();
    })();
  </script>

<footer class="footer">
    <div class="footer-overlay"></div>

    <div class="footer-content">
      <div class="footer-left">
        <img src="assets/logoofarmora.svg" alt="Farmora Logo" class="footer-logo">
        <p class="footer-desc">
          “Farmora hadir untuk membantu petani dan masyarakat dalam merawat tanaman,
          memasarkan hasil kebun, dan menciptakan peluang baru.”
        </p>
      </div>

      <div class="footer-right">
        <div class="footer-section">
          <h3>Navigasi Cepat</h3>
          <ul>
            <li>PasarHijau</li>
            <li>WaktuHijau</li>
            <li>InfoHijau</li>
            <li>RuangHijau</li>
          </ul>
        </div>

        <div class="footer-section">
          <h3>Sosial Media</h3>
          <div class="social-icons">
            <img src="assets/facebook_icon.svg" alt="Facebook">
            <img src="assets/instagram_icon.svg" alt="Instagram">
            <img src="assets/twitter_icon.svg" alt="Twitter">
          </div>
        </div>

        <div class="footer-section">
          <h3>Kontak Kami</h3>
          <p>Telp: 081298739827</p>
          <p>Email: farmora@gmail.com</p>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      © 2025 Farmora. All rights reserved.
    </div>
  </footer>
</body>
</html>
