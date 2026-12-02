# pertemuan-12
## p12 - persiapan
# hasil pengecekan awal
- Folder `pertemuan-12` sudah disalin dari `pertemuan-11` sebagai baseline.
- File yang ada: index.php, fungsi.php, koneksi.php, script.js, style.css, README.md, db_pwd_2622500008.sql.
- Laragon: Apache dan mysql sudah jalan(start all).
- web dibuka di: localhost/2622500008-PWD-SI1A-2627o/pertemuan-12/index.php -> tampil normal P11.
- Database: db_pwd_2622500008 sudah ada.
- Tabel: tbl_kontak_2622500008 sudah ada sebelumnyaa dengan 8 atribut, ada perbaikan : melengkapi baris $id di index.php yg blum lengkap dari salinan P11, jadi atributnya menjadi 9.

## B.3 Pemeriksaan Kesiapan Basis Data dan Tabel Kontak

- Database: db_pwd_2622500008
- Tabel: tbl_kontak_2622500008
- Hasil cek awal:
    - Di phpMyAdmin, kolom nama masih varchar(100)
    - Di file db_pwd_2622500008.sql, nama masih varchar(40), email varchar(250), jenis_pesan varchar(15), minat varchar(40)
- perbaikan yang dilakukan:
    1. DiphpMyAdmin (Structure > change): nama diubah jadi varchar(50)
    2. Di file db_pwd_2622500008.sql disamakan: nama jadi varchar(50), email jadi varchar(255), jenis_pesan jadi varchar(20), minat jadi varchar(50)
- hasil akhir: semua kolom sudah sesuai modul B.3
  id = int, nama = varchar(50), email = varchar(255), semester = tinyint, tanggal = date, jenis_pesan = varchar(20), minat = varchar(50), prodi = varchar(2), pesan = varchar(300)
- Status: Tabel dan file SQL siap untuk pengujian CREATE P12

### D.1 Mengaktifkan Session pada Halaman Utama

- Menambahkan `session_start(); #P12` di baris paling atas `pertemuan-12/index.php`
- Diletakkan sebelum `require_once` dan sebelum tag HTML apapun, supaya session bisa dipakai untuk menampung pesan / status setelah simpan data.

### D.2 Memahami Pengiriman Data Formulir Menggunakan POST
- Menambahkan `$errors = [];` dan pengecekan `if ($_SERVER["REQUEST_METHOD"] === "POST")` di `index.php`
- Halaman dapat diakses tanpa menjalankan pemrosesan formulir (GET), pemrosesan hanya jalan saat POST.

### D.3 Mengambil Data Formulir
- Mengambil data teks dari `$_POST` untuk nama, email, semester, tanggal, jenis_pesan, prodi, dan pesan
- Menggunakan `is_string`, `?? null`, dan`trim()` supaya nilai konsisten dan tidak error jika elemen tidak di kirim.

### P12 D.4 - Validasi Sisi Peladen
## Yang dikerjakan
- Validasi nama 3-50 karakter
- Validasi email dengan FILTER_VALIDATE_EMAIL
- Validasi semester angka 1-14
- Validasi tanggal dengan checkdate
- Validasi jenis pesan dan prodi
- Validasi pesan maks 300 karakter

## Hasil Uji
- Nama "Ab" -> DITOLAK, muncul "Nama harus diisi 3 sampai 50 karakter"
- Email "asal-asalan" -> DITOLAK, muncul "Alamat email tidak valid"
- Semester "20" -> DITOLAK, muncul "Semester harus berupa angka 1 sampai 14"
- Pesan kosong / lebih dari 300 karakter -> DITOLAK
- Data benar -> DITERIMA dan tersimpan ke tbl_kontak_2622500008.

## Kendala & Perbaikan
- Sempat error: Undefined variable $hasil di index.php
- Penyebab: Kode SELECT masih di dalam if ($_SERVER["REQUEST_METHOD"] === 'POST'), jadi tidak jalan saat membuka halaman (GET)
- Perbaikan: Memindahkan penutup } if POST ke atas SELECT, sehingga SELECT selalu dijalankan

### D.5 P12- Validasi checkbox

