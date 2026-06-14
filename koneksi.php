<?php
// Pengaturan koneksi database
$host       = "localhost";
$user       = "root";         // Username bawaan XAMPP
$password   = "";             // Password bawaan XAMPP (kosong)
$database   = "db_sayur_balap"; // Nama database yang barusan lu bikin

// Perintah untuk menyambungkan ke MySQL
$koneksi = mysqli_connect($host, $user, $password, $database);

// Ngecek apakah koneksi berhasil atau gagal
if (!$koneksi) {
    die("Waduh, koneksi database gagal bre: " . mysqli_connect_error());
} else {
    //echo "Mantap! Koneksi ke database Sayur Balap berhasil, bre!";
}
?>