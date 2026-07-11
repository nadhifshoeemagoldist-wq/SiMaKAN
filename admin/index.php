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
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time(); ?>">
    <style>
        /* CSS langsung di dokumen untuk menghindari cache browser */
        .btn-admin,
        .nav-links li a.btn-admin {
            background-color: transparent !important;
            color: #FFFFFF !important;
            padding: 8px 16px !important;
            border-radius: 4px !important;
            border: 1.5px solid rgba(255, 255, 255, 0.7) !important;
            font-weight: 600 !important;
            font-size: 0.9rem !important;
            transition: background-color 0.2s ease, color 0.2s ease !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            line-height: 1 !important;
            transform: none !important;
            position: static !important;
        }

        .btn-admin:hover,
        .nav-links li a.btn-admin:hover {
            background-color: rgba(255, 255, 255, 0.15) !important;
            border: 1.5px solid rgba(255, 255, 255, 0.7) !important;
            color: #FFFFFF !important;
            opacity: 1 !important;
            transform: none !important;
        }
    </style>
</head>
<body>
    <header>
        <div class="container navbar">
            <div class="logo">
                <h1>Admin SiMaKAN</h1>
            </div>
            <ul class="nav-links">
                <li><a href="../index.php" target="_blank">Lihat Website</a></li>
                <li>
                    <a href="logout.php" class="btn-admin">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        Logout
                    </a>
                </li>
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
