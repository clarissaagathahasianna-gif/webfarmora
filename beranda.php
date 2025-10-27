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
    <title>Farmora - Beranda</title>
    <link rel="stylesheet" href="beranda.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="header.css">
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
                <img src="assets/chatchat.svg" alt="Chat">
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
      <div class="hero-content-container">
        <div class="hero-text-content">
          <h1>"Berkebun, Berdaya, Berkembang"</h1>
          <p>"Farmora hadir untuk membantu petani dan masyarakat dalam merawat tanaman, menghasilkan kebun, dan menciptakan peluang baru."</p>
          <a href="tentang.php" class="cta-button primary-btn">Tentang Kami</a>
        </div>
        <div class="hero-image">
          <img src="assets/petaniHome (2).png" alt="Petani Farmora" class="farmer-img">
        </div>
      </div>

      <!-- Bagian bawah hero langsung ke gambar -->
      <div class="hero-bottom-image">
        <p>Dari Kebun ke Meja Anda - Hasil Segar, Harga Bersahabat</p>

        <!-- Container gambar yang bisa discroll -->
        <div class="image-scroll-container">
          <img src="assets/kebun1.jpg" alt="Lahan 1">
          <img src="assets/kbn2.jpg" alt="Lahan 2">
          <img src="assets/kebun3.jpg" alt="Lahan 3">
          <img src="assets/kbn4.jpg" alt="Lahan 4">
          <img src="assets/kbn5.jpg" alt="Lahan 5">
        </div>

        <button class="scroll-btn prev">&#10094;</button>
        <button class="scroll-btn next">&#10095;</button>
      </div>
    </section>

            <div class="search-container">
              <div class="search-box">
                <img src="assets/search.svg" alt="Search Icon" class="search-icon">
                <input type="text" placeholder="Cari produk yang anda inginkan...">
              </div>
            </div>

             <section class="produk-terlaris">
              <h2>Produk Terlaris</h2>
              <div class="produk-wrapper">
                <button class="scroll-btn prev">&#10094;</button>
                <div class="produk-container">
                  <!-- Benih Tomat -->
                  <div class="produk-card">
                    <img src="assets/benihtomat.jpg" alt="Tomat Segar">
                    <div class="produk-header">
                      <h3>Benih Tomat</h3>
                      <div class="produk-icons">
                        <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                          <img src="assets/chat.svg" alt="Chat" class="icon-btn">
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

                  <!-- Apel -->
                  <div class="produk-card">
                    <img src="assets/jagung.jpg" alt="Cabai Rawit">
                    <div class="produk-header">
                      <h3>Apel</h3>
                      <div class="produk-icons">
                        <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                        <img src="assets/chat.svg" alt="Chat" class="icon-btn">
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

                  <!-- Jagung -->
                  <div class="produk-card">
                    <img src="assets/jagung.jpg" alt="Jagung">
                    <div class="produk-header">
                      <h3>Jagung</h3>
                      <div class="produk-icons">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        <img src="assets/chat.svg" alt="Chat" class="icon-btn">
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

                  <!-- Selada -->
                  <div class="produk-card">
                    <img src="assets/selada.jpeg" alt="Selada">
                    <div class="produk-header">
                      <h3>Selada</h3>
                      <div class="produk-icons">
                        <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                          <img src="assets/chat.svg" alt="Chat" class="icon-btn">
                        </a>
                      </div>
                    </div>
                    <div class="produk-info">
                      <span class="diskon">Diskon 15%</span>
                      <span class="rating">⭐ 4.8</span>
                    </div>
                    <p class="harga">Rp6.500/Kg</p>
                    <p class="harga-coret">Rp7.000/Kg</p>
                    <div class="produk-footer">
                      <span>1.2RB+ Terjual</span>
                    </div>
                  </div>

                  <!-- Pupuk Urea -->
                  <div class="produk-card">
                    <img src="assets/urea.jpg" alt="Pupuk Urea">
                    <div class="produk-header">
                      <h3>Pupuk Urea</h3>
                      <div class="produk-icons">
                        <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                          <img src="assets/chat.svg" alt="Chat" class="icon-btn">
                        </a>
                      </div>
                    </div>
                    <div class="produk-info">
                      <span class="diskon">Diskon 15%</span>
                      <span class="rating">⭐ 4.5</span>
                    </div>
                    <p class="harga">Rp32.000/Kg</p>
                    <p class="harga-coret">Rp38.000/Kg</p>
                    <div class="produk-footer">
                      <span>700+ Terjual</span>
                    </div>
                  </div>

                  <!-- Tanaman Cabai -->
                  <div class="produk-card">
                    <img src="assets/tanamancabai.jpg" alt="Tanaman Cabai">
                    <div class="produk-header">
                      <h3>Tanaman Cabai</h3>
                      <div class="produk-icons">
                        <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                          <img src="assets/chat.svg" alt="Chat" class="icon-btn">
                        </a>
                      </div>
                    </div>
                    <div class="produk-info">
                      <span class="diskon">Diskon 19%</span>
                      <span class="rating">⭐ 4.9</span>
                    </div>
                    <p class="harga">Rp55.000/Kg</p>
                    <p class="harga-coret">Rp68.000/Kg</p>
                    <div class="produk-footer">
                      <span>500+ Terjual</span>
                    </div>
                  </div>
                </div>
                    <button class="scroll-btn next">&#10095;</button>
                  </div>
                </section>

                <section class="produk-terlaris">
                <h2>Rekomendasi Untuk Anda</h2>
                <div class="produk-wrapper">
                  <button class="scroll-btn prev">&#10094;</button>
              <div class="produk-container">
                <!-- Benih Jagung -->
                <div class="produk-card">
                  <img src="assets/benihjagung.jpg" alt="Benih Jagung">
                  <div class="produk-header">
                    <h3>Benih Jagung</h3>
                    <div class="produk-icons">
                     <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                          <img src="assets/chat.svg" alt="Chat" class="icon-btn">
                        </a>
                    </div>
                  </div>
                  <div class="produk-info">
                    <span class="diskon">Diskon 12%</span>
                    <span class="rating">⭐ 4.5</span>
                  </div>
                  <p class="harga">Rp5.000/Kg</p>
                  <p class="harga-coret">Rp6.000/Kg</p>
                  <div class="produk-footer">
                    <span>1RB+ Terjual</span>
                  </div>
                </div>

                <!-- Cabai Rawit -->
                <div class="produk-card">
                  <img src="assets/cabairawit.jpg" alt="Cabai Rawit">
                  <div class="produk-header">
                    <h3>Cabai Rawit</h3>
                    <div class="produk-icons">
                      <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                          <img src="assets/chat.svg" alt="Chat" class="icon-btn">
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

                <!-- Benih Tomat -->
                <div class="produk-card">
                  <img src="assets/benihtomat.jpg" alt="Benih Tomat">
                  <div class="produk-header">
                    <h3>Benih Tomat</h3>
                    <div class="produk-icons">
                      <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                          <img src="assets/chat.svg" alt="Chat" class="icon-btn">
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

                <!-- Plastik Pupuk -->
                <div class="produk-card">
                  <img src="assets/plastikpupuk.png" alt="Plastik Pupuk">
                  <div class="produk-header">
                    <h3>Plastik Pupuk</h3>
                    <div class="produk-icons">
                      <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                          <img src="assets/chat.svg" alt="Chat" class="icon-btn">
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

                <!-- Sekop Besi Tanaman -->
                <div class="produk-card">
                  <img src="assets/sekopbesi.jpeg" alt="Sekop Besi Tanaman">
                  <div class="produk-header">
                    <h3>Sekop Besi Tanaman</h3>
                    <div class="produk-icons">
                      <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                          <img src="assets/chat.svg" alt="Chat" class="icon-btn">
                        </a>
                    </div>
                  </div>
                  <div class="produk-info">
                    <span class="diskon">Diskon 15%</span>
                    <span class="rating">⭐ 4.5</span>
                  </div>
                  <p class="harga">Rp32.000/Kg</p>
                  <p class="harga-coret">Rp38.000/Kg</p>
                  <div class="produk-footer">
                    <span>1RB+ Terjual</span>
                  </div>
                </div>

                <!-- Lobak Putih -->
                <div class="produk-card">
                  <img src="assets/lobak.jpeg" alt="Lobak Putih">
                  <div class="produk-header">
                    <h3>Lobak Putih</h3>
                    <div class="produk-icons">
                      <a href="keranjang.php">
                        <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                        </a>
                        <a href="chat.php">
                          <img src="assets/chat.svg" alt="Chat" class="icon-btn">
                        </a>
                    </div>
                  </div>
                  <div class="produk-info">
                    <span class="diskon">Diskon 19%</span>
                    <span class="rating">⭐ 4.5</span>
                  </div>
                  <p class="harga">Rp55.000/Kg</p>
                  <p class="harga-coret">Rp68.000/Kg</p>
                  <div class="produk-footer">
                    <span>1RB+ Terjual</span>
                  </div>
                </div>
              </div>
                  <button class="scroll-btn next">&#10095;</button>
                </div>
              </section>
        <section class="education-section container">
            <div class="education-content-wrapper">
                <div class="education-text-content">
                    <h2>"Yuk, Belajar Berkebun!"</h2>
                    <p>Dapatkan tips, trik, dan inspirasi agar tanaman Anda tumbuh lebih sehat. Mulai dari perawatan sederhana sampai cara panen yang maksimal, semua ada di sini.</p>
                    <a href="artikel.php" class="cta-button secondary-btn">Info Hijau</a>
                </div>
                <div class="education-image">
                    <img src="assets/petaniArtikel.png" alt="Petani Belajar" class="farmer-book-img">
                </div>
            </div>
            
            <!-- Informasi Terpopuler -->
      <section class="informasi-terpopuler">
      <h2>Informasi Terpopuler</h2>
      <div class="info-wrapper">
        <button class="scroll-btn prev">&#10094;</button>
        <div class="info-container">

      <div class="info-card">
        <img src="assets/blajarkbn.jpg" alt="Belajar Berkebun">
        <h3>Belajar Berkebun sungguh Menyenangkan ...</h3>
       <div class="info-footer">
        <div class="likes">
          <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
        </div>
        <div class="actions">
          <i class="fa-regular fa-share-from-square share-btn"></i>
          <i class="fa-regular fa-bookmark bookmark-btn"></i>
        </div>
      </div>
      </div>

      <div class="info-card">
        <img src="assets/baput.jpg" alt="Bawang Putih">
        <h3>6 Cara Menanam Bawang Putih Pakai Botol ...</h3>
        <div class="info-footer">
          <div class="likes">
            <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
          </div>
          <div class="actions">
            <i class="fa-regular fa-share-from-square share-btn"></i>
            <i class="fa-regular fa-bookmark bookmark-btn"></i>
          </div>
        </div>
      </div>

      <div class="info-card">
        <img src="assets/kkn.jpg" alt="KKN UNDIP">
        <h3>KKN UNDIP: Hidup Lebih Hijau dan Sehat ...</h3>
        <div class="info-footer">
          <div class="likes">
            <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
          </div>
          <div class="actions">
            <i class="fa-regular fa-share-from-square share-btn"></i>
            <i class="fa-regular fa-bookmark bookmark-btn"></i>
          </div>
        </div>
      </div>

      <div class="info-card">
        <img src="assets/ffsik.jpg" alt="Belajar Berkebun">
        <h3>Manfaat Berkebun untuk Kesehatan Mental dan Fisik</h3>
        <div class="info-footer">
          <div class="likes">
            <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
          </div>
          <div class="actions">
            <i class="fa-regular fa-share-from-square share-btn"></i>
            <i class="fa-regular fa-bookmark bookmark-btn"></i>
          </div>
        </div>
      </div>

      <div class="info-card">
        <img src="assets/ttmat.jpg" alt="Tomat">
        <h3>Rahasia Panen Tomat Lebih Banyak dan Berkualitas Tinggi</h3>
        <div class="info-footer">
          <div class="likes">
            <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
          </div>
          <div class="actions">
            <i class="fa-regular fa-share-from-square share-btn"></i>
            <i class="fa-regular fa-bookmark bookmark-btn"></i>
          </div>
        </div>
      </div>

            <div class="info-card">
        <img src="assets/urban.png" alt="Urban Farming">
        <h3>Urban Farming: Solusi Cerdas Bertani di Perkotaan</h3>
        <div class="info-footer">
          <div class="likes">
            <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
          </div>
          <div class="actions">
            <i class="fa-regular fa-share-from-square share-btn"></i>
            <i class="fa-regular fa-bookmark bookmark-btn"></i>
          </div>
        </div>
      </div>
    <button class="scroll-btn next">&#10095;</button>
  </div>
</section>
  <script src="beranda.js"></script>
    </main>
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