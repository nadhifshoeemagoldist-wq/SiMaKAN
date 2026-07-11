<?php
// register.php
session_start();
require_once 'koneksi.php';

// Redirect jika sudah login
if (isset($_SESSION['user_logged_in'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!empty($nama) && !empty($email) && !empty($password)) {
        if ($password !== $confirm_password) {
            $error = "Konfirmasi password tidak cocok!";
        } else {
            // Cek apakah email sudah terdaftar
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                $error = "Email sudah terdaftar!";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                try {
                    $insertStmt = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (:nama, :email, :password)");
                    $insertStmt->bindParam(':nama', $nama);
                    $insertStmt->bindParam(':email', $email);
                    $insertStmt->bindParam(':password', $hashed_password);
                    $insertStmt->execute();

                    $_SESSION['register_success'] = "Registrasi berhasil! Silakan login.";
                    header("Location: login_user.php");
                    exit;
                } catch (PDOException $e) {
                    $error = "Gagal melakukan registrasi: " . $e->getMessage();
                }
            }
        }
    } else {
        $error = "Semua kolom harus diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SiMaKAN</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <style>
        .login-container {
            max-width: 450px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            text-align: center;
        }
        .login-container h2 {
            margin-bottom: 20px;
            color: var(--primary-color);
        }
        .login-btn {
            width: 100%;
            background-color: var(--primary-color);
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 15px;
            font-weight: 600;
            transition: var(--transition);
        }
        .login-btn:hover {
            background-color: var(--primary-dark);
        }
        .error-msg {
            color: red;
            margin-bottom: 15px;
            text-align: left;
            background-color: #ffebee;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 0.9rem;
            border-left: 4px solid red;
        }
        .link-text {
            margin-top: 15px;
            font-size: 0.9rem;
        }
        .link-text a {
            color: var(--primary-color);
            font-weight: 600;
        }
        .link-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    
    <header>
        <div class="container navbar">
            <div class="logo">
                <a href="index.php"><h1>SiMaKAN</h1></a>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="favorit.php">Makanan Favorit</a></li>
            </ul>
        </div>
    </header>

    <main class="container">
        <div class="login-container">
            <h2>Daftar Akun Pengguna</h2>
            
            <?php if($error): ?>
                <div class="error-msg"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST" class="admin-form">
                <div class="form-group" style="text-align: left;">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="search-input" style="border-radius: 4px; max-width: 100%; margin-top: 5px;" required>
                </div>
                <div class="form-group" style="text-align: left; margin-top: 12px;">
                    <label>Email</label>
                    <input type="email" name="email" class="search-input" style="border-radius: 4px; max-width: 100%; margin-top: 5px;" required>
                </div>
                <div class="form-group" style="text-align: left; margin-top: 12px;">
                    <label>Password</label>
                    <input type="password" name="password" class="search-input" style="border-radius: 4px; max-width: 100%; margin-top: 5px;" required>
                </div>
                <div class="form-group" style="text-align: left; margin-top: 12px;">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" class="search-input" style="border-radius: 4px; max-width: 100%; margin-top: 5px;" required>
                </div>
                <button type="submit" class="login-btn">Daftar Sekarang</button>
            </form>
            
            <p class="link-text">Sudah punya akun? <a href="login_user.php">Login di sini</a></p>
        </div>
    </main>
</body>
</html>
