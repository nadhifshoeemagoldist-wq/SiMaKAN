<?php
session_start();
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
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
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
                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                    <li class="nav-dropdown">
                        <a class="btn-admin-dropdown">
                            <span class="avatar-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <?= htmlspecialchars($_SESSION['admin_username']) ?> (Admin)
                            <span class="arrow">▼</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a href="admin/index.php">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px; vertical-align: middle;">
                                        <rect x="3" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="14" width="7" height="7"></rect>
                                        <rect x="3" y="14" width="7" height="7"></rect>
                                    </svg>Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="admin/logout.php">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px; vertical-align: middle;">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                        <polyline points="16 17 21 12 16 7"></polyline>
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php elseif (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
                    <li class="nav-dropdown">
                        <a class="btn-admin-dropdown">
                            <span class="avatar-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <?= htmlspecialchars($_SESSION['user_nama']) ?>
                            <span class="arrow">▼</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a href="favorit.php">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px; vertical-align: middle;">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                    </svg>Makanan Favorit
                                </a>
                            </li>
                            <li>
                                <a href="logout_user.php">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px; vertical-align: middle;">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                        <polyline points="16 17 21 12 16 7"></polyline>
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="login_user.php" class="btn-login-nav">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px; vertical-align: middle;">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                                <polyline points="10 17 15 12 10 7"></polyline>
                                <line x1="15" y1="12" x2="3" y2="12"></line>
                            </svg>Login
                        </a>
                    </li>
                <?php endif; ?>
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