## kode yang digunakan:
Validasi digunakan pada bagian  POST.
Hanya nilai `HTML`  dan `CSS` yang diterima, menggunakan`in_array`.
Jika lebih dari 1 dipilih, digabung dengan `implode(",", $minatValid)`.

### Hasil pengujian:

1. Tidak memilih minat
    - Input: Nama, email, jenis pesan, dan pesan diisi semua, tapi minat tidak dicentang.
    - Hasil: gagal tersimpan.

2. Memilih 1 topik
    - Input: Minat dicentang `HTML` saja.
    - Hasil: TIDAK BERHASIL tersimpan, harus di isi semua kalo ada yg tdk diisi jdi tidak tersimpan dan muncul tulisan merah
    
3. Memilih 2 topik
    - Input: minat dicentang `HTML` dan `CSS`.
    - Hasil: Berhasil tersimpan.
    - Data muncul ditabel dengan minat `HTML, CSS`.

### Kesimpulan:
Validasi checkbox sudah berjalan sesuai ketentuan. data kosong ditolak, data yg valid berhasil disimpan.

## D.6 pengujian validasi dan normalisasi

### cara pengujian:
dikode saya pemicu validasi JS adalah `id="contactForm"`, bukan `data-validation`.
untuk menguji PHP, `id` diubah sementara menjadi `id=contactFormOff"` agar `addEventListener("submit")` di `script.js` tidak berjalan. setelah pengujian, dikembalikan ke `id="contactForm"`.

