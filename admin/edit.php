<?php
// admin/edit.php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$error = '';

$stmt = $conn->prepare("SELECT * FROM makanan WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$food = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$food) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $daerah = $_POST['daerah'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $bahan = $_POST['bahan'] ?? '';
    $cara_membuat = $_POST['cara_membuat'] ?? '';
    $gambar = $food['gambar']; // Keep old image by default
    
    // Upload image handling
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../assets/images/';
        $fileName = time() . '_' . basename($_FILES['gambar']['name']);
        $uploadFile = $uploadDir . $fileName;
        
        $imageFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadFile)) {
                $gambar = $fileName;
                // Optional: Delete old image if needed
                if (!empty($food['gambar']) && file_exists('../assets/images/'.$food['gambar'])) {
                    unlink('../assets/images/'.$food['gambar']);
                }
            } else {
                $error = "Gagal mengupload gambar.";
            }
        } else {
            $error = "Format file tidak didukung.";
        }
    }

    if (empty($error)) {
        try {
            $query = "UPDATE makanan SET nama = :nama, daerah = :daerah, kategori = :kategori, 
                      bahan = :bahan, cara_membuat = :cara_membuat, gambar = :gambar WHERE id = :id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':nama', $nama);
            $stmt->bindParam(':daerah', $daerah);
            $stmt->bindParam(':kategori', $kategori);
            $stmt->bindParam(':bahan', $bahan);
            $stmt->bindParam(':cara_membuat', $cara_membuat);
            $stmt->bindParam(':gambar', $gambar);
            $stmt->bindParam(':id', $id);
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
    <title>Edit Data Makanan - Admin SiMaKAN</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    <div class="container">
        <div class="admin-container">
            <div class="admin-header">
                <h2>Edit Data Makanan</h2>
                <a href="index.php" class="btn-action btn-edit">Kembali</a>
            </div>
            
            <?php if($error): ?>
                <div style="color:red; margin-bottom:15px;"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="admin-form">
                <div class="form-group">
                    <label>Nama Makanan</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($food['nama']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Asal Daerah</label>
                    <input type="text" name="daerah" value="<?= htmlspecialchars($food['daerah']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <option value="Makanan Berat" <?= $food['kategori'] == 'Makanan Berat' ? 'selected' : '' ?>>Makanan Berat</option>
                        <option value="Snack/Kue" <?= $food['kategori'] == 'Snack/Kue' ? 'selected' : '' ?>>Snack/Kue</option>
                        <option value="Minuman" <?= $food['kategori'] == 'Minuman' ? 'selected' : '' ?>>Minuman</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Bahan-bahan</label>
                    <textarea name="bahan" required><?= htmlspecialchars($food['bahan']) ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Cara Pembuatan</label>
                    <textarea name="cara_membuat" required><?= htmlspecialchars($food['cara_membuat']) ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Gambar Baru (Biarkan kosong jika tidak ingin mengubah gambar)</label>
                    <input type="file" name="gambar" accept="image/*">
                    <?php if(!empty($food['gambar'])): ?>
                        <p style="font-size: 0.9rem; margin-top:5px;">Gambar saat ini: <?= htmlspecialchars($food['gambar']) ?></p>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn-action btn-add" style="margin-top:20px;">Update Data</button>
            </form>
        </div>
    </div>
</body>
</html>
