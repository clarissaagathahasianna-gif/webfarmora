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
  <link rel="stylesheet" href="pembayaranproduk.css">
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

    <div class="jumlah">
      <label>Masukkan Jumlah /Kg:</label>
      <div class="counter">
        <button>-</button>
        <input type="text" value="2">
        <button>+</button>
      </div>
    </div>

    <div class="total">
      <span>Total:</span>
      <strong>Rp9.800</strong>
    </div>
</section>

<!-- CARD 1: Informasi Pengiriman Pengguna -->
<section class="pembayaran-produk">
  <h2>Informasi Pengiriman Pengguna</h2>

  <div class="info-grid">
    <!-- Nama Lengkap -->
    <div class="form-group">
      <label>Nama Lengkap</label>
      <div class="input-icon">
        <img src="assets/userform.svg" alt="User Icon">
        <input type="text">
      </div>
    </div>

    <!-- No. Telepon -->
    <div class="form-group">
      <label>No. Telepon</label>
      <div class="input-icon">
        <img src="assets/call.svg" alt="Phone Icon">
        <input type="text">
      </div>
    </div>

    <!-- Alamat -->
    <div class="form-group alamat">
      <label>Alamat</label>
      <div class="input-icon alamat-box">
        <img src="assets/alamat.svg" alt="Location Icon">
        <input type="text">
        <button class="btn-ubah">Ubah</button>
      </div>
    </div>

    <!-- Email -->
    <div class="form-group">
      <label>Email</label>
      <div class="input-icon">
        <img src="assets/email.svg" alt="Email Icon">
        <input type="text">
      </div>
    </div>
  </div>
</section>

<section class="card-pembayaran">
  <div class="card-content">
    <!-- Metode Pembayaran -->
    <div class="row">
      <div class="form-item">
        <h4>Metode Pembayaran</h4>
        <select>
          <option>Pilih Metode Pembayaran</option>
          <option>Bank Mandiri</option>
          <option>Bank BRI</option>
          <option>Bank BCA</option>
          <option>Bank BNI</option>
          <option>OVO</option>
          <option>DANA</option>
          <option>GOPAY</option>
          <option>Bayar di Tempat</option>
        </select>
      </div>
      <button class="btn-outline active">
        <img src="assets/cod.svg" alt=""> Bayar di Tempat
      </button>
    </div>

    <!-- Voucher -->
    <div class="row">
      <div class="form-item">
        <h4>Voucher Toko</h4>
        <input type="text" placeholder="Masukkan Kode Voucher">
      </div>
      <button class="btn-solid">Pakai</button>
    </div>

    <!-- Jasa Antar -->
    <div class="row">
      <div class="form-item">
        <h4>Jasa Antar</h4>
        <select>
          <option>Pilih Jasa Antar</option>
          <option>JNE</option>
          <option>J&T Express</option>
          <option>SiCepat</option>
        </select>
      </div>
      <button class="btn-outline">
        <img src="assets/truk.svg" alt=""> J&T Express
      </button>
    </div>
  </div>

  <!-- Gambar Petani di luar card -->
  <img src="assets/petanimobil.png" alt="Petani" class="img-petani">
</section>

<!-- CARD 3: Detail Pesanan -->
<section class="card-detail-pesanan">
  <div class="header-detail">
    <h3>Detail Pesanan</h3>
    <div class="action-buttons">
      <button class="btn-hijau">
        <img src="assets/buatpesanan.svg" alt=""> Buat Pesanan
      </button>
      <button class="btn-merah">
        <img src="assets/batalkan.svg" alt=""> Batalkan Pesanan
      </button>
    </div>
  </div>

  <div class="detail-item">
    <span class="label">Sub Total (2 Kg)</span>
    <span class="value">Rp12.000</span>
  </div>
  <div class="detail-item">
    <span class="label">Voucher Toko</span>
    <span class="value">-Rp2.000</span>
  </div>
  <div class="detail-item">
    <span class="label">Jasa Antar</span>
    <span class="value">Rp10.000</span>
  </div>
  <div class="detail-item">
    <span class="label">Biaya Layanan</span>
    <span class="value">Rp1.000</span>
  </div>

  <div class="total-item">
    <span class="label">Total:</span>
    <span class="value">Rp21.000</span>
  </div>
</section>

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
<script>
  // Tombol "Buat Pesanan"
  document.querySelector(".btn-hijau").addEventListener("click", function() {
    window.location.href = "SetelahPembayaran.php"; // Ganti dengan halaman tujuan
  });

  // (Opsional) Tombol "Batalkan Pesanan"
  document.querySelector(".btn-merah").addEventListener("click", function() {
    // Misalnya munculkan konfirmasi dulu
    const yakin = confirm("Apakah Anda yakin ingin membatalkan pesanan?");
    if (yakin) {
      window.location.href = "infoproduk.php"; // atau aksi lain
    }
  });
</script>

</html>
