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
    <link rel="stylesheet" href="detailartikel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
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
    <div class="article-detail-container">
    <article class="article-content-card">
        
        <header class="article-header">
            <h1>Tips Merawat Tanaman Buah agar Berbuah Lebat</h1>
            <br>
            
            <div class="author-meta-container">
                <img src="assets/ava.png" alt="Foto Profil Penulis" class="author-avatar">
                <div class="author-info">
                    <span class="author">Oleh: Adi Wibowo</span>
                </div>
            </div>
        </header>

        <figure class="article-image">
            <img src="assets/artikel.svg" alt="Tanaman Buah Strawberry">
        </figure>

        <div class="image-bottom-meta">
            <span class="date-info"> 05 Oktober 2025</span>
            </span>
            
            <div class="article-stats-interaction">
        
        <span class="stats share-container" onclick="toggleSharePopup(this)">
            <img src="assets/share (2).svg" alt="Share" class="icon-share"> 
            <span class="share-text">Bagikan</span>

            <div class="share-popup">
                <button onclick="copyLink(event)">🔗 Copy Link</button>
                <button onclick="shareToSocial(event)">📣 Share Social Media</button>
            </div>
        </span>
    </div>
        </div>

        <section class="article-body">
            
            <p class="introduction">
                Perawatan tanaman buah agar berbuah lebat adalah hal yang penting bagi setiap penanam.
                Artikel ini akan memandu Anda melalui langkah-langkah penting, mulai dari pemupukan, 
                penyiraman, hingga pemangkasan, untuk memastikan tanaman Anda menghasilkan panen yang maksimal dan berkualitas tinggi.
                Kami telah merangkum beberapa tips praktis dari ahli pertanian yang bisa Anda terapkan di rumah.
            </p>

            <h3>1. Pemilihan Bibit Unggul</h3>
            <p>
                Kunci pertama untuk mendapatkan panen lebat adalah memilih bibit yang sehat dan berasal dari induk yang berkualitas baik. 
                Pastikan bibit bebas dari penyakit dan hama saat ditanam. Bibit unggul memiliki ketahanan yang lebih baik terhadap lingkungan.
            </p>

            <h3>2. Perawatan Media Tanam</h3>
            <p>
                Media tanam harus gembur dan kaya unsur hara. Lakukan penggemburan secara berkala agar akar tanaman bisa bernapas dan menyerap nutrisi dengan optimal. 
                Anda bisa menambahkan kompos atau pupuk kandang yang sudah matang.
            </p>
            <h3>3. Pemupukan Rutin dan Seimbang</h3>
            <p>
                Berikan pupuk yang mengandung unsur NPK secara seimbang sesuai fase pertumbuhan tanaman. 
                Pupuk dengan kadar Fosfor (P) yang tinggi sangat penting saat tanaman memasuki fase pembungaan dan pembuahan.
            </p>

            <h3>4. Pengendalian Hama & Penyakit</h3>
            <p>
                Lakukan pengamatan rutin terhadap daun dan batang tanaman. Segera tangani jika menemukan tanda-tanda serangan hama atau penyakit. 
                Gunakan pestisida nabati atau biologis untuk menjaga lingkungan tetap sehat.
            </p>

            <h3>5. Penyiraman yang Tepat</h3>
            <p>
                Penyiraman harus dilakukan secara teratur, namun jangan berlebihan. Media tanam yang terlalu basah bisa menyebabkan akar busuk. 
                Waktu terbaik untuk menyiram adalah pagi dan sore hari.
            </p>
            
            </section>
            
    </article>
    </div>
    <h2 class="comments-title">Komentar</h2>
    <div class="post-card-container"> <article class="post-card">
            <div class="post-header">
                <img src="assets/ujang.png" alt="Ujang Sukirman Avatar" class="avatar">
                <div class="post-meta">
                    <span class="username">Ujang</span>
                    <span class="date">22 Oktober 2025</span>
                </div>
                <a href="report.html" class="report-link">
                    <img src="assets/Report.png" alt="Laporkan" class="icon-report"> Laporkan
                </a>
            </div>

            <div class="post-body">
                <p>"Terimakasih informasinya"</p>
            </div>

            <div class="post-footer">
    <span class="stats like-container" onclick="toggleLike(this)">
        <img src="assets/like.svg" alt="Like" class="icon-like">
        <span class="like-count">999</span>
    </span>
            </div>
            <br><br>
            <div class="post-header">
                <img src="assets/ujang.png" alt="Ujang Sukirman Avatar" class="avatar">
                <div class="post-meta">
                    <span class="username">Ujang</span>
                    <span class="date">22 Oktober 2025</span>
                </div>
                <a href="report.html" class="report-link">
                    <img src="assets/Report.png" alt="Laporkan" class="icon-report"> Laporkan
                </a>
            </div>

            <div class="post-body">
                <p>"Terimakasih informasinya"</p>
            </div>

            <div class="post-footer">
                <span class="stats like-container" onclick="toggleLike(this)">
                    <img src="assets/like.svg" alt="Like" class="icon-like">
                    <span class="like-count">999</span>
                </span>
            </div>
        </div>
      </div>
        </article>
        </div>
        <div class="pagination">
            <a href="komunitas.html" class="page-link active">1</a>
            <a href="komunitas.html" class="page-link">2</a>
            <a href="komunitas.html" class="page-link">3</a>
            <a href="komunitas.html" class="page-link">4</a>
            <a href="komunitas.html" class="page-link">5</a>
            <span class="page-link">...</span>
          </div>
          <section class="related-articles-section">
    <h2 class="info-lain-title">Info Lain untuk Anda</h2>
    
    <div class="scroll-container">
        <div class="card-container related-card-container">
            
            <div class="card">
                <img src="assets/artikel.svg" alt="Artikel">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <span class="kategori">Perawatan & Budidaya</span>
                <p class="tanggal">07 Oktober 2025</p>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                </div>
            </div>

            <div class="card">
                <img src="assets/artikel.svg" alt="Artikel">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <span class="kategori">Perawatan & Budidaya</span>
                <p class="tanggal">07 Oktober 2025</p>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                </div>
            </div>

            <div class="card">
                <img src="assets/artikel.svg" alt="Artikel">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <span class="kategori">Perawatan & Budidaya</span>
                <p class="tanggal">07 Oktober 2025</p>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                </div>
            </div>

            <div class="card">
                <img src="assets/artikel.svg" alt="Artikel">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <span class="kategori">Perawatan & Budidaya</span>
                <p class="tanggal">07 Oktober 2025</p>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                </div>
            </div>

            <div class="card">
                <img src="assets/artikel.svg" alt="Artikel">
                <h3>Tips Merawat Tanaman Buah agar Berbuah Lebat</h3>
                <span class="kategori">Perawatan & Budidaya</span>
                <p class="tanggal">07 Oktober 2025</p>
                <div class="info">
                    <div><img src="assets/like (2).svg"> 550</div>
                </div>
            </div>

            </div>
        
    </div>
