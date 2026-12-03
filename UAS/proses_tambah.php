<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // 1. Normalisasi / Sanitasi Masukan (Soal 5)
  $nama            = trim($_POST['nama'] ?? '');
  $nim             = trim($_POST['nim'] ?? '');
  $program_studi   = trim($_POST['program_studi'] ?? '');
  $pilihan_seminar = trim($_POST['pilihan_seminar'] ?? '');
  $alasan          = trim($_POST['alasan'] ?? '');

  // 2. Validasi Sisi Peladen (Soal 5)
  if (empty($nama) || empty($nim) || empty($program_studi) || empty($pilihan_seminar) || empty($alasan)) {
    $_SESSION['flash_message'] = "Semua kolom wajib diisi!";
    $_SESSION['flash_type']    = "error";
    header("Location: index.php"); // Pola PRG
    exit;
  }

  // 3. Simpan ke Database dengan Prepared Statement (Soal 2)
  $sql  = "INSERT INTO tbl_uas_2611510004 (nama, nim, program_studi, pilihan_seminar, alasan) VALUES (?, ?, ?, ?, ?)";
  $stmt = mysqli_prepare($conn, $sql);

  if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $nim, $program_studi, $pilihan_seminar, $alasan);

    if (mysqli_stmt_execute($stmt)) {
      $_SESSION['flash_message'] = "Pendaftaran seminar berhasil disimpan!";
      $_SESSION['flash_type']    = "success";
    } else {
      $_SESSION['flash_message'] = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
      $_SESSION['flash_type']    = "error";
    }
    mysqli_stmt_close($stmt);
  } else {
    $_SESSION['flash_message'] = "Terjadi kesalahan pada kueri.";
    $_SESSION['flash_type']    = "error";
  }

  // 4. Pola Post-Redirect-Get (PRG) agar tidak duplikat saat refresh
  header("Location: index.php");
  exit;
} else {
  header("Location: index.php");
  exit;
}
