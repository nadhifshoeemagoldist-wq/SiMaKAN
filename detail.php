<?php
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

// Check if currently favorited
$is_favorit = false;
$favQuery = "SELECT id FROM favorit WHERE user_token = :token AND id_makanan = :id";
$favStmt = $conn->prepare($favQuery);
$favStmt->bindParam(':token', $token, PDO::PARAM_STR);
$favStmt->bindParam(':id', $id, PDO::PARAM_INT);
$favStmt->execute();
if ($favStmt->rowCount() > 0) {
    $is_favorit = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($food['nama']) ?> - SiMaKAN</title>
    <link rel="stylesheet" href="style.css">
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
                <input type="text" name="nama_user" placeholder="Nama Anda" required>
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
        if (btnFavorit) {
            btnFavorit.addEventListener('click', function() {
                const userToken = document.cookie.split('; ').find(row => row.startsWith('user_token=')).split('=')[1];
                
                const formData = new FormData();
                formData.append('id_makanan', foodId);
                formData.append('user_token', userToken);
                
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
