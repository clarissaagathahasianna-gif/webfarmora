<?php
include 'config.php';
session_start();

// Jika belum login, sementara gunakan id_pengguna = 1
$id_pengguna = isset($_SESSION['id_pengguna']) ? $_SESSION['id_pengguna'] : 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori_jadwal = $_POST['kategori_jadwal'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $status = isset($_POST['status']) ? $_POST['status'] : 'Belum';
    $nama_tanaman = $_POST['nama_tanaman'];

    $query = "INSERT INTO jadwal (id_pengguna, kategori_jadwal, tanggal, jam, status, nama_tanaman)
              VALUES ('$id_pengguna', '$kategori_jadwal', '$tanggal', '$jam', '$status', '$nama_tanaman')";
    
    if (mysqli_query($conn, $query)) {
        echo "✅ Data jadwal berhasil ditambahkan!";
    } else {
        echo "❌ Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Postingan - Farmora</title>
  <link rel="stylesheet" href="tambahPengingat.css" />
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="footer.css">
</head>
<body>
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
        </div>
    </nav>

  <main class="container">
    <div class="card">
      <h2 class="title">Tambah Pengingat Jadwal</h2>

  <form action="" method="POST" class="form-grid">
    <div class="form-left">
      <label>Nama Tanaman</label>
      <div class="input-wrapper">
        <img src="assets/iconcabai.svg" alt="Tanaman Icon">
        <input type="text" name="nama_tanaman" required>
      </div>

      <label>Jenis Kategori Jadwal</label>
      <div class="input-wrapper">
        <img src="assets/kategori.svg" alt="Kategori Icon">
        <select name="kategori_jadwal" required>
          <option value="" disabled selected>Pilih Jenis/Kategori Jadwal</option>
          <option value="Penyiraman">Penyiraman</option>
          <option value="Pemupukan">Pemupukan</option>
          <option value="Pembersihan">Pembersihan</option>
          <option value="Panen">Panen</option>
        </select>
      </div>
    </div>

    <div class="form-right">
      <label>Hari & Tanggal</label>
      <div class="input-wrapper">
        <img src="assets/haritanggal.svg" alt="Tanggal Icon">
        <input type="date" name="tanggal" required>
      </div>

      <label>Jam</label>
      <div class="input-wrapper">
        <img src="assets/jam.svg" alt="Jam Icon">
        <input type="time" name="jam" required>
      </div>

      <input type="hidden" name="status" value="belum">
    </div>

    <div class="button-container">
      <a href="jadwal.php">
        <button type="button" class="btn btn-back">Kembali</button>
      </a>
      <button type="submit" class="btn btn-save">Simpan</button>
    </div>
  </form>
        </a>
      </div>
    </div>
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
