<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Halaman produk dashboard kebun Farmora">
    <title>Produk Saya — Dashboard Kebun</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="dashboardProduk.css">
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
        <a href="dashboard.php">Beranda</a>
        <a href="dashboardProduk.php" class="active" aria-current="page">Produk Saya</a>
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

      <!-- Products Grid -->
      <section class="products-grid" aria-label="Daftar produk" role="list">
        <article class="product-card" role="listitem">
          <div class="product-media">
            <img src="assets/ttmat.jpg" alt="Tomat Segar" loading="lazy">
            <button class="edit-btn" aria-label="Sunting produk" type="button"><img src="assets/edit.svg" alt="Sunting"></button>
          </div>
          <div class="product-body">
            <h3 class="product-title">Tomat Segar</h3>
            <div class="product-meta">
              <span class="badge discount">Diskon 12%</span>
              <span class="rating">★ <strong>4.5</strong></span>
            </div>
            <div class="product-price">
              <div class="price-current">RP7.000/Kg</div>
              <div class="price-old">RP8.000/Kg</div>
            </div>
            <div class="product-footer">
              <div class="sold">1RB + Terjual</div>
            </div>
          </div>
  </article>
        <article class="product-card" role="listitem">
          <div class="product-media">
            <img src="assets/ttmat.jpg" alt="Tomat Segar" loading="lazy">
            <button class="edit-btn" aria-label="Sunting produk" type="button"><img src="assets/edit.svg" alt="Sunting"></button>
          </div>
          <div class="product-body">
            <h3 class="product-title">Tomat Segar</h3>
            <div class="product-meta">
              <span class="badge discount">Diskon 12%</span>
              <span class="rating">★ <strong>4.5</strong></span>
            </div>
            <div class="product-price">
              <div class="price-current">RP7.000/Kg</div>
              <div class="price-old">RP8.000/Kg</div>
            </div>
            <div class="product-footer">
              <div class="sold">1RB + Terjual</div>
            </div>
          </div>
  </article>

        <!-- Duplicate sample cards (replace with dynamic content as needed) -->
        <article class="product-card" role="listitem">
          <div class="product-media">
            <img src="assets/ttmat.jpg" alt="Selada Hijau" loading="lazy">
            <button class="edit-btn" aria-label="Sunting produk" type="button"><img src="assets/edit.svg" alt="Sunting"></button>
          </div>
          <div class="product-body">
            <h3 class="product-title">Selada Hijau</h3>
            <div class="product-meta">
              <span class="badge discount">Diskon 5%</span>
              <span class="rating">★ <strong>4.2</strong></span>
            </div>
            <div class="product-price">
              <div class="price-current">RP4.500/Kg</div>
              <div class="price-old">RP4.800/Kg</div>
            </div>
            <div class="product-footer">
              <div class="sold">200 + Terjual</div>
            </div>
          </div>
        </article>
      </section>

          <!-- Button -->
      <div class="add-button">
        <a id="addProductBtn" href="tambahProduk.php">Tambah Produk</a>
      </div>

    </main>
  </div>

  <script src="assets/js/dashboard.js"></script>
  <script>
    // Small script to manage the clear button for the search box
    (function(){
      const form = document.querySelector('.search-bar');
      if (!form) return;
      const input = form.querySelector('input[name="q"]');
      const clear = form.querySelector('.search-clear');

      function updateClear(){
        if (!clear) return;
        if (input.value && input.value.length > 0){
          clear.hidden = false;
        } else {
          clear.hidden = true;
        }
      }

      input && input.addEventListener('input', updateClear);
      if (clear){
        clear.addEventListener('click', function(){
          input.value = '';
          input.focus();
          updateClear();
        });
      }

      // initialize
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
