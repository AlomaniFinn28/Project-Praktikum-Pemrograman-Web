<?php
// Menghapus semua data sesi login dan mengembalikan ke halaman login
session_start();
session_destroy();
header("Location: login.php");
exit;
?>