<?php
session_start();
require_once("fungsi.php");
require_once("koneksi.php");

$editMode = false;
$dataEdit = [
	"id" => "",
	"nama" => "",
	"email" => "",
	"semester" => "",
	"tanggal" => "",
	"jenis_pesan" => "",
	"minat" => "",
	"prodi" => "",
	"pesan" => ""
];

// 1. DELETE: Hapus data saat ?hapus=id diklik
if (isset($_GET["hapus"])) {
	$idHapus = (int) $_GET["hapus"];
	$stmtHapus = mysqli_prepare($koneksi, "DELETE FROM tbl_kontak_2611510004 WHERE id = ?");
	if ($stmtHapus) {
		mysqli_stmt_bind_param($stmtHapus, "i", $idHapus);
		if (mysqli_stmt_execute($stmtHapus)) {
			$_SESSION["flash_message"] = [
				"type" => "success",
				"text" => "Data kontak berhasil dihapus."
			];
		}
		mysqli_stmt_close($stmtHapus);
	}
	header("Location: index.php#contact");
	exit;
}

// 2. EDIT: Ambil 1 data lama untuk diisi ke formulir saat ?ubah=id diklik
if (isset($_GET["ubah"])) {
	$idUbah = (int) $_GET["ubah"];
	$stmtUbah = mysqli_prepare($koneksi, "SELECT * FROM tbl_kontak_2611510004 WHERE id = ?");
	if ($stmtUbah) {
		mysqli_stmt_bind_param($stmtUbah, "i", $idUbah);
		mysqli_stmt_execute($stmtUbah);
		$resUbah = mysqli_stmt_get_result($stmtUbah);
		if ($rowUbah = mysqli_fetch_assoc($resUbah)) {
			$dataEdit = $rowUbah;
			$editMode = true;
		}
		mysqli_stmt_close($stmtUbah);
	}
}

// 3. CREATE & UPDATE: Proses simpan atau perbarui data saat formulir dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$nama         = trim((string) ($_POST["nama"] ?? ""));
	$email        = trim((string) ($_POST["email"] ?? ""));
	$semesterForm = trim((string) ($_POST["semester"] ?? ""));
	$tanggal      = trim((string) ($_POST["tanggal"] ?? ""));
	$jenisPesan   = trim((string) ($_POST["jenis_pesan"] ?? ""));
	$minat        = $_POST["minat"] ?? [];
	$prodi        = trim((string) ($_POST["prodi"] ?? ""));
	$pesan        = trim((string) ($_POST["pesan"] ?? ""));

	if (!is_array($minat)) {
		$minat = [];
	}

	$minatStr    = implode(", ", $minat);
	$semesterInt = (int) $semesterForm;
	$aksi        = trim((string) ($_POST["aksi"] ?? "simpan"));
	$idKontak    = (int) ($_POST["id_kontak"] ?? 0);

	if ($aksi === "perbarui" && $idKontak > 0) {
		$stmt = mysqli_prepare(
			$koneksi,
			"UPDATE tbl_kontak_2611510004 
			SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ? 
			WHERE id = ?"
		);
		if ($stmt) {
			mysqli_stmt_bind_param($stmt, "ssisssssi", $nama, $email, $semesterInt, $tanggal, $jenisPesan, $minatStr, $prodi, $pesan, $idKontak);
			if (mysqli_stmt_execute($stmt)) {
				$_SESSION["flash_message"] = ["type" => "success", "text" => "Data kontak berhasil diperbarui."];
			}
			mysqli_stmt_close($stmt);
		}
	} else {
		$stmt = mysqli_prepare(
			$koneksi,
			"INSERT INTO tbl_kontak_2611510004 (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) 
			VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
		);
		if ($stmt) {
			mysqli_stmt_bind_param($stmt, "ssisssss", $nama, $email, $semesterInt, $tanggal, $jenisPesan, $minatStr, $prodi, $pesan);
			if (mysqli_stmt_execute($stmt)) {
				$_SESSION["flash_message"] = ["type" => "success", "text" => "Data berhasil disimpan ke basis data."];
			}
			mysqli_stmt_close($stmt);
		}
	}

	header("Location: index.php#contact");
	exit;
}

