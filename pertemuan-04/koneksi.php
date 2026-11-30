<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pwd_2611510004";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("Koneksi basis data gagal: " . mysqli_connect_error());
}
