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
  <link rel="stylesheet" href="berirating.css">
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

  <section class="card-beri-rating">
    <h3>Berikan Rating</h3>

    <!-- Bagian Rating -->
    <div class="rating-stars" id="stars">
      <img src="assets/bintangkosong.svg" alt="bintang 1" data-index="1">
      <img src="assets/bintangkosong.svg" alt="bintang 2" data-index="2">
      <img src="assets/bintangkosong.svg" alt="bintang 3" data-index="3">
      <img src="assets/bintangkosong.svg" alt="bintang 4" data-index="4">
      <img src="assets/bintangkosong.svg" alt="bintang 5" data-index="5">
    </div>

    <!-- Gambar dan tombol tambah -->
    <div class="photo-upload" id="photoUpload">
      <button class="add-photo" id="addPhotoBtn">+</button>
      <input type="file" id="photoInput" accept="image/*" hidden>
    </div>

    <!-- Tambah Komentar -->
    <div class="comment-section">
      <h4>Tambah Komentar</h4>
      <hr>
      <textarea placeholder="Tulis komentar kamu di sini..."></textarea>
    </div>

    <!-- Tombol Kirim -->
    <div class="button-kirim">
        <a href="berandamt.php">
        <button id="btnKirim">
        <img src="assets/kirim.svg" alt="icon kirim"> Kirim
      </button>
      </a>
    </div>
  </section>

  <!-- Popup Gambar Full -->
  <div class="popup" id="popup">
    <span class="close" id="closePopup">&times;</span>
    <img id="popupImage" src="">
  </div>

  <script>
    // --- LOGIKA BINTANG KLIK ---
    const stars = document.querySelectorAll('#stars img');
    stars.forEach((star, i) => {
      star.addEventListener('click', () => {
        stars.forEach((s, index) => {
          s.src = index <= i ? 'assets/bintangfull.svg' : 'assets/bintangkosong.svg';
        });
      });
    });

    // --- UPLOAD FOTO ---
    const addPhotoBtn = document.getElementById('addPhotoBtn');
    const photoInput = document.getElementById('photoInput');
    const photoUpload = document.getElementById('photoUpload');

    addPhotoBtn.addEventListener('click', () => {
      photoInput.click();
    });

    photoInput.addEventListener('change', (event) => {
      const files = event.target.files;
      for (let file of files) {
        const reader = new FileReader();
        reader.onload = function(e) {
          const img = document.createElement('img');
          img.src = e.target.result;
          img.alt = "preview foto";
          img.addEventListener('click', () => showPopup(e.target.result));
          photoUpload.insertBefore(img, addPhotoBtn);
        };
        reader.readAsDataURL(file);
      }
      // Reset agar bisa upload file yang sama lagi kalau perlu
      photoInput.value = '';
    });

    // --- POPUP FULL GAMBAR ---
    const popup = document.getElementById('popup');
    const popupImage = document.getElementById('popupImage');
    const closePopup = document.getElementById('closePopup');

    function showPopup(src) {
      popupImage.src = src;
      popup.classList.add('active');
    }

    closePopup.addEventListener('click', () => {
      popup.classList.remove('active');
    });

    popup.addEventListener('click', (e) => {
      if (e.target === popup) popup.classList.remove('active');
    });
  </script>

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
