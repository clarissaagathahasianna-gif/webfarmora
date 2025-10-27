<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['email'])) {
    header("Location: masuk.php"); // arahkan ke halaman login
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="SetelahPembayaran.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
</head>
<body>
    <main>
        <nav class="navbar">
          <div class="logo">
            <img src="assets/newlogo.svg" alt="Logo Icon">
            <img src="assets/text_logo.png" alt="Logo Icon">
          </div>
        
          <div class="nav-links">
            <a href="beranda.php">Beranda</a>
            <a href="berandamt.php">PasarHijau</a>
            <a href="jadwal.php">WaktuHijau</a>
            <a href="#">InfoHijau</a>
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

    <section class="hero-section">
    <div class="hero-image">
          <img src="assets/IconSetelahPembayaran.svg" alt="Petani Farmora" class="farmer-img">
        </div>
      <div class="hero-content-container">
        <div class="hero-text-content">
          <h1>“Terima Kasih telah membeli produk kami”</h1>
          <p>"Kami menghargai kepercayaan Anda. Terima kasih karena telah memilih produk kebun kami."</p>
        </div>
      </div>
      <button class="btn-rating">Beri Rating</button>
      <div class="judul">
        <p>Produk Kebun Kami</p>
    </div>
    <div class="produk-container">
        <div class="produk-card">
          <img src="assets/benihtomat.jpg" alt="Tomat Segar">
          <div class="produk-header">
            <h3>Benih Tomat</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
            </div>
          </div>
          <div class="produk-info">
            <span class="diskon">Diskon 12%</span>
            <span class="rating">⭐ 4.5</span>
          </div>
          <p class="harga">Rp7.000/Kg</p>
          <p class="harga-coret">Rp8.000/Kg</p>
          <div class="produk-footer">
            <span>1RB+ Terjual</span>
          </div>
        </div>

        <div class="produk-card">
          <img src="https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=600&q=60" alt="Cabai Rawit">
          <div class="produk-header">
            <h3>Apel</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
            </div>
          </div>
          <div class="produk-info">
            <span class="diskon">Diskon 10%</span>
            <span class="rating">⭐ 4.6</span>
          </div>
          <p class="harga">Rp9.000/Kg</p>
          <p class="harga-coret">Rp10.000/Kg</p>
          <div class="produk-footer">
            <span>2RB+ Terjual</span>
          </div>
        </div>

        <div class="produk-card">
          <img src="assets/jagung.jpg" alt="Jagung">
          <div class="produk-header">
            <h3>Jagung</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
            </div>
          </div>
          <div class="produk-info">
            <span class="diskon">Diskon 8%</span>
            <span class="rating">⭐ 4.7</span>
          </div>
          <p class="harga">Rp5.000/Kg</p>
          <p class="harga-coret">Rp5.500/Kg</p>
          <div class="produk-footer">
            <span>900+ Terjual</span>
          </div>
        </div>
        <div class="produk-card">
          <img src="assets/benihtomat.jpg" alt="Tomat Segar">
          <div class="produk-header">
            <h3>Benih Tomat</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
            </div>
          </div>
          <div class="produk-info">
            <span class="diskon">Diskon 12%</span>
            <span class="rating">⭐ 4.5</span>
          </div>
          <p class="harga">Rp7.000/Kg</p>
          <p class="harga-coret">Rp8.000/Kg</p>
          <div class="produk-footer">
            <span>1RB+ Terjual</span>
          </div>
        </div>

        <div class="produk-card">
          <img src="https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=600&q=60" alt="Cabai Rawit">
          <div class="produk-header">
            <h3>Apel</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
            </div>
          </div>
          <div class="produk-info">
            <span class="diskon">Diskon 10%</span>
            <span class="rating">⭐ 4.6</span>
          </div>
          <p class="harga">Rp9.000/Kg</p>
          <p class="harga-coret">Rp10.000/Kg</p>
          <div class="produk-footer">
            <span>2RB+ Terjual</span>
          </div>
        </div>

        <div class="produk-card">
          <img src="assets/jagung.jpg" alt="Jagung">
          <div class="produk-header">
            <h3>Jagung</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
            </div>
          </div>
          <div class="produk-info">
            <span class="diskon">Diskon 8%</span>
            <span class="rating">⭐ 4.7</span>
          </div>
          <p class="harga">Rp5.000/Kg</p>
          <p class="harga-coret">Rp5.500/Kg</p>
          <div class="produk-footer">
            <span>900+ Terjual</span>
          </div>
        </div>
        <div class="produk-card">
          <img src="assets/benihtomat.jpg" alt="Tomat Segar">
          <div class="produk-header">
            <h3>Benih Tomat</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
            </div>
          </div>
          <div class="produk-info">
            <span class="diskon">Diskon 12%</span>
            <span class="rating">⭐ 4.5</span>
          </div>
          <p class="harga">Rp7.000/Kg</p>
          <p class="harga-coret">Rp8.000/Kg</p>
          <div class="produk-footer">
            <span>1RB+ Terjual</span>
          </div>
        </div>

        <div class="produk-card">
          <img src="https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=600&q=60" alt="Cabai Rawit">
          <div class="produk-header">
            <h3>Apel</h3>
            <div class="produk-icons">
             <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
            </div>
          </div>
          <div class="produk-info">
            <span class="diskon">Diskon 10%</span>
            <span class="rating">⭐ 4.6</span>
          </div>
          <p class="harga">Rp9.000/Kg</p>
          <p class="harga-coret">Rp10.000/Kg</p>
          <div class="produk-footer">
            <span>2RB+ Terjual</span>
          </div>
        </div>

        <div class="produk-card">
          <img src="assets/jagung.jpg" alt="Jagung">
          <div class="produk-header">
            <h3>Jagung</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
            </div>
          </div>
          <div class="produk-info">
            <span class="diskon">Diskon 8%</span>
            <span class="rating">⭐ 4.7</span>
          </div>
          <p class="harga">Rp5.000/Kg</p>
          <p class="harga-coret">Rp5.500/Kg</p>
          <div class="produk-footer">
            <span>900+ Terjual</span>
          </div>
        </div>
    </div>
    <div class="pagination-container">
        <div class="pagination-controls">
            <a href="#" class="page-link prev disabled">
                <i class="fas fa-chevron-left"></i>
            </a>
            
            <a href="#" class="page-link next">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>
    </main>
    <script>
  document.querySelector(".btn-rating").addEventListener("click", function() {
    window.location.href = "berirating.php"; // ganti dengan halaman tujuan kamu
  });
</script>

</body>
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
</html>