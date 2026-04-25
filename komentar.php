<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_makanan = $_POST['id_makanan'] ?? '';
    $nama_user = $_POST['nama_user'] ?? '';
    $isi_komentar = $_POST['isi_komentar'] ?? '';

    if (!empty($id_makanan) && !empty($nama_user) && !empty($isi_komentar)) {
        $query = "INSERT INTO komentar (id_makanan, nama_user, isi_komentar) VALUES (:id_makanan, :nama_user, :isi_komentar)";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id_makanan', $id_makanan, PDO::PARAM_INT);
        $stmt->bindParam(':nama_user', $nama_user, PDO::PARAM_STR);
        $stmt->bindParam(':isi_komentar', $isi_komentar, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id_makanan = $_GET['id_makanan'] ?? '';
    if (!empty($id_makanan)) {
        $query = "SELECT * FROM komentar WHERE id_makanan = :id ORDER BY id DESC";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id_makanan, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        header('Content-Type: application/json');
        echo json_encode($result);
    }
}
?>
