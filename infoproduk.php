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
  <title>Farmora - Info Produk</title>

  <!-- CSS -->
  <link rel="stylesheet" href="infoproduk.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="navbar.css">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <!-- ========== NAVBAR ========== -->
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


  <!-- ========== ISI HALAMAN PRODUK ========== -->
<section class="product-detail">
<div class="report-product">
  <span>Laporkan Produk</span>
  <a href="reportproduk.php">
  <img src="assets/lapor.svg" alt="Laporkan Produk">
  </a>
</div>


  <div class="product-image">
    <img src="assets/jagungbesar.png" alt="Jagung Kang Uus">
    <div class="thumbs">
      <img src="assets/jagung1.png">
      <img src="assets/jagung2.png">
      <img src="assets/jagung3.png">
      <img src="assets/jagung4.png">
      <img src="assets/jagung5.png">
    </div>
  </div>


  <div class="product-info">
    <h2>Jagung Manis Segar Kang Uus</h2>

    <div class="product-meta">
      <span class="rating">
        <img src="assets/star.svg" alt="Star"> 4.5
      </span>
      <span class="discount">Diskon 2%</span>
      <span class="sold">1RB+ Terjual</span>
      <div class="divider"></div>
      <span class="organic">100% Organik</span>
    </div>

    <div class="price">Rp4.900/Kg</div>
    <p class="stok">Stok Tersedia: 200Kg</p>
    <p class="pengiriman"><img src="assets/kurir.svg" alt=""> Reguler - Tiba 12 - 15 Oktober</p>

    <div class="jumlah">
      <label>Masukkan Jumlah /Kg:</label>
      <div class="counter">
        <button>-</button>
        <input type="text">
        <button>+</button>
      </div>
    </div>

    <div class="total">
      <span>Total:</span>
      <strong>Rp9.800</strong>
    </div>

<div class="buttons">
  <button class="cart">
    <img src="assets/keranjang.svg" alt="Keranjang"> Tambah ke Keranjang
  </button>
  <button class="buy">
    <img src="assets/beli.svg" alt="Beli"> Beli Sekarang
  </button>
</div>

  </div>
</section>

<!-- Informasi Penjual -->
<section class="seller-card">
  <!-- Background daun otomatis dari CSS -->
  <div class="seller-left">
    <div class="seller-box">
      <img src="assets/newbgagain.png" alt="Gambar Kebun" class="seller-box-bg">
      <div class="seller-box-content">
        <img src="assets/profiletoko.png" alt="Foto Profil" class="seller-photo">
        <h3>Kebun Sayur Pa Dadang</h3>
        <div class="seller-buttons">
          <button class="btn-follow">+ Ikuti</button>
          <button class="btn-contact">
            <img src="assets/chat1.svg" alt="Chat Icon">
            Hubungi
          </button>
        </div>
      </div>
    </div>

    <div class="seller-extra">
      <p><img src="assets/gabung.svg" alt=""> Bergabung: 1 Tahun yang Lalu</p>
      <p><img src="assets/lokasi.svg" alt=""> Alamat: Jl. Kolonel Masturi No 178 Kabupaten Bandung, Jawa Barat</p>
    </div>
  </div>

  <div class="seller-right">
    <div class="seller-stats">
      <div><img src="assets/produk.svg" alt=""> Produk: 8</div>
      <div><img src="assets/bintang.svg" alt=""> Penilaian: 4,7</div>
      <div><img src="assets/pengikut.svg" alt=""> Pengikut: 1,2 Rb</div>
      <div><img src="assets/mengikuti.svg" alt=""> Mengikuti: 3</div>
    </div>
  </div>
    <button class="btn-visit">Kunjungi Kebun</button>
</section>

    <!-- Deskripsi Produk -->
    <section class="desc-card">
      <h3>Deskripsi Produk</h3>
      <p>
        Nikmati rasa manis alami dari Jagung Manis Segar yang dipetik langsung dari kebun setiap hari.
        Teksturnya lembut, bijinya padat, dan aromanya khas membuat jagung ini cocok untuk olahan rebus,
        bakar, atau sup sehat keluarga.
      </p>

      <h4>✅ Kelebihan Produk:</h4>
      <ul>
        <li>Dipanen segar setiap pagi</li>
        <li>Tanpa bahan pengawet & pestisida berbahaya</li>
        <li>Kaya serat, vitamin B, dan antioksidan alami</li>
        <li>Rasa manis alami, empuk saat digigit</li>
      </ul>

      <h4>📦 Informasi Produk:</h4>
      <ul>
        <li>Berat: ±500 gram / pack (2–3 tongkol)</li>
        <li>Varietas: Jagung Manis Lembang</li>
        <li>Asal: Kebun Petani Lokal, Jawa Barat</li>
        <li>Kemasan: Ramah lingkungan, dijaga kesegarannya saat pengiriman</li>
      </ul>

      <h4>🍽️ Tips Penyajian:</h4>
      <p>
        Rebus selama 15 menit dengan sedikit garam, atau bakar di atas arang untuk rasa lebih gurih.
        Bisa juga diolah menjadi sup jagung, perkedel jagung, atau topping salad sehat.
      </p>
    </section>

