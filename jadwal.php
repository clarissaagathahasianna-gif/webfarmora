<?php
include 'config.php';
session_start();

// ✅ 1. Cek login
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: masuk.php");
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];

// ✅ 2. Ambil jadwal pengguna + join tabel pertanyaan untuk ambil gambar & status
$query = "
SELECT 
    j.*, 
    p.gambar AS gambar_pertanyaan,
    COALESCE(p.status, j.status) AS status_pertanyaan
FROM jadwal j
LEFT JOIN pertanyaan p ON j.id_jadwal = p.id_jadwal
WHERE j.id_pengguna = '$id_pengguna'
ORDER BY j.tanggal DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmora - Jadwal</title>
  <link rel="stylesheet" href="jadwal.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="navbar.css">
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
        <h1>"Jadwal Teratur, Tanaman Subur"</h1>
        <p>"Farmora hadir untuk membantu petani dalam merawat tanaman, menghasilkan kebun, dan menciptakan peluang baru."</p>
        <a href="tambahPengingat.php" class="cta-button primary-btn">
          <img src="assets/plus.svg" class="btn-icon"> Tambah Pengingat
        </a>
      </div>
      <div class="hero-image">
        <img src="assets/petanijadwal.png" alt="Petani Farmora" class="farmer-img">
      </div>
    </div>
  </section>

  <!-- ========== JADWAL BELUM SELESAI ========== -->
  <section class="jadwal-section">
    <h2>Jadwal yang Harus Diselesaikan</h2>
    <div class="scroll-container">
      <button id="scrollLeftHarus" class="scroll-btn prev">&#10094;</button>
      <div class="jadwal-container" id="jadwalHarus">
        <?php 
        mysqli_data_seek($result, 0);
        while ($row = mysqli_fetch_assoc($result)) {
          $status = strtolower($row['status_pertanyaan'] ?? 'belum');

          if ($status == 'belum') {
            // Tentukan path gambar (tetapi tidak ditampilkan)
            $gambar_path = "assets/iconcabai.svg";
            if (!empty($row['gambar_pertanyaan'])) {
                $path = "uploads/" . trim($row['gambar_pertanyaan']);
                if (file_exists($path)) {
                    $gambar_path = $path;
                }
            }
        ?>
          <div class="jadwal-card">
            <div class="jadwal-header">
              <img src="assets/iconcabai.svg" alt="Tanaman Icon" class="tanaman-icon">
              <h3 class="nama-tanaman"><?= htmlspecialchars($row['nama_tanaman']) ?></h3>
            </div>

            <!-- 🔹 Gambar dihilangkan untuk status 'belum'
            <div class="jadwal-image">
              <img src="<?= htmlspecialchars($gambar_path) ?>" alt="Gambar Tanaman">
            </div>
            -->

            <div class="jadwal-body">
              <div class="info-item">
                <img src="assets/aktivitas.svg" class="icon-info">
                <p><strong>Aktivitas:</strong> <?= htmlspecialchars($row['kategori_jadwal']) ?></p>
              </div>
              <div class="info-item">
                <img src="assets/tanggal.svg" class="icon-info">
                <p><strong>Tanggal:</strong> <?= htmlspecialchars($row['tanggal']) ?></p>
              </div>
              <div class="info-item">
                <img src="assets/jam.svg" class="icon-info">
                <p><strong>Jam:</strong> <?= htmlspecialchars($row['jam']) ?></p>
              </div>
              <div class="info-item">
                <img src="assets/status.svg" class="icon-info">
                <p><strong>Status:</strong> Belum</p>
              </div>
              <a href="pertanyaan.php?id_jadwal=<?= $row['id_jadwal'] ?>">
                <button class="btn selesaikan">
                  <img src="assets/ceklis.svg"> Selesaikan
                </button>
              </a>
            </div>
          </div>
        <?php 
          } 
        } 
        ?>
      </div>
      <button id="scrollRightHarus" class="scroll-btn next">&#10095;</button>
    </div>
  </section>

  <!-- ========== JADWAL SELESAI ========== -->
  <section class="jadwal-section">
    <h2>Jadwal Selesai</h2>
    <div class="scroll-container">
      <button id="scrollLeftSelesai" class="scroll-btn prev">&#10094;</button>
      <div class="jadwal-container" id="jadwalSelesai">
        <?php
        mysqli_data_seek($result, 0);
        while ($row = mysqli_fetch_assoc($result)) {
          $status = strtolower($row['status_pertanyaan'] ?? '');
          if ($status == 'selesai') {

              $gambar_path = "assets/Screenshot 2025-10-25 193037.png";
              if (!empty($row['gambar_pertanyaan'])) {
                  $path = "uploads/" . trim($row['gambar_pertanyaan']);
                  if (file_exists($path)) {
                      $gambar_path = $path;
                  }
              }
        ?>
          <div class="jadwal-card">
            <div class="jadwal-header">
              <img src="assets/iconcabai.svg" alt="Tanaman Icon" class="tanaman-icon">
              <h3 class="nama-tanaman"><?= htmlspecialchars($row['nama_tanaman']) ?></h3>
            </div>
            <div class="jadwal-image">
              <img src="<?= htmlspecialchars($gambar_path) ?>" alt="Gambar Tanaman" class="tanaman-img">
            </div>
            <div class="jadwal-body">
              <div class="info-item"><img src="assets/aktivitas.svg" class="icon-info"><p><strong>Aktivitas:</strong> <?= htmlspecialchars($row['kategori_jadwal']) ?></p></div>
              <div class="info-item"><img src="assets/tanggal.svg" class="icon-info"><p><strong>Tanggal:</strong> <?= htmlspecialchars($row['tanggal']) ?></p></div>
              <div class="info-item"><img src="assets/jam.svg" class="icon-info"><p><strong>Jam:</strong> <?= htmlspecialchars($row['jam']) ?></p></div>
              <div class="info-item"><img src="assets/status.svg" class="icon-info"><p><strong>Status:</strong> Selesai</p></div>
            </div>
          </div>
        <?php } } ?>
      </div>
      <button id="scrollRightSelesai" class="scroll-btn next">&#10095;</button>
    </div>
  </section>

  <script src="jadwal.js"></script>
  
