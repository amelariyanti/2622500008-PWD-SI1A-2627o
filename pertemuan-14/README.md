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
- status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Fitur READ: Data berhasil ditampilkan
- Formulir edit: Data record berhasil ditampilkan
- Fitur CREATE: Berhasil

Catatan hasil pemeriksaan:
 *Daftar data kontak (READ)*
 berhasil. Data dari basis data tampil (id,  nama, email,  dan seterusnya).

 *Formulir edit*
 Tautan Edit tersedia. pengisian form sesuai record belum di vertifikasi.
 dari pemeriksaan kode, variabel $nilaiFrom belum dibuat, sehingga perlu ditambahkan dan di uji.

 *Formulir tambah (CREATE)*
 Awalnya tombol kirim dan batal tidak tampil karena kondisi $modeEdit terbalik, lalu sudah diperbaiki. setelah itu tombol kirim belum berfungsi. penyebab yg ditemukan: scrip.js mencari id "formFeedback" yang tidak ada di index.php. Hasil setelah perbaikan telah di uji dan semuanya udh pas.
**Status pemeriksaan:** Berhasil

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

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_2622500008`
- Nama tabel: `tbl_kontak_2622500008`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: Ya
- Jumlah record saat pemeriksaan: [16 record]-> record ini hanya untuk percobaan, jdi maaf ya kalo isi pesannya tdk jls
- Record yang tersedia untuk pengujian: ID 1

**Hasil pemeriksaan:**

- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Struktur atribut sesuai: Ya
- Primary key dan `AUTO_INCREMENT` sesuai: Ya
- Record kontak tersedia: Ya

**Catatan hasil pemeriksaan:**

Basis data dan tabel kontak tersedia. Tabel memiliki 9 atribut, dengan `id` sebagai primary key dan AUTO_INCREMENT. Data kontak tersedia untuk pengujian.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**

Tidak ada kendala. Atribut selain `id` mengizinkan Null sejak tabel dibuat pada P13, berbeda dengan contoh di modul. validasi agar data tidak kosong dilakukan di php.

## C. Pemahaman Alur Validasi dan Penyimpanan perubahan Data

Materi yang telah dipelajari: 

C.2: form edit mengirim data lewat POST, beserta aksi=update dan id.
C.3: PHP membedakan aksi tambah (data baru) dan update (ubah data).
C.4: id harus angka bulat minimal 1, dan datanya harus ada di database.
C.5: isian dibersihkan dengan trim(), lalu divalidasi. Sebagian besar aturan ini sudah ada di kodemu dari P13.
C.6: perubahan disimpan dengan Prepared Statement, dan WHERE id = ? memastikan hanya satu data yang berubah.

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data

Materi yang telah dipelajari:

1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post-Redirect-Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.

Hasil pemahaman:

Data lama ditampilkan di formulir edit, lalu perubahan dikirim dengan POST beserta aksi update dan id. PHP memeriksa id, membersihkan dan memvalidasi isian, serta memastikan record tersedia sebelum menjalankan UPDATE. Jika gagal, pesan kesalahan dan isian sebelumnya disimpan di session. Setelah diproses, halaman dialihkan (PRG), pesan hasil ditampilkan, dan perubahan diperiksa lewat daftar data (READ).

Status pembelajaran: Selesai

Perubahan kode: Belum ada. 
Pembahasan bagian C berfokus pada pemahaman konsep dan alur pengembangan P14.

## D.1 Pemeriksaan Struktur Formulir Edit
- Berkas yang diperiksa: `index.php`
- Elemen formulir: `#contactForm`
- Metode formulir: `POST`
- Tujuan pengiriman: `index.php`
- Pencegahan pengiriman pada mode edit: Ditemukan
- Data lama pada formulir edit: Ditampilkan
- Tombol formulir tambah: Tersedia
**Hasil pemeriksaan aktual:**
Formulir menggunakan metode POST dengan tujuan `index.php` dan atribut `novalidate`. pada mode edit, data lama ditampilkan dan pengiriman dicegah dengan `onsubmit="return false;"`. pada mode tambah, tombol kirim dan batal tersedia.
**Status pemeriksaan:** Selesai

## D.2 Mengaktifkan Pengiriman Formulir Edit

- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: Sudah dihapus

**Hasil pemeriksaan aktual:**

Atribut `onsubmit="return false;"` sudah tidak ada pada elemen formulir. Metode POST, tujuan `index.php`, dan `novalidate` tetap digunakan.

**Status:** Selesai

**Catatan:** 
Pengiriman formulir telah diaktifkan. Informasi aksi dan primary key akan ditambahkan pada tahap berikutnya.

## D.3 Menambahkan Aksi Formulir dan Primary Key

