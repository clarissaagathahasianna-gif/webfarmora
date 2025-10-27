<?php
include 'config.php';
session_start();

// ✅ Ambil id_pengguna dari session (atau fallback sementara ke 1 untuk testing)
$id_pengguna = $_SESSION['id_pengguna'] ?? 1;

// ✅ Ambil id_jadwal dari URL (jika dikirim dari jadwal.php)
$id_jadwal = $_GET['id_jadwal'] ?? null;

// ✅ Ambil jadwal terakhir yang belum selesai
$result = mysqli_query($conn, "SELECT id_jadwal FROM jadwal WHERE id_pengguna='$id_pengguna' AND status='belum' ORDER BY tanggal DESC LIMIT 1");
$row = mysqli_fetch_assoc($result);
if ($row && !$id_jadwal) {
    $id_jadwal = $row['id_jadwal'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pertanyaan1 = $_POST['pertanyaan1'] ?? null;
    $pertanyaan2 = $_POST['pertanyaan2'] ?? null;
    $pertanyaan3 = $_POST['pertanyaan3'] ?? null;
    $pertanyaan4 = $_POST['pertanyaan4'] ?? null;
    $pertanyaan5 = $_POST['pertanyaan5'] ?? null;

    $uploadedFile = null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $folder = "uploads/";
        if (!is_dir($folder)) mkdir($folder);
        $filename = time() . "_" . basename($_FILES['gambar']['name']);
        $targetFile = $folder . $filename;
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
            $uploadedFile = $filename;
        }
    }

    // ✅ Simpan ke tabel pertanyaan
    $sql = "INSERT INTO pertanyaan (id_pengguna, id_jadwal, pertanyaan1, pertanyaan2, pertanyaan3, pertanyaan4, pertanyaan5, gambar, tanggal)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiiiiiis", $id_pengguna, $id_jadwal, $pertanyaan1, $pertanyaan2, $pertanyaan3, $pertanyaan4, $pertanyaan5, $uploadedFile);
    mysqli_stmt_execute($stmt);

    // ✅ Update status jadwal jadi "selesai"
    $update = mysqli_prepare($conn, "UPDATE jadwal SET status='selesai' WHERE id_jadwal=? AND id_pengguna=?");
    mysqli_stmt_bind_param($update, "ii", $id_jadwal, $id_pengguna);
    mysqli_stmt_execute($update);

    echo "<script>
        alert('Data berhasil disimpan dan jadwal selesai!');
        window.location.href='jadwal.php';
    </script>";
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Postingan - Farmora</title>
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="pertanyaan.css?v=3">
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
            <div class="button-masuk">
                <button class="btn-masuk">Masuk</button>
            </div>
        </div>
    </nav>

<main class="container">

