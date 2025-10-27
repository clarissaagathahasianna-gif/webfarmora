<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['email'])) {
    header("Location: masuk.php"); // arahkan ke halaman login
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Kami - Farmora</title>

  <!-- FONT PROZA LIBRE -->
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="tentang.css">
</head>
<body>
          <nav class="navbar">
          <div class="logo">
            <img src="assets/newlogo.svg" alt="Logo Icon">
            <img src="assets/text_logo.png" alt="Logo Icon">
          </div>
        
          <div class="nav-links">
            <a href="beranda.php">Beranda</a>
            <a href="pasar.php">PasarHijau</a>
            <a href="jadwal.php">WaktuHijau</a>
            <a href="artikel.php">InfoHijau</a>
            <a href="komunitas.php">RuangHijau</a>
          </div>

          <div class="nav-menu ">
            <a href="keranjang.php">
              <div class="icon" id="cart-icon">
                <img src="assets/cart.svg" alt="Cart">
            </div>
            </a>
            <a href="chat.php">
            <div class="icon" id="chat-icon">
                <img src="assets/chat.svg" alt="Chat">
            </div>
            </a>
            <a href="notifikasi.php">
             <div class="icon" id="notifikasi-icon">
                <img src="assets/notifikasii.svg" alt="Notifikasi">
            </div>
            </a>
            <a href="pengaturan.php">
            <div class="icon" id="setting-icon">
                <img src="assets/setting.svg" alt="Setting">
            </div>
            </a>
            <div class="button-masuk">
                <?php if (isset($_SESSION['email'])): ?>
                    <form action="logout.php" method="post" style="display:inline;">
                        <button type="submit" class="btn-masuk" style="background-color:#e74c3c;">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="masuk.php"><button class="btn-masuk">Masuk</button></a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
  <section id="content-farmorera">
    <h1 class="main-title">Kenali Farmora Lebih Dekat</h1>

    <section id="apa-itu-farmorera">
      <div class="content-wrapper">
      <div class="text-description-box">
        <h2 class="gradient-title">Apa Itu Farmora?</h2>
        <p class="gradient-paragraph">
          “<b>Farmora</b> adalah platform digital yang menghubungkan 
          <span class="highlight-green">pekebun</span>, 
          <span class="highlight-lightgreen">penjual</span>, dan 
          <span class="highlight-teal">masyarakat</span> dalam satu ekosistem hijau. 
          Kami hadir untuk membantu pekebun memasarkan hasil tanaman mereka secara langsung kepada konsumen, 
          mengatur jadwal kegiatan tanaman, berbagi pengetahuan seputar budidaya, 
          serta membangun komunitas yang peduli terhadap lingkungan.”
        </p>
      </div>

        <div class="illustration-box">
          <img src="assets/logo.svg" alt="Ilustrasi Tanaman Farmorera" class="main-illustration">
        </div>
      </div>

      <div class="visi-misi-container-wrapper">
        <img src="assets/kiri.png" alt="Dekorasi Daun Kiri" class="visi-deco-leaf leaf-left">

        <div class="visi-misi-section">
          <div class="visi-card">
            <h3>Visi</h3>
            <p>"Mewujudkan pertanian berkelanjutan yang menguntungkan dan ramah lingkungan."</p>
          </div>

          <div class="misi-card">
            <h3>Misi</h3>
            <ul class="misi-list">
              <li><img src="assets/daun.svg" alt="icon" class="misi-icon"> Memberdayakan pekebun melalui teknologi digital.</li>
              <li><img src="assets/daun.svg" alt="icon" class="misi-icon"> Mempermudah akses antara pekebun dan konsumen.</li>
              <li><img src="assets/daun.svg" alt="icon" class="misi-icon"> Menyediakan ruang berbagi pengetahuan dan inovasi.</li>
              <li><img src="assets/daun.svg" alt="icon" class="misi-icon"> Menumbuhkan kepedulian terhadap lingkungan hijau.</li>
            </ul>
          </div>
        </div>

        <img src="assets/kanan.svg" alt="Dekorasi Daun Kanan" class="visi-deco-leaf leaf-right">
      </div>
    </section>

    <section id="fitur-utama">
      <h2 class="section-subtitle">Fitur Utama Farmora</h2>

      <div class="feature-row">
        <div class="feature-content content-left">
          <h3>"Tanam, Jual, Nikmati"</h3>
          <p>"PasarHijau hadir sebagai tempat jual beli hasil kebun segar langsung dari petani untuk mendukung pertanian berkelanjutan, segar, adil, dan hijau."</p>
          <a href="berandamt.php" class="cta-button primary-btn">PasarHijau</a>
        </div>
        <div class="feature-illustration illustration-right">
          <img src="assets/PasarHijauTentangKami.svg" alt="Ilustrasi Petani Menjual" class="feature-img">
        </div>
      </div>

      <hr class="feature-divider">

      <div class="feature-row reverse-row">
        <div class="feature-illustration illustration-left">
          <img src="assets/WaktuHijauTentangKami.svg" alt="Ilustrasi Petani Jadwal" class="feature-img">
        </div>
        <div class="feature-content content-right">
          <h3>"Jadwal Teratur, Tanaman Subur"</h3>
          <p>“WaktuHijau hadir untuk membantu pekebun dan masyarakat mengatur jadwal tanam, panen, dan perawatan agar kebun tetap produktif dan terkelola dengan baik.”</p>
          <a href="jadwal.php" class="cta-button primary-btn">WaktuHijau</a>
        </div>
      </div>

      <hr class="feature-divider">

      <div class="feature-row">
        <div class="feature-content content-left">
          <h3>“Yuk, Belajar Berkebun!”</h3>
          <p>“InfoHijau hadir untuk menyajikan artikel, tips, dan wawasan seputar pertanian modern untuk menambah pengetahuan dan inspirasi para pekebun.”</p>
          <a href="info.php" class="cta-button primary-btn">InfoHijau</a>
        </div>
        <div class="feature-illustration illustration-right">
          <img src="assets/InfoHijauTentangKami.svg" alt="Ilustrasi Petani Menjual" class="feature-img">
        </div>
      </div>

      <hr class="feature-divider">

      <div class="feature-row reverse-row">
        <div class="feature-illustration illustration-left">
          <img src="assets/RuangHijauTentangKami.svg" alt="Ilustrasi Petani Jadwal" class="feature-img">
        </div>
        <div class="feature-content content-right">
          <h3>“Berbagi Ilmu, Tumbuh Bersama”</h3>
          <p>“RuangHijau hadir menyatukan petani dan pecinta tanaman dalam berbagi pengalaman, berdiskusi, serta menemukan untuk kebun yang lebih baik.”</p>
          <a href="komunitas.php" class="cta-button primary-btn">RuangHijau</a>
        </div>
      </div>
    </section>
  </section>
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
    <div class="footer-bottom">© 2025 Farmora. All rights reserved.</div>
  </footer>
</body>
</html>
