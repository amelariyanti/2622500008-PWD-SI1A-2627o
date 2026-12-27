# pertemuan-14
# PWD – Pertemuan 14 (UPDATE II)
## identitas pengembangan
- Mata kuliah: ppemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD-UPDATE II: Validasi dan penyimpanan perubahan Data
- Direktori Pengembangan: Pertemuan-14/
- Baseline: Kode final p13

## Ruang lingkup P14
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan perubahan data melalui operasi UPDATE pada tabel "tbl_kontak_2622500008".

Ruang lingkup pengembangan meliputi: 
1. Pemrosesan formulir edit menggunakan  metode POST.
2.  Validasi primary key dan data masukan disisi pladen.
3. Normalisasi masukan sebelum penyimpanan.
4. penyimpanan perubahan menggunkan MySQLi prepare statement.
5. penerapan PRG dan flash message berbasis session.
6. pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. pengujian UPDATE dan vertifikasi hasil  melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE dan READ dari P13 tetap dipertahankan. operasi DELETE tidak termasukdalam pembahasan P14.

## Catatan Tahap Pengembangan 

Tahap A- Pendahuluan
- Posisi P14: Melanjutkan Proses UPDATE dari pemilihan data dan formulir edit pada P13.
- Fokus pengembangan: validasi dan penyimpanan perubahan data.
- Status: Ruang Lingkup pengembangan telah dipahami.
- perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P13
- Direktori sumber: `pertemuan - 13/`
- status aplikasi: [Dapat dijalankan]
- Tampilan profil dan navigasi: [Berfungsi]
- Fitur READ: [Data berhasil ditampilkan]
- Formulir edit: [Data record berhasil ditampilkan]
- Fitur CREATE: [Berhasil]

Catatan hasil pemeriksaan:
 *Daftar data kontak (READ)*
 berhasil. Data dari basis data tampil (id,  nama, email,  dan seterusnya).

 *Formulir edit*
 Tautan Edit tersedia. pengisian form sesuai record belum di vertifikasi.
 dari pemeriksaan kode, variabel $nilaiFrom belum dibuat, sehingga perlu ditambahkan dan di uji.

 *Formulir tambah (CREATE)*
 Awalnya tombol kirim dan batal tidak tampil karena kondisi $modeEdit terbalik, lalu sudah diperbaiki. setelah itu tombol kirim belum berfungsi. penyebab yg ditemukan: scrip.js mencari id "formFeedback" yang tidak ada di index.php. Hasil setelah perbaikan telah di uji dan semuanya udh pas.
**Status pemeriksaan:** [Berhasil]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan.]

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:**

`C:\laragon\www\2622500008-PWD-SI1A-2627o\pertemuan-14\`

**Hasil pemeriksaan struktur direktori:**

- `index.php`: Tersedia
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `database p14.sql`: Tersedia
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**

- Apache: Berjalan
- MySQL: Berjalan

**Alamat aplikasi P14:**

`http://localhost/2622500008-PWD-SI1A-2627o/pertemuan-14/index.php`

**Hasil pengujian aplikasi:**

- Halaman utama: Dapat diakses
- Penyajian data kontak: Belum diperiksa

**Catatan pengerjaan:**

- Basis data diekspor melalui phpMyAdmin menjadi `database p14.sql`.
- Foto profil sempat tidak tampil karena lokasi berkas tidak sesuai dengan kode, lalu diperbaiki ke `img/foto-profil.jpg`.