<!-- ========== ULASAN PRODUK ========== -->
<section class="review-card">


  <!-- CARD RINGKASAN ULASAN -->
  <div class="review-summary">
    <div class="summary-left">
      <div class="summary-rating">
        <img src="assets/bintanggede.svg" alt="bintang">
        <h2>4,7<span>/5</span></h2>
      </div>
      <p>80 Rating · 57 Ulasan</p>
    </div>

    <div class="summary-bars">
      <div class="bar">
        <img src="assets/bintangkecil.svg" alt="bintang">
        <span>5</span>
        <div class="progress"><div class="fill" style="width:80%;"></div></div>
        <span class="count">(60)</span>
      </div>
      <div class="bar">
        <img src="assets/bintangkecil.svg" alt="bintang">
        <span>4</span>
        <div class="progress"><div class="fill" style="width:15%;"></div></div>
        <span class="count">(10)</span>
      </div>
      <div class="bar">
        <img src="assets/bintangkecil.svg" alt="bintang">
        <span>3</span>
        <div class="progress"><div class="fill" style="width:5%;"></div></div>
        <span class="count">(3)</span>
      </div>
      <div class="bar">
        <img src="assets/bintangkecil.svg" alt="bintang">
        <span>2</span>
        <div class="progress"><div class="fill" style="width:3%;"></div></div>
        <span class="count">(5)</span>
      </div>
      <div class="bar">
        <img src="assets/bintangkecil.svg" alt="bintang">
        <span>1</span>
        <div class="progress"><div class="fill" style="width:2%;"></div></div>
        <span class="count">(2)</span>
      </div>
    </div>
  </div>

<!-- CARD ULASAN INDIVIDU -->
<div class="user-review">
  <img src="assets/udin.svg" class="user-photo" alt="user">
  <div class="review-content">
    <h4>Udin Maradin</h4>
    <div class="stars">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
    </div>
    <p class="date">03 Oktober 2025</p>

    <div class="review-images">
      <img src="assets/jagung1.png" alt="">
      <img src="assets/jagung2.png" alt="">
      <img src="assets/jagung3.png" alt="">
    </div>

    <!-- CARD DALAM UNTUK KOMENTAR -->
    <div class="comment-card">
      <h5>Komentar</h5>
      <p>Pesanan cepat sampai nya dan kualitas nya bagus. markotop pokoknya</p>
    </div>
  </div>
</div>


<div class="user-review">
  <img src="assets/ujang.svg" class="user-photo" alt="user">
  <div class="review-content">
    <h4>Ujang Samsudin</h4>
    <div class="stars">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
    </div>
    <p class="date">03 Oktober 2025</p>

    <div class="review-images">
      <img src="assets/jagung1.png" alt="">
      <img src="assets/jagung2.png" alt="">
      <img src="assets/jagung3.png" alt="">
    </div>

    <!-- CARD DALAM UNTUK KOMENTAR -->
    <div class="comment-card">
      <h5>Komentar</h5>
      <p>Pesanan cepat sampai nya dan kualitas nya bagus. markotop pokoknya</p>
    </div>
  </div>
</div>

<div class="user-review">
  <img src="assets/ening.svg" class="user-photo" alt="user">
  <div class="review-content">
    <h4>Bi Ening</h4>
    <div class="stars">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
      <img src="assets/star.svg" alt="">
    </div>
    <p class="date">03 Oktober 2025</p>

    <div class="review-images">
      <img src="assets/jagung1.png" alt="">
      <img src="assets/jagung2.png" alt="">
      <img src="assets/jagung3.png" alt="">
    </div>

    <!-- CARD DALAM UNTUK KOMENTAR -->
    <div class="comment-card">
      <h5>Komentar</h5>
      <p>Pesanan cepat sampai nya dan kualitas nya bagus. markotop pokoknya</p>
    </div>
  </div>
</div>

<!-- Daftar ulasan di atas -->

<div class="pagination">
  <a href="#" class="prev">&lt;</a>
  <a href="#" class="active">1</a>
  <a href="#">2</a>
  <a href="#">3</a>
  <a href="#">4</a>
  <a href="#">5</a>
  <span>...</span>
  <a href="#" class="next">&gt;</a>
</div>

</section>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const minusBtn = document.querySelector(".counter button:first-child");
    const plusBtn = document.querySelector(".counter button:last-child");
    const input = document.querySelector(".counter input");
    const totalEl = document.querySelector(".total strong");

    const hargaPerKg = 4900; // harga dari Rp4.900/Kg

    // Set nilai awal
    input.value = 1;

    function updateTotal() {
      const jumlah = parseInt(input.value) || 0;
      const total = jumlah * hargaPerKg;
      totalEl.textContent = "Rp" + total.toLocaleString("id-ID");
    }

    minusBtn.addEventListener("click", function() {
      let jumlah = parseInt(input.value) || 0;
      if (jumlah > 1) {
        jumlah--;
        input.value = jumlah;
        updateTotal();
      }
    });

    plusBtn.addEventListener("click", function() {
      let jumlah = parseInt(input.value) || 0;
      jumlah++;
      input.value = jumlah;
      updateTotal();
    });

    input.addEventListener("input", function() {
      let jumlah = parseInt(input.value) || 1;
      if (jumlah < 1) jumlah = 1;
      input.value = jumlah;
      updateTotal();
    });

    updateTotal();
  });
  // Arahkan ke halaman keranjang
  document.querySelector(".cart").addEventListener("click", function() {
    window.location.href = "keranjang.php";
  });

  // Arahkan ke halaman beli
  document.querySelector(".buy").addEventListener("click", function() {
    window.location.href = "pembayaranproduk.php";
  });
  document.querySelector(".btn-visit").addEventListener("click", function() {
    window.location.href = "TokoKebun.php"; 
  });
  document.querySelector(".btn-contact").addEventListener("click", function() {
    window.location.href = "chat.php"; 
  });

</script>

  </main>

  <!-- ========== FOOTER ========== -->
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
