# pwd-kk1026_2611510004

pada pertemuan ke-04, saya:

1. Menyiapkan direktori pertemuan-04 dengan menyalin artefak sebelumnya serta menambahkan file fungsi.php sebagai baseline pengerjaan.
2. Membuat basis data db_pwd_2611510004 dan tabel tbl_kontak_2611510004 melalui HeidiSQL, mengisi data awal, serta mengekspor struktur dan seluruh data (INSERT) ke dalam berkas db_pwd_2611510004.sql.
3. Membuat berkas koneksi.php untuk menghubungkan PHP dengan basis data MySQL db_pwd_2611510004, serta mengubah tampilan hasil formulir Kontak pada index.php agar membaca dan menampilkan seluruh data dari tabel tbl_kontak_2611510004 menggunakan perintah SELECT dan perulangan mysqli_fetch_assoc(). Seluruh data berhasil ditampilkan pada localhost tanpa galat.
4. Mengambil hasil kueri SELECT ke dalam larik asosiatif $dataKontak menggunakan mysqli_fetch_assoc() dan menampilkannya pada halaman web menggunakan perulangan foreach dengan pengamanan bersihkan() serta penanganan kondisi data kosong.
