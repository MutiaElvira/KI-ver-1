# E-Pustaka: Sistem Informasi Perpustakaan

Aplikasi web untuk mengelola perpustakaan sekolah (SMP At Tin, Universitas Muhammadiyah Purwokerto): katalog buku, anggota, peminjaman, pengembalian, buku hilang, ganti rugi, dan laporan.

Dibangun dengan PHP native + MySQL, berjalan di XAMPP.

## Fitur

- **Dashboard**: jumlah judul & eksemplar, anggota, buku yang sedang dipinjam, peminjaman terlambat beserta perkiraan dendanya, grafik tren peminjaman 12 bulan, komposisi status sirkulasi, buku paling sering dipinjam, dan stok yang hampir habis.
- **Katalog**: data buku, anggota, lokasi rak, dan tarif denda per hari.
- **Sirkulasi**:
  - Peminjaman dengan batas 7 hari. Satu anggota maksimal 2 buku sekaligus, dan buku tidak bisa dipinjam kalau stoknya habis.
  - Pengembalian dengan denda keterlambatan yang dihitung otomatis.
  - Perpanjangan 7 hari, hanya bisa dilakukan maksimal 2 hari sebelum jatuh tempo.
  - Pencatatan buku hilang dan pembayaran ganti rugi.
- **Laporan** (khusus admin): laporan buku, anggota, peminjaman, pengembalian, buku hilang, dan ganti rugi. Bisa difilter per bulan/tahun dan diekspor ke Excel.
- **Pengguna** (khusus admin): kelola akun admin dan petugas beserta foto profilnya.

## Hak akses

| Level | Akses |
|---|---|
| Admin | Semua menu, termasuk Pengguna dan Laporan |
| Petugas | Dashboard, Katalog, Sirkulasi |

Level dibaca otomatis dari akun saat login.

## Instalasi

1. Pasang [XAMPP](https://www.apachefriends.org/) (PHP 8.x), lalu jalankan **Apache** dan **MySQL**.
2. Salin folder proyek ke `C:\xampp\htdocs\`, misalnya `C:\xampp\htdocs\epustaka1`.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), buat database **`db_perpustakaan`**, lalu impor file `db_perpustakaan.sql`.
4. Buka `http://localhost/epustaka1/login.php`.

Akun bawaan (**segera ganti setelah instalasi**):

| Username | Password | Level |
|---|---|---|
| `admin` | `admin123` | Admin |
| `petugas` | `petugas123` | Petugas |

Koneksi database memakai `localhost`, user `root`, tanpa password. Kalau berbeda, ubah baris `new mysqli(...)` di `index.php`, `login.php`, dan file `page/laporan/export_*.php`.

### Memperbarui database lama

Kalau database dibuat dari versi lama `db_perpustakaan.sql`, cara termudah adalah mengimpor ulang file SQL yang baru. Kalau datanya ingin dipertahankan, minimal tambahkan kolom ganti rugi:

```sql
ALTER TABLE tb_transaksi ADD COLUMN ganti_rugi int NOT NULL DEFAULT 0;
```

Tabel `tb_pengguna` juga harus punya kolom `email` (unik) dan `password` `varchar(255)`. Skema lengkapnya ada di `db_perpustakaan.sql`.

## Keamanan

- Password disimpan sebagai hash bcrypt (`password_hash`).
- Login dikunci 30 detik setelah 5 kali gagal, dan session ID diganti setiap kali login berhasil.
- Semua halaman dan export laporan wajib login. Menu admin juga dikunci di sisi server.
- Input di-escape sebelum masuk query, dan output di-escape dengan `e()` (`htmlspecialchars`) untuk mencegah XSS.
- Upload foto hanya menerima gambar asli (JPG/PNG/GIF/WEBP, maks. 2 MB) dan disimpan dengan nama acak.

## Struktur

```
index.php          Halaman utama: cek login, menu, dan daftar rute (page/aksi -> file)
login.php          Halaman login
home.php           Dashboard
function.php       Helper: terlambat(), e(), rupiah(), simpan_foto()
dist/css/epustaka.css   Tema tampilan
page/
  buku/  anggota/  lokasibuku/  denda/   Katalog
  transaksi/                              Sirkulasi
  pengguna/                               Akun
  laporan/                                Laporan & export Excel
db_perpustakaan.sql  Skema + data contoh
```

Untuk menambah halaman, buat file di `page/` lalu daftarkan di array `$routes` pada `index.php`.

## Teknologi

PHP 8, MySQL/MariaDB, AdminLTE 2 (Bootstrap 3), jQuery, DataTables, Morris.js, Font Awesome 4.
