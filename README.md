#SIPERKAS
#Sistem Informasi Pengelolaan Ruang Kelas

SIPERKAS merupakan sistem informasi berbasis web yang dirancang untuk membantu pengelolaan penggunaan ruang kelas agar informasi ruangan, jadwal penggunaan, dan laporan dapat dikelola dengan lebih terstruktur.

#Fitur Sistem

1. Admin
- Login sebagai admin.
- Dapat melihat ringkasan informasi pada dashboard.
- Mengelola data ruangan (tambah, tampil, edit, dan hapus).
- Mengelola jadwal penggunaan ruangan.
- Melihat laporan yang dikirim mahasiswa.
- Mengubah status laporan.
- Memberikan tanggapan terhadap laporan mahasiswa.

2. Mahasiswa
- Login sebagai mahasiswa.
- Melihat informasi ruangan.
- Mencari ruangan berdasarkan informasi yang tersedia.
- Melihat jadwal penggunaan ruangan.
- Mengirim laporan terkait penggunaan ruangan.
- Melihat riwayat, status, dan tanggapan laporan.

#Teknologi yang Digunakan
- PHP
- MySQL
- PDO (PHP Data Objects)
- HTML
- CSS
- JavaScript
- Bootstrap
- AdminLTE

#Struktur Database

Database SIPERKAS menggunakan beberapa tabel utama:
- `users`
- `kategori_ruangan`
- `ruangan`
- `jadwal_penggunaan_ruangan`
- `laporan`

#Instalasi dan Penggunaan

1. Instal Laragon pada komputer.
2. Salin folder SIPERKAS ke direktori `C:\laragon\www\`.
3. Jalankan Apache dan MySQL melalui Laragon.
4. Buat database dengan nama `siperkas` melalui phpMyAdmin.
5. Impor file `database.sql` ke database tersebut.
6. Sesuaikan konfigurasi koneksi database pada file `config.php` berdasarkan pengaturan komputer masing-masing.
7. Buka browser dan akses `http://localhost/SIPERKAS`.

#Pengguna Sistem

SIPERKAS memiliki dua jenis pengguna:
 1. **Admin:** bertugas mengelola data ruangan, jadwal penggunaan, dan laporan.
  
  2.**Mahasiswa:** dapat melihat informasi ruangan dan jadwal serta mengirim laporan.

 
