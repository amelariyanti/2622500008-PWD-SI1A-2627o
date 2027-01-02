<?php
const NAMA_MATA_KULIAH = "Pemrograman Web Dinamis";
const Profil_Github = "https://github.com/2622500008";

session_start(); # P12
require_once("fungsi.php");
require_once("koneksi.php"); # P12

// P11: Mengambil data kontak dari basis data menggunakan operasi READ.
$sql = "SELECT * FROM tbl_kontak_2622500008";
$hasil = mysqli_query($koneksi, $sql);

// P11: Memeriksa keberhasilan kueri SELECT.
if (!$hasil) {
    die("kueri  gagal dijalankan: " . mysqli_error($koneksi));
}

// P11: Mengambil hasil kueri sebagai larik assosiatif.
$dataKontak = []; 
while ($baris = mysqli_fetch_assoc($hasil)){
    $dataKontak[] = $baris; 
}

// P13: Menerima dan memvalidasi ID record melalui GET.
$pesanEdit = "";
$dataEdit = null;
$idInput = "";

if (isset($_GET["id"])) {
    // Memastikan parameter ID berupa teks.
    $idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";
}
    
    // Memvalidasi ID sebagai bilangan bulat positif.
    $idValid = filter_var(
        $idInput,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    // menangani ID tidak valid atau tidak ditemukan.

    if ($idValid === false) {
        $pesanEdit = "ID data tidak valid.";
    } else {
        // P13: Mengambil satu record berdasarkan ID.
        $sqlEdit = "SELECT * FROM tbl_kontak_2622500008 WHERE id = ?";

        $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

        if (!$stmtEdit) {
            $pesanEdit = "Kueri pengambilan data gagal disiapkan.";
        } else {
            // Pengikatan parameter dan eksekusi statement.
            mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

            if (!mysqli_stmt_execute($stmtEdit)) {
                $pesanEdit = "Kueri pengambilan data gagal dijalankan.";
            } else {
                $hasilEdit = mysqli_stmt_get_result($stmtEdit);
            }
                if ($hasilEdit === false) {
                    $pesanEdit = "Hasil pengambilan data gagal dibaca.";
                } else {
                    // Mengambil dan memeriksa record.
                    $dataEdit = mysqli_fetch_assoc($hasilEdit);

                    if ($dataEdit === null) {
                        $pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
                    } else {
                        $pesanEdit = "Data berhasil ditemukan.";
                    }

                    mysqli_free_result($hasilEdit);
                }
            }
            if ($stmtEdit) {

            // Menutup statement setelah seluruh pemeriksaan selesai.
                mysqli_stmt_close($stmtEdit);
            }
        }
    // p12/p14: Memproses formulir tambah dan edit.
$errors = [];
$oldInput = [];


// P9: Memproses data formulir dan menyimpannya ke dalam session.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

// P14
$aksiForm = is_string($_POST["aksi"] ?? null) 
? $_POST["aksi"] : ""; 
$idUpdate = null;

// P14: Memastikan aksi formulir sesuai dengan operasi yang diizinkan.
if (!in_array($aksiForm, ["tambah", "update"], true)) {
    $_SESSION["form_errors"] = ["Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."];
    $_SESSION["blokir_form"] = true;
    header("Location: index.php#contact");
    exit;
}

// P14: Memvalidasi primary key sebelum  proses UPDATE.

if ($aksiForm === "update") {
    $idInput = is_string($_POST["id"] ?? null)
        ? trim($_POST["id"]) : "";

    $idUpdate = filter_var(
        $idInput,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if ($idUpdate === false) {
        $_SESSION["form_errors"] = [
            "ID data tidak valid. Perubahan tidak dapat disimpan."
        ];
        $_SESSION["old_input"] = [];
        $_SESSION["blokir_form"] = true;
        header("Location: index.php#contact");
        exit;
    }
}


 // === semua pemrosesan form ada Di Dalam blok ini ===

    // Mengambil data teks dari formulir.
    $nama = is_string($_POST["nama"] ?? null)
        ? trim($_POST["nama"])
        : "";

    $email = is_string($_POST["email"] ?? null)
        ? trim($_POST["email"])
        : "";

    $semesterForm = is_string($_POST["semester"] ?? null)
        ? trim($_POST["semester"])
        : "";

    $tanggal = is_string($_POST["tanggal"] ?? null)
        ? trim($_POST["tanggal"])
        : "";

    $jenisPesan = is_string($_POST["jenis_pesan"] ?? null)
        ? trim($_POST["jenis_pesan"])
        : "";

    $prodi = is_string($_POST["prodi"] ?? null)
        ? trim($_POST["prodi"])
        : "";

    $pesan = is_string($_POST["pesan"] ?? null)
        ? trim($_POST["pesan"])
        : "";

    // Mengambil data checkbox.
    $minatInput = $_POST["minat"] ?? [];
    $minatValid = [];
    
    if (is_array($minatInput)) {
        foreach ($minatInput as $pilihan) {
            if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
                $minatValid[] = $pilihan;
            }
        }
    }
$minatValid = array_values(array_unique($minatValid));

// Validasi sisi peladen (diperbarui di P14).
if (strlen($nama) < 3 || strlen($nama) > 50) $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Alamat email tidak valid.";

$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);