### Hasil Pengujian:
1. Data Valid (email `amelariyanti@gmail.com`) -> Berhasil tersimpan, tidak ada error.
2. Data Tidak Valid (email `amelariyani13) -> Gagal tersimpan, muncul error dari PHP "Format email tidak valid."

## perbaikan:
saat pengujian awal, email tidak valid sempat lolos karena validasi di php hanya mengecek email kosong, belum mengecek format. diperbaiki dengan menambahkan `filter_var($email, FILTER_VALIDATE_EMAIL)` pada validasi email form contact.

### kesimpulan:
Validasi PHP berjalan benar tanpa bantuan JavaScript.

## E.1 Menentukan Kueri INSERT  pada Tabel Kontak

Kueri INSERT sudah ditulis di `index.php` setelah v alidasi dan setelah checkbox digabungkan.

``php
$sqlInsert = `"INSERT INTO tbl_kontak_2622500008(nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

## E.2 Menyiapkan Statement Menggunakan mysqli_prepare()

pemeriksaan:
- Di kode digunakan gaya OOP `$stmt = $koneksi->prepare($aqliInsert);` yang setara dengan `mysqli_prepare($koneksi, $sqlInsert)`.
- Sudah ada `if ($stmt)` untuk lanjut ke bind_param, dan `else` untuk pesan "kueri penyimpanan data gagal disiapkan." jika persiapan gagal.

## E.3 Mengikat parameter Menggunakan mysqli_stmt_bind_param()

pemeriksaan:
- digunakan `mysqli_stmt_bind_param($stmt, "ssisssss", ...)`.
`"ssisssss"` artinya 8 parameter: `s` = string, `i` = integer untuk semester.
- urutan variabel sesuai urutan kolom: `nama, $email, $semesterSimpan, $tanggal, $jenisPesan, $prodi, $minatSimpan, $pesan`.

## E.4 Menjalankan Statement Menggunakan mysqli_stmt_execute()

pemeriksaan: 
- digunakan: `if = mysqli_stmt_execute($stmt);` untuk menjalankan INSERT.
- Jika berhasil, simpan `status_validasi`, lalu hapus `form_errors` dan `old_input`.
- Jika gagal, Simpan `form_errors` berisi "data gagal disimpan ke database." dan simpan `old_input`, lalu hapus `status_validasi`. 
- Setelah itu statement ditutup dengan `mysqli_stmt_close($stmt);`.

## E.5 Memeriksa Hasil Eksekusi dan Menutup Statement

Pemeriksaan:
- `mysql_stmt_close($stmt);` ditulis setelah pemeriksaan hasil `mysqli_stmt_execute($stmt)`, bukan sebelum kueri dijalankan.
- penutupan berada di dalam kondisi `if ($stmt)`, sehingga hanya dijalankan ketika persiapan Statement berhasil.
- Alur penyimpanan mencakup persiapan kueri, pengikatan parameter, eksekusi, pemeriksaan hasil, dan penutupan statement.

## E.6 pengujian penyimpanan data

- Formulir diisi dengan data valid dan dikirim melalui browser.
- muncul pesan "Data berhasil disimpan ke database".
- Data baru muncul di halaman "Data kontak dari basis data", contoh: Nama amel ariyanti, Email amel ariyanti13@gmail.com, tanggal kunjungan 2026-12-02.
- Record yang sama terverifikasi tersimpan di phpMyAdmin pada tabel `tbl_kontak_2622500008`.

## F.1 Memahami Pola Post/Redirect/Get (PRG)

pemeriksaan:
- Setelah POST berhasil diproses, server tidak langsung menampilkan HTML.
- Server mengirim respons redirect ke browser agar browser melakukan permintaan GET baru.
- Pola ini mencegah pengiriman ulang formulir saat halaman di-refresh.

## F.2 Mengalihkan POST ke GET

pemeriksaan: 
- setelah `mysqli_stmt_close($stmt);`, ditambahkan `header("Location: index.php#contact");` dan `exit;`.
- Redirect berada di akhir blok `if ($_SERVER['REQUEST_METHOD'] === 'POST')`.
- Browser diarahkan kembali ke `index.php#contact` dalam mode GET, sehingga refresh tidak mengulangi INSERT.

## F.3 Menggunakan Session untuk Flash Message

pemeriksaan:
- Pesan sukses disimpan ke `$_SESSION["status_vaidasi"]` setelah INSERT berhasil.
- pesan gagal  disimpan ke `$_SESSION["form_errors"]` dan input lama disimpan ke `$_SESSION["old_input"]` jika INSERT gagal.
- pada permintaa GET, nilai session dibaca ke variabel `$statusValidasi` dan `$errors`, lalu di-`unset` agar pesan hanya tampil sekali.
- pesan ditampilkan di atas formulir dengan class `form-feedback-success` / `form-feedback-error`.

## F.4 Mempertahankan Input Lama (Old Input)

pemeriksaan:
- Input yang gagal validasi / gagal simpan disimpan ke `$_SESSION["old_input]`.
- pada permintaan GET, nilai dibaca ke `$oldInput` lalu session di-`unset`.
- Nilai `$oldInput` ditampilkan kembali di atribut `value` formulir dengan `htmlspecialchars()` agar pengguna tidak perlu mengetik ulang.
- jika simpan berhasil, `old_input` dihapus dari session.

## F.5 Mengamankan Tampilan Nilai Masukan Menggunakan htmlspecialchars()

pemeriksaan:
- Nilai `old_input` ditampilkan dengan `htmlspecialchars($oldInput["nama] ?? "", ENT_QUOTES, "UTF-8")`.
- pesan sukses dan pesan error ditampilkan melalui fungsi `bersihkan()` di `fungsi.php` dari P11.
- Fungsi `bersihkan()` menggunakan `htmlspecialchars(..., ENT_QUOTES, "UTF-8")` agar input tidak dieksekusi sebagai HTML / skrip.

## Pertemuan 12 - PRG, Flash Message, dan Old Input

1. Penerapan PRG: Setelah form POST berhasil, server melakukan `header("Location: index.php#contact")` lalu `exit`, jadi refresh tidak mengirim ulang data.
2. Flash Message:** Pesan berhasil disimpan di `$_SESSION['pesanBerhasil']`, ditampilkan sekali di `index.php`, lalu di-`unset`.
3. Old Input Value:** Jika validasi / simpan gagal, nilai lama dikembalikan ke form lewat `$_SESSION['old_input']` agar tidak hilang.
4. Hasil Pengujian:
   - PRG: Berhasil, refresh tidak duplikat data.
   - Pesan Keberhasilan: Muncul kotak hijau "Data berhasil disimpan ke database."
   - Pesan Kesalahan: Muncul pesan merah validasi JS/PHP.
   - Pemulihan Nilai: Input lama tetap tampil saat gagal.
