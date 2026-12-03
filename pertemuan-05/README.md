# pwd-kk1026_2611510004

pada pertemuan ke-05, saya:

1. Menyiapkan direktori pertemuan-05 dengan menyalin artefak dari pertemuan-04 sebagai base line
2. Menambahkan fitur simpan data baru (INSERT) pada formulir kontak menggunakan prepared statement (mysqli_prepare), menerapkan pola Post/Redirect/Get (PRG), dan menampilkan pesan notifikasi sukses menggunakan $\_SESSION["flash_message"].
3. Menambahkan tombol aksi Ubah dan Hapus beserta penyesuaian gaya CSS (.btn-aksi dan .submission-result`) pada setiap kartu daftar pesan kontak di bawah formulir.
4. Mengimplementasikan fitur ubah data (SELECT berdasarkan id melalui parameter GET ?ubah untuk memuat data lama ke formulir dan UPDATE saat tombol Perbarui ditekan) serta fitur hapus data (DELETE melalui parameter GET ?hapus dengan dialog konfirmasi).
5. Menguji seluruh operasi CRUD (Simpan, Tampil, Ubah/Perbarui, dan Hapus) pada localhost dan memverifikasi sinkronisasi datanya di HeidiSQL, lalu mengekspor struktur serta seluruh data terbaru dari db_pwd_2611510004 ke dalam berkas db_pwd_2611510004.sql.
