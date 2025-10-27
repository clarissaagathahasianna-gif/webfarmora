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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Postingan - Farmora</title>
  <link rel="stylesheet" href="tambahPostingan.css" />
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
            <a href="pasar.php">PasarHijau</a>
            <a href="jadwal.php">WaktuHijau</a>
            <a href="artikel.php">InfoHijau</a>
            <a href="ruang.php">RuangHijau</a>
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
  <main class="container">
    <div class="card">
      <h2 class="title">Tambah Postingan</h2>
      
      <div class="form-section">
        <div class="dropdown-wrapper">
        <img src="assets/kategori.svg" alt="Kategori Icon" class="icon-select">
            <select class="kategori">
            <option value="" disabled selected>Pilih Kategori Postingan</option>
            <option value="diskusi">Diskusi Umum</option>
            <option value="masalah">Masalah & Solusi</option>
            <option value="tips">Tips Berkebun</option>
            </select>
        </div>
        <div class="upload-section">
        <button class="btn-plus" id="btnPlus">+</button>
        <input type="file" id="fileInput" accept="image/*" multiple hidden>
        <div class="img-preview" id="imgPreview"></div>
        </div>


        <label for="deskripsi" class="label">Deskripsi Postingan</label>
        <textarea id="deskripsi" class="deskripsi"></textarea>

        <button class="btn-kirim">
          <a href="komunitas.php">
            <img src="assets/kirim.svg" alt="Send Icon" class="send-icon">
          Kirim
          </a>
        </button>
      </div>
    </div>
  </main>
  <script>
  const fileInput = document.getElementById('fileInput');
  const btnPlus = document.getElementById('btnPlus');
  const imgPreview = document.getElementById('imgPreview');

  // Klik tombol "+" untuk membuka file chooser
  btnPlus.addEventListener('click', () => {
    fileInput.click();
  });

  // Saat user memilih gambar
  fileInput.addEventListener('change', () => {
    const files = Array.from(fileInput.files);
    if (files.length === 0) return;

    files.forEach(file => {
      const reader = new FileReader();
      reader.onload = (e) => {
        // Bungkus setiap gambar dalam container
        const wrapper = document.createElement('div');
        wrapper.classList.add('img-item');

        const img = document.createElement('img');
        img.src = e.target.result;
        img.alt = "Preview";

        const removeBtn = document.createElement('button');
        removeBtn.innerHTML = "❌";
        removeBtn.classList.add('remove-btn');

        // Hapus gambar saat tombol ❌ diklik
        removeBtn.addEventListener('click', () => {
          wrapper.remove();
        });

        wrapper.appendChild(img);
        wrapper.appendChild(removeBtn);
        imgPreview.appendChild(wrapper);
      };
      reader.readAsDataURL(file);
    });

    // Supaya user bisa pilih lagi gambar tambahan tanpa menghapus yang sudah ada
    fileInput.value = "";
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
