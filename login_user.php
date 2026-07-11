<?php
// login_user.php
session_start();
require_once 'koneksi.php';

// Redirect jika sudah login
if (isset($_SESSION['user_logged_in'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

// Membaca pesan sukses registrasi jika ada
if (isset($_SESSION['register_success'])) {
    $success = $_SESSION['register_success'];
    unset($_SESSION['register_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            
            header("Location: index.php");
            exit;
        } else {
            $error = "Email atau password salah!";
        }
    } else {
        $error = "Email dan password harus diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiMaKAN</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <style>
        .login-container {
            max-width: 400px;
            margin: 100px auto;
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
        .success-msg {
            color: green;
            margin-bottom: 15px;
            text-align: left;
            background-color: #e8f5e9;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 0.9rem;
            border-left: 4px solid green;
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
            <h2>Login Pengguna</h2>
            
            <?php if($error): ?>
                <div class="error-msg"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success-msg"><?= $success ?></div>
            <?php endif; ?>
            
            <form method="POST" class="admin-form">
                <div class="form-group" style="text-align: left;">
                    <label>Email</label>
                    <input type="email" name="email" class="search-input" style="border-radius: 4px; max-width: 100%; margin-top: 5px;" required>
                </div>
                <div class="form-group" style="text-align: left; margin-top: 15px;">
                    <label>Password</label>
                    <input type="password" name="password" class="search-input" style="border-radius: 4px; max-width: 100%; margin-top: 5px;" required>
                </div>
                <button type="submit" class="login-btn">Masuk</button>
            </form>
            
            <p class="link-text">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
            <p class="link-text" style="margin-top: 10px;"><a href="admin/login.php" style="color: #666; font-weight: normal; font-size: 0.85rem;">Login sebagai Admin</a></p>
        </div>
    </main>
</body>
</html>
