# pertemuan-11
### B. persiapan pengembangan P11
# pertemuan-10
1.  git add .
    git commit -m "menyalin artefak pertemuan-07 ke pertemuan-10 sebagai baseline"
    git push
2. aktifin phpMyAdmin 
###  C.1. (Data apa saja yg ada di formulir)
3. dari formulir p7 data formulir yang ada diformulir p7
    saya sudah cek file index.php`. pada formulir kontak ternyata ada 8 data yg dikirim kalau saya pencet tombol kirim itu ada 8 data yg muncul dibagian data pladen.

    ini buktinya dari hasil yang tampil di web sesui yg saya cek:
    1. Nama : amel
    2. Email : amelariyanti13@gmail.com
    3. Semester : 1
    4. Tanggal  kunjungan : 2026-11-24
    5. Jenis pesan :  saran
    6. Program studi : SI
    7. Minat : CSS
    8. Pesan : cobacoba
jadi, ada 8 data yang dikirim dari formulir. semuanya sudah sesuai dengan yg ada dikode index.php`.

### C.2. (data mana yg disimpan ke database?)
data yg disimpan ke database itu cuma 8 data dari formulir diatas saja.
yaitu nama, email, semester, tanggal, jenis_pesan, minat, prodi, dan pesan. 

Data profil  yang diatas halaman, seperti NIM, itu tidak disimpan karena itu bukan isi formulir.

### C.3. (kalau pada bagian minatnya dipilih lebih dari 1, bagaimana?)
didlm formuir saya, pada bagian topik yg minat bisa dicentang lebih dari 1. ada HTM  dan CSS.

Kalau yang dicentang cuma 1, contohnya seperti punya saya tadi yg  disimpan itu cuma : CSS
kalau yg dicentang 2-duanya, yg disimpan itu digabung jadi 1 teks 
jadi di database, minat itu cuman cuma jadi 1 kolom saja, isinya teks gabungan

## D. Rancangan Struktur Tabel

### D.1. Nama Database dan Tabel
- Nama database : db_pwd_2622500008
- Nama Tabel : tbl_kontak_2622500008
    (alasan pakai nim supaya berbeda dengan pnya teman yg lain)

### D.2. Atribut dan Tipe Data (nentuin 8 kolom dari formulir + tipe datanya)
8 data dari formulir, ditambah tipe datanya :

| No | Nama | Tipe data | Artinya |
| --- | --- | --- | --- |
| 1 | nama | VARCHAR(40) Nama, maks 40 huruf |
| 2 | email | VARCHAR(250) | Email |
| 3 | semester | TINYINT | Angka semester yang kecil, contoh: 1 |
| 4 | tanggal | DATE | Tanggal, contoh: 2026-11-24 |
| 5 | jenis_pesan | VARCHAR(15) | jenis pesan, contoh: saran |
| 6 | minat | VARCHAR(40) | Minat, disimpan jadi 1 teks |
| 7 | prodi | VARCHAR(2) | Kode prodi, contoh: SI atau TI |
| 8 | pesan | VARCHAR(300) | Isi pesan, maks 300 huruf |

### D.3. `PRIMARY KEY` dan Auto_INCREMENT
 menambahkan 1 kolom lagi namanya `id`.
 - Nama: `id`
 - Tipe: `INT`
 - Aturan: `PRIMARY KEY` dan `AUTO_INCREMENT`

 Gunanya `id` itu buat nomor urut. jadi kalau ada 2 orang namanya sama-sama Amel, tetap masih bisa dibedakan dari `id` nya. dan karena memakai `AUTO_INCREMENT`. `ID`nya itu nampil otomatis jadi 1, 2, 3, tanpa perlu di ketik manual.

 ### D.4. Rancangan Akhir
 jadi totalnya ada 9 kolom, yaitu 1 `id` + 8 data formulir.

 1. id - INT -PRIMARY KEY, AUTO_INCREMENT
 2. nama - VARCHAR(40)
 3. email - VARCHAR(250)
 4. semester - TINYINT 
 5. tanggal - DATE
 6. jenis_pesan - VARCHAR(15)
 7. minat - VARCHAR(40)
 8. prodi - VARCHAR(2)
 9. pesan - VARCHAR(300)

 Rancangan ini sudah dicek

 ### D. MEMBUAT DAN MENGUJI BERKAS KONEKSI PHP-MYSQL
 ##  D.1. Membuat berkas koneksi.php P11
 - Berkas `koneksi.php` sudah dibuat dan sejajar dengan `index.php`
 - parameter: host `localhost`, username `root`, password `""`, Database `db_pwd_2622500008`

 ## D.2. pemeriksaan parameter koneksi P11
 - File `koneksi.php` sudah diperiksa, 4 parameter sudah benar
 - Host: `localhost` - MySQL berjalan dikomputer lokal
 - Username: `root` - pengguna MySQL lokal
 - Password: `""` - kata sandi dikosongkan sesuai konfigurasi lokal
 - Database: `db_pwd_2622500008` - sudah sesuai dengan database yang dibuat di P10
 - Kesimpulan: tidak ada kesalahan penulisan, siap untuk menghubungkan PHP ke MySQL

