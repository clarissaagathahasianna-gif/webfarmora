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
    <link rel="stylesheet" href="style.css">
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
            <img src="asset/image/text_logo.png" alt="Logo Icon">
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
                <img src="assets/chat.svg" alt="Chat">
            </div>
            </a>
            <a href="#">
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
                <button class="btn-masuk">Masuk</button>
            </div>
        </div>
    </nav>

    <div class="hero-bottom-image">
        <p>Dari Kebun ke Meja Anda - Hasil Segar, Harga Bersahabat</p>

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
      <div class="search-container">
        <div class="search-filter-integrated">
            <div class="search-box-integrated">
              <img src="assets/search.svg" alt="Search Icon" class="search-icon">
              <input type="text" placeholder="Cari produk yang anda inginkan...">
            </div>
        </div>

      <div class="category-icon-nav">
            <a href="artikel.php" class="category-icon-link active">
              <img src="assets/semua.svg" alt="Sayuran Icon">
              <span>Semua</span>
            </a>
            <a href="artikel.php" class="category-icon-link">
              <img src="assets/perawatan.svg" alt="Buah-buahan Icon">
              <span>Perawatan & Budidaya</span>
            </a>
            <a href="artikel.php" class="category-icon-link">
              <img src="assets/hama.svg" alt="Rempah Icon">
              <span>Hama & Penyakit</span>
            </a>
            <a href="artikel.php" class="category-icon-link">
              <img src="assets/inspirasi.svg" alt="Pupuk Icon">
              <span>Inspirasi & Tren</span>
            </a>
            <a href="artikel.php" class="category-icon-link">
              <img src="assets/edukasi.svg" alt="Bibit Icon">
              <span>Edukasi</span>
            </a>
        </div>
        <div class="container">
    <!-- Bagian Kiri -->
    <div class="left-section">
      <!-- Rekomendasi -->
      <section class="artikel-section">
        <div class="section-header">
          <h2>Rekomendasi untuk Anda</h2>
          <a href="#" class="selengkapnya">Selengkapnya</a>
        </div>
        <div class="scroll-container">
          <button class="scroll-btn left"><img src="assets/kiri.svg" alt="prev"></button>
          <div class="card-container">
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>

            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>

            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
          </div>
          <button class="scroll-btn right"><img src="assets/kanan (2).svg" alt="next"></button>
        </div>
      </section>

      <!-- Perawatan & Budidaya -->
      <section class="artikel-section">
        <div class="section-header">
          <h2>Perawatan & Budidaya</h2>
          <a href="#" class="selengkapnya">Selengkapnya</a>
        </div>
        <div class="scroll-container">
          <button class="scroll-btn left"><img src="assets/kiri.svg" alt="prev"></button>
          <div class="card-container">
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <img src="assets/artikel.svg" alt="Artikel">
              <a href="detailartikel.php" class="card-link"></a>
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
          </div>
          <button class="scroll-btn right"><img src="assets/kanan (2).svg" alt="next"></button>
        </div>
      </section>

      <section class="artikel-section">
        <div class="section-header">
          <h2>Hama & Penyakit</h2>
          <a href="#" class="selengkapnya">Selengkapnya</a>
        </div>
        <div class="scroll-container">
          <button class="scroll-btn left"><img src="assets/kiri.svg" alt="prev"></button>
          <div class="card-container">
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
          </div>
          <button class="scroll-btn right"><img src="assets/kanan (2).svg" alt="next"></button>
        </div>
      </section>

      <section class="artikel-section">
        <div class="section-header">
          <h2>Inspirasi & Tren</h2>
          <a href="#" class="selengkapnya">Selengkapnya</a>
        </div>
        <div class="scroll-container">
          <button class="scroll-btn left"><img src="assets/kiri.svg" alt="prev"></button>
          <div class="card-container">
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
          </div>
         <button class="scroll-btn right"><img src="assets/kanan (2).svg" alt="next"></button>
        </div>
      </section>
      <section class="artikel-section">
        <div class="section-header">
          <h2>Edukasi</h2>
          <a href="#" class="selengkapnya">Selengkapnya</a>
        </div>
        <div class="scroll-container">
          <button class="scroll-btn left"><img src="assets/kiri.svg" alt="prev"></button>
          <div class="card-container">
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
            <div class="card">
              <a href="detailartikel.php" class="card-link"></a>
              <img src="assets/artikel.svg" alt="Artikel">
              <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
              <span class="kategori">Perawatan & Budidaya</span>
              <p class="tanggal">07 Oktober 2025</p>
              <div class="info">
                <div><img src="assets/like (2).svg"> 550</div>
                <div><img src="assets/share.svg"> 15</div>
                <div><img src="assets/bookmark (2).svg"></div>
              </div>
            </div>
          </div>
          <button class="scroll-btn right"><img src="assets/kanan (2).svg" alt="next"></button>
        </div>
      </section>
    </div>

    <!-- Bagian Kanan -->
    <aside class="right-section">
    
    <h2>Terpopuler</h2>
    <div class="popular-card">
        
        <div class="popular-item">
          <a href="detailartikel.php" class="card-link"></a>
            <img src="assets/artikel.svg" alt="Artikel">
            <div class="pop-content">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                    <div><img src="assets/bookmark (2).svg"></div>
                </div>
            </div>
            <span class="rank">#1</span>
        </div>
        <hr>
        
        <div class="popular-item">
          <a href="detailartikel.php" class="card-link"></a>
            <img src="assets/artikel.svg" alt="Artikel">
            <div class="pop-content">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                    <div><img src="assets/bookmark (2).svg"></div>
                </div>
            </div>
            <span class="rank">#2</span>
        </div>
        <hr>

        <div class="popular-item">
          <a href="detailartikel.php" class="card-link"></a>
            <img src="assets/artikel.svg" alt="Artikel">
            <div class="pop-content">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                    <div><img src="assets/bookmark (2).svg"></div>
                </div>
            </div>
            <span class="rank">#3</span> 
        </div>
        <hr>
        
        </div>
    <h2 style="margin-top: 30px;">Terbaru</h2> 
    <div class="latest-card">
        
        <div class="popular-item">
          <a href="detailartikel.php" class="card-link"></a>
            <img src="assets/artikel.svg" alt="Artikel Terbaru 1">
            <div class="pop-content">
                <h3>Judul Artikel Terbaru Pertama</h3>
                <p style="display: block; font-size: 11px; color: var(--text-light);">01 November 2025</p>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                    <div><img src="assets/bookmark (2).svg"></div>
                </div>
            </div>
        </div>
        <hr>

        <div class="popular-item">
          <a href="detailartikel.php" class="card-link"></a>
            <img src="assets/artikel.svg" alt="Artikel">
            <div class="pop-content">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                    <div><img src="assets/bookmark (2).svg"></div>
                </div>
            </div>
            <span class="rank">#3</span> 
        </div>
        <hr>

        <div class="popular-item">
          <a href="detailartikel.php" class="card-link"></a>
            <img src="assets/artikel.svg" alt="Artikel">
            <div class="pop-content">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                    <div><img src="assets/bookmark (2).svg"></div>
                </div>
            </div>
            <span class="rank">#3</span> 
        </div>
        <hr>

        <div class="popular-item">
          <a href="detailartikel.php" class="card-link"></a>
            <img src="assets/artikel.svg" alt="Artikel">
            <div class="pop-content">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                    <div><img src="assets/bookmark (2).svg"></div>
                </div>
            </div>
            <span class="rank">#3</span> 
        </div>
        <hr>

        <div class="popular-item">
          <a href="detailartikel.php" class="card-link"></a>
            <img src="assets/artikel.svg" alt="Artikel">
            <div class="pop-content">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                    <div><img src="assets/bookmark (2).svg"></div>
                </div>
            </div>
            <span class="rank">#3</span> 
        </div>
        <hr>

        <div class="popular-item">
          <a href="detailartikel.php" class="card-link"></a>
            <img src="assets/artikel.svg" alt="Artikel">
            <div class="pop-content">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                    <div><img src="assets/bookmark (2).svg"></div>
                </div>
            </div>
            <span class="rank">#3</span> 
        </div>
        <hr>

        <div class="popular-item">
          <a href="detailartikel.php" class="card-link"></a>
            <img src="assets/artikel.svg" alt="Artikel Terbaru 2">
            <div class="pop-content">
                <h3>Judul Artikel Terbaru Kedua</h3>
                <p style="display: block; font-size: 11px; color: var(--text-light);">30 Oktober 2025</p>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                    <div><img src="assets/bookmark (2).svg"></div>
                </div>
            </div>
        </div>
        <hr>
        </div>
    </aside>
    </main>
