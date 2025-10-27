<?php
require_once 'config.php';
$pesan = "";

// Jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $password_hash = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Cek apakah email sudah digunakan di salah satu tabel
    $cek_pengguna = mysqli_query($conn, "SELECT * FROM pengguna WHERE email='$email'");
    $cek_pengelola = mysqli_query($conn, "SELECT * FROM pengelola_kebun WHERE email='$email'");

    if (mysqli_num_rows($cek_pengguna) > 0 || mysqli_num_rows($cek_pengelola) > 0) {
        $pesan = "<div class='alert-popup error'>Email sudah terdaftar!</div>";
    } else {
        // Tentukan tabel berdasarkan jenis akun
        if ($jenis == "Pengelola Kebun") {
            $sql = "INSERT INTO pengelola_kebun (nama_pengelola, email, password, no_telp)
                    VALUES ('$nama', '$email', '$password_hash', '$telepon')";
        } else {
            $sql = "INSERT INTO pengguna (nama_lengkap, email, password, alamat, no_telp, jenis)
                    VALUES ('$nama', '$email', '$password_hash', '', '$telepon', '$jenis')";
        }

        if (mysqli_query($conn, $sql)) {
            // Redirect sesuai jenis akun
            if ($jenis == "Pengelola Kebun") {
                header("Location: dashboard.php");
                exit;
            } else {
                header("Location: beranda.php");
                exit;
            }
        } else {
            $pesan = "<div class='alert-popup error'>Gagal mendaftar: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register - Farmora</title>
    <link rel="stylesheet" href="daftar.css" />
    <link
      href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <div class="wrapper">
      <div class="card-container">
        <!-- Sisi kiri -->
        <div class="left-side">
          <img src="assets/registrasi.png" alt="Farmora" />
          <div class="text-overlay">
            <h2>Butuh solusi untuk Tanaman mu?</h2>
            <h1>Farmora siap membantu!</h1>
          </div>
          <p class="bottom-email">farmora@gmail.com</p>
        </div>

        <!-- Sisi kanan (form register) -->
        <div class="form-side">
          <div class="form-content">
            <h2>Selamat Bergabung!</h2>

        <div class="form-container">
          <?php if (!empty($pesan)) echo $pesan; ?>

            <form method="POST">
              <div class="input-group">
                <img src="assets/icon-user.png" alt="User Icon" class="icon" />
                <input type="text" name="nama" placeholder="Nama Lengkap" required />
              </div>

              <div class="input-group">
                <img src="assets/icon-email.png" alt="Email Icon" class="icon" />
                <input type="email" name="email" placeholder="Email" required />
              </div>

              <div class="input-group">
                <img src="assets/icon-phone.png" alt="Phone Icon" class="icon" />
                <input type="tel" name="telepon" placeholder="Nomor Telepon" required />
              </div>

              <div class="input-group">
                <img src="assets/icon-lock.png" alt="Lock Icon" class="icon" />
                <input type="password" name="password" placeholder="Kata Sandi" required />
              </div>

              <!-- 🔽 Dropdown Daftar Sebagai -->
            <div class="input-group-dropdown">
              <img src="assets/icon-role.png" alt="Role Icon" class="icon" />
              <select name="jenis" id="jenis" required>
                <option value="" disabled selected>Daftar Sebagai</option>
                <option value="Pencinta Tanaman">Pencinta Tanaman</option>
                <option value="Pengelola Kebun">Pengelola Kebun</option>
              </select>
            </div>

              <button class="btn" type="submit">Daftar</button>

              <div class="agreement">
                <div class="form-options">
                  <label>
                    <input type="checkbox" required />
                    Saya setuju dengan Ketentuan Layanan 
                    <a href="#">dan Kebijakan Privasi Farmora</a>
                  </label>
                </div>
              </div>

              <div class="divider">atau</div>

              <div class="social-login">
                <button>
                  <img src="assets/icon-google.png" alt="Google" class="social-icon" />
                </button>
                <button>
                  <img src="assets/icon-facebook.png" alt="Facebook" class="social-icon" />
                </button>
              </div>

              <div class="signup">
                Sudah punya akun? <a href="masuk.php">Masuk</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
<script>
  setTimeout(() => {
    const popup = document.querySelector('.alert-popup');
    if (popup) popup.remove();
  }, 3000);
</script>
  </body>
</html>