// Pecah string minat menjadi array untuk checkbox saat mode Ubah
$minatTerpilih = array_map("trim", explode(",", $dataEdit["minat"]));

// Ambil semua data untuk ditampilkan (Read)
$daftarKontak = [];
$hasil = mysqli_query($koneksi, "SELECT * FROM tbl_kontak_2611510004 ORDER BY id DESC");
if ($hasil) {
	while ($baris = mysqli_fetch_assoc($hasil)) {
		$daftarKontak[] = $baris;
	}
}

# Bagian 1: Variabel, Konstanta, dan Tipe Data
$nim = "2611510004";
$namaMahasiswa = "Dhea Safira";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 2;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

// Konstanta (tanpa tanda $)
const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "https://github.com/flwrsseassa/pwd-kk1026_2611510004.git";

# Bagian 2: Operator (Aritmetika, Perbandingan, & Logika)
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

# Bagian 3: Percabangan if-elseif-else & Ternary
if ($semester < 3) {
	$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
	$keteranganSemester = "Semester menengah";
} else {
	$keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

# Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
	case "SI":
		$fokusProgramStudi = "Sistem informasi dan proses bisnis";
		break;
	case "TI":
		$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
		break;
	default:
		$fokusProgramStudi = "Belum ditentukan";
}

// Array teknologi web
$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
?>

<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil <?php echo $namaMahasiswa ?></title>
	<link rel="stylesheet" href="styles.css" />
</head>

