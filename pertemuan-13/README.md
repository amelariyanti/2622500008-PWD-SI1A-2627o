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

## D.3 Pengujian Tautan Edit dan Pengiriman Primary Key
Hasil pemeriksaan tautan
| ID Record | Tautan Edit | Parameter ID pada URL | Hasil                 |
| --------- | ----------- | --------------------- | --------------------- |
| 9         | Dipilih     | `id=9`                | [Sesuai/Tidak sesuai] |
| 10        | Dipilih     | `id=10`               | [Sesuai/Tidak sesuai] |
Contoh URL yang dihasilkan
- Record ID 9: `index.php?id=9#contact`
- Record ID 10: `index.php?id=10#contact`

**Catatan hasil pengujian:**
[Tuliskan hasil pemeriksaan aktual. Pastikan nilai parameter ID pada URL sesuai dengan ID record
yang dipilih dan tampilan diarahkan ke bagian formulir Kontak.]
Status pengujian: "Berhasi"
Catatan kendala: "Tidak ada".

## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET
Hasil pengajuan:
| Parameter ID | Kondisi                | Hasil Aktual   |
| 1            | Bilangan bulat positif | Lolos Validasi | 
| abc          | Bukan bilangan bulat   | Ditolak        |
| 0            | Dibawah batas minimal 1| Ditolak        | 

URL yang di uji:
- index.php?id=1#contact
- index.php?id=abc#contact
- index.php?id=0#contact

catatan hasil pengujian:
ID 1 berhasil melewati validasi tanpa pesan kesalahan. ID abc dan 0 ditolak dan menampilkan pesan "ID data tidak valid."

status pengujian: Berhasil.
catatan kendala: tidak ada

## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement

### 1. Kueri SELECT
Kueri yang digunakan untuk mengambil satu record berdasarkan primary key:
```sql
SELECT * FROM tbl_kontak_2622500008 WHERE id = ?
### 2. Penggunaan MySQLi Prepared Statement
qli_prepare()`: menyiapkan statement SELECT.
- `mysqli_stmt_bind_param()`: mengikat parameter ID menggunakan tipe `i` (integer).
- `mysqli_stmt_execute()`: menjalankan statement.
- `mysqli_stmt_get_result()`: mengambil hasil kueri.
- `mysqli_fetch_assoc()`: mengambil satu record dalam bentuk larik asosiatif.
- `mysqli_free_result()`: melepaskan hasil kueri.
- `mysqli_stmt_close()`: menutup statement.

### 3. Penanganan Kondisi

Kondisi                     | Pesan aplikasi |
| ------------------------- | ---------------------------------------- |
| Persiapan statement gagal | Kueri pengambilan data gagal disiapkan. |
| Eksekusi kueri gagal      | Kueri pengambilan data gagal dijalankan. |
| Hasil kueri gagal dibaca  | Hasil pengambilan data gagal dibaca. |
| Record tidak ditemukan    | Data dengan ID tersebut tidak ditemukan. |
| Record ditemukan          | Data berhasil ditemukan

### 4. Hasil Pengujian

|ID yang Diuji| Kondisi Record  |      Pesan Aktual      | Hasil |
|-------------| ----------------| ---------------------  |-------|
|      1      | Record tersedia | Data berhasl ditemukan.| Sesuai|
|     122     | Record tidaktersedia| data dengan id tersebut tidak ditemukan. | sesuai |

## 5. Catatan hasil pengujian 
- pengujian dilakukan dengan membuka `index.php?id=1#contact` untuk record yang tersedia dan `index.php?id=122#contact` untuk record yg tidak tersedia.

- pada awal pengujian, aplikasi menampilkan pesan "kueri pengambilan data gagal disiapkan."karena nama tabel pada kueri SELECT salah (`tbl_kontak_`).
- kesalahan diperbaiki dengan mengganti nama tabel menjadi `tbl_kontak_2622500008`.
- selain itu, sempat terjadi error "unclosed `{}`" karena ada kurung kurawal penutup yg kurang, dan sudah diperbaiki.

- setelah perbaikan, aplikasi menampilkan pesan sesuai dengan kondisi record:
"Data berhasil ditemukan." untuk ID 1 dan "Data dengan ID tersebut tidak ditemukan." untuk ID 122. 

- status pengujian: Berhasil.

## G.1 Penentuan Sumber Nilai Formulir
Variabel yang digunakan:

| Variabel | Fungsi |
|----------|--------|
| `$modeEdit` | Menentukan apakah URL memuat parameter `id` |
| `$recordDitemukan`  | Menentukan apakah record berhasil diperoleh melalui SELECT |
| `$nilaiForm` | Menentukan sumber nilai awal formulir |
| `oldInput` | Mempertahankan masukan sebelumnya pada formulir  tambah |

Hasil pemeriksaan 
Kode pengambilan `$oldInput` dari session: Tetap tersedia
* Deklarasi `$modeEdit`: Sesuai
* Deklarasi `$recordDitemukan`: Sesuai
* Penentuan `$nilaiForm`: Sesuai

**Catatan hasil pemeriksaan:**

Variabel `$modeEdit`, `$recordDitemukan`, dan `$nilaiForm` dideklarasikan
di `index.php` setelah proses pengambilan data session dan setelah proses
pengambilan satu record berdasarkan ID (Bagian F), sehingga `$dataEdit`
sudah terisi saat `$recordDitemukan` dihitung.
 Kode`$oldInput = $_SESSION["old_input"] ?? [];` dari P12 tetap dipertahankan
dan tidak diganti dengan `$dataEdit`.
 Dengan pemisahan ini, formulir tambah
tetap dapat mempertahankan masukan sebelumnya, sedangkan formulir edit
dapat memakai data record hasil SELECT sebagai nilai awal.