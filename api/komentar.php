<?php
// api/komentar.php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ambil komentar
    $id_makanan = isset($_GET['id_makanan']) ? intval($_GET['id_makanan']) : 0;
    
    $query = "SELECT * FROM komentar WHERE id_makanan = :id ORDER BY id DESC";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $id_makanan, PDO::PARAM_INT);
    $stmt->execute();
    
    $komentar = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($komentar);

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simpan komentar
    $id_makanan = isset($_POST['id_makanan']) ? intval($_POST['id_makanan']) : 0;
    $nama_user = isset($_POST['nama_user']) ? trim($_POST['nama_user']) : '';
    $isi_komentar = isset($_POST['isi_komentar']) ? trim($_POST['isi_komentar']) : '';
    
    if ($id_makanan > 0 && !empty($nama_user) && !empty($isi_komentar)) {
        try {
            $query = "INSERT INTO komentar (id_makanan, nama_user, isi_komentar) VALUES (:id_makanan, :nama_user, :isi_komentar)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':id_makanan', $id_makanan);
            $stmt->bindParam(':nama_user', $nama_user);
            $stmt->bindParam(':isi_komentar', $isi_komentar);
            $stmt->execute();
            
            echo json_encode(['status' => 'success']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
}
?>
