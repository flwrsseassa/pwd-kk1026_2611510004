<?php
require_once 'koneksi.php';

// Wajib menggunakan metode POST (Soal 4)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_POST['id'] ?? 0);

  if ($id > 0) {
    $sql  = "DELETE FROM tbl_uas_2611510004 WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
      mysqli_stmt_bind_param($stmt, "i", $id);
      if (mysqli_stmt_execute($stmt)) {
        $_SESSION['flash_message'] = "Data peserta berhasil dihapus!";
        $_SESSION['flash_type']    = "success";
      } else {
        $_SESSION['flash_message'] = "Gagal menghapus data: " . mysqli_stmt_error($stmt);
        $_SESSION['flash_type']    = "error";
      }
      mysqli_stmt_close($stmt);
    }
  } else {
    $_SESSION['flash_message'] = "ID data tidak valid!";
    $_SESSION['flash_type']    = "error";
  }

  // Pola PRG kembali ke halaman utama
  header("Location: index.php#seminar");
  exit;
} else {
  // Tolak akses langsung via GET
  header("Location: index.php#seminar");
  exit;
}
