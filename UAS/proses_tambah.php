<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // 1. Tangkap input sesuai atribut name="..." di index.php
  $nama            = trim($_POST['nama_peserta'] ?? '');
  $nim             = trim($_POST['nim_peserta'] ?? '');
  $program_studi   = trim($_POST['prodi_peserta'] ?? '');
  $pilihan_seminar = trim($_POST['pilihan_seminar'] ?? '');
  $alasan          = trim($_POST['alasan_seminar'] ?? '');

  // 2. Validasi sisi peladen
  if (empty($nama) || empty($nim) || empty($program_studi) || empty($pilihan_seminar) || empty($alasan)) {
    $_SESSION['flash_message'] = "Semua kolom wajib diisi!";
    $_SESSION['flash_type']    = "error";
    header("Location: index.php#seminar");
    exit;
  }

  // 3. Simpan ke Database dengan Prepared Statement
  $sql  = "INSERT INTO tbl_uas_2611510004 (nama, nim, program_studi, pilihan_seminar, alasan) VALUES (?, ?, ?, ?, ?)";
  $stmt = mysqli_prepare($conn, $sql);

  if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $nim, $program_studi, $pilihan_seminar, $alasan);

    if (mysqli_stmt_execute($stmt)) {
      $_SESSION['flash_message'] = "Pendaftaran seminar berhasil disimpan ke database!";
      $_SESSION['flash_type']    = "success";

      // Pertahankan fitur baseline UTS (menampilkan data terakhir dikirim)
      $_SESSION['nama_peserta']    = $nama;
      $_SESSION['nim_peserta']     = $nim;
      $_SESSION['prodi_peserta']   = $program_studi;
      $_SESSION['pilihan_seminar'] = $pilihan_seminar;
      $_SESSION['alasan_seminar']  = $alasan;
    } else {
      $_SESSION['flash_message'] = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
      $_SESSION['flash_type']    = "error";
    }
    mysqli_stmt_close($stmt);
  }

  // 4. Pola PRG (Redirect kembali ke bagian seminar)
  header("Location: index.php#seminar");
  exit;
} else {
  header("Location: index.php");
  exit;
}
