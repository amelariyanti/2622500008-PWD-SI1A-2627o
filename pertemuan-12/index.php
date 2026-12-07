<?php
session_start(); #P12
$pesanSukses = $_SESSION["pesanSukses"] ?? '';
unset($_SESSION["pesanSukses"]);
$pesanError = $_SESSION["pesan_error"] ?? '';
unset($_SESSION["pesan_error"]);

require_once ("fungsi.php"); #Penggunaan require_once() memastikan berkas tersebut tersedia dan tidak di muat berulang kali.
#P11
require_once ("koneksi.php");

// P12: Mengambil dan memvalidasi data formulir.
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    //mengambil data teks dari formulir.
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
// Validasi nama.
if (strlen($nama) < 3 || strlen($nama) > 50) {
    $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
}

// Validasi email.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Alamat email tidak valid.";
}

// Validasi semester.
$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);

if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
    $errors[] = "Semester harus berupa angka 1 sampai 14.";
}

// Validasi tanggal.
    $tanggalValid = false;

if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $bagianTanggal = explode("-", $tanggal);
        
    $tanggalValid = checkdate(
        (int) $bagianTanggal[1],
        (int) $bagianTanggal[2],
        (int) $bagianTanggal[0]
    );
}

if (!$tanggalValid) {
    $errors[] = "Tanggal kunjungan tidak valid.";
}

// Validasi jenis pesan.
if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
    $errors[] = "Jenis pesan tidak valid.";
}
// Validasi program studi.
if (!in_array($prodi, ["SI", "TI"], true)) {
    $errors[] = "Program studi tidak valid.";
}

// Validasi pesan.
if ($pesan === "" || strlen($pesan) > 300) {
    $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
}

// Mengambil data checbox.
$minatInput = $_POST["minat"] ?? [];
$minatValid = [];

if (is_array($minatInput)) {
    foreach ($minatInput as $pilihan) {
        if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
            $minatValid[] = $pilihan;
        }
    }
}
// validasi topik yang diminati.
if (count($minatValid) === 0) {
    $errors[] = "pilih minimal satu topik yang diminati.";
}

} // <- penutup if POST


//P11: Mengambil data kontak dari basis data menggunakan operasi READ.
$sql = "SELECT * FROM tbl_kontak_2622500008";
$hasil = mysqli_query($koneksi, $sql);

//P11: memeriksa keberhasilan kueri SELECT.
if (!$hasil) {
    die("Kueri SELECT gagal dijalankan.");
}


// P11: mengambil hasil kueri sebagai larik asosiatif.
$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
    $dataKontak[] = $baris;
}


// P7: penggunaan POST 
if (isset($_POST['nama'])) {
    $nama = $_POST['nama'] ?? '';
}

// F.5: Normalisasi data masukan
$id = trim((string) ($_POST["id"] ?? ''));
$nama = trim((string) ($_POST["nama"] ?? ''));
$email = trim((string) ($_POST["email"] ?? ''));
$semesterForm = trim((string) ($_POST["semester"] ?? ''));
$jenisPesan = trim((string) ($_POST["jenis_pesan"] ?? ''));
$prodi = trim((string) ($_POST["prodi"] ?? ''));
$pesan = trim((string) ($_POST["pesan"] ?? ''));
$tanggal = trim((string) ($_POST["tanggal"] ?? ''));
$minat = $_POST['minat'] ?? [];
$pesanKesalahan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

//F.2: Memeriksa kelengkapan data

    if (trim($nama ?? '') === '') {
        $pesanKesalahan .= 'Nama lengkap wajib diisi. ';
    }
    if (trim($email) === '') {
            $pesanKesalahan .= 'Email wajib diisi. ';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesanKesalahan .= 'Format email tidak valid. ';
    }

    // diluar if email, sejajar:
    if (trim($semesterForm) === '') {
        $pesanKesalahan .= 'Semester wajib diisi. ';
    }
    if (trim($tanggal) === '') {
        $pesanKesalahan .= 'Tanggal kunjungan wajib diisi. ';
    }
    if ($jenisPesan === '') {
        $pesanKesalahan .= 'Jenis pesan wajib dipilih. ';
    }
    if ($prodi === '') {
        $pesanKesalahan .= 'Program studi wajib dipilih. ';
    }
    if (trim($pesan) === '') {
        $pesanKesalahan .= 'Pesan wajib diisi. ';
    }
    if (empty($minat)) {
        $pesanKesalahan .= 'Minat wajib dipilih minimal satu. ';
    }
    if (trim($semesterForm) !== '') {
        $semesterValid = filter_var(
            $semesterForm,
            FILTER_VALIDATE_INT
        );
    if (
        $semesterValid === false ||
        $semesterValid < 1 ||
        $semesterValid > 14
    ) {
        $pesanKesalahan .= 'Semester harus berupa bilangan bulat antara 1 dan 14. ';
        }
    }
    
    }
    


// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "2622500008";
$namaMahasiswa = "Amel Ariyanti";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 4.00;
$statusAktif = true;
$catatanTambahan = null;
// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";
define ("NAMA_MATA_KULIAH", "Pemrograman Web Dasar");
define ("PROFIL_GITHUB", "2622500008-source");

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
        $fokusProgramStudi = "Sistem Informasi dan proses bisnis";
        break;
        case "TI":
            $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
            break;
            default:
            $fokusProgramStudi = "Belum ditemukan";
}

// P7 
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
  $_SESSION['pesanKesalahan'] = $pesanKesalahan; 
 
  $_SESSION['nama'] = $nama; 
  $_SESSION['email'] = $email; 
  $_SESSION['semester'] = $semesterForm; 
  $_SESSION['tanggal'] = $tanggal; 
  $_SESSION['jenis_pesan'] = $jenisPesan; 
  $_SESSION['prodi'] = $prodi; 
  $_SESSION['minat'] = $minat; 
  $_SESSION['pesan'] = $pesan; 
 
     if ($pesanKesalahan === '') {
        $minatSimpan = implode(",", $minatValid);
        $semesterSimpan = (int) $semesterForm;

        $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_kontak_2622500008 (nama, email, semester, tanggal, jenis_pesan, prodi, minat, pesan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssisssss", $nama, $email, $semesterSimpan, $tanggal, $jenisPesan, $prodi, $minatSimpan, $pesan);
       if (mysqli_stmt_execute($stmt)){
            $_SESSION["status_validasi"] = "Data berhasil disimpan ke database.";
            $_SESSION["pesanBerhasil"] = $_SESSION["status_validasi"];

            unset($_SESSION["form_error"]);
            unset($_SESSION["old_input"]);
        } else {
            $_SESSION["form_errors"] = [
                "Data gagal disimpan ke database."
            ];
            $_SESSION["old_input"] = $oldInput;
            unset($_SESSION["status_validasi"]);
        }
        mysqli_stmt_close($stmt);
}

// mengarahkan kembali browser ke halaman GET
  header("Location: index.php#contact"); 
  exit; 
}

$pesanKesalahan = $_SESSION['pesanKesalahan'] ?? '';