## D.3. Mengatur Pelaporan Kesalahan MySQLi P11
- sudah menambahkan `mysqli_report(MYSQLI_REPORT_OFF);` setelah deklarasi  parameter di `koneksi.php`
- Fungsinya menonaktifkan pelaporan kesalahan otomatis MySQLi agar kegagalan bisa diperiksa manual dengan `if`

## D.4. pengujian koneksi berhasil, 
fungsi mysqli_report(MYSQLI_REPORT_OFF) dan  mysqli_connect() sudah diketik dengan benar, halaman koneksi.php tampil blank tanpa pesan  "koneksi ke basis data gagal".

## D.5. pengujian koneksi PHP ke MySQL (pertemuan 11)
- file uji sementara: uji_koneksi.php
- perintah: php -l koneksi.php
- Hasil: No syntax errors detected in koneksi.php
- URL: http://localhost/2622500008-PWD-SI1A-2627o/pertemuan-11/uji_koneksi.php(database disalahin)
 - kode pada file uji_koneksi.php   [<?php
require_once 'koneksi.php';
echo "Koneksi ke basis data berhasil!";]
- Hasil: Koneksi ke basis data berhasil, terhubung ke db_pwd_2622500008.
- URL: http://localhost/2622500008-PWD-SI1A-2627o/pertemuan-11/koneksi.php (database kembali normal)
- kesimpulan: pengujian koneksi berhasil, file uji_koneksi.php pada web sudah saya hapus tapi pada file pertemuan 11 enggk saya hapus (ini hanya untuk jadi bukti bahwa saya ada mencoba melakukan uji koneksi).

## D.6. pengujian penanganan kegagalan koneksi 
- pengujian: ubah sementara `$database` menjadi `"db_tidak_tersedia"` di `koneksi.php`.
- URL: http://localhost/2622500008-PWD-SI1A-2627o/pertemuan-11/koneksi.php
- Hasil: muncul Warning: mysqli_connect(): (HY000/1049): Unknown database 'db_tidak_tersedia' in C:\LARAGON\WWW\2622500008-PWD-SI1A-2627o\pertemuan-11\koneksi.php on line 11
Koneksi ke basis data gagal.
- pemulihan: `$database` dikembalikan ke `"db_pwd_2622500008"`, akses ulang `koneksi.php` tidak menampilkan pesan gagal - koneksi pulih.

                ## D.7. mendokumentasi hasil dan perkembangan tahap koneksi
## pertemuan 11 - koneksi PHP ke MySQL
# 1. cara membuat berkas koneksi
- berkas koneksi dibuat dengan nama `koneksi.php` menggunakan ekstensi MySQLi prosedural.
- fungsi yang digunakan adalah `mysqli_connect()` untuk menghubungkan PHP ke database MySQL.

# 2. parameter yang digunakan 
- Host: localhost
- username: root
- password: (kososng)
- database: db_pwd_2622500008

# 3. implementasi MySQLi
koneksi dibuat di `koneksi.php` dan digunakan untuk pengujian koneksi ke basisdata.
jika koneksi gagal, ditampilkan pesan "koneksi ke basis data gagal"

# 4. Hasil pengujian 
- pengujian keberhasilan: saat parameter database diisi dengan benar (db_pwd_2622500008), halaman tidak menampilkan pesan error. halaman tampil kosong yang menandakan koneksi berhasil.
- pengujian kegagalan: saat nama database diubah menjadi salah, muncul pesan "koneksi ke basis data gagal". setelah parameter dikembalikan ke nilai yg benar, koneksi kembali berhasil dan pesan error tidak muncul lagi.

## E. mengintegrasikan koneksi ke halaman utama
- berkas `koneksi.php` sudah tersedia di direktori yg sama dengan `index.php`.
- `index.php` memuat koneksi dengan perintah `require_once("koneksi.php");` setelah `require_once("fungsi.php");`.
- perintah `sesion_start();` dimatikan pada p11 sesuai instruksi dlm modul.
- pengujian: halaman `index.php` berhasil dibuka tanpa error dan data dari tabel `tbl_kontak_2622500008` berhasil ditampilkan menggunakan `mysqli_query(koneksi, $sql)`.
- maksudnya integrasi koneksi ke halaman utama berhasil.

