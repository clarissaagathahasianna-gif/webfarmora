<?php
include 'config.php'; // gunakan file koneksi kamu

// Pastikan sesi pengguna aktif
session_start();
$id_pengguna = $_SESSION['id_pengguna'] ?? 1; // ubah ke session login kamu

// Ambil data rating rata-rata per tanggal untuk pengguna ini
$query = "
  SELECT 
    DATE_FORMAT(tanggal, '%d %b') AS tanggal, 
    ROUND((rating1 + rating2 + rating3 + rating4 + rating5) / 5, 2) AS pertumbuhan
  FROM pertanyaan
  WHERE id_pengguna = '$id_pengguna'
  ORDER BY tanggal ASC
";

$result = mysqli_query($conn, $query);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
  $data[] = $row;
}

// Kirim dalam bentuk JSON
header('Content-Type: application/json');
echo json_encode($data);
?>