- Berkas: `index.php`
- Lokasi penambahan: Setelah elemen pembuka `<form>` dan sebelum `form-feedback`.
- Input tersembunyi `aksi`: Sudah ditambahkan
- Input tersembunyi `id` pada mode edit: Sudah ditambahkan

**Hasil pemeriksaan formulir edit:**

- Nilai `aksi`: update
- Nilai `id`: 1

**Hasil pemeriksaan formulir tambah:**

- Nilai `aksi`: tambah

**Status:** Selesai

**Catatan kendala:**

Input `aksi=tambah` awalnya tidak muncul, nilai `id` sempat memiliki spasi, dan ada tag `<p>` yang tidak lengkap. Kode sudah diperbaiki.

**D.4 Pemisahan Tombol Formulir Tambah dan Edit**
**Hasil Pemeriksaan formulir tambah:**
- Tombol kirim: Ditampilkan.
- Tombol Batal: Ditampilkan.

**Hasil Pemeriksaan formulir edit:**
- Tombol simpan perubahan: Ditampilkan.
- Tautan Batal: Ditampilkan.
-  Tujuan tautan batal: sesuai.

**Hasil pemeriksaan record tidak ditemukan:**
semua tombol pada formulir tambah dan edit berfungsi dan ditampilkan sesuai ketentuan yg ada dimodul. record yang tidak ditemukan tidak menampilkan tombol pengiriman.

**status:** selesai.

**catatan kendala:**
tidak ada.

**E.1 Pemeriksaan Metode Permintaan**
- **Berkas:** index.php
- **Pemeriksaan:** $_SERVER["REQUEST_METHOD"] === "POST"
- **kondisi pemeriksaan:** Tetap tersedia.
- **posisi pemeriksaan:** sebelum pemrosesan data formulir.

**Hasil Pemeriksaan:** sebelum pemrosesan data formulir.
**status:** selesai.

E.2 Pemeriksaan Aksi Formulir

- Berkas: "index.php"
- Variabel aksi: "$aksiForm"
- Nilai yang diizinkan: "tambah" dan "update".
- Pemeriksaan menggunakan: "in_array()".
- Penanganan aksi tidak valid: Session, redirect, dan "exit".

Hasil pemeriksaan aktual:

Kode pemeriksaan aksi formulir sudah ditambahkan di dalam blok POST sebelum pengambilan data formulir. Nilai aksi sesuai dengan hidden input formulir.

Status: Selesai.

Catatan kendala:

Tidak ada.

E.2 Pemeriksaan Aksi Formulir

- Berkas: "index.php"
- Variabel aksi: "$aksiForm"
- Nilai yang diizinkan: "tambah" dan "update".
- Pemeriksaan menggunakan: "in_array()".
- Penanganan aksi tidak valid: Session, redirect, dan "exit".

Hasil pemeriksaan aktual:

Kode pemeriksaan aksi formulir sudah ditambahkan di dalam blok POST sebelum pengambilan data formulir. Nilai aksi sesuai dengan hidden input formulir.

Status: Selesai.

Catatan kendala:

Tidak ada.

E.4 Pemeriksaan Urutan Validasi

- Pemeriksaan aksi formulir: Sesuai.
- Validasi primary key: Sesuai.
- Penanganan aksi tidak valid: Menggunakan session, redirect, dan exit.
- Penanganan ID tidak valid: Menggunakan session, redirect, dan exit.

Hasil pemeriksaan aktual:

Urutan pemeriksaan aksi formulir dan primary key sudah sesuai dengan modul. Proses dihentikan apabila ditemukan data yang tidak valid.

Status: Selesai.

Catatan kendala:

Tidak ada.

## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid
**Hasil pemeriksaan kode:**
- Aksi formulir tidak valid: Ditangani
- Primary key tidak valid: ditangani
- Pesan kesalahan disimpan melalui session: ya
- Redirect dilakukan: ya
- Pemrosesan dihentikan menggunakan `exit`: ya
- Urutan pemeriksaan: Sesuai.

**Catatan hasil pemeriksaan:**
Pemeriksaan aksi formulir sudah ditambahkan di dalam blok POST. Aksi hanya menerima nilai `tambah` atau `update`. Jika tidak valid, aplikasi menampilkan pesan kesalahan dan menghentikan proses.

**Status:** Selesai.

**Catatan kendala:**
Tidak ada.

**Hasil pemeriksaan aktual:**

Seluruh data formulir diambil melalui $_POST. Data teks diperiksa dengan is_string() dan trim(). Checkbox minat diperiksa dengan is_array(), dibatasi pada HTML dan CSS, lalu pilihan ganda dihapus, menambahkan kode $minatValid = array_values(array_unique($minatValid)) pada kode pengambilan data formulir(untuk penghapusan pilihan ganda) .

**Status:** Selesai.

**Catatan kendala:**
tidak ada.

