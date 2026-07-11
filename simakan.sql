CREATE DATABASE IF NOT EXISTS simakan;
USE simakan;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Insert dummy admin (username: admin, password: password123)
-- Hash generated using password_hash('password123', PASSWORD_DEFAULT)
INSERT INTO admin (username, password) VALUES ('admin', '$2y$12$2U014ywp0VIRYjWTQEkwjeaXTTcWn2ZV3UtQAzy09dtLog8RGctq.');

CREATE TABLE IF NOT EXISTS makanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    daerah VARCHAR(100) NOT NULL,
    kategori ENUM('Makanan Berat', 'Snack/Kue', 'Minuman') NOT NULL,
    bahan TEXT NOT NULL,
    cara_membuat TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT NULL
);

INSERT INTO makanan (nama, daerah, kategori, bahan, cara_membuat, gambar) VALUES
('Rendang', 'Sumatera Barat', 'Makanan Berat', 'Daging sapi, santan kelapa, cabai, bawang merah, bawang putih, jahe, lengkuas, serai, daun kunyit, daun jeruk, rempah-rempah lainnya.', '1. Haluskan bumbu.\n2. Tumis bumbu hingga harum.\n3. Masukkan daging sapi, aduk rata.\n4. Tuang santan, masak dengan api kecil hingga bumbu meresap dan daging empuk serta kuah mengering.', 'rendang.jpg'),
('Pempek', 'Sumatera Selatan', 'Snack/Kue', 'Daging ikan tenggiri, tepung sagu/tapioka, air es, garam, penyedap rasa.', '1. Campur daging ikan halus dengan air es, garam, dan penyedap.\n2. Masukkan tepung sagu sedikit demi sedikit, uleni hingga bisa dibentuk.\n3. Bentuk adonan sesuai selera.\n4. Rebus hingga mengapung, lalu goreng.', 'pempek.jpg'),
('Mie Aceh', 'Aceh', 'Makanan Berat', 'Mie kuning tebal, daging sapi/kambing/udang, bawang merah, bawang putih, cabai, kapulaga, jintan, kunyit.', '1. Tumis bumbu halus hingga harum.\n2. Masukkan daging, masak hingga berubah warna.\n3. Tambahkan sedikit air, tunggu hingga daging empuk.\n4. Masukkan mie dan bumbu pelengkap, aduk rata dan sajikan.', 'mie_aceh.jpg'),
('Bika Ambon', 'Sumatera Utara', 'Snack/Kue', 'Tepung tapioka, telur, gula, santan, ragi, air nira/tuak manis untuk fermentasi.', '1. Buat biang dari ragi, diamkan.\n2. Campur tepung, telur, gula, dan biang.\n3. Tuang santan, diamkan adonan selama beberapa jam.\n4. Panggang dengan oven terbuka hingga bersarang, lalu tutup.', 'bika_ambon.jpg'),
('Sate Padang', 'Sumatera Barat', 'Makanan Berat', 'Daging sapi, lidah sapi, tepung beras, bumbu halus (cabai, kunyit, ketumbar, jintan), daun jeruk, serai.', '1. Rebus daging dan lidah dengan bumbu hingga empuk.\n2. Potong kecil dan tusuk dengan lidi sate.\n3. Kentalkan kuah rebusan dengan tepung beras untuk saus.\n4. Bakar sate sebentar, sajikan dengan kuah kental.', 'sate_padang.jpg'),
('Nasi Goreng', 'Jawa', 'Makanan Berat', 'Nasi putih, bawang merah, bawang putih, kecap manis, telur, ayam suwir, cabai, garam.', '1. Tumis bumbu halus hingga harum.\n2. Masukkan telur, orak-arik.\n3. Masukkan nasi dan ayam suwir.\n4. Tambahkan kecap dan bumbu, aduk rata dengan api besar.', 'nasi_goreng.jpg'),
('Gudeg', 'DI Yogyakarta', 'Makanan Berat', 'Nangka muda, santan, daun jati, gula aren, bawang merah, bawang putih, ketumbar, kemiri.', '1. Rebus nangka dengan daun jati agar warnanya merah kecoklatan.\n2. Masukkan bumbu halus, santan, dan gula aren.\n3. Masak dengan api sangat kecil berjam-jam hingga kuah menyusut kering.', 'gudeg.jpg'),
('Rawon', 'Jawa Timur', 'Makanan Berat', 'Daging sapi, kluwek, bawang merah, bawang putih, kunyit, jahe, lengkuas, serai, daun jeruk.', '1. Rebus daging sapi hingga setengah empuk.\n2. Tumis bumbu halus (termasuk kluwek) hingga matang.\n3. Masukkan bumbu ke dalam rebusan daging.\n4. Masak hingga daging empuk dan kuah meresap.', 'rawon.jpg'),
('Es Cendol', 'Jawa Barat', 'Minuman', 'Tepung beras, daun suji/pandan, santan, gula merah cair, es serut.', '1. Rebus adonan tepung beras dan daun suji hingga kental.\n2. Cetak menggunakan saringan cendol ke dalam air es.\n3. Sajikan dengan santan, sirup gula merah, dan es batu.', 'es_cendol.jpg'),
('Klepon', 'Jawa', 'Snack/Kue', 'Tepung ketan, air daun pandan, gula merah (untuk isian), kelapa parut.', '1. Campur tepung ketan dengan air pandan hingga bisa dipulung.\n2. Pipihkan adonan, isi dengan irisan gula merah, bulatkan.\n3. Rebus hingga mengapung, angkat dan gulingkan di atas kelapa parut.', 'klepon.jpg'),
('Sate Lilit', 'Bali', 'Makanan Berat', 'Daging ayam/ikan giling, kelapa parut, bumbu genep (bumbu khas Bali), batang serai.', '1. Campur daging giling, kelapa parut, dan bumbu halus.\n2. Lilitkan adonan pada batang serai.\n3. Panggang di atas bara api hingga matang dan kecoklatan.', 'sate_lilit.jpg'),
('Ayam Betutu', 'Bali', 'Makanan Berat', 'Ayam kampung utuh, bumbu genep (bawang merah, bawang putih, cabai, kunyit, jahe, lengkuas, kencur), daun singkong.', '1. Haluskan bumbu, tumis sebagian.\n2. Balurkan bumbu ke seluruh ayam, masukkan daun singkong ke dalam perut ayam.\n3. Bungkus ayam dengan daun pisang.\n4. Kukus atau panggang lambat hingga daging sangat empuk.', 'ayam_betutu.jpg'),
('Ayam Taliwang', 'Nusa Tenggara Barat', 'Makanan Berat', 'Ayam kampung muda, cabai merah, cabai rawit, terasi Lombok, bawang merah, bawang putih, kencur, tomat.', '1. Bakar ayam setengah matang.\n2. Tumis bumbu halus hingga harum dan matang.\n3. Lumuri ayam dengan bumbu, lalu bakar kembali hingga matang sempurna dan bumbu meresap.', 'ayam_taliwang.jpg'),
('Soto Banjar', 'Kalimantan Selatan', 'Makanan Berat', 'Ayam kampung, ketupat, telur bebek, kayu manis, biji pala, cengkeh, bawang putih, bawang merah.', '1. Rebus ayam bersama rempah utuh (kayu manis, cengkeh, pala).\n2. Tumis bumbu halus, masukkan ke kaldu ayam.\n3. Suwir ayam, sajikan dengan ketupat, perkedel, dan telur, siram dengan kuah soto.', 'soto_banjar.jpg'),
('Bingka Barendam', 'Kalimantan Selatan', 'Snack/Kue', 'Telur bebek, tepung terigu, gula pasir, air pandan, kayu manis, cengkeh.', '1. Kocok telur hingga mengembang kaku.\n2. Masukkan tepung sedikit demi sedikit.\n3. Panggang di cetakan bingka hingga matang.\n4. Buat sirup gula (air, gula, pandan), rendam kue yang sudah matang ke dalam sirup.', 'bingka_barendam.jpg'),
('Es Lidah Buaya', 'Kalimantan Barat', 'Minuman', 'Daging lidah buaya, gula pasir, daun pandan, selasih, jeruk kasturi, es batu.', '1. Bersihkan lidah buaya dari lendir, potong dadu.\n2. Rebus sebentar dengan gula dan daun pandan.\n3. Campurkan dengan selasih, perasan jeruk, dan es batu saat disajikan.', 'es_lidah_buaya.jpg'),
('Coto Makassar', 'Sulawesi Selatan', 'Makanan Berat', 'Daging sapi, jeroan sapi, kacang tanah sangrai (dihaluskan), serai, lengkuas, ketumbar, jintan.', '1. Rebus daging dan jeroan hingga empuk dengan air cucian beras.\n2. Tumis bumbu halus dan rempah utuh.\n3. Masukkan bumbu dan kacang tanah halus ke dalam rebusan daging.\n4. Masak hingga kuah mengental.', 'coto_makassar.jpg'),
('Es Pisang Ijo', 'Sulawesi Selatan', 'Minuman', 'Pisang raja matang, tepung beras, tepung sagu, air pandan/suji, santan, sirup DHT (sirup merah khas Makassar).', '1. Buat kulit dari adonan tepung dan air pandan, lalu kukus.\n2. Balut pisang raja dengan adonan kulit, kukus kembali.\n3. Buat bubur sumsum dari tepung beras dan santan.\n4. Potong pisang ijo, sajikan dengan bubur sumsum, es batu, dan siram sirup.', 'es_pisang_ijo.jpg'),
('Sup Konro', 'Sulawesi Selatan', 'Makanan Berat', 'Iga sapi, kluwek, ketumbar, jintan, pala, kayu manis, asam jawa, bawang merah, bawang putih.', '1. Rebus iga sapi bersama rempah utuh hingga empuk.\n2. Tumis bumbu halus (termasuk kluwek) hingga wangi.\n3. Masukkan bumbu ke dalam kaldu iga.\n4. Masak perlahan hingga bumbu meresap ke dalam daging iga.', 'sup_konro.jpg'),
('Klappertaart', 'Sulawesi Utara', 'Snack/Kue', 'Kelapa muda, susu cair, tepung terigu, maizena, mentega, kuning telur, kismis, kenari, kayu manis bubuk.', '1. Masak susu, gula, dan campuran tepung hingga meletup-letup.\n2. Masukkan kuning telur dan mentega, aduk rata.\n3. Tambahkan daging kelapa muda dan kenari.\n4. Tuang ke wadah tahan panas, taburi kismis dan kayu manis, panggang hingga matang.', 'klappertaart.jpg');

