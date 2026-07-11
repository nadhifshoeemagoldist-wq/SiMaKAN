<?php
session_start();
require_once 'koneksi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Wajib login sebagai user
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Anda harus login untuk menggunakan fitur favorit']);
        exit;
    }

    $user_id    = $_SESSION['user_id'];
    $id_makanan = intval($_POST['id_makanan'] ?? 0);

    if ($id_makanan <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'ID makanan tidak valid']);
        exit;
    }

    // Cek apakah sudah difavoritkan
    $query = "SELECT id FROM favorit WHERE user_id = :uid AND id_makanan = :id";
    $stmt  = $conn->prepare($query);
    $stmt->bindParam(':uid', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':id',  $id_makanan, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Sudah ada → hapus (toggle off)
        $del = $conn->prepare("DELETE FROM favorit WHERE user_id = :uid AND id_makanan = :id");
        $del->bindParam(':uid', $user_id, PDO::PARAM_INT);
        $del->bindParam(':id',  $id_makanan, PDO::PARAM_INT);
        if ($del->execute()) {
            echo json_encode(['status' => 'success', 'action' => 'removed']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus favorit']);
        }
    } else {
        // Belum ada → tambah
        $ins = $conn->prepare("INSERT INTO favorit (user_id, id_makanan) VALUES (:uid, :id)");
        $ins->bindParam(':uid', $user_id, PDO::PARAM_INT);
        $ins->bindParam(':id',  $id_makanan, PDO::PARAM_INT);
        if ($ins->execute()) {
            echo json_encode(['status' => 'success', 'action' => 'added']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan favorit']);
        }
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Method tidak valid']);
?>
