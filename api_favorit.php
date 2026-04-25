<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_makanan = $_POST['id_makanan'] ?? '';
    $user_token = $_POST['user_token'] ?? '';

    if (!empty($id_makanan) && !empty($user_token)) {
        // Check if already favorited
        $query = "SELECT id FROM favorit WHERE user_token = :token AND id_makanan = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':token', $user_token, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id_makanan, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            // Already favorited, so remove it (Toggle)
            $delQuery = "DELETE FROM favorit WHERE user_token = :token AND id_makanan = :id";
            $delStmt = $conn->prepare($delQuery);
            $delStmt->bindParam(':token', $user_token, PDO::PARAM_STR);
            $delStmt->bindParam(':id', $id_makanan, PDO::PARAM_INT);
            if ($delStmt->execute()) {
                echo json_encode(['status' => 'success', 'action' => 'removed']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus favorit']);
            }
        } else {
            // Add to favorites
            $insQuery = "INSERT INTO favorit (user_token, id_makanan) VALUES (:token, :id)";
            $insStmt = $conn->prepare($insQuery);
            $insStmt->bindParam(':token', $user_token, PDO::PARAM_STR);
            $insStmt->bindParam(':id', $id_makanan, PDO::PARAM_INT);
            if ($insStmt->execute()) {
                echo json_encode(['status' => 'success', 'action' => 'added']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan favorit']);
            }
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak valid']);
    }
    exit;
}
?>
