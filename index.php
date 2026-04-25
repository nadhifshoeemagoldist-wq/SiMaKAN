<?php
require_once 'koneksi.php';

// Generate User Token if not exists
if (!isset($_COOKIE['user_token'])) {
    $token = bin2hex(random_bytes(16));
    setcookie('user_token', $token, time() + (86400 * 30), "/"); // 30 days
} else {
    $token = $_COOKIE['user_token'];
}

// Initial fetch to render on server side first (SEO friendly)
$query = "SELECT * FROM makanan ORDER BY id DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$makananList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiMaKAN - Sistem Informasi Makanan Khas Nusantara</title>
    <meta name="description" content="Temukan beragam makanan dan minuman khas Nusantara di SiMaKAN.">
    <link rel="stylesheet" href="style.css">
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

    <section class="hero">
        <div class="container">
            <h2>Jelajahi Cita Rasa Nusantara</h2>
            <p>Sistem Informasi Makanan Khas dari berbagai daerah di Indonesia</p>
        </div>
    </section>

    <main class="container">
        <section class="search-filter-section">
            <input type="text" id="searchInput" class="search-input" placeholder="Cari nama makanan atau daerah...">
            <select id="filterSelect" class="filter-select">
                <option value="all">Semua Kategori</option>
                <option value="Makanan Berat">Makanan Berat</option>
                <option value="Minuman">Minuman</option>
                <option value="Snack/Kue">Snack/Kue</option>
            </select>
            <div id="loadingIndicator" style="display: none; align-self: center; margin-left: 10px;">Loading...</div>
        </section>

        <section id="foodGrid" class="food-grid">
            <?php foreach($makananList as $food): ?>
                <?php $imgSrc = !empty($food['gambar']) ? 'gambar/'.$food['gambar'] : 'gambar/default.jpg'; ?>
                <a href="detail.php?id=<?= $food['id'] ?>" class="food-card">
                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($food['nama']) ?>" class="food-img" onerror="this.src='gambar/default.jpg'">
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
                <p style="text-align:center; grid-column:1/-1;">Belum ada data makanan.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> SiMaKAN - Sistem Informasi Makanan Khas Nusantara.</p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const filterSelect = document.getElementById('filterSelect');
        const foodGrid = document.getElementById('foodGrid');
        const loadingIndicator = document.getElementById('loadingIndicator');

        const fetchFoods = () => {
            const keyword = searchInput.value;
            const category = filterSelect.value;
            
            loadingIndicator.style.display = 'inline-block';
            
            const url = `search.php?q=${encodeURIComponent(keyword)}&cat=${encodeURIComponent(category)}`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    foodGrid.innerHTML = ''; 
                    
                    if (data.length === 0) {
                        foodGrid.innerHTML = '<p style="text-align:center; grid-column:1/-1;">Makanan tidak ditemukan.</p>';
                        return;
                    }
                    
                    data.forEach(food => {
                        const imgSrc = food.gambar ? `gambar/${food.gambar}` : 'gambar/default.jpg';
                        
                        const card = `
                            <a href="detail.php?id=${food.id}" class="food-card">
                                <img src="${imgSrc}" alt="${food.nama}" class="food-img" onerror="this.src='gambar/default.jpg'">
                                <div class="food-info">
                                    <h3 class="food-title">${food.nama}</h3>
                                    <div class="food-region">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                        ${food.daerah}
                                    </div>
                                    <span class="food-category">${food.kategori}</span>
                                    <span class="btn-detail">Lihat Detail</span>
                                </div>
                            </a>
                        `;
                        foodGrid.innerHTML += card;
                    });
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                    foodGrid.innerHTML = '<p style="color:red; text-align:center; grid-column:1/-1;">Terjadi kesalahan saat memuat data.</p>';
                })
                .finally(() => {
                    loadingIndicator.style.display = 'none';
                });
        };

        searchInput.addEventListener('keyup', fetchFoods);
        filterSelect.addEventListener('change', fetchFoods);
    });
    </script>
</body>
</html>