<body>
	<header>
		<div class="header-top">
			<h1>Profil <?php echo $namaMahasiswa ?></h1>
			<button
				class="nav-toggle"
				id="navToggle"
				type="button"
				aria-label="Buka navigasi"
				aria-controls="navMenu"
				aria-expanded="false">
				&#9776;
			</button>
		</div>

		<nav>
			<ul id="navMenu">
				<li><a href="#home">Beranda</a></li>
				<li><a href="#about">Tentang</a></li>
				<li><a href="#contact">Kontak</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>
				Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?= $tahunAkademik ?>.
			</p>

			<img
				width="150px"
				height="200px"
				src="img/foto-profil.jpg"
				alt="Foto Profil Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>
			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
				<p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
				<p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
				<p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
				<p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
				<p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>


				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
					for ($i = 1; $i <= 5; $i++) {
						echo "<li>Target belajar ke-" . $i . ": ";
						switch ($i) {
							case 1:
								echo "Memahami sintaks dasar PHP.";
								break;
							case 2:
								echo "Menggunakan variabel dan konstanta.";
								break;
							case 3:
								echo "Menerapkan operator dan percabangan.";
								break;
							case 4:
								echo "Menggunakan perulangan for dan while.";
								break;
							default:
								echo "Belum dipetakan";
								break;
						}
						echo "</li>";
					}
					?>
				</ol>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++;
					}
					?>
				</ol>

			</article>
		</section>

		<section id="contact">
			<h2>Kontak</h2>
			<p>
				Kunjungi <a href="https://github.com/flwrsseassa/pwd-kk1026_2611510004.git">profil GitHub saya</a>.
			</p>
			<?php if (isset($_SESSION["flash_message"])): ?>
				<p class="form-feedback-<?= bersihkan($_SESSION["flash_message"]["type"]); ?>" aria-live="polite">
					<?= bersihkan($_SESSION["flash_message"]["text"]); ?>
				</p>
				<?php unset($_SESSION["flash_message"]); ?>
			<?php endif; ?>

			<form action="index.php" method="post">
				<input type="hidden" name="id_kontak" value="<?= bersihkan($dataEdit['id']); ?>" />
				<input type="hidden" name="aksi" value="<?= $editMode ? 'perbarui' : 'simpan'; ?>" />

				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />
					<input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" value="<?= bersihkan($dataEdit['nama']); ?>" required />
				</div>

				<div class="form-group">
					<label for="email">Email</label><br />
					<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" value="<?= bersihkan($dataEdit['email']); ?>" required />
				</div>

				<div class="form-group">
					<label for="semester">Semester</label><br />
					<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" value="<?= bersihkan($dataEdit['semester']); ?>" required />
				</div>

				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />
					<input class="input-form" type="date" id="tanggal" name="tanggal" value="<?= bersihkan($dataEdit['tanggal']); ?>" required />
				</div>

				<div class="form-group">
					<p>Jenis Pesan</p>
					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" <?= ($dataEdit['jenis_pesan'] === 'pertanyaan') ? 'checked' : ''; ?> required />
					<label for="pertanyaan">Pertanyaan</label>
					<input type="radio" id="saran" name="jenis_pesan" value="saran" <?= ($dataEdit['jenis_pesan'] === 'saran') ? 'checked' : ''; ?> />
					<label for="saran">Saran</label>
				</div>

				<div class="form-group">
					<p>Topik yang Diminati</p>
					<input type="checkbox" id="minat-html" name="minat[]" value="HTML" <?= in_array('HTML', $minatTerpilih) ? 'checked' : ''; ?> />
					<label for="minat-html">HTML</label>
					<input type="checkbox" id="minat-css" name="minat[]" value="CSS" <?= in_array('CSS', $minatTerpilih) ? 'checked' : ''; ?> />
					<label for="minat-css">CSS</label>
				</div>

				<div class="form-group">
					<label for="prodi">Program Studi</label><br />
					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI" <?= ($dataEdit['prodi'] === 'SI') ? 'selected' : ''; ?>>Sistem Informasi</option>
						<option value="TI" <?= ($dataEdit['prodi'] === 'TI') ? 'selected' : ''; ?>>Teknik Informatika</option>
					</select>
				</div>

				<div class="form-group">
					<label for="pesan">Pesan</label><br />
					<textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda" required><?= bersihkan($dataEdit['pesan']); ?></textarea>
				</div>

				<?php if ($editMode): ?>
					<button type="submit">Perbarui</button>
					<a href="index.php#contact" class="btn-aksi">Batal Ubah</a>
				<?php else: ?>
					<button type="submit">Kirim</button>
					<button type="reset">Batal</button>
				<?php endif; ?>
			</form>

			<article id="hasilKontak" class="submission-result" aria-live="polite">
				<hr style="margin: 24px 0; border: 0; border-top: 1px solid #cbd5e1;" />

				<h3>Daftar Pesan Kontak (Basis Data)</h3>

				<?php if (count($daftarKontak) > 0): ?>
					<?php $nomorUrut = 1; ?>
					<?php foreach ($daftarKontak as $row): ?>
						<article class="submission-result" style="margin-bottom: 16px;">
							<h4>Data Kontak <?= $nomorUrut++; ?></h4>
							<div style="margin-bottom: 12px;">
								<a href="index.php?ubah=<?= $row['id']; ?>#contact" class="btn-aksi">Ubah</a>
								<a href="index.php?hapus=<?= $row['id']; ?>" class="btn-aksi" onclick="return confirm('Yakin ingin menghapus data kontak ini?');">Hapus</a>
							</div>
							<p><strong>Nama Lengkap:</strong> <?= bersihkan($row["nama"]); ?></p>
							<p><strong>Email:</strong> <?= bersihkan($row["email"]); ?></p>
							<p><strong>Semester:</strong> <?= bersihkan($row["semester"]); ?></p>
							<p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($row["tanggal"]); ?></p>
							<p><strong>Jenis Pesan:</strong> <?= bersihkan($row["jenis_pesan"]); ?></p>
							<p><strong>Topik yang Diminati:</strong> <?= bersihkan($row["minat"]); ?></p>
							<p><strong>Program Studi:</strong> <?= bersihkan($row["prodi"]); ?></p>
							<p><strong>Pesan:</strong> <?= nl2br(bersihkan($row["pesan"])); ?></p>
						</article>
					<?php endforeach; ?>
				<?php else: ?>
					<p>Belum ada data kontak di basis data.</p>
				<?php endif; ?>

			</article>
		</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
	</footer>
	<script src="script.js"></script>
</body>

</html>