</body>
<script>
const heroContainer = document.querySelector('.hero-bottom-image');
if (heroContainer) {
    const scrollContainer = heroContainer.querySelector('.image-scroll-container');
    const prevBtn = heroContainer.querySelector('.scroll-btn.prev');
    const nextBtn = heroContainer.querySelector('.scroll-btn.next');

    if (scrollContainer && prevBtn && nextBtn) {
        // Logika sederhana: scroll 1000px (lebar maksimum hero container)
        const scrollAmount = 1000; 

        prevBtn.addEventListener('click', () => {
            // Scroll ke kiri sejauh scrollAmount
            scrollContainer.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        });

        nextBtn.addEventListener('click', () => {
            // Scroll ke kanan sejauh scrollAmount
            scrollContainer.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });
    }
}
// --- AKHIR LOGIKA SCROLL HERO IMAGE ---
document.addEventListener("DOMContentLoaded", () => {
    // Kumpulkan semua elemen section yang berisi kartu scroll (.artikel-section)
    const sections = document.querySelectorAll(".artikel-section");

    sections.forEach(section => {
        const container = section.querySelector(".card-container");
        
        // Hentikan proses jika container tidak ditemukan (mencegah error)
        if (!container) return; 

        const cards = container.querySelectorAll(".card");
        const btnLeft = section.querySelector(".scroll-btn.left");
        const btnRight = section.querySelector(".scroll-btn.right");

        // Jika tidak ada kartu, atau hanya 3 kartu (tidak perlu scroll)
        if (cards.length === 0 || cards.length <= 3) {
            if (btnLeft) btnLeft.style.display = 'none';
            if (btnRight) btnRight.style.display = 'none';
            return;
        }

        const totalCards = cards.length;
        let currentIndex = 0;

        // Fungsi menghitung lebar kartu (Lebar kartu + Gap 20px)
        function getCardWidth() {
            // Lebar kartu pertama + Gap antar kartu (20px)
            return cards[0].offsetWidth + 20; 
        }

        function updateScroll() {
            const cardWidth = getCardWidth();
            
            // Terapkan pergeseran. Transformasi ini dikontrol oleh CSS transition untuk kehalusan.
            container.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
            
            // Logika untuk menampilkan/menyembunyikan tombol
            // Tombol Kiri: Tersembunyi jika di indeks 0
            if (btnLeft) {
                btnLeft.style.display = currentIndex > 0 ? 'flex' : 'none';
            }
            // Tombol Kanan: Tersembunyi jika di kartu terakhir (totalCards - 1)
            if (btnRight) {
                btnRight.style.display = currentIndex < totalCards - 3 ? 'flex' : 'none'; // Menyesuaikan dengan tampilan 3 kartu
            }
        }

        // Listener Tombol Kiri (Scroll ke Kiri)
        if (btnLeft) {
            btnLeft.addEventListener("click", () => {
                if (currentIndex > 0) {
                    // Kurangi 1 indeks untuk geser 1 kartu ke kiri
                    currentIndex -= 1;
                    updateScroll();
                }
            });
        }

        // Listener Tombol Kanan (Scroll ke Kanan)
        if (btnRight) {
            btnRight.addEventListener("click", () => {
                // PENTING: Scroll berhenti jika indeks saat ini + jumlah kartu yang terlihat (3) 
                // sama dengan atau melebihi totalCards.
                if (currentIndex < totalCards - 3) { 
                    // Tambah 1 indeks untuk geser 1 kartu ke kanan
                    currentIndex += 1;
                    updateScroll();
                }
            });
        }
        
        // Atur posisi awal dan status tombol saat halaman dimuat
        updateScroll(); 
    });
});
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
            <img src="asset/images/facebook_icon.svg" alt="Facebook">
            <img src="asset/images/instagram_icon.svg" alt="Instagram">
            <img src="asset/images/twitter_icon.svg" alt="Twitter">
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

</html>