if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) $errors[] = "Semester harus berupa angka 1 sampai 14.";

$tanggalValid = false;

if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
  $bagianTanggal = explode("-", $tanggal);
  $tanggalValid = checkdate((int) $bagianTanggal[1], (int) $bagianTanggal[2], (int) $bagianTanggal[0]);
}

if (!$tanggalValid) $errors[] = "Tanggal kunjungan tidak valid.";
if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) $errors[] = "Jenis pesan tidak valid.";
if (count($minatValid) === 0) $errors[] = "Pilih minimal satu topik yang diminati.";
if (!in_array($prodi, ["SI", "TI"], true)) $errors[] = "Program studi tidak valid.";
if ($pesan === "" || strlen($pesan) > 300) $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";

    // Menyimpan input untuk ditampilkan kembali jika validasi gagal.
    $oldInput = [
        "nama"        => $nama,
        "email"       => $email,
        "semester"    => $semesterForm,
        "tanggal"     => $tanggal,
        "jenis_pesan" => $jenisPesan,
        "minat"       => $minatValid,
        "prodi"       => $prodi,
        "pesan"       => $pesan,
    ];
    // Menyimpan semua data formulir ke dalam satu larik asosiatif di session.
    $_SESSION["form_data"] = $oldInput;

    
    if (count($errors) > 0) {
        
        // Menyimpan pesan kesalahan dan input lama ke session.
        $_SESSION["form_errors"] = $errors;
        $_SESSION["old_input"] = $oldInput;
        unset($_SESSION["status_validasi"]);

} elseif ($aksiForm === "update") {
    // Proses UPDATE dikembangkan pada bagian G.
  // Memastikan primary key valid benar-benar menunjuk record yang ada.
  $sqlCek = "SELECT id FROM tbl_kontak_2622500008 WHERE id = ?";
  $stmtCek = mysqli_prepare($koneksi, $sqlCek);
  $recordAda = false;

  if ($stmtCek) {
    mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);

    if (mysqli_stmt_execute($stmtCek)) {
      $hasilCek = mysqli_stmt_get_result($stmtCek);
      $recordAda = $hasilCek && mysqli_num_rows($hasilCek) === 1;

      if ($hasilCek) mysqli_free_result($hasilCek);
    }

    mysqli_stmt_close($stmtCek);
  }

  if (!$recordAda) {
    $_SESSION["form_errors"] = ["Data yang akan diubah atau tidak dapat diperiksa."];
    $_SESSION["old_input"] = $oldInput;

} else {
    // Menggabungkan pilihan minat menjadi satu teks.
    $minat = implode(", ", $minatValid);
    $sqlUpdate = "UPDATE tbl_kontak_2622500008 SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ? WHERE id = ?";

    $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);

    if ($stmtUpdate) {
        mysqli_stmt_bind_param(
            $stmtUpdate,
            "ssisssssi",
            $nama,
            $email,
            $semesterValid,
            $tanggal,
            $jenisPesan,
            $minat,
            $prodi,
            $pesan,
            $idUpdate
        );

    if (mysqli_stmt_execute($stmtUpdate)) {
        $_SESSION["status_validasi"] = "perubahan data berhasil disimpan.";
        unset($_SESSION["form_errors"], $_SESSION["old_input"]);
    } else {
        $_SESSION["form_errors"] = ["perubahan data gagal disimpan ke database."];
        $_SESSION["old_input"] = $oldInput;
    }

    mysqli_stmt_close($stmtUpdate);
    
    } else {
    $_SESSION["form_errors"] = ["kueri UPDATE gagal disiapkan."];
    $_SESSION["old_input"] = $oldInput;
}

}

} else {
    // Proses CREATE tetap dipertahankan.
    // kode INSERT dari P14 tetap berada di sini.

    $minat = implode(", ", $minatValid);
    $sqlInsert = "INSERT INTO tbl_kontak_2622500008 
                (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sqlInsert);
    

    if ($stmt) {
         // Mengikat nilai ke parameter kueri.
         mysqli_stmt_bind_param(
            $stmt,
            "ssisssss",
            $nama,
            $email,
            $semesterValid,
            $tanggal,
            $jenisPesan,
            $minat,
            $prodi,
            $pesan
            );
        
        // Menjalankan kueri INSERT.
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION["status_validasi"] = "Data kontak berhasil disimpan ke database.";

            unset($_SESSION["form_errors"]);
            unset($_SESSION["old_input"]);
        } else {
            $_SESSION["form_errors"] = ["Data kontak gagal disimpan ke database."];
            $_SESSION["old_input"] = $oldInput;
           
        }

        mysqli_stmt_close($stmt); 

        } else {
            $_SESSION["form_errors"] = [
            "Kueri penyimpanan data gagal disiapkan."
            ];

            $_SESSION["old_input"] = $oldInput;
        }
}

