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

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

$query = "SELECT * FROM makanan WHERE id = :id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$food = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$food) {
    header("Location: index.php");
    exit;
}

// Pengecekan status login pengguna biasa
$is_logged_in_user = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;

// Check if currently favorited
$is_favorit = false;
if ($is_logged_in_user) {
    $user_id = $_SESSION['user_id'];
    $favQuery = "SELECT id FROM favorit WHERE user_id = :user_id AND id_makanan = :id";
    $favStmt = $conn->prepare($favQuery);
    $favStmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $favStmt->bindParam(':id', $id, PDO::PARAM_INT);
    $favStmt->execute();
    if ($favStmt->rowCount() > 0) {
        $is_favorit = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($food['nama']) ?> - SiMaKAN</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <style>
        .btn-favorit {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 6px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-favorit.active {
            background-color: #ffebee;
            border-color: #ffcdd2;
            color: #d32f2f;
        }
        .btn-favorit:hover {
            background-color: #e2e6ea;
        }
        .btn-favorit.active:hover {
            background-color: #ffcdd2;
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

    <main class="container" style="margin-top: 40px;">
        
        <article class="detail-container">
            <div class="detail-header">
                <?php $imgSrc = !empty($food['gambar']) ? 'gambar/'.$food['gambar'] : 'gambar/default.jpg'; ?>
                <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($food['nama']) ?>" class="detail-img" onerror="this.src='gambar/default.jpg'">
                
                <div class="detail-info">
                    <h1 class="detail-title"><?= htmlspecialchars($food['nama']) ?></h1>
                    
                    <div class="detail-meta">
                        <span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right:4px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <?= htmlspecialchars($food['daerah']) ?>
                        </span>
                        <span><?= htmlspecialchars($food['kategori']) ?></span>
                        <button id="btnFavorit" class="btn-favorit <?= $is_favorit ? 'active' : '' ?>">
                            <?= $is_favorit ? '❤️ Favorit' : '🤍 Tambah Favorit' ?>
                        </button>
                    </div>

                    <div class="detail-content">
                        <div class="detail-section">
                            <h3>Bahan-bahan</h3>
                            <p><?= htmlspecialchars($food['bahan']) ?></p>
                        </div>
                        
                        <div class="detail-section">
                            <h3>Cara Pembuatan</h3>
                            <p><?= nl2br(htmlspecialchars($food['cara_membuat'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </article>

        <section class="comments-section">
            <h3>Komentar</h3>
            
            <form id="commentForm" class="comment-form">
                <input type="hidden" id="food_id" name="id_makanan" value="<?= $id ?>">
                <?php if ($is_logged_in_user): ?>
                    <input type="text" name="nama_user" value="<?= htmlspecialchars($_SESSION['user_nama']) ?>" readonly style="background-color: #f5f5f5; color: #555; cursor: not-allowed; font-weight: 600;">
                <?php else: ?>
                    <input type="text" name="nama_user" placeholder="Nama Anda (Login untuk menggunakan nama akun)" required>
                <?php endif; ?>
                <textarea name="isi_komentar" placeholder="Tulis komentar..." required></textarea>
                <button type="submit" id="btnSubmitComment" class="btn-submit">Kirim Komentar</button>
            </form>

            <div id="commentsList" class="comments-list">
                <p>Memuat komentar...</p>
            </div>
        </section>

    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> SiMaKAN - Sistem Informasi Makanan Khas Nusantara.</p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const commentForm = document.getElementById('commentForm');
        const commentsList = document.getElementById('commentsList');
        const foodId = document.getElementById('food_id').value;
        const btnFavorit = document.getElementById('btnFavorit');
        
        // --- Logic Favorit ---
        const isLoggedInUser = <?= $is_logged_in_user ? 'true' : 'false' ?>;

        if (btnFavorit) {
            btnFavorit.addEventListener('click', function() {
                // Cek login terlebih dahulu
                if (!isLoggedInUser) {
                    if (confirm('Anda harus login untuk menyimpan makanan favorit.\nIngin login sekarang?')) {
                        window.location.href = 'login_user.php';
                    }
                    return;
                }

                const formData = new FormData();
                formData.append('id_makanan', foodId);
                
                btnFavorit.disabled = true;
                
                fetch('api_favorit.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        if (data.action === 'added') {
                            btnFavorit.classList.add('active');
                            btnFavorit.innerHTML = '❤️ Favorit';
                        } else {
                            btnFavorit.classList.remove('active');
                            btnFavorit.innerHTML = '🤍 Tambah Favorit';
                        }
                    } else {
                        alert(data.message || 'Terjadi kesalahan.');
                    }
                })
                .catch(err => {
                    console.error(err);
                })
                .finally(() => {
                    btnFavorit.disabled = false;
                });
            });
        }
        
        const loadComments = () => {
            fetch(`komentar.php?id_makanan=${foodId}`)
                .then(res => res.json())
                .then(data => {
                    commentsList.innerHTML = '';
                    if (data.length === 0) {
                        commentsList.innerHTML = '<p>Belum ada komentar. Jadilah yang pertama!</p>';
                        return;
                    }
                    
                    data.forEach(comment => {
                        const date = new Date(comment.tanggal).toLocaleString('id-ID');
                        const card = `
                            <div class="comment-card">
                                <div class="comment-header">
                                    <span class="comment-author">${comment.nama_user}</span>
                                    <span class="comment-date">${date}</span>
                                </div>
                                <div class="comment-body">
                                    ${comment.isi_komentar}
                                </div>
                            </div>
                        `;
                        commentsList.innerHTML += card;
                    });
                });
        };
        
        loadComments();
        
        commentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btnSubmit = document.getElementById('btnSubmitComment');
            btnSubmit.disabled = true;
            btnSubmit.innerText = 'Mengirim...';
            
            const formData = new FormData(commentForm);
            
            fetch('komentar.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    commentForm.reset();
                    loadComments();
                } else {
                    alert(data.message || 'Gagal mengirim komentar');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan sistem.');
            })
            .finally(() => {
                btnSubmit.disabled = false;
                btnSubmit.innerText = 'Kirim Komentar';
            });
        });
    });
    </script>
</body>
</html>
