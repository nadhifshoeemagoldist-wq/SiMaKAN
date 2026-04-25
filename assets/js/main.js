// assets/js/main.js

document.addEventListener('DOMContentLoaded', function() {
    
    // --- HOME PAGE LOGIC (Search & Filter) ---
    const searchInput = document.getElementById('searchInput');
    const filterSelect = document.getElementById('filterSelect');
    const foodGrid = document.getElementById('foodGrid');

    if (searchInput && filterSelect && foodGrid) {
        
        const fetchFoods = () => {
            const keyword = searchInput.value;
            const category = filterSelect.value;
            
            // Build URL
            const url = `api/search.php?q=${encodeURIComponent(keyword)}&cat=${encodeURIComponent(category)}`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    foodGrid.innerHTML = ''; // Clear current grid
                    
                    if (data.length === 0) {
                        foodGrid.innerHTML = '<p style="text-align:center; grid-column:1/-1;">Makanan tidak ditemukan.</p>';
                        return;
                    }
                    
                    data.forEach(food => {
                        // Handle image fallback
                        const imgSrc = food.gambar ? `assets/images/${food.gambar}` : 'assets/images/placeholder.jpg';
                        
                        const card = `
                            <a href="detail.php?id=${food.id}" class="food-card">
                                <img src="${imgSrc}" alt="${food.nama}" class="food-img" onerror="this.src='assets/images/placeholder.jpg'">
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
                });
        };

        // Listeners for typing and selecting
        searchInput.addEventListener('keyup', fetchFoods);
        filterSelect.addEventListener('change', fetchFoods);
    }

    // --- DETAIL PAGE LOGIC (Comments) ---
    const commentForm = document.getElementById('commentForm');
    const commentsList = document.getElementById('commentsList');

    if (commentForm && commentsList) {
        
        const foodId = document.getElementById('food_id').value;
        
        // Function to load comments
        const loadComments = () => {
            fetch(`api/komentar.php?id_makanan=${foodId}`)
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
        
        // Initial load
        loadComments();
        
        // Form submit
        commentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btnSubmit = document.getElementById('btnSubmitComment');
            btnSubmit.disabled = true;
            btnSubmit.innerText = 'Mengirim...';
            
            const formData = new FormData(commentForm);
            
            fetch('api/komentar.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Reset form
                    commentForm.reset();
                    // Reload comments
                    loadComments();
                } else {
                    alert('Gagal mengirim komentar');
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
    }

});
