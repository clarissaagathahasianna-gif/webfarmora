<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Ulasan dan rating produk di dashboard Farmora. Lihat umpan balik pelanggan dan rating produk Anda.">
  <meta name="theme-color" content="#3A653C">
  <title>Ulasan & Rating — Farmora</title>
  <!-- Preconnect & font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="preload" href="assets/newlogo.svg" as="image">
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="dashboardUlasan.css">
  <link rel="stylesheet" href="footer.css">
</head>
<body>
  <div class="container">
    <!-- Sidebar -->
      <aside class="sidebar">
      <div class="logo">
        <img src="assets/newlogo.svg" alt="Logo">
      </div>
      <nav>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="dashboardProduk.php">Produk Saya</a>
        <a href="dashboardPesanan.php">Pesanan</a>
        <a href="#">Laporan Penjualan</a>
        <a href="#">Ulasan & Rating</a>
      </nav>
    </aside>

  <!-- Main Content -->
  <main id="main-content" class="main-content" role="main">
      <!-- Navbar -->
      <header class="navbar">
        <h2>Dashboard</h2>
        <!-- Accessible search form -->
        <form class="search-bar" action="#" method="get" role="search" aria-label="Site search">
          <button type="submit" class="search-btn" aria-label="Cari">
            <img src="assets/search.svg" alt="">
          </button>
          <input type="search" name="q" placeholder="Cari di sini..." aria-label="Cari di sini" autocomplete="off">
          <button type="button" class="search-clear" aria-label="Hapus pencarian" hidden>&times;</button>
        </form>
        <nav class="top-actions" aria-label="Aksi cepat">
          <ul class="nav-icons">
            <li>
              <a href="" class="nav-action" title="Keranjang" aria-label="Keranjang">
                <img src="assets/cart.svg" alt="" aria-hidden="true">
                <span class="sr-only">Keranjang</span>
              </a>
            </li>
            <li>
              <a href="#" class="nav-action" title="Pesan" aria-label="Pesan">
                <img src="assets/chat.svg" alt="" aria-hidden="true">
                <span class="sr-only">Pesan</span>
              </a>
            </li>
            <li>
              <a href="#" class="nav-action nav-action--notif" title="Notifikasi" aria-label="Notifikasi">
                <img src="assets/notifikasii.svg" alt="" aria-hidden="true">
                <span class="badge" aria-hidden="true">3</span>
                <span class="sr-only">Notifikasi (3)</span>
              </a>
            </li>
            <li>
              <a href="" class="nav-action" title="Pengaturan" aria-label="Pengaturan">
                <img src="assets/setting.svg" alt="" aria-hidden="true">
                <span class="sr-only">Pengaturan</span>
              </a>
            </li>
            <li>
              <a href="" class="nav-action nav-action--user" title="Akun saya" aria-label="Akun saya">
                <!-- fallback avatar; replace src with user avatar if available -->
                <img src="assets/user.svg" alt="" aria-hidden="true">
                <span class="sr-only">Akun saya</span>
              </a>
            </li>
          </ul>
        </nav>
      </header>

      <!-- Reviews Grid -->
      <div class="reviews-grid">
        <!-- Review Card -->
        <article class="review-card">
          <div class="review-media">
            <img src="assets/jagung.jpg" alt="Jagung Kang Uus" loading="lazy" fetchpriority="low">
          </div>
            <div class="review-content">
            <h3 class="product-name">Jagung Kang Uus</h3>
            <div class="meta-row">
              <div class="rating">
                <span class="star">★</span>
                <span>4.5</span>
              </div>
              <span class="badge badge-discount">Diskon 2%</span>
              <span class="badge badge-organic">100% Organik</span>
            </div>
            <div class="price">Rp5.000/Kg</div>
            <a href="dashboardUlasanDetail.php">
            <button type="button" class="btn-view">Lihat Ulasan</button>
            </a>
          </div>
        </article>

        <!-- Additional review cards (sample) -->
        <article class="review-card">
          <div class="review-media">
            <img src="assets/tomat.jpg" alt="Tomat Segar" loading="lazy" fetchpriority="low">
          </div>
          <div class="review-content">
            <h3 class="product-name">Tomat Segar</h3>
            <div class="meta-row">
              <div class="rating">
                <span class="star">★</span>
                <span>4.8</span>
              </div>
              <span class="badge badge-organic">100% Organik</span>
            </div>
            <div class="price">Rp8.000/Kg</div>
            <a href="dashboardUlasanDetail.php">
            <button class="btn-view">Lihat Ulasan</button>
            </a>
          </div>
        </article>

      </div>
    </main>                 
  </div>
  

  <!-- Search clear button script -->
  <script>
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
      clear && clear.addEventListener('click', function(){
        input.value = '';
        input.focus();
        updateClear();
      });

      updateClear();
    })();
  </script>
<?php include 'footer.php'; ?>
</body>

</html>

