# pertemuan-13

## B.1 Pemeriksaan Artefak Baseline p12
- Direktori sumber: " Pertemuan 12/"
- Status aplikasi: Dapat dijalankan 
- Tampilan Profil dan Navigasi: Berfungsi
- Formulir kontak: Dapat ditampilkan
- Fitur READ: Data kontak berhasil ditampilkan 
- Fitur CREATE: Data kontak baru berhasil disimpan

catatan hasil pemeriksaan: 
Aplikasi p12 dapat dijalankan melalui localhost.  Data kontak dari tabel "tbl_kontak_2622500008" berhasil ditampilkan. Formulir tambah juga dapat digunakan untuk menyimpan data kontak baru.

Status pemeriksaan: Berhasil

catatan kendala: sebelumnya di p12 tampilannya berbeda dari data kontak sampai bawah menjadi ke samping tampilannya

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan pengembangan

Lokasi direktori  proyek:
http://localhost/2622500008-PWD-SI1A-2627o/pertemuan-12/index.php

Hasil pemeriksaan layanan:
- Apache: berjalan
- MySQL: Berjalan

Alamat aplikasi P13:
http://localhost/2622500008-PWD-SI1A-2627o/pertemuan-12/index.php

Hasil pengujian aplikasi:
- Halaman utama: dapat diakses
- Tampilan profil dan navigasi: sesuai: sesuai
- Formulir kontak: Dapat ditampilkan
- penyajian data kontak: data berhasil ditampilkan

catatan hasil pemeriksaan:
- menyalin artefak baseline dari P12 ke P13, tampilan awalnya tidak muncul. setelah diperbaiki kode pada index.php kemudian bru bisa muncul tanpa ada eror lagi.
- tapi tampilan desain style.css berbeda dengan P12 yg sebelumnya sudah di salin artefak baseline ke P13. setelah diperiksa dan saya perbaiki yg menyebabkan tidak nyambung style.css di web akhirnya muncul seperti tampilan pada P12.
- Status pemeriksaan : Berhasil.


## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Database db_pwd_2622500008 tersedia di MySQL.
- Tabel tbl_kontak_2622500008 berhasil ditemukan.
- Kolom id menggunakan INTEGER, PRIMARY KEY, dan AUTO_INCREMENT.
- Struktur tabel sudah diperiksa.
- Data kontak tersedia minimal satu record.
Tidak ditemukan kendala