<!-- ========== GRAFIK PERTUMBUHAN TANAMAN ========== -->
   <section class="grafik-section">
        <h2 class="grafik-title">Grafik Pertumbuhan Tanaman Anda</h2>
        <p class="label-minggu">Minggu ini</p>


        <div class="grafik-container">
          <div class="grafik-wrapper">
            <div class="emoticon-column" id="emoticonColumn"></div>
            <canvas id="grafikTanaman"></canvas>
          </div>
        </div>
    </section>
    
    <?php
    // Ambil rata-rata pertanyaan per hari untuk 7 hari terakhir
    $queryGrafik = "
    SELECT 
        DATE(tanggal) AS tgl,
        ROUND(AVG((pertanyaan1 + pertanyaan2 + pertanyaan3 + pertanyaan4 + pertanyaan5)/5), 2) AS rata_rata
    FROM pertanyaan
    WHERE tanggal BETWEEN DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND CURDATE() + INTERVAL 1 DAY
    GROUP BY DATE(tanggal)
    ORDER BY DATE(tanggal)
    ";
    $resultGrafik = mysqli_query($conn, $queryGrafik);

    $labelsGrafik = [];
    $dataGrafik = [];

    while ($row = mysqli_fetch_assoc($resultGrafik)) {
        $labelsGrafik[] = date('d M', strtotime($row['tgl'])); // contoh: 18 Okt
        // ubah skala 1–5 ke 0–100 agar pas dengan grafik temanmu
        $dataGrafik[] = $row['rata_rata'] * 20;
    }

    // Buat tanggal 7 hari terakhir
$allDates = [];
for ($i = 6; $i >= 0; $i--) {
    $allDates[date('d M', strtotime("-$i days"))] = 0;
}

// Isi nilai dari query jika ada
foreach ($labelsGrafik as $index => $tgl) {
    $allDates[$tgl] = $dataGrafik[$index];
}

// Siapkan ulang array final untuk grafik
$labelsGrafik = array_keys($allDates);
$dataGrafik = array_values($allDates);
    ?>

    <script>
      // Data dari database untuk grafik
      const labelHari = <?= json_encode($labelsGrafik) ?>;
      const dataNilai = <?= json_encode($dataGrafik) ?>;
    </script>
      <!-- Script -->
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <script src="grafik.js"></script>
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
    <div class="footer-bottom">
      © 2025 Farmora. All rights reserved.
    </div>
  </footer>
</body>
</html>
