<?php
// konfigurasi koneksi ke basis data MySQL.
$host = 'localhost';
$user = "root";
$password = "";
$database = "db_pwd_2622500008";

// Membuat koneksi PHP dengan MySQL menggunakan mysqli.
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = mysqli_connect($host, $user, $password, $database);

// memeriksa apakah koneksi berhasil atau gagal.
if (!$koneksi) {
    die("Koneksi ke basis data gagal");
}

//Mengatur charset koneksi ke UTF-8 mysqli_set_charset($koneksi, "utf8mb4");
