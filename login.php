<?php
require 'config/koneksi.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['status_login']) && $_SESSION['status_login'] == true) {
    header("Location: index.php");
    exit;
}

$error = "";

// Proses saat tombol Login ditekan
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek kecocokan username dan password di database
    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['status_login'] = true;
        $_SESSION['admin_name']   = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - SIAKAD Sederhana</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh;">

    <div class="card" style="width: 380px;">
        <h2 style="text-align:center;">Login Admin Kampus</h2>
        <p style="text-align:center; color:#64748b; margin-bottom:20px; font-size:14px;">
            User: <b>admin</b> | Pass: <b>12345678</b>
        </p>

        <!-- Menampilkan pesan error jika gagal login -->
        <?php if ($error != "") : ?>
            <div style="background:#fee2e2; color:#b91c1c; padding:10px; border-radius:5px; margin-bottom:15px; text-align:center;">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
            </div>
            <button type="submit" name="login" class="btn btn-primary" style="width:100%;">Masuk Sistem</button>
        </form>
    </div>

</body>
</html>