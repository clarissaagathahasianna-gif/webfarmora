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
    <title>Farmora - MarketPlace</title>
    <link rel="stylesheet" href="berandamt.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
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
    </section>

    <div class="search-container">
        <div class="search-filter-integrated">
            <div class="search-box-integrated">
              <img src="assets/search.svg" alt="Search Icon" class="search-icon">
              <input type="text" placeholder="Cari produk yang anda inginkan...">
            </div>
            
            <div class="filter-dropdown-wrapper">
              <button class="filter-btn">
                <span>Urutkan</span>
                <i class="fas fa-angle-down"></i>
              </button>
              
              <div class="dropdown-content" style="display: none;">
                <a href="#">Terlaris</a>
                <a href="#">Harga Tertinggi</a>
                <a href="#">Harga Terendah</a>
                <a href="#">Ulasan Tertinggi</a>
                <a href="#">Terbaru</a>
              </div>
            </div>
        </div>
        
        <div class="category-icon-nav">
            <a href="#" class="category-icon-link active">
              <img src="assets/sayur.png" alt="Sayuran Icon">
              <span>Sayuran</span>
            </a>
            <a href="#" class="category-icon-link">
              <img src="assets/buah.png" alt="Buah-buahan Icon">
              <span>Buah-Buahan</span>
            </a>
            <a href="#" class="category-icon-link">
              <img src="assets/rempah.png" alt="Rempah Icon">
              <span>Rempah</span>
            </a>
            <a href="#" class="category-icon-link">
              <img src="assets/pupuk.png" alt="Pupuk Icon">
              <span>Pupuk</span>
            </a>
            <a href="#" class="category-icon-link">
              <img src="assets/bibit.png" alt="Bibit Icon">
              <span>Bibit</span>
            </a>
            <a href="#" class="category-icon-link">
              <img src="assets/alatkebun.png" alt="Alat Kebun Icon">
              <span>Alat Kebun</span>
            </a>
        </div>
    </div>
    <div class="produk-container">
        <div class="produk-card" onclick="window.location.href='infoproduk.php'">
          <img src="assets/benihtomat.jpg" alt="Tomat Segar">
          <div class="produk-header">
            <h3>Benih Tomat</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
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

        <div class="produk-card" onclick="window.location.href='infoproduk.php'">
          <img src="https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=600&q=60" alt="Cabai Rawit">
          <div class="produk-header">
            <h3>Apel</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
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

        <div class="produk-card" onclick="window.location.href='infoproduk.php'">
          <img src="assets/jagung.jpg" alt="Jagung">
          <div class="produk-header">
            <h3>Jagung</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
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
        <div class="produk-card" onclick="window.location.href='infoproduk.php'">
          <img src="assets/benihtomat.jpg" alt="Tomat Segar">
          <div class="produk-header">
            <h3>Benih Tomat</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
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

        <div class="produk-card" onclick="window.location.href='infoproduk.php'">
          <img src="https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=600&q=60" alt="Cabai Rawit">
          <div class="produk-header">
            <h3>Apel</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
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

        <div class="produk-card" onclick="window.location.href='infoproduk.php'">
          <img src="assets/jagung.jpg" alt="Jagung">
          <div class="produk-header">
            <h3>Jagung</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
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
        <div class="produk-card" onclick="window.location.href='infoproduk.php'">
          <img src="assets/benihtomat.jpg" alt="Tomat Segar">
          <div class="produk-header">
            <h3>Benih Tomat</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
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

        <div class="produk-card" onclick="window.location.href='infoproduk.php'">
          <img src="https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=600&q=60" alt="Cabai Rawit">
          <div class="produk-header">
            <h3>Apel</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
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

        <div class="produk-card" onclick="window.location.href='infoproduk.php'">
          <img src="assets/jagung.jpg" alt="Jagung">
          <div class="produk-header">
            <h3>Jagung</h3>
            <div class="produk-icons">
              <a href="keranjang.php">
              <img src="assets/keranjangg.svg" alt="Keranjang" class="icon-btn">
              </a>
              <a href="chat.php">
              <img src="assets/chatt.svg" alt="Chat" class="icon-btn">
              </a>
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
    </div>
    <div class="pagination-container">
        <div class="pagination-controls">
            <a href="#" class="page-link prev disabled">
                <i class="fas fa-chevron-left"></i>
            </a>
            
            <a href="#" class="page-link next">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>
    </main>
    
    <script>
    // ==========================================================
    // Fungsionalitas JavaScript UTAMA
    // ==========================================================

    // 1. Fungsionalitas Dropdown "Urutkan"
    const filterBtn = document.querySelector('.filter-btn');
    const dropdownContent = document.querySelector('.dropdown-content');

    if (filterBtn && dropdownContent) {
        filterBtn.addEventListener('click', function(e) {
            e.preventDefault(); 
            // Toggle tampilan dropdown (muncul/hilang)
            dropdownContent.style.display = dropdownContent.style.display === 'block' ? 'none' : 'block';
        });

        // Sembunyikan dropdown saat klik di luar area filter
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.filter-dropdown-wrapper')) {
                dropdownContent.style.display = 'none';
            }
        });
    }

    // 2. Fungsionalitas Garis Kategori Saat Klik
    document.querySelectorAll('.category-icon-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault(); 
            document.querySelectorAll('.category-icon-link').forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // 3. Fungsionalitas NAVIGASI PAGINATION (Revisi Logika Per Halaman)
    const paginationControls = document.querySelector('.pagination-controls');
    if (paginationControls) {
        
        // Konfigurasi Pagination
        let totalPages = 9; 
        let currentPage = 1; 
        const pageRange = 4;

        function renderPagination(page) {
            currentPage = page;
            let startPage = 1;

            if (currentPage > pageRange) {
                startPage = currentPage - Math.floor(pageRange / 2);
            }
            if (startPage > totalPages - pageRange + 1) {
                startPage = totalPages - pageRange + 1;
            }
            if (startPage < 1) {
                startPage = 1;
            }

            const existingLinks = paginationControls.querySelectorAll('.page-link:not(.prev):not(.next), .ellipsis');
            existingLinks.forEach(el => el.remove());

            const prevBtn = paginationControls.querySelector('.page-link.prev');
            const nextBtn = paginationControls.querySelector('.page-link.next');
            prevBtn.classList.toggle('disabled', currentPage === 1);
            nextBtn.classList.toggle('disabled', currentPage === totalPages);

            for (let i = startPage; i < startPage + pageRange && i <= totalPages; i++) {
                const link = document.createElement('a');
                link.href = '#';
                link.className = 'page-link';
                link.textContent = i;
                if (i === currentPage) { 
                    link.classList.add('active');
                }
                paginationControls.insertBefore(link, nextBtn);
            }

            if (startPage + pageRange < totalPages) {
                const ellipsis = document.createElement('span');
                ellipsis.className = 'ellipsis';
                ellipsis.textContent = '...';
                paginationControls.insertBefore(ellipsis, nextBtn);

                const lastLink = document.createElement('a');
                lastLink.href = '#';
                lastLink.className = 'page-link';
                lastLink.textContent = totalPages;
                
                if (totalPages === currentPage) {
                     lastLink.classList.add('active');
                } else {
                     lastLink.classList.remove('active');
                }

                let lastExistingLink = paginationControls.querySelector('.page-link:not(.prev):not(.next):last-of-type');
                if (!lastExistingLink || parseInt(lastExistingLink.textContent) !== totalPages) {
                    paginationControls.insertBefore(lastLink, nextBtn);
                }
            }
        }

        function handleDirectionClick(direction) {
            let newPage = currentPage;
            if (direction === 'next' && currentPage < totalPages) {
                newPage++;
            } else if (direction === 'prev' && currentPage > 1) {
                newPage--;
            } else {
                return; 
            }
            renderPagination(newPage);
        }

        paginationControls.querySelector('.page-link.next').addEventListener('click', function(e) {
            e.preventDefault();
            if (!e.currentTarget.classList.contains('disabled')) {
                handleDirectionClick('next');
            }
        });

        paginationControls.querySelector('.page-link.prev').addEventListener('click', function(e) {
            e.preventDefault();
            if (!e.currentTarget.classList.contains('disabled')) {
                handleDirectionClick('prev');
            }
        });

        paginationControls.addEventListener('click', function(e) {
            if (e.target.classList.contains('page-link') && !e.target.classList.contains('prev') && !e.target.classList.contains('next')) {
                e.preventDefault();
                const clickedPage = parseInt(e.target.textContent);
                renderPagination(clickedPage);
            }
        });

        renderPagination(currentPage);
    }
    
    // 4. Fungsionalitas SCROLL GAMBAR HERO
    const scrollContainer = document.querySelector('.image-scroll-container');
    const prevBtnHero = document.querySelector('.hero-bottom-image .scroll-btn.prev');
    const nextBtnHero = document.querySelector('.hero-bottom-image .scroll-btn.next');

    if (scrollContainer && prevBtnHero && nextBtnHero) {
        nextBtnHero.addEventListener('click', () => {
            scrollContainer.scrollBy({ left: 400, behavior: 'smooth' });
        });

        prevBtnHero.addEventListener('click', () => {
            scrollContainer.scrollBy({ left: -400, behavior: 'smooth' });
        });
    }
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
    <div class="footer-bottom">© 2025 Farmora. All rights reserved.</div>
  </footer>
</body>
</html>