**Hasil pemeriksaan aktual:**
## F.3 Validasi Data Masukan
Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis
pesan, minat, program studi, dan pesan.
**Hasil pemeriksaan aktual:**
- Nama: [Sesuai/Belum sesuai]
- Email: [Sesuai/Belum sesuai]
- Semester: Sesuai

Data teks sudah dinormalisasi dengan trim(). Pilihan checkbox dibatasi pada HTML dan CSS dengan in_array(), duplikasi dihapus dengan array_unique(), dan indeks disusun ulang dengan array_values().

**Status:** Selesai.

**Catatan kendala:**

Tidak ada.

## F.3 Validasi Data Masukan

Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.

**Hasil pemeriksaan aktual:**

- Nama: Sesuai
- Email: Sesuai
- Semester: Sesuai
- Tanggal: Sesuai
- Jenis pesan: Sesuai
- Minat: Sesuai
- Program studi: Sesuai
- Pesan: Sesuai

**Status:** Selesai.

**Catatan kendala:**

Tidak ada.

## F.4 Penyusunan Nilai Masukan

- Nama larik: `$oldInput`
- Jumlah elemen: 8
- Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.

**Hasil pemeriksaan aktual:**

Delapan elemen formulir sudah dimasukkan ke dalam $oldInput dan nama setiap kunci sesuai dengan nama elemen formulir.

**Status:** Selesai.

**Catatan kendala:**

Tidak ada.

## F.5 Penanganan Kesalahan Validasi

- Pemeriksaan kesalahan: `count($errors) > 0`
- Session pesan kesalahan: `$_SESSION["form_errors"]`
- Session nilai masukan: `$_SESSION["old_input"]`
- Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])`
- Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan.

**Hasil pemeriksaan aktual:**

Pesan kesalahan dan nilai masukan disimpan ke session jika validasi gagal. Proses penyimpanan hanya berjalan jika $errors kosong.

**Status:** Selesai.

**Catatan kendala:**

Tidak ada.

## G.1 Pemeriksaan Keberadaan Record

- Berkas: `index.php`
- Variabel kueri: `$sqlCek`
- Tabel: `tbl_kontak_2622500008`
- Kondisi pencarian: `WHERE id = ?`
- Variabel statement: `$stmtCek`
- Variabel hasil pemeriksaan: `$recordAda`
- Parameter: `$idUpdate`
- Tipe parameter: `i`

**Hasil pemeriksaan aktual:**

Kueri SELECT sudah memakai parameter ? dan $idUpdate diikat dengan tipe i.

**Status:** Selesai.

**Catatan kendala:**

Tidak ada.

## G.2 Penyusunan Kueri UPDATE

- Nama tabel: `tbl_kontak_2622500008`
- Variabel kueri: `$sqlUpdate`
- Jumlah atribut yang diperbarui: 8
- Kondisi record: `WHERE id = ?`
- Penggabungan pilihan minat: `implode(", ", $minatValid)`

**Hasil pemeriksaan aktual:**

Kueri UPDATE memperbarui delapan atribut pada satu tabel dengan kondisi WHERE id = ?.

**Status:** Selesai.

## G.3 Persiapan Kueri UPDATE

- Fungsi: `mysqli_prepare()`
- Koneksi: `$koneksi`
- Kueri: `$sqlUpdate`
- Variabel statement: `$stmtUpdate`

**Hasil pemeriksaan aktual:**

mysqli_prepare() memakai $koneksi dan $sqlUpdate, hasilnya disimpan di $stmtUpdate.

**Status:** Selesai.

**Catatan kendala:**

Tidak ada.

## G.4 Pengikatan Parameter UPDATE
- Fungsi: `mysqli_stmt_bind_param()`
- Statement: `$stmtUpdate`
- String tipe: `ssisssssi`
- Jumlah parameter: 9
- Primary key: `$idUpdate`

**Hasil pemeriksaan aktual:**

Jumlah placeholder (?) pada $sqlUpdate adalah 9, sama dengan jumlah variabel yang diikat. Urutan variabel pada mysqli_stmt_bind_param() sudah sesuai dengan urutan placeholder, dengan $idUpdate di posisi terakhir. String tipe `ssisssssi` terdiri dari 9 karakter dan sudah sesuai dengan tipe data tiap variabel.

**Status:** Selesai.

## G.5 Eksekusi Kueri UPDATE
- Fungsi eksekusi: `mysqli_stmt_execute()`
- Statement: `$stmtUpdate`
- Pesan keberhasilan: `$_SESSION["status_validasi"]`
- Pesan kegagalan: `$_SESSION["form_errors"]`
- Pemertahanan nilai masukan: `$_SESSION["old_input"]`
- Penutupan statement: `mysqli_stmt_close()`
**Hasil pemeriksaan aktual:**

mysqli_stmt_execute() dipanggil setelah parameter diikat
dengan mysqli_stmt_bind_param() pada $stmtUpdate. Jika berhasil,
pesan disimpan di $_SESSION["status_validasi"], lalu
form_errors dan old_input dihapus. Jika gagal, pesan disimpan
di $_SESSION["form_errors"] dan nilai masukan dipertahankan
di $_SESSION["old_input"]. Statement ditutup dengan
mysqli_stmt_close(). Keberhasilan UPDATE ke database diuji
setelah seluruh alur pemrosesan dan redirect selesai.

**Status:** Selesai.

## G.6 Penanganan Hasil dan Kegagalan UPDATE

**Hasil pemeriksaan kode:**

- Record tidak ditemukan atau tidak dapat diperiksa: Ditangani
- Kueri UPDATE gagal disiapkan: Ditangani
- Eksekusi UPDATE gagal: Ditangani
- Eksekusi UPDATE berhasil: Ditangani
- Nilai masukan dipertahankan ketika gagal: Ya
- Statement ditutup: Ya
- Kode CREATE P13 tetap dipertahankan: Ya

**Catatan hasil pemeriksaan:**

Record diperiksa sebelum UPDATE. Kueri UPDATE memakai
WHERE id = ? dengan sembilan parameter bertipe "ssisssssi".
Kode CREATE tetap berada di cabang else.

**Status:** Selesai

**Catatan kendala:**

Sempat terjadi parse error Unmatched '}', nama tabel salah,
dan jumlah tipe parameter INSERT kurang. Sudah diperbaiki.

## H.1 Memahami Pola PRG
- Metode pengiriman formulir: POST
- Metode setelah redirect: GET
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
- Penyimpanan pesan sementara: Session

**Hasil pemeriksaan aktual:**

- Form edit berhasil menampilkan data.
- Tombol Simpan Perubahan menjalankan UPDATE.
- Data berhasil diperbarui dan ditampilkan kembali.
- Proses redirect setelah UPDATE berjalan.

**Status:** Selesai.

## H.2 Penentuan Tujuan Redirect
- Variabel pemeriksaan: `$updateGagal`
- Kondisi: Aksi `update` dan terdapat pesan kesalahan.
- Tujuan ketika UPDATE gagal: `index.php?id={id}#contact`
- Tujuan ketika UPDATE berhasil: `index.php#contact`
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
**Hasil pemeriksaan aktual:**

