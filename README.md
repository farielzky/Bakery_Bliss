# Bakery_Bliss
Deskripsi singkat:

Proyek ini adalah tugas web sederhana berbasis PHP yang berisi fitur registrasi, login, penambahan, pembaruan, penghapusan data, dan halaman detail. File inti berada di root proyek dan konfigurasi koneksi database ada di `config/koneksi.php`.

Prerequisites (yang diperlukan):

- PHP (disarankan PHP 7.4+)
- MySQL (bawaan XAMPP)
- XAMPP (untuk menjalankan Apache + MySQL)

Cara menjalankan secara lokal (menggunakan XAMPP):

1. Salin/move folder proyek ke direktori `htdocs` XAMPP, jika belum: `C:\xampp\htdocs\123240077_Tugas4_F`
2. Jalankan XAMPP Control Panel, aktifkan `Apache` dan `MySQL`.
3. Import database:

   - Buka `http://localhost/phpmyadmin`
   - Buat database baru (misal `tugas4`) atau gunakan nama yang sesuai
   - Pilih tab "Import" dan unggah file SQL yang ada di folder `sql/latres.sql`

4. Sesuaikan konfigurasi database di file `config/koneksi.php`:

   - Set `host`, `username`, `password`, dan `database` agar sesuai dengan environment lokal Anda.

5. Akses aplikasi di browser:

   - `http://localhost/123240077_Tugas4_F/index.php`

Struktur proyek (ringkasan):

- `index.php` — halaman utama
- `detail.php` — halaman detail item
- `login.php`, `register.php` — autentikasi
- `tambah.php`, `update.php` — form tambah/update data
- `components/` — komponen bersama (mis. session_protect)
- `config/koneksi.php` — konfigurasi koneksi database
- `css/style.css` — styling
- `logic/` — file logic untuk add/auth/delete/update/status
- `sql/latres.sql` — dump SQL untuk import database
