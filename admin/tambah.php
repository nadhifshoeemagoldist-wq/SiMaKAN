<?php
// admin/tambah.php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $daerah = $_POST['daerah'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $bahan = $_POST['bahan'] ?? '';
    $cara_membuat = $_POST['cara_membuat'] ?? '';
    
    // Upload image handling
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../assets/images/';
        $fileName = time() . '_' . basename($_FILES['gambar']['name']);
        $uploadFile = $uploadDir . $fileName;
        
        $imageFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadFile)) {
                $gambar = $fileName;
            } else {
                $error = "Gagal mengupload gambar.";
            }
        } else {
            $error = "Format file tidak didukung.";
        }
    }

    if (empty($error)) {
        try {
            $query = "INSERT INTO makanan (nama, daerah, kategori, bahan, cara_membuat, gambar) 
                      VALUES (:nama, :daerah, :kategori, :bahan, :cara_membuat, :gambar)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':nama', $nama);
            $stmt->bindParam(':daerah', $daerah);
            $stmt->bindParam(':kategori', $kategori);
            $stmt->bindParam(':bahan', $bahan);
            $stmt->bindParam(':cara_membuat', $cara_membuat);
            $stmt->bindParam(':gambar', $gambar);
            $stmt->execute();
            
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Makanan - Admin SiMaKAN</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <div class="container">
        <div class="admin-container">
            <div class="admin-header">
                <h2>Tambah Data Makanan</h2>
                <a href="index.php" class="btn-action btn-edit">Kembali</a>
            </div>
            
            <?php if($error): ?>
                <div style="color:red; margin-bottom:15px;"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="admin-form">
                <div class="form-group">
                    <label>Nama Makanan</label>
                    <input type="text" name="nama" required>
                </div>
                
                <div class="form-group">
                    <label>Asal Daerah</label>
                    <input type="text" name="daerah" required>
                </div>
                
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <option value="Makanan Berat">Makanan Berat</option>
                        <option value="Snack/Kue">Snack/Kue</option>
                        <option value="Minuman">Minuman</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Bahan-bahan</label>
                    <textarea name="bahan" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Cara Pembuatan</label>
                    <textarea name="cara_membuat" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Gambar</label>
                    <input type="file" name="gambar" accept="image/*">
                </div>
                
                <button type="submit" class="btn-action btn-add" style="margin-top:20px;">Simpan Data</button>
            </form>
        </div>
    </div>
</body>
</html>
