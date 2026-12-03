<?php
require_once 'koneksi.php';

// 1. Proses Simpan Perubahan (Saat form edit disubmit via POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id              = intval($_POST['id'] ?? 0);
  $nama            = trim($_POST['nama_peserta'] ?? '');
  $nim             = trim($_POST['nim_peserta'] ?? '');
  $program_studi   = trim($_POST['prodi_peserta'] ?? '');
  $pilihan_seminar = trim($_POST['pilihan_seminar'] ?? '');
  $alasan          = trim($_POST['alasan_seminar'] ?? '');

  if ($id <= 0 || empty($nama) || empty($nim) || empty($program_studi) || empty($pilihan_seminar) || empty($alasan)) {
    $_SESSION['flash_message'] = "Semua kolom wajib diisi saat mengubah data!";
    $_SESSION['flash_type']    = "error";
    header("Location: edit.php?id=" . $id);
    exit;
  }

  // Update dengan Prepared Statement
  $sql  = "UPDATE tbl_uas_2611510004 SET nama = ?, nim = ?, program_studi = ?, pilihan_seminar = ?, alasan = ? WHERE id = ?";
  $stmt = mysqli_prepare($conn, $sql);

  if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssssi", $nama, $nim, $program_studi, $pilihan_seminar, $alasan, $id);
    if (mysqli_stmt_execute($stmt)) {
      $_SESSION['flash_message'] = "Data peserta berhasil diperbarui!";
      $_SESSION['flash_type']    = "success";
    } else {
      $_SESSION['flash_message'] = "Gagal memperbarui data: " . mysqli_stmt_error($stmt);
      $_SESSION['flash_type']    = "error";
    }
    mysqli_stmt_close($stmt);
  }

  header("Location: index.php#seminar");
  exit;
}

// 2. Ambil Data Lama berdasarkan ID (Saat halaman dibuka via GET)
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
  header("Location: index.php#seminar");
  exit;
}

$sql  = "SELECT * FROM tbl_uas_2611510004 WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
  $_SESSION['flash_message'] = "Data peserta tidak ditemukan!";
  $_SESSION['flash_type']    = "error";
  header("Location: index.php#seminar");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ubah Data Peserta Seminar</title>
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <main>
    <section id="seminar">
      <h2>Ubah Data Pendaftaran Seminar</h2>

      <?php if (isset($_SESSION['flash_message'])): ?>
        <div style="padding: 10px; margin-bottom: 15px; border-radius: 5px; background-color: <?= $_SESSION['flash_type'] === 'success' ? '#d4edda' : '#f8d7da'; ?>; color: <?= $_SESSION['flash_type'] === 'success' ? '#155724' : '#721c24'; ?>;">
          <?= htmlspecialchars($_SESSION['flash_message'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
      <?php endif; ?>

      <form action="edit.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <div class="form-group">
          <label for="nama_peserta">Nama Peserta</label><br />
          <input class="input-form" type="text" id="nama_peserta" name="nama_peserta" value="<?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8'); ?>" minlength="3" maxlength="50" required />
        </div>

        <div class="form-group">
          <label for="nim_peserta">NIM</label><br />
          <input class="input-form" type="text" id="nim_peserta" name="nim_peserta" value="<?= htmlspecialchars($data['nim'], ENT_QUOTES, 'UTF-8'); ?>" required />
        </div>

        <div class="form-group">
          <label for="prodi_peserta">Program Studi</label><br />
          <input class="input-form" type="text" id="prodi_peserta" name="prodi_peserta" value="<?= htmlspecialchars($data['program_studi'], ENT_QUOTES, 'UTF-8'); ?>" required />
        </div>

        <div class="form-group">
          <label for="pilihan_seminar">Pilihan Seminar</label><br />
          <select class="input-form" id="pilihan_seminar" name="pilihan_seminar" required>
            <option value="">-- Pilih Seminar --</option>
            <option value="Artificial Intelligence" <?= $data['pilihan_seminar'] === 'Artificial Intelligence' ? 'selected' : ''; ?>>Artificial Intelligence</option>
            <option value="Web Development" <?= $data['pilihan_seminar'] === 'Web Development' ? 'selected' : ''; ?>>Web Development</option>
            <option value="Cyber Security" <?= $data['pilihan_seminar'] === 'Cyber Security' ? 'selected' : ''; ?>>Cyber Security</option>
            <option value="Data Analytics" <?= $data['pilihan_seminar'] === 'Data Analytics' ? 'selected' : ''; ?>>Data Analytics</option>
          </select>
        </div>

        <div class="form-group">
          <label for="alasan_seminar">Alasan Mengikuti Seminar</label><br />
          <textarea class="input-form" id="alasan_seminar" name="alasan_seminar" maxlength="300" required><?= htmlspecialchars($data['alasan'], ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php#seminar" style="margin-left: 10px;">Batal</a>
      </form>
    </section>
  </main>
</body>

</html>