// P14: PRG; pertahankan konteks edit jika proses update gagal.
$updateGagal = ($aksiForm === "update" && count($_SESSION["form_errors"] ?? []) > 0);

$tujuan = $updateGagal
    ? "index.php?id=" . $idUpdate . "#contact"
    : "index.php#contact";
    
    header("Location: " . $tujuan);
    exit;
}

// P12: Mengambil pesan sementara dari session setelah direct.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? '';
$oldInput = $_SESSION["old_input"] ?? [];
// P14
$hasilOutput = $_SESSION["hasil_output"] ?? '';
$blokirForm = $_SESSION["blokir_form"] ?? false;

// Menghapus data sementara agar hanya ditampilkan satu kali.
unset($_SESSION["form_errors"]);
unset($_SESSION["status_validasi"]);
unset($_SESSION["old_input"]);
// P14
unset($_SESSION["blokir_form"]);

// P13: menentukan mode formulir dan status record.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

// Mengubah data minat data minat dari database menjadi menjadi larik.
$minatForm = $recordDitemukan
   ? array_map('trim', explode(",", $dataEdit["minat"]))
   : ($oldInput["minat"] ?? []);
$nilaiForm = $recordDitemukan ? $dataEdit : $oldInput;

// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "2622500008";
$namaMahasiswa = "Amel ariyanti";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 4.00;
$statusAktif = true;
$catatanTambahan = null;

// Bagian 2: Operator
$batasSemester = 7;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
    $keteranganSemester = "Semester menengah";
} else {
    $keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

// Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
    case "SI":
        $fokusProgramStudi = "Sistem informasi dan proses bisnis";
        break;
    case "TI":
        $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
        break;
    default:
        $fokusProgramStudi = "Belum ditentukan";
}

// P9: Larik terindeks
$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];

// Pesan kesalahan
$pesanKesalahan = $pesanKesalahan ?? '';

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil mahasiswa</title>
    <link rel="stylesheet" href="style.css" >
</head>

