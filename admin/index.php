<?php
// admin/index.php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->query("SELECT * FROM makanan ORDER BY id DESC");
$makananList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SiMaKAN</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container navbar">
            <div class="logo">
                <h1>Admin SiMaKAN</h1>
            </div>
            <ul class="nav-links">
                <li><a href="../index.php" target="_blank">Lihat Website</a></li>
                <li><a href="logout.php" class="btn-admin">Logout</a></li>
            </ul>
        </div>
    </header>

    <main class="container">
        <div class="admin-container">
            <div class="admin-header">
                <h2>Kelola Data Makanan</h2>
                <a href="tambah.php" class="btn-action btn-add">+ Tambah Makanan</a>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Makanan</th>
                            <th>Daerah</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach($makananList as $food): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td>
                                <?php $imgSrc = !empty($food['gambar']) ? '../assets/images/'.$food['gambar'] : '../assets/images/placeholder.jpg'; ?>
                                <img src="<?= htmlspecialchars($imgSrc) ?>" alt="img" style="width: 50px; height:50px; object-fit:cover; border-radius:4px;">
                            </td>
                            <td><?= htmlspecialchars($food['nama']) ?></td>
                            <td><?= htmlspecialchars($food['daerah']) ?></td>
                            <td><?= htmlspecialchars($food['kategori']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $food['id'] ?>" class="btn-action btn-edit">Edit</a>
                                <a href="hapus.php?id=<?= $food['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($makananList)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada data</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
