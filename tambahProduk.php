<?php
session_start();
include 'config.php'; // koneksi $conn

// ✅ Cek apakah pengguna sudah login
if (!isset($_SESSION['email'])) {
  // Redirect ke halaman login jika belum login
  header("Location: masuk.php");
  exit();
}

// ✅ Opsional: Cek apakah role adalah pengelola (hanya jika session role sudah diset saat login)
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'pengelola') {
  // Jika ada role tapi bukan pengelola, redirect
  header("Location: login.php");
  exit();
}

// Ambil id_pengelola dari session
$id_pengelola = $_SESSION['id_pengelola'];

// ✅ Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
  $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  $harga = (int) $_POST['harga'];
  $stok = (int) $_POST['stok'];
  $diskon = (int) $_POST['diskon'];
  $metode = isset($_POST['metode']) ? implode(', ', $_POST['metode']) : '';

  // ✅ Upload gambar
  $nama_file = null;
  if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === 0) {
    $nama_file = time() . '_' . basename($_FILES['main_image']['name']);
    $target_dir = "uploads/produk/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $target_file = $target_dir . $nama_file;
    move_uploaded_file($_FILES['main_image']['tmp_name'], $target_file);
  }

  // ✅ Query ke database
  $query = "
    INSERT INTO produk 
    (id_pengelola, nama_produk, kategori, gambar, metode_pembayaran, deskripsi, stok, harga, jumlah_diskon, rating, terjual, created_at)
    VALUES 
    ('$id_pengelola', '$nama_produk', '$kategori', '$nama_file', '$metode', '$deskripsi', '$stok', '$harga', '$diskon', 0, 0, NOW())
  ";

  if (mysqli_query($conn, $query)) {
    echo "<script>alert('✅ Produk berhasil ditambahkan!'); window.location='dashboardProduk.php';</script>";
  } else {
    echo "<script>alert('❌ Gagal menambahkan produk: " . mysqli_error($conn) . "');</script>";
  }
}
?>


<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="description" content="Tambah produk — Farmora">
  <title>Tambah Produk — Farmora</title>
  <link rel="preload" href="assets/newlogo.svg" as="image">
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="tambahProduk.css">
  <link rel="stylesheet" href="footer.css">
</head>
<body>
  <div class="container">
    <aside class="sidebar">
      <div class="logo"><img src="assets/newlogo.svg" alt="Farmora"></div>
      <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="dashboardProduk.php" class="active">Produk Saya</a>
        <a href="dashboardPesanan.php">Pesanan</a>
        <a href="#">Laporan Penjualan</a>
        <a href="#">Ulasan & Rating</a>
      </nav>
    </aside>

    <main class="main-content">
      <header class="navbar">
        <h2>Tambah Produk</h2>
        <form class="search-bar" action="#" method="get" role="search" aria-label="Cari produk">
          <button type="submit" class="search-btn" aria-label="Cari"><img src="assets/search.svg" alt=""></button>
          <input type="search" name="q" placeholder="Cari di sini..." aria-label="Cari di sini" autocomplete="off">
        </form>
      </header>

<form class="product-form" action="" method="post" enctype="multipart/form-data">

  <section class="card info-card">
    <h3>Informasi Produk</h3>
    <div class="row">
      <label class="field">
        <span class="label-text">Nama Produk:</span>
        <input type="text" name="nama_produk" required placeholder="Nama produk">
      </label>

      <label class="field">
        <span class="label-text">Kategori Produk:</span>
        <select name="kategori" required>
          <option value="">Pilih Kategori</option>
          <option>Sayuran</option>
          <option>Buah</option>
          <option>Rempah</option>
          <option>Benih</option>
        </select>
      </label>
    </div>

    <label class="field full">
      <span class="label-text">Deskripsi:</span>
      <textarea name="deskripsi" rows="5" placeholder="Deskripsi singkat tentang produk"></textarea>
    </label>
  </section>

  <section class="card sales-card">
    <h3>Detail Penjualan</h3>
    <div class="row">
      <label class="field price-field">
        <span class="label-text">Harga /Kg:</span>
        <div class="price-box">Rp <input type="number" name="harga" min="0" required></div>
      </label>

      <label class="field">
        <span class="label-text">Stok /Kg:</span>
        <input type="number" name="stok" min="0" required>
      </label>

      <label class="field">
        <span class="label-text">Diskon (%):</span>
        <input type="number" name="diskon" min="0" max="100" value="0">
      </label>
    </div>
  </section>

  <section class="card media-card">
    <div class="media-left">
      <h3>Gambar Produk</h3>
      <div class="main-image-wrap">
        <img id="mainPreview" style="max-width:150px; display:block; margin-bottom:10px;">
        <label class="btn-upload" for="mainImage">Unggah Gambar</label>
        <input id="mainImage" name="main_image" type="file" accept="image/*" hidden>
      </div>
    </div>

    <aside class="media-right">
      <h3>Metode Pembayaran</h3>
      <div class="payment-list">
        <label><input type="checkbox" name="metode[]" value="COD"> Bayar di tempat</label>
        <label><input type="checkbox" name="metode[]" value="Bank A"> Bank A</label>
        <label><input type="checkbox" name="metode[]" value="Bank B"> Bank B</label>
        <label><input type="checkbox" name="metode[]" value="Bank C"> Bank C</label>
      </div>
    </aside>
  </section>

  <div class="form-actions">
    <button type="submit" class="btn-save">Simpan</button>
  </div>
</form>
    </main>
  </div>

<script>
  // Preview gambar utama
  const mainImageInput = document.getElementById('mainImage');
  const mainPreview = document.getElementById('mainPreview');
  mainImageInput.addEventListener('change', e => {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = () => mainPreview.src = reader.result;
    reader.readAsDataURL(file);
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