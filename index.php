<?php
require 'config/koneksi.php';

// Cek login manual karena file ini berada di root folder (bukan di dalam folder pages/)
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] != true) {
    header("Location: login.php");
    exit;
}

// Menghitung total data untuk ditampilkan di kartu statistik
$jml_mhs      = mysqli_num_rows(mysqli_query($conn, "SELECT id_mhs FROM mahasiswa"));
$jml_prodi    = mysqli_num_rows(mysqli_query($conn, "SELECT id_prodi FROM prodi"));
$jml_fakultas = mysqli_num_rows(mysqli_query($conn, "SELECT id_fakultas FROM fakultas"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Manajemen Kampus</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Menu Navigasi -->
    <div class="navbar">
        <h3>🎓 Sistem Akademik</h3>
        <div>
            <a href="index.php" class="active">Dashboard</a>
            <a href="pages/mahasiswa.php">Data Mahasiswa</a>
            <a href="pages/akademik.php">Fakultas & Prodi</a>
            <a href="logout.php" style="background:#ef4444;">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Selamat Datang, Admin!</h2>
            <p>Gunakan menu di atas untuk mengelola data Fakultas, Program Studi (S1/S2), dan Data Mahasiswa.</p>
        </div>

        <!-- Kartu Statistik -->
        <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:20px;">
            <div class="card" style="text-align:center;">
                <h1 style="font-size:40px; color:#2563eb;"><?= $jml_mhs; ?></h1>
                <p>Total Mahasiswa</p>
            </div>
            <div class="card" style="text-align:center;">
                <h1 style="font-size:40px; color:#0284c7;"><?= $jml_prodi; ?></h1>
                <p>Program Studi (S1 & S2)</p>
            </div>
            <div class="card" style="text-align:center;">
                <h1 style="font-size:40px; color:#1e3a8a;"><?= $jml_fakultas; ?></h1>
                <p>Total Fakultas</p>
            </div>
        </div>
    </div>

</body>
</html>