<?php
// config.php

$host = 'localhost';
$db_name = 'simakan';
$username = 'root'; // Sesuaikan jika menggunakan user db lain
$password = ''; // Sesuaikan jika ada password db

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}
?>