$nama = $_SESSION['nama'] ?? '';
$email = $_SESSION['email'] ?? '';
$semesterForm = $_SESSION['semester'] ?? '';
$tanggal = $_SESSION['tanggal'] ?? date("Y-m-d");
$jenisPesan = $_SESSION['jenis_pesan'] ?? '';
$prodi = $_SESSION['prodi'] ?? '';
$minat = $_SESSION['minat'] ?? [];
$pesan = $_SESSION['pesan'] ?? '';
?> 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Struktur utama halaman P2 menggunakan elemen semantik HTML5 -->
    <header>
        <div class="header-top">
        <h1>Profil Mahasiswa</h1>

        <button
            class="nav-toggle"
            id="navToggle"
            type="button"
            aria-label="Buka navigasi"
            aria-controls="navMenu"
            aria-expanded="false">
        &#9776;
        </button>
        </div>
        <nav id="navMenu">
            <ul>
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section id="home">
            <h2>Selamat Datang</h2>
            <p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah 
            PWD <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik;
            ?>.</p>
           
           <img
          src="../foto.jpeg"
          alt="Foto Profil Amel Ariyanti"
          width="200" />
        </section>

        <section id="about">
            <h2>Tentang saya</h2>
            <article>
                <h3>Profil Singkat</h3>
                <p>Program Studi: <?php echo $namaProdi . "(" . $programStudi . ")"; ?></p>
                <p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
                <p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak Aktif"; ?></p>
                <p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
                <p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
                <p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
                <p>IPK: <?php echo number_format($ipk, 2, ', ', '.'); ?></p>
                <p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan;?></p>
                <section id="about">
                    <h2>Tentang Saya</h2>
                </section>
                <p>Saya Mahasiswa Program Studi Sistem Informasi</p>

                <h3>Target Belajar</h3>
                <ol>
                    <?php
                    // Perulangan for tanpa array; materi larik dibahas pada P9.
                    for ($i = 1; $i <= 5; $i++) {
                        echo "<li>Target belajar ke-" . $i .": ";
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

                <!--
                <h3>Semester (Perulangan while):</h3>
                        <ol>
                            <?php
                            $nomorSemester = 1;
                            while ($nomorSemester <=3) {
                                echo "<li>Semester " . $nomorSemester . "</li>";
                                $nomorSemester++; //operator penugasan
                            }
                            ?>
                        </ol>
            </article>
        </section>

        <section id="contact">
            <h2>Kontak</h2>
        <?php if ($pesanKesalahan !== ''): ?> 
            <p class="form-feedback-error"> 
                <?= htmlspecialchars($pesanKesalahan, ENT_QUOTES, 'UTF-8') ?> 
            </p>
        <?php endif; ?> 
            <p>
                Kunjungi 
               <a 
                target="_blank"
                 rel="noopener noreferrer"
                href="https://github.com/amelariyanti/2622500008-PWD-SI1A-2627o">profil GitHub saya</a>.
            </p>

    <form id="contactForm" action="index.php" method="post" novalidate>
        <?php if (!empty($_SESSION['pesanBerhasil'])): ?>
            <p class="form-feedback-success">
                <?= htmlspecialchars($_SESSION['pesanBerhasil'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php unset($_SESSION['pesanBerhasil']); ?>
        <?php endif; ?>

        <?php if ($pesanKesalahan !== ''): ?>
        <p class="form-feedback-error">
            <?= htmlspecialchars($pesanKesalahan, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <?php
        unset(
                $_SESSION['pesanKesalahan']
            );
            ?>
        <?php endif; ?>

        <p id="formFeedback" aria-live="polite"></p>
        <div class="form-group">
            <label for="nama">Nama Lengkap</label><br>

            <input
                class="input-form"
                type="text"
                id="nama"
                name="nama"
                placeholder="Masukan nama lengkap"
                minlength="3"
                maxlength="50"
                required>
        </div>

        <div class="form-group">
            <label for="email">Email</label><br>
            <input class="input-form"
            type="email"
            id="email"
            name="email"
            placeholder="nama@email.com"
            required>
        </div>

       <div class="form-group">
            <label for="semester">Semester</label><br>
            <input class="input-form"
            type="number"
            id="semester"
            name="semester"
            min="1"
            max="14"
            required>
        </div>
        
        <div class="form-group">
            <label for="tanggal">Tanggal Kunjungan</label><br>
            <input class="input-form"
            type="date"
            id="tanggal"
            name="tanggal"
            required>
        </div>

        <div class="form-group">
            <p>Jenis Pesan</p>
            <input type="radio" id="pertanyaan" name="jenis_pesan"
                value="pertanyaan" required>
            <label for="pertanyaan">Pertanyaan</label>
            <input type="radio" id="saran" name="jenis_pesan" 
                value="saran">
            <label for="saran">Saran</label>
        </div>
        
        <div class="form-group">
            <p>Topik yang Diminati</p>
            <input type="checkbox" id="minat-html" name="minat[]" value="HTML">
            <label for="minat-html">HTML</label>
            <input type="checkbox" id="minat-css" name="minat[]" value="CSS">
            <label for="minat-css">CSS</label>
        </div>

        <div class="form-group">
            <label for="prodi">Program Studi</label><br>
            <select class="input-form" id="prodi" name="prodi" required>
                <option value="">-- Pilih Program Studi --</option>
                <option value="SI">Sistem Informasi</option>
                <option value="TI">Teknik Informatika</option>
                <option value="BD">Bisnis Digital</option>
            </select>
        </div>

        <div class="form-group">
            <label for="pesan">Pesan</label><br>
            <textarea class="input-form"
            id="pesan"
            name="pesan"
            maxlength="300"
            placeholder="Tulis pesan Anda"
            required></textarea>
        </div>

        <button type="submit">Kirim</button>
        <button type="reset">Batal</button>
        </form>

        <article id="hasilKontak" class="submission-result" aria-live="polite">
            <h3>Data kontak dari Basis Data</h3>
            <?php if (count($dataKontak) > 0): ?>
            <?php foreach ($dataKontak as $data): ?>
                <section>
                    <!-- Data kontak ditampilkan disini. -->
            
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
                    <p>Belum ada data kontak yang masuk.</p>
                    <?php endif; ?>
            </article>
            </section>
    </main>
    <footer>
        <p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>