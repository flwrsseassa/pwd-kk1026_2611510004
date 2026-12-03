<?php
// Mengaktifkan session untuk flash message (Soal 5)
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$host = "localhost";
$user = "root";
$pass = ""; // Sesuaikan jika MySQL Laragon menggunakan password
$db   = "db_pwd_2611510004";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("Koneksi basis data gagal: " . mysqli_connect_error());
}
