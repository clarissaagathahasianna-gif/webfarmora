<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Detail ulasan untuk produk Jagung Kang Uus di dashboard Farmora.">
  <meta name="theme-color" content="#3A653C">
  <title>Detail Ulasan — Farmora</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="preload" href="assets/newlogo.svg" as="image">
  <link rel="stylesheet" href="dashboardUlasanDetail.css">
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
        <a href="dashboard.php">Dashboard</a>
        <a href="dashboardProduk.php">Produk Saya</a>
        <a href="dashboardPesanan.php">Pesanan</a>
        <a href="dashboardUlasan.php" class="active">Ulasan & Rating</a>
      </nav>
    </aside>

    <main class="main-content">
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
      <!-- Product Header -->
      <section class="product-header">
        <div class="product-image">
          <img src="assets/jagung.jpg" alt="Jagung Kang Uus">
        </div>
        <div class="product-info">
          <h1 class="product-title">Jagung Kang Uus</h1>
          <div class="product-meta">
            <span class="badge badge-green">Diskon 2%</span>
            <span class="badge badge-yellow">100% Organik</span>
            <span class="badge badge-green">IRB + Terjual</span>
          </div>
          <div class="price">Rp5.000/Kg</div>
        </div>
      </section>

      <!-- Rating Summary -->
      <section class="rating-summary">
        <div class="rating-overall">
          <span>★</span>
          <span>4.7</span>
          <span style="font-size: 1rem; color: #666">/5</span>
        </div>

        <div class="rating-stats">
          <div class="rating-bar">
            <div class="rating-stars">
              <span>★</span>
              <span>5</span>
            </div>
            <div class="bar-container">
              <div class="bar-fill" style="width: 85%"></div>
            </div>
            <span class="rating-count">(85)</span>
          </div>

          <div class="rating-bar">
            <div class="rating-stars">
              <span>★</span>
              <span>4</span>
            </div>
            <div class="bar-container">
              <div class="bar-fill" style="width: 65%"></div>
            </div>
            <span class="rating-count">(55)</span>
          </div>

          <div class="rating-bar">
            <div class="rating-stars">
              <span>★</span>
              <span>3</span>
            </div>
            <div class="bar-container">
              <div class="bar-fill" style="width: 35%"></div>
            </div>
            <span class="rating-count">(15)</span>
          </div>

          <div class="rating-bar">
            <div class="rating-stars">
              <span>★</span>
              <span>2</span>
            </div>
            <div class="bar-container">
              <div class="bar-fill" style="width: 10%"></div>
            </div>
            <span class="rating-count">(3)</span>
          </div>

          <div class="rating-bar">
            <div class="rating-stars">
              <span>★</span>
              <span>1</span>
            </div>
            <div class="bar-container">
              <div class="bar-fill" style="width: 5%"></div>
            </div>
            <span class="rating-count">(2)</span>
          </div>
        </div>
      </section>

      <!-- Review List -->
      <section class="review-list">
        <!-- Review Card 1 -->
        <article class="review-card">
          <div class="reviewer">
            <div class="reviewer-avatar">
              <img src="assets/ava.png" alt="Ujang Suharman">
            </div>
            <div class="reviewer-info">
              <div class="reviewer-name">Ujang Suharman</div>
              <div class="review-date">07 Oktober 2025</div>
            </div>
            <div class="reviewer-rating">★★★★★</div>
          </div>
          <div class="review-photos">
            <div class="review-photo">
              <img src="assets/cabairawit.jpg" alt="Review photo 1" loading="lazy">
            </div>
            <div class="review-photo">
              <img src="assets/cabairawit.jpg" alt="Review photo 2" loading="lazy">
            </div>
            <div class="review-photo">
              <img src="assets/cabairawit.jpg" alt="Review photo 3" loading="lazy">
            </div>
          </div>
          <p class="review-comment">
            Pesanan cepat sampai nya dan kualitas nya bagus, marketnya pokoknya
          </p>
        </article>

        <!-- Review Card 2 -->
        <article class="review-card">
          <div class="reviewer">
            <div class="reviewer-avatar">
              <img src="assets/ava.png" alt="Udin Samudin">
            </div>
            <div class="reviewer-info">
              <div class="reviewer-name">Udin Samudin</div>
              <div class="review-date">05 Oktober 2025</div>
            </div>
            <div class="reviewer-rating">★★★★★</div>
          </div>
          <div class="review-photos">
            <div class="review-photo">
              <img src="assets/cabairawit.jpg" alt="Review photo 4" loading="lazy">
            </div>
            <div class="review-photo">
              <img src="assets/cabairawit.jpg"alt="Review photo 5" loading="lazy">
            </div>
          </div>
          <p class="review-comment">
            Pesanan cepat sampai nya dan kualitas nya bagus, marketnya pokoknya
          </p>
        </article>

        <!-- Review Card 3 -->
        <article class="review-card">
          <div class="reviewer">
            <div class="reviewer-avatar">
              <img src="assets/ava.png" alt="Bi Yeyep">
            </div>
            <div class="reviewer-info">
              <div class="reviewer-name">Bi Yeyep</div>
              <div class="review-date">03 Oktober 2025</div>
            </div>
            <div class="reviewer-rating">★★★</div>
          </div>
          <div class="review-photos">
            <div class="review-photo">
              <img src="assets/cabairawit.jpg" alt="Review photo 6" loading="lazy">
            </div>
          </div>
          <p class="review-comment">
            Pesanan cepat sampai nya dan kualitas nya bagus, marketnya pokoknya
          </p>
        </article>

        <!-- Pagination -->
        <nav class="pagination" aria-label="Navigasi halaman">
          <div class="page-item" aria-label="Sebelumnya">←</div>
          <div class="page-item active">1</div>
          <div class="page-item">2</div>
          <div class="page-item">3</div>
          <div class="page-item">4</div>
          <div class="page-item">5</div>
          <div class="page-item" aria-label="Selanjutnya">→</div>
        </nav>
      </section>
    </main>
  </div>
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