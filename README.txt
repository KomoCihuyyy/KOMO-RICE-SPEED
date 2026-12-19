KOMO RICE SPEED - PETUNJUK INSTALASI

1. Ekstrak folder KOMO-RICE-SPEED ke folder web server, misalnya:
   XAMPP: C:\xampp\htdocs\
   Laragon: C:\laragon\www\

2. Jalankan Apache dan MySQL.

3. Buka phpMyAdmin, pilih menu Import, lalu impor:
   database/komo_rice_speed.sql

4. Periksa config.php:
   servername = localhost
   username   = root
   password   = (kosong, sesuaikan dengan MySQL lokal)
   dbname     = komo_rice_speed
   port       = 3306 (sesuaikan jika MySQL memakai port lain)

5. Buka browser:
   http://localhost/KOMO-RICE-SPEED/

6. Login admin awal:
   Username: admin
   Password: admin123

7. Pelanggan dapat membuat akun melalui tombol Daftar Pelanggan.

CATATAN:
- Produk dijual per kemasan 5, 10, 25, atau 50 kg.
- Stok dihitung berdasarkan jumlah kemasan, bukan kilogram.
- Pelanggan dapat memilih ambil di toko atau diantar.
- Pembayaran dicatat manual melalui status pembayaran.
- Gunakan koneksi internet untuk memuat Bootstrap CDN dan Google Fonts.
- Untuk publikasi GitHub/hosting, ganti password database dan hapus akun demo bila diperlukan.

STRUKTUR:
admin/       Panel admin
pelanggan/   Halaman pelanggan
asset/       CSS, JavaScript, dan gambar
database/    File SQL
config.php   Class Database dengan pola function contoh SIAKAD
fungsi.php   Function bantuan dan session
