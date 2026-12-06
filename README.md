# Aplikasi Manajemen Data Prestasi Siswa

Tugas Akhir CRUD Web Dinamis (PHP Native + MySQLi)
- **Nama**: Novi Nur Mumtazah
- **Kelas**: XI RPL 1
- **No. Absen**: 14
- **Sekolah**: SMKN 1 Purwosari

## Fitur Aplikasi
1. Login & Logout Administrator (`login.php`, `logout.php`)
2. Dashboard ringkasan statistik & tampilan data (`index.php`)
3. Pencarian data prestasi siswa secara dinamis
4. Tambah data prestasi dengan validasi & CSRF protection (`tambah.php`, `simpan.php`)
5. Edit data prestasi (`edit.php`, `update.php`)
6. Hapus data prestasi dengan konfirmasi (`hapus.php`)

## Cara Menjalankan di Laragon / XAMPP
1. Pindahkan folder `crud_prestasi_novi` ke dalam `C:\laragon\www\` atau `C:\xampp\htdocs\`.
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
3. Import file `db_prestasi_siswa.sql` (otomatis membuat database `db_prestasi_siswa`, tabel `tb_admin`, `tb_prestasi`, dan data awal).
4. Buka browser dan akses `http://localhost/crud_prestasi_novi/`.
5. Login menggunakan:
   - **Username**: `admin`
   - **Password**: `password`
