
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Detail pesanan di dashboard Farmora">
  <meta name="theme-color" content="#3A653C">
    
  <title>Detail Pesanan — Farmora</title>
    
  <!-- Preload critical assets -->
  <link rel="preload" href="assets/newlogo.svg" as="image">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
  <!-- Stylesheets -->
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="dashboardPesananDetail.css">
  <link rel="stylesheet" href="footer.css">
    
  <!-- Critical inline styles -->
  <style>
    .container { align-items: flex-start; }
    :root {
      color-scheme: light;
      accent-color: #3A653C;
    }
  </style>
</head>
<body class="dashboard-page">
  <div class="container">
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
              <a href="#" class="nav-action" title="Keranjang" aria-label="Keranjang">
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
      
      <section class="order-detail">
          <article class="product-summary" aria-labelledby="product-title">
            <figure class="product-media">
              <img src="assets/ttmat.jpg" alt="Jagung Kang Uus" width="160" height="120">
            </figure>
            <div class="product-info">
                <h1 id="product-title" class="product-title">Jagung Kang Uus</h1>
                <div class="product-badges">
                    <span class="badge" role="status" aria-label="Rating 4.5 dari 5">⭐ 4.5</span>
                <span class="badge" role="status">Diskon 2%</span>
                <span class="badge" role="status">100% Organik</span>
            </div>
            <div class="price-box" aria-label="Harga per kilogram">Rp5.000/Kg</div>
            <div class="qty-control">
                <p>Jumlah (Kg):</p>
                <p>2</p>
            </div>
            <div class="price-box" role="status" aria-live="polite">Total: Rp12.000</div>
        </div>
    </article>
    
    <section class="form-section" aria-labelledby="shipping-title">
        <h2 id="shipping-title" class="section-title">Informasi Pengiriman Pengguna</h2>
        <div class="grid-2">
            <div class="shipping-details">
                <div class="field">
                    <label id="name-label"><img class="field-icon" src="assets/dashboardProfile.svg" alt="" aria-hidden="true">Nama Lengkap</label>
                    <div class="value" aria-labelledby="name-label">Joko Suharman</div>
                </div>
                <div class="field">
                    <label id="address-label"><img class="field-icon" src="assets/dashboardAlamat.svg" alt="" aria-hidden="true">Alamat</label>
                    <div class="value" aria-labelledby="address-label">Jl. Bojongsoang No.1, Kabupaten Bandung, Jawa Barat</div>
                </div>
            </div>
            <div class="contact-details">
                <div class="field">
                    <label id="phone-label"><img class="field-icon" src="assets/dashboardTelp.svg" alt="" aria-hidden="true">No. Telepon</label>
                    <div class="value" aria-labelledby="phone-label">081298172890</div>
                </div>
                <div class="field">
                    <label id="email-label"><img class="field-icon" src="assets/dashboardEmail.svg" alt="" aria-hidden="true">Email</label>
                    <div class="value" aria-labelledby="email-label">ujang11@gmail.com</div>
                </div>
            </div>
        </div>
    </section>
    
  <!-- payment / courier -->
  <section class="form-section" aria-labelledby="payment-title">
    <h2 id="payment-title" class="section-title">Metode Pembayaran • Voucher Toko • Jasa Antar</h2>
    <div class="payment-row">
      <div class="payment-item" role="status" aria-label="Metode pembayaran">
        <svg class="payment-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18"><path fill="currentColor" d="M21 7H3v10h18V7zm-2 8H5V9h14v6zM7 11h2v2H7z"/></svg>
        <span class="payment-text">Bayar di Tempat</span>
      </div>
      <div class="payment-item voucher" role="status" aria-label="Kode voucher">
        <svg class="payment-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18"><path fill="currentColor" d="M21 7l-9 9-4-4-7 7V3h22v4z"/></svg>
        <span class="payment-text">Voucher: <strong>PANENHEMAT25</strong></span>
      </div>
      <div class="payment-item" role="status" aria-label="Jasa pengiriman">
        <svg class="payment-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false" width="18" height="18"><path fill="currentColor" d="M20 8h-3V4H3v13h2a3 3 0 0 0 6 0h4a3 3 0 0 0 6 0h1v-5l-2-3zM7 18a1 1 0 1 1 0-2 1 1 0 0 1 0 2zm10 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/></svg>
        <span class="payment-text">J&T Express</span>
      </div>
    </div>
  </section>
    
    <!-- order breakdown -->
    <div class="form-section">
        <div class="section-title">Detail Pesanan</div>
        <div class="detail-box">
            <dl class="detail-list">
                <div class="detail-line">
                    <dt>Sub Total (2 Kg)</dt>
                    <dd>Rp12.000</dd>
                </div>
                <div class="detail-line">
                    <dt>Voucher Toko</dt>
                    <dd>-Rp2.000</dd>
                </div>
                <div class="detail-line">
                    <dt>Jasa Antar</dt>
                    <dd>Rp10.000</dd>
                </div>
                <div class="detail-line">
                    <dt>Biaya Layanan</dt>
                    <dd>Rp1.000</dd>
                </div>
                <div class="detail-line detail-total" role="status" aria-live="polite">
                    <dt>Total:</dt>
                    <dd>Rp21.000</dd>
                </div>
            </dl>
        </div>
        
    </div>
    <div class="actions">
        <button class="btn-primary">Konfirmasi</button>
        <button class="btn-secondary">Ajukan Pembatalan</button>
    </div>
    
</section>
</main>
</div>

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