CREATE TABLE IF NOT EXISTS komentar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_makanan INT NOT NULL,
    nama_user VARCHAR(100) NOT NULL,
    isi_komentar TEXT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_makanan) REFERENCES makanan(id) ON DELETE CASCADE
);

INSERT INTO komentar (id_makanan, nama_user, isi_komentar) VALUES
(1, 'Budi', 'Rendang daging memang juaranya, apalagi kalau bumbunya medok dan pedas!'),
(1, 'Sari', 'Wah, cara buatnya cukup jelas. Mau coba masak ah akhir pekan nanti buat keluarga.'),
(1, 'Rina', 'Awet banget loh rendang ini kalau dimasak sampai beneran kering, cocok buat bekal.'),
(2, 'Siti', 'Pempek kapal selam pakai cuko kental itu emang nggak ada duanya.'),
(2, 'Iwan', 'Ada saran nggak ikan tenggirinya diganti ikan apa biar harganya lebih bersahabat?'),
(2, 'Doni', 'Cukonya kurang nendang kalau nggak pakai asam jawa asli dan gula batok.'),
(3, 'Arief', 'Mie Aceh daging sapi favorit banget! Rempahnya itu loh bikin nagih banget.'),
(3, 'Nisa', 'Kapan-kapan cobain yang pakai kepiting kak, rasanya makin gurih mantap.'),
(4, 'Dina', 'Bika ambon khas Medan paling enak banget buat teman ngopi sore-sore.'),
(5, 'Riko', 'Sate padang kuah kuning atau merah sama-sama enak, yang penting pedes!'),
(6, 'Agus', 'Nasi goreng emang the best, resep simpel tapi rasanya seenak buatan abang-abang.'),
(6, 'Maya', 'Ternyata rahasianya di api besar ya biar dapet aroma wangi asap (wok hei) nya.'),
(7, 'Ratna', 'Gudeg krecek ditambah telur bebek pindang, duuh auto bikin kangen suasana Jogja.'),
(8, 'Dimas', 'Kuah hitam rawon dipadukan sama tauge pendek dan telur asin, seger banget dimakan pas ujan.'),
(8, 'Fina', 'Tips: Kluweknya harus pilih yang bagus dan nggak pahit ya biar kuahnya sedap.'),
(9, 'Bayu', 'Es cendol manis legit pakai santan dan gula aren asli emang tiada tanding segernya.'),
(10, 'Tari', 'Sensasi gula merah pecah di mulut pas gigit klepon itu lho yang bikin selalu nagih.'),
(11, 'Wayan', 'Sate lilit ikan selalu jadi menu wajib kalau pas ada acara keluarga di Bali.'),
(12, 'Putri', 'Ayam betutu pedasnya nendang! Proses masaknya memang lama tapi sepadan banget sama rasanya.'),
(13, 'Reza', 'Ayam taliwang kalau dibakar pakai arang batok kelapa aromanya jadi jauh lebih keluar.');

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    tanggal_daftar DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS favorit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    id_makanan INT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_makanan) REFERENCES makanan(id) ON DELETE CASCADE,
    UNIQUE KEY (user_id, id_makanan)
);
