<?php
// Memulai session untuk menyimpan status login admin
session_start();

// Konfigurasi database
$host = "localhost";
$user = "root";     // Default user XAMPP/Laragon
$pass = "";         // Default password kosong
$db   = "db_kampus";

// Melakukan koneksi ke MySQL
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek jika koneksi gagal
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Fungsi bantuan untuk mencegah akses halaman tanpa login
function cek_login() {
    if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] != true) {
        header("Location: ../login.php");
        exit;
    }
}
?>