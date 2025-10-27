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
  <link rel="stylesheet" href="keranjang.css">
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

      <!-- ========== HERO SECTION ========== -->
    <section class="hero-section">
      <div class="hero-content-container">
        <div class="hero-text-content">
          <h1>"Pilih, Simpan, Belanja"</h1>
          <p>"Keranjang Farmora memudahkan Anda menyimpan produk pilihan, mengatur belanja hasil kebun, dan memastikan transaksi lebih praktis."</p>
          <a href="berandamt.php" class="cta-button primary-btn">PasarHijau</a>
        </div>
        <div class="hero-image">
          <img src="assets/petanikeranjang.png" alt="Petani Farmora" class="farmer-img">
        </div>
      </div>
    </section>

   <section class="keranjang-container">
    <div class="keranjang-header">
      <label>
        <input type="checkbox"> Pilih Semua (3)
      </label>
      <button class="hapus-btn">
        <img src="assets/hapus.svg" alt="hapus"> Hapus
      </button>
    </div>

    <!-- CARD PRODUK -->
    <div class="produk-card">
      <div class="produk-info">
        <input type="checkbox" checked>
        <div>
          <h4>Kebun Sayur Pa Dadang</h4>
          <div class="produk-item">
            <img src="assets/jagungg.png" alt="jagung">
            <div class="deskripsi">
              <p>Jagung Manis asli Lembang</p>
              <span>Jumlah: 2 Kg</span>
            </div>
          </div>
        </div>
      </div>

<div class="produk-total">
  <button class="hapus-produk">
    <img src="assets/delete.png" alt="hapus">
  </button>

  <div class="total-row">
    <p>Total:</p>
    <h4>Rp12.000</h4>
  </div>

  <div class="jumlah-btn">
    <button>-</button>
    <span>2</span>
    <button>+</button>
  </div>
</div>


    </div>

    <div class="produk-card">
      <div class="produk-info">
        <input type="checkbox" checked>
        <div>
          <h4>Kebun Sayur Pa Dadang</h4>
          <div class="produk-item">
            <img src="assets/pupukcabai.png" alt="pupuk">
            <div class="deskripsi">
              <p>Pupuk Cabai</p>
              <span>Jumlah: 2 Kg</span>
            </div>
          </div>
        </div>
      </div>
<div class="produk-total">
  <button class="hapus-produk">
    <img src="assets/delete.png" alt="hapus">
  </button>

  <div class="total-row">
    <p>Total:</p>
    <h4>Rp12.000</h4>
  </div>

  <div class="jumlah-btn">
    <button>-</button>
    <span>2</span>
    <button>+</button>
  </div>
</div>
</div>

    </div>

    <div class="produk-card">
      <div class="produk-info">
        <input type="checkbox" checked>
        <div>
          <h4>Kebun Sayur Pa Dadang</h4>
          <div class="produk-item">
            <img src="assets/sekopcabai.png" alt="pupuk">
            <div class="deskripsi">
              <p>Sekop Tanaman</p>
              <span>Jumlah: 1</span>
            </div>
          </div>
        </div>
      </div>
<div class="produk-total">
  <button class="hapus-produk">
    <img src="assets/delete.png" alt="hapus">
  </button>

  <div class="total-row">
    <p>Total:</p>
    <h4>Rp12.000</h4>
  </div>

  <div class="jumlah-btn">
    <button>-</button>
    <span>2</span>
    <button>+</button>
  </div>
</div>


    </div>

<div class="keranjang-footer">
  <div class="total-harga">
    <p>Total:</p>
    <h3>Rp36.000</h3>
  </div>
  <button class="beli-btn">
    <img src="assets/checkout.svg" alt="beli">
    <span>Beli Sekarang</span>
  </button>
</div>

  </section>

<script>
// === FITUR JUMLAH +, -, DAN TOTAL OTOMATIS ===

// Ambil semua card produk
const produkCards = document.querySelectorAll('.produk-card');
const totalHargaEl = document.querySelector('.total-harga h3'); // elemen total di footer

function updateTotal() {
  let totalKeseluruhan = 0;
  produkCards.forEach(card => {
    const jumlahEl = card.querySelector('.jumlah-btn span');
    const totalEl = card.querySelector('.produk-total h4');
    const checkbox = card.querySelector('input[type="checkbox"]');

    // Hitung ulang hanya jika dicentang
    if (checkbox.checked) {
      const hargaSatuan = parseInt(totalEl.dataset.hargaSatuan);
      const jumlah = parseInt(jumlahEl.textContent);
      const subtotal = hargaSatuan * jumlah;
      totalEl.textContent = "Rp" + subtotal.toLocaleString("id-ID");
      totalKeseluruhan += subtotal;
    } else {
      // Kalau tidak dicentang, tampilkan harga satuan aslinya
      const hargaSatuan = parseInt(totalEl.dataset.hargaSatuan);
      totalEl.textContent = "Rp" + hargaSatuan.toLocaleString("id-ID");
    }
  });

  totalHargaEl.textContent = "Rp" + totalKeseluruhan.toLocaleString("id-ID");
}

// Tambahkan event listener untuk tiap tombol + dan -
produkCards.forEach(card => {
  const minusBtn = card.querySelector('.jumlah-btn button:first-child');
  const plusBtn = card.querySelector('.jumlah-btn button:last-child');
  const jumlahEl = card.querySelector('.jumlah-btn span');
  const checkbox = card.querySelector('input[type="checkbox"]');

  const totalEl = card.querySelector('.produk-total h4');
  const hargaSatuan = parseInt(totalEl.textContent.replace(/[^\d]/g, ""));
  totalEl.dataset.hargaSatuan = hargaSatuan; // simpan harga satuan awal

  let jumlah = parseInt(jumlahEl.textContent);

  minusBtn.addEventListener('click', () => {
    if (jumlah > 1) {
      jumlah--;
      jumlahEl.textContent = jumlah;
      if (checkbox.checked) updateTotal();
    }
  });

  plusBtn.addEventListener('click', () => {
    jumlah++;
    jumlahEl.textContent = jumlah;
    if (checkbox.checked) updateTotal();
  });
});

// === FITUR PILIH SEMUA ===
const pilihSemua = document.querySelector('.keranjang-header input[type="checkbox"]');
const semuaCheckbox = document.querySelectorAll('.produk-card input[type="checkbox"]');

pilihSemua.addEventListener('change', () => {
  semuaCheckbox.forEach(cb => cb.checked = pilihSemua.checked);
  updateTotal();
});

// Jika user centang / hapus centang manual
semuaCheckbox.forEach(cb => {
  cb.addEventListener('change', () => {
    const semuaTercentang = Array.from(semuaCheckbox).every(c => c.checked);
    pilihSemua.checked = semuaTercentang;
    updateTotal();
  });
});

// Jalankan update awal
updateTotal();
  document.querySelector(".beli-btn").addEventListener("click", function() {
    window.location.href = "pembayaranproduk.php"; // ganti dengan halaman tujuanmu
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