<form action="" method="POST" enctype="multipart/form-data">

    <!-- ===== PERTANYAAN 1 ===== -->
    <div class="question-card">
      <h3>Pertanyaan 1:</h3>
      <p>Seberapa segar daun tanaman hari ini?</p>
      <div class="rating" data-name="pertanyaan1">
        <div><img src="assets/5.svg" alt=""><p>Sangat Buruk</p></div>
        <div><img src="assets/4.svg" alt=""><p>Buruk</p></div>
        <div><img src="assets/3.svg" alt=""><p>Biasa Saja</p></div>
        <div><img src="assets/2.svg" alt=""><p>Bagus</p></div>
        <div><img src="assets/1.svg" alt=""><p>Bagus Sekali</p></div>
      </div>
      <input type="hidden" name="pertanyaan1">
    </div>

    <!-- ===== PERTANYAAN 2 ===== -->
    <div class="question-card">
      <h3>Pertanyaan 2:</h3>
      <p>Bagaimana kondisi kelembapan tanah di sekitar tanaman?</p>
      <div class="rating" data-name="pertanyaan2">
        <div><img src="assets/5.svg" alt=""><p>Sangat Buruk</p></div>
        <div><img src="assets/4.svg" alt=""><p>Buruk</p></div>
        <div><img src="assets/3.svg" alt=""><p>Biasa Saja</p></div>
        <div><img src="assets/2.svg" alt=""><p>Bagus</p></div>
        <div><img src="assets/1.svg" alt=""><p>Bagus Sekali</p></div>
      </div>
      <input type="hidden" name="pertanyaan2">
    </div>

    <!-- ===== PERTANYAAN 3 ===== -->
    <div class="question-card">
      <h3>Pertanyaan 3:</h3>
      <p>Apakah tanaman mendapatkan cukup cahaya matahari hari ini?</p>
      <div class="rating" data-name="pertanyaan3">
        <div><img src="assets/5.svg" alt=""><p>Sangat Buruk</p></div>
        <div><img src="assets/4.svg" alt=""><p>Buruk</p></div>
        <div><img src="assets/3.svg" alt=""><p>Biasa Saja</p></div>
        <div><img src="assets/2.svg" alt=""><p>Bagus</p></div>
        <div><img src="assets/1.svg" alt=""><p>Bagus Sekali</p></div>
      </div>
      <input type="hidden" name="pertanyaan3">
    </div>

    <!-- ===== PERTANYAAN 4 ===== -->
    <div class="question-card">
      <h3>Pertanyaan 4:</h3>
      <p>Bagaimana pertumbuhan tinggi atau ukuran tanaman dibandingkan minggu sebelumnya?</p>
      <div class="rating" data-name="pertanyaan4">
        <div><img src="assets/5.svg" alt=""><p>Sangat Buruk</p></div>
        <div><img src="assets/4.svg" alt=""><p>Buruk</p></div>
        <div><img src="assets/3.svg" alt=""><p>Biasa Saja</p></div>
        <div><img src="assets/2.svg" alt=""><p>Bagus</p></div>
        <div><img src="assets/1.svg" alt=""><p>Bagus Sekali</p></div>
      </div>
      <input type="hidden" name="pertanyaan4">
    </div>

    <!-- ===== PERTANYAAN 5 ===== -->
    <div class="question-card">
      <h3>Pertanyaan 5:</h3>
      <p>Seberapa segar daun tanaman hari ini?</p>
      <div class="rating" data-name="pertanyaan5">
        <div><img src="assets/5.svg" alt=""><p>Sangat Buruk</p></div>
        <div><img src="assets/4.svg" alt=""><p>Buruk</p></div>
        <div><img src="assets/3.svg" alt=""><p>Biasa Saja</p></div>
        <div><img src="assets/2.svg" alt=""><p>Bagus</p></div>
        <div><img src="assets/1.svg" alt=""><p>Bagus Sekali</p></div>
      </div>
      <input type="hidden" name="pertanyaan5">
    </div>

    <div id="imgPreview1" class="img-preview"></div>

  <!-- Tombol sejajar dengan card -->
  <div class="button-row">
    <div class="button-left">
      <button type="button" id="btnPlus1" class="btn-upload">Unggah Gambar</button>
      <input type="file" name="gambar" id="fileInput1" accept="image/*" hidden>
    </div>
    <div class="button-right">
      <button type="submit" class="btn-save">Simpan</button>
    </div>
  </div>

</form>

<!-- ==== MODAL UNTUK LIHAT GAMBAR FULL ==== -->
<div id="imageModal" class="image-modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg">
</div>

</main>

<script>
// ==== Bagian Upload Gambar ====
const fileInput1 = document.getElementById('fileInput1');
const btnPlus1 = document.getElementById('btnPlus1');
const imgPreview1 = document.getElementById('imgPreview1');

btnPlus1.addEventListener('click', () => fileInput1.click());

fileInput1.addEventListener('change', () => {
  const files = Array.from(fileInput1.files);
  if (files.length === 0) return;

  files.forEach(file => {
    const reader = new FileReader();
    reader.onload = (e) => {
      imgPreview1.innerHTML = '';
      const wrapper = document.createElement('div');
      wrapper.classList.add('img-item');

      const img = document.createElement('img');
      img.src = e.target.result;

      const removeBtn = document.createElement('button');
      removeBtn.innerHTML = "❌";
      removeBtn.classList.add('remove-btn');

      removeBtn.addEventListener('click', () => {
        wrapper.remove();
        fileInput1.value = '';
      });

      wrapper.appendChild(img);
      wrapper.appendChild(removeBtn);
      imgPreview1.appendChild(wrapper);
    };
    reader.readAsDataURL(file);
  });
});

// ==== Bagian Pilihan Emoticon (Rating) ====
const ratingGroups = document.querySelectorAll('.rating');
ratingGroups.forEach(group => {
  const emojis = group.querySelectorAll('img');
  const hiddenInput = group.nextElementSibling;
  emojis.forEach((img, index) => {
    img.addEventListener('click', () => {
      emojis.forEach(i => i.classList.remove('selected'));
      img.classList.add('selected');
      hiddenInput.value = index + 1;
    });
  });
});

// ==== Bagian Modal Preview Gambar ====
const modal = document.getElementById("imageModal");
const modalImg = document.getElementById("modalImg");
const closeModal = modal.querySelector(".close");

document.addEventListener("click", (e) => {
  if (e.target.closest(".img-item img")) {
    modal.style.display = "flex";
    modalImg.src = e.target.src;
  }
});

closeModal.addEventListener("click", () => {
  modal.style.display = "none";
});

modal.addEventListener("click", (e) => {
  if (e.target === modal) modal.style.display = "none";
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
