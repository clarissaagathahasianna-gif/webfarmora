<?php
// Konfigurasi Database
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "farmora";

// Koneksi ke Database
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Cek Koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set Charset UTF-8
mysqli_set_charset($conn, "utf8mb4");
?>
