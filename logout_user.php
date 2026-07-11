<?php
// logout_user.php
session_start();

// Unset session khusus pengguna biasa
unset($_SESSION['user_logged_in']);
unset($_SESSION['user_id']);
unset($_SESSION['user_nama']);

// Redirect ke halaman utama
header("Location: index.php");
exit;
?>