### E.1 memuat `koneksi.php` dengan require_once() `
- file diperiksa: `pertemuan-11/index.php` dan `pertemuan-11/koneksi.php`
- `koneksi.php` sudah ada di direktori yang sama dengan`index.php`.
- penulisan sudah benar, tidak ada duplikasi pemuatan.

### E.2 integrasi koneksi pada `index.php`
- Bagian awal index.php sudah memuat:
- php
- require_once("fungsi.php")
- require_once("koneksi.php")

### E.3 memeriksa ketersediaan koneksi pada halaman pertama
- `index.php` memuat `koneksi.php` dengan `require_once("koneksi.php");` sebelum kode yg memakai  `$koneksi`.
- pengecekan koneksi gagal tidak ditulis ulang di `index.php`, karena sudah ada di `koneksi.php`   lewat `die()`.
- Hasil pemeriksaan: alur sudah benar, `$koneksi` tersedia untuk query.
  
### E.4 menguji integrasi PHP dengan MySQL
- parameter koneksi di `koneksi.php` diperiksa terlebih dahulu sebelum saya uji.
- Nama basis data yang digunakan: `db_pwd_2622500008` - sudah benar sesuai NIM.
- Laragon Apache dan MySQL sudah berjalan saat saya melakukan pengujian.

### E.5 mendokumentasi hasil dan perkembangan tahap integrasi
- index.php memuat koneksi.php sebelum pakai $koneksi, halaman tampil tanpa gagal.

### F.1 memahami SELECT_FROM tbl_kontak_nim

### F.2 - kueri SELECT - $sql = "SELECT * FROM tbl_kontak_2622500008"; pada file index.php setelah koneksi.php,  nama tabel sudah di cek di phpMyAdmin dan sudah tersedia.

### F.3 menjalankan kueri menggunakan mysql_query() 
- ditambahkan pada file index.php tepat setelah $sql: 
  $hasil = mysqli_query($koneksi, $sql);
- $koneksi berasal dari koneksi.php, $sql berisi SELECT * FROM tbl_kontak_2622500008 
- $Hasil menampung hasil kueri SELECT.
- Hasil pengujian: halaman tampil tanpa error.

### F.4 memeriksa dan menguji keberhasilan kueri SELECT
- ditambahkan di `index.php` setelah `mysqli_query()`: php
if (!$hasil) {
    die("Kueri SELECT gagal dijalankan.");
}
- uji kegagalan: kode  `if (!$hasil) {
    die("Kueri SELECT gagal dijalankan."); }` saat saya hapus sengaja pada file index.php (pesan jdi tidak nampil dan gagal dijalankan) menghapus if justru membuat error tidak ketahuan.

- uji berhasil: dengan nama tabel benar tbl_kontak_2622500008, halaman tampil tanpa pesan gagal.
- setelah pengujian, kode dikembalikan ke bentuk sesuai modul.

### F.5 Mengambil hasil kueri menggunakan mysqli_fetch_assoch()

- Menambahkan `$datakontak` = [];` untuk menampung seluruh data kontak.
- Menggunakan `while ($baris = mysqli_fetch_assoc($hasil))` untuk mengambil 1 baris data dalam bentuk larik asosiatif, dengan nama kolom sebagai indeks.
- setiap baris ditambahkan ke `$datakontak` dengan `$datakontak [] = $baris;`.
- pengujian: halaman `index.php` berhasil dibuka tanpa error, data hasil kueri berhasil diambil dan disimpan ke dalam `$datakontak`, pemeriksaan isi larik dilakukan pada tahap F.7.

### F.6 Memeriksa hasil pengambilan daat

- Menambahkan kode pengujian sementara `var_dump($datakontak)` yang dibungkus `echo "</pre>"` agar mudah dibaca.
- pengujian: akses `index.php` melalui browser, muncul `var_dump()` menunjukkan `$datakontak` berisi 1 data dengan 9 indeks asosiatif sesuai nama kolom: `id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan`.
- hasil pengujian: http://localhost/2622500008-PWD-SI1A-2627o/pertemuan-11/index.php

- setelah pemeriksaan selesai, kode `var_dump()` dihapus/diberi komentar supaya tidak menjadi bagian dari tampilan akhir.

// P11: - cek isi data - pengujian sementara hasil pengambilan data.
echo "<pre>";
var_dump($dataKontak);
echo "</pre>";

## Ekspor basis data

- Database: `db_pwd_2622500008`
- file ekspor: `db_pwd_2622500008.sql`
- cara ekspor: Buka phpMyAdmin > pilih database `db_pwd_2622500008`> klik tab Export > pilih Quick > Format SQL > klik  Export
- File hasil ekspor disimpan di folder `pertemuan 11`