- Form edit berhasil menampilkan data.
- Tombol Simpan Perubahan menjalankan UPDATE.
- Data berhasil diperbarui dan ditampilkan kembali.
- Proses redirect setelah UPDATE berjalan.

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## H.3 Pemertahanan konteks Edit

**Hasil pemeriksaan kode:**

- Kondisi Kegagalan UPDATE:  sesuai.
- Primary key disertakan pada tujuan redirect ketika gagal: ya.
- Tujuan redirect ketika gagal: `index.php?id={id}#contact`
- Tujuan redirect ketika berhasil: `index.php#contact`

**Catatan hasil pemeriksaan:**
UPDATE gagal diarahkan kembali ke halaman edit dengan ID yang sama. UPDATE berhasil diarahkan ke halaman utama.

**status**: Selesai.

## H.4 Penampilan Flash Message
- Variabel pesan kesalahan: `$errors`
- Variabel pesan keberhasilan: `$statusValidasi`
- Tampilan pesan kesalahan: `form - feedback - error`
- Tampilan pesan keberhasilan: `form - feedback - success`
- Fungsi penanganan keluaran: `bersihkan()`

**Hasil pemeriksaan aktual:**
- Pesan kesalahan: Tersedia
- Pesan keberhasilan: Tersedia
- Posisi pesan: Sebelum formulir

**Status:** Selesai

## H.5 Pengelolaan Flash Message dan Session
**Hasil pemeriksaan aktual:**
- Pengambilan `form_errors`: Sesuai
- Pengambilan `status_validasi`: Sesuai
- Pengambilan `old_input`: Sesuai
- Pemeriksaan `hasOldInput`: Sesuai
- Pengambilan `blokir_form`: Sesuai
- Penghapusan session setelah diambil: Sesuai.

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

I.1 Penyimpanan Nilai Masukan ke Session

Hasil pemeriksaan kode:

- Validasi gagal: Tersedia.
- Record tidak ditemukan: Tersedia.
- Kueri UPDATE gagal disiapkan: Tersedia.
- Eksekusi UPDATE gagal: Tersedia.

Catatan hasil pemeriksaan:

Nilai masukan "$oldInput" disimpan ke dalam session ketika terjadi kegagalan validasi maupun proses UPDATE.

Status pemeriksaan: Sesuai.

Catatan kendala: Tidak ada.