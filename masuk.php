<?php
session_start();
include 'config.php';
$pesan = ""; // inisialisasi variabel pesan

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Cek di tabel pengguna dulu
    $query_user = "SELECT * FROM pengguna WHERE email = '$email'";
    $result_user = mysqli_query($conn, $query_user);

    // Cek di tabel pengelola kalau tidak ditemukan di pengguna
    $query_admin = "SELECT * FROM pengelola_kebun WHERE email = '$email'";
    $result_admin = mysqli_query($conn, $query_admin);

    if (mysqli_num_rows($result_user) === 1) {
        $row = mysqli_fetch_assoc($result_user);
        if (password_verify($password, $row['password'])) {
            $_SESSION['id_pengguna'] = $row['id_pengguna'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['jenis'] = "pengguna";
            header("Location: beranda.php");
            exit;
        } else {
            $pesan = "<div class='alert-popup error'>Kata sandi salah!</div>";
        }
    } elseif (mysqli_num_rows($result_admin) === 1) {
        $row = mysqli_fetch_assoc($result_admin);
        if (password_verify($password, $row['password'])) {
            $_SESSION['id_pengelola'] = $row['id_pengelola'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['jenis'] = "pengelola_kebun";
            header("Location: dashboard.php");
            exit;
        } else {
            $pesan = "<div class='alert-popup error'>Kata sandi salah!</div>";
        }
    } else {
        $pesan = "<div class='alert-popup error'>Email tidak ditemukan!</div>";
    }
}


?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk - Farmora</title>
    <link rel="stylesheet" href="masuk.css" />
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

        <!-- Sisi kanan (form login) -->
        <div class="form-side">
          <div class="form-content">
            <h2>Selamat Datang kembali!</h2>

        <div class="form-container">
          <?php if (!empty($pesan)) echo $pesan; ?>

            <form method="POST" action="">
              <div class="input-group">
                <img src="assets/icon-email.png" alt="Email Icon" class="icon" />
                <input type="email" name="email" placeholder="Email" required />
              </div>
              <div class="input-group">
                <img src="assets/icon-lock.png" alt="Lock Icon" class="icon" />
                <input type="password" name="password" placeholder="Kata Sandi" required />
              </div>

              <button class="btn" type="submit">Masuk</button>

              <div class="agreement">
                <div class="form-options">
                  <label>
                    <input type="checkbox" required />
                    Saya setuju dengan Ketentuan Layanan 
                    <a href="#">dan Kebijakan Privasi Farmora</a>
                  </label>
                  <a href="#" class="forgot-password">Lupa Password?</a>
                </div>
              </div>

              <div class="divider">atau</div>

              <div class="social-login">
                <button type="button">
                  <img src="assets/icon-google.png" alt="Google" class="social-icon" />
                </button>
                <button type="button">
                  <img src="assets/icon-facebook.png" alt="Facebook" class="social-icon" />
                </button>
              </div>

              <div class="signup">
                Belum punya akun? <a href="daftar.php">Daftar</a>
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