</section>
<script>
    window.toggleLike = function(el) {
        const countEl = el.querySelector('.like-count');
        let count = parseInt(countEl.textContent.replace(/\D/g, '')) || 0;

        if (el.classList.contains('liked')) {
            el.classList.remove('liked');
            countEl.textContent = count - 1;
        } else {
            el.classList.add('liked');
            countEl.textContent = count + 1;
        }
    }

    // 2. FUNGSI SHARE: Memunculkan Pop-up
    window.toggleSharePopup = function(el) {
        const popup = el.querySelector('.share-popup');
        // Tutup semua pop-up lain sebelum membuka yang baru
        document.querySelectorAll('.share-popup').forEach(p => p.classList.remove('show-popup'));
        
        popup.classList.toggle('show-popup');
    }

    // 3. FUNGSI SHARE (Copy Link)
    window.copyLink = function(e) {
        e.stopPropagation();
        navigator.clipboard.writeText(window.location.href);
        alert('Link berhasil disalin!');
        e.target.closest('.share-popup').classList.remove('show-popup');
    }

    // 4. FUNGSI SHARE (Share ke Social Media)
    window.shareToSocial = function(e) {
        e.stopPropagation();
        const shareData = {
            title: document.title,
            text: 'Cek postingan ini di Farmora!',
            url: window.location.href
        };
        if (navigator.share) {
            navigator.share(shareData).catch(() => alert('Gagal membuka Web Share API.'));
        } else {
            alert('Browser tidak mendukung Web Share API. Silakan coba Salin Link.');
        }
        e.target.closest('.share-popup').classList.remove('show-popup');
    }
    
    // 5. TUTUP POP-UP saat klik di luar
    document.addEventListener('click', function(e) {
        const isShareButton = e.target.closest('.share-container');
        const isPopup = e.target.closest('.share-popup');
        if (!isShareButton && !isPopup) {
            document.querySelectorAll('.share-popup').forEach(p => p.classList.remove('show-popup'));
        }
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