<body>

    <header>
        <div class="header-top">
            <h1>Profil Mahasiswa</h1>

            <button
                class="nav-toggle"
                id="navToggle"
                type="button"
                aria-label="Buka Navigasi"
                aria-controls="navMenu"
                aria-expanded="false">
                &#9776;
            </button>
        </div>

        <nav>
            <ul id="navMenu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <section id="home">
            <h2>Selamat Datang</h2>

            <p>
                Halo, saya <?=
                htmlspecialchars($namaMahasiswa); ?>.
                Saya sedang mempelajari matakuliah
                <strong><?= htmlspecialchars(NAMA_MATA_KULIAH); ?></strong>
                pada tahun akademik <?= htmlspecialchars($tahunAkademik); ?>.
            </p>

            <img src="../foto.jpeg"
          alt="Foto Profil Amel Ariyanti"
          width="200" /> 
        </section>

        <section id="about">
            <h2>Tentang Saya</h2>

            <article>
                <h3>Profil Singkat</h3>

                <p>Program Studi: <?php echo htmlspecialchars($namaProdi) . " (" . htmlspecialchars($programStudi) . ")"; ?></p>
                <p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
                <p>Status Mahasiswa <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
                <p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
                <p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
                <p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
                <p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
                <p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>

                <h3>Target Belajar (pengulangan for)</h3>

                <ol>
                    <?php
                    for ($i = 1; $i <= 5; $i++) {
                        echo "<li>Target belajar ke-" . $i . ": ";

                        switch ($i) {
                            case 1:
                                echo "Memahami sintaks dasar PHP.";
                                break;
                            case 2:
                                echo "Menggunakan variabel dan konstanta.";
                                break;
                            case 3:
                                echo "Menerapkan operator dan percabangan.";
                                break;
                            case 4:
                                echo "Menggunakan perulangan for dan while.";
                                break;
                            default:
                                echo "Belum dipetakan";
                                break;
                        }

                        echo "</li>";
                    }
                    ?>
                </ol>

                <!-- P9: contoh penggunaan array terindeks -->
                <h3>Teknologi Web yang Dipelajari</h3>

                <p>
                    Teknologi pertama yang dipelajari:
                    <?= bersihkan($teknologiWeb[0]); ?>
                </p>

                <p>Daftar teknologi yang dipelajari:</p>

                <ul>
                    <?php foreach ($teknologiWeb as $teknologi): ?>
                        <li><?= bersihkan($teknologi); ?></li>
                    <?php endforeach; ?>
                </ul>

                <h3>Semester (Perulangan while):</h3>

                <ol>
                    <?php
                    $nomorSemester = 1;

                    while ($nomorSemester <= 3) {
                        echo "<li>Semester " . $nomorSemester . "</li>";
                        $nomorSemester++;
                    }
                    ?>
                </ol>

            </article>
        </section>

        <section id="contact">
            <h2>Kontak</h2>
        <p>
            Kunjungi
            <a target="_blank" href="https://github.com/amelariyanti/2622500008-PWD-SI1A-2627o">profil GitHub saya</a>
            </p>

            <?php if ($statusValidasi !== ''): ?>
            <p class="form-feedback-success"><?= bersihkan($statusValidasi); ?></p>
            <?php endif; ?>

            <?php if (count($errors) > 0): ?>
                <ul class="form-feedback-error">
                    <?php foreach ($errors as $error): ?>
                        <li><?= bersihkan($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php elseif ($statusValidasi !== ""): ?>
            <p class="form-feedback-success">
                <?= bersihkan($statusValidasi); ?>
            </p>
            <?php endif; ?>

           <form id="contactForm" class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
                <?= !$modeEdit ? 'data-validation="contact"' : '' ?> 
                action="index.php" method="post" novalidate>
                
            <?php if ($modeEdit && $recordDitemukan): ?>
                <input type="hidden" name="aksi" value="update" />
                <input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>" />
            <?php elseif (!$modeEdit): ?>
                <input type="hidden" name="aksi" value="tambah" />
            <?php endif; ?>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label><br />

                    <input
                        class="input-form"
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        minlength="3"
                        maxlength="50"
                        value="<?= bersihkan($nilaiForm["nama"] ?? ""); ?>"
                        required />
                </div>

                <div class="form-group">
                    <label for="email">Email</label><br />

                    <input
                        class="input-form"
                        type="email"
                        id="email"
                        name="email"
                        placeholder="2622500008@mahasiswa.atmaluhur.ac.id"
                        value="<?= bersihkan($nilaiForm["email"] ?? ""); ?>"
                        required />
                </div>

                <div class="form-group">
                    <label for="semester">Semester</label><br />

                    <input
                        class="input-form"
                        type="number"
                        id="semester"
                        name="semester"
                        min="1"
                        max="14"
                        value="<?= bersihkan($nilaiForm["semester"] ?? ""); ?>"
                        required />
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal Kunjungan</label><br />

                    <input
                        class="input-form"
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="<?= bersihkan($nilaiForm["tanggal"] ?? ""); ?>"
                        required />
                </div>

                <div class="form-group">
                    <p>Jenis Pesan</p>

                    <input type="radio" 
                            id="pertanyaan" 
                            name="jenis_pesan" 
                            value="pertanyaan" required
                            <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : "" ?> />
                    <label for="pertanyaan">Pertanyaan</label>
                          
                    <input type="radio" id="saran" name="jenis_pesan" value="saran" 
                    <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : "" ?> />
                    <label for="saran">Saran</label>
                </div>

                
                <div class="form-group">
                    <p>Topik yang Diminati</p>

                    <input type="checkbox" id="minat-html" name="minat[]" value="HTML"
                     <?= in_array("HTML", $minatForm, true) ? "checked" : "" ?> />
                    <label for="minat-html">HTML</label>

                    <input type="checkbox" id="minat-css" name="minat[]" value="CSS"
                     <?= in_array("CSS", $minatForm, true) ? "checked" : "" ?> />
                    <label for="minat-css">CSS</label>
                </div>

                <div class="form-group">
                    <label for="prodi">Program Studi</label><br />

                    <select class="input-form" id="prodi" name="prodi" required>
                        <option value="">-- Pilih Program Studi --</option>
                        <option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : "" ?>>Sistem Informasi</option>
                        <option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : "" ?>>Teknik Informatika</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label><br />

                    <textarea
                        class="input-form"
                        id="pesan"
                        name="pesan"
                        maxlength="300"
                        placeholder="Tulis pesan Anda"
                        required><?= bersihkan($nilaiForm["pesan"] ?? "") ?></textarea>
                </div>

            <?php if ($modeEdit && $recordDitemukan): ?>
                <button type="submit">Simpan Perubahan</button>
                <a href="index.php#contact">Batal</a>
            <?php elseif (!$modeEdit): ?>
                <button type="submit">Kirim</button>
                <button type="reset">Batal</button>
                <?php endif; ?>

                 <p class="form-feedback" data-form-feedback aria-live="polite"></p> 
      </form>
      <?php if (isset($_GET["id"])): ?>
<p><?= bersihkan($pesanEdit); ?></p>
<?php endif; ?>

                

             <article id="hasilKontak" class="submission-result" aria-live="polite"> 
        <h3>Data Kontak dari Basis Data</h3> 
        <?php if (count($dataKontak) > 0): ?> 
          <!-- Perulangan foreach untuk menampilkan data kontak. --> 
          <?php foreach ($dataKontak as $data): ?> 
            <section> 
              <!-- Data kontak ditampilkan di sini. --> 
              <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p> 
              <p><a href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a></p>
              <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p> 
              <p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p> 
              <p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p> 
              <p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data["tanggal"]); ?></p> 
              <p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p> 
              <p><strong>Topik yang Diminati:</strong> <?= bersihkan($data["minat"]); ?></p> 
              <p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p> 
              <p><strong>Pesan:</strong> <?= nl2br(bersihkan($data["pesan"])); ?></p> 
            </section> 
          <?php endforeach; ?> 
        <?php else: ?> 
          <p>Belum ada data kontak yang tersimpan.</p> 
        <?php endif; ?> 
      </article> 
    </section>
    </main>

    <footer>
        <p>
            &copy; <?= date("Y"); ?>
            <?= bersihkan($namaMahasiswa); ?>
            [<?= bersihkan($nim); ?>]
        </p>
    </footer>

    <script src="script.js"></script>

</body>

</html>