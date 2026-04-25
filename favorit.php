<?php
require_once 'koneksi.php';

// Check User Token
if (!isset($_COOKIE['user_token'])) {
    // If no token, they definitely have no favorites
    $makananList = [];
} else {
    $token = $_COOKIE['user_token'];
    
    // Fetch favorite foods
    $query = "SELECT m.* FROM makanan m 
              JOIN favorit f ON m.id = f.id_makanan 
              WHERE f.user_token = :token 
              ORDER BY f.tanggal DESC";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':token', $token, PDO::PARAM_STR);
    $stmt->execute();
    $makananList = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makanan Favorit - SiMaKAN</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .page-header {
            text-align: center;
            padding: 40px 20px;
            background-color: var(--primary-color);
            color: white;
            margin-bottom: 40px;
        }
        .page-header h2 {
            font-size: 2rem;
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

    <div class="page-header">
        <div class="container">
            <h2>Daftar Makanan Favorit Anda</h2>
            <p>Kumpulan makanan khas Nusantara yang telah Anda tandai sebagai favorit.</p>
        </div>
    </div>

    <main class="container">
        <section id="foodGrid" class="food-grid">
            <?php foreach($makananList as $food): ?>
                <?php 
                $imagePath = 'gambar/' . $food['gambar'];
                $imgSrc = (!empty($food['gambar']) && file_exists($imagePath)) ? $imagePath : 'gambar/default.jpg'; 
                ?>
                <a href="detail.php?id=<?= $food['id'] ?>" class="food-card">
                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($food['nama']) ?>" class="food-img" onerror="this.onerror=null; this.src='gambar/default.jpg'">
                    <div class="food-info">
                        <h3 class="food-title"><?= htmlspecialchars($food['nama']) ?></h3>
                        <div class="food-region">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <?= htmlspecialchars($food['daerah']) ?>
                        </div>
                        <span class="food-category"><?= htmlspecialchars($food['kategori']) ?></span>
                        <span class="btn-detail">Lihat Detail</span>
                    </div>
                </a>
            <?php endforeach; ?>
            
            <?php if(empty($makananList)): ?>
                <div style="text-align:center; grid-column:1/-1; padding: 50px 0;">
                    <h3>Belum ada makanan favorit</h3>
                    <p style="margin-top: 10px; color: #666;">Silakan jelajahi beranda dan klik tombol favorit pada makanan yang Anda sukai!</p>
                    <a href="index.php" style="display: inline-block; margin-top: 20px; padding: 10px 20px; background: var(--primary-color); color: white; border-radius: 5px;">Kembali ke Beranda</a>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> SiMaKAN - Sistem Informasi Makanan Khas Nusantara.</p>
        </div>
    </footer>

</body>
</html>
