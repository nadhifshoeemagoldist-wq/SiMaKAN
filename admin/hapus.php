<?php
// admin/hapus.php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Ambil info gambar sebelum dihapus
    $stmt = $conn->prepare("SELECT gambar FROM makanan WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $food = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($food) {
        // Hapus data makanan
        $delStmt = $conn->prepare("DELETE FROM makanan WHERE id = :id");
        $delStmt->bindParam(':id', $id, PDO::PARAM_INT);
        $delStmt->execute();
        
        // Hapus gambar jika ada
        if (!empty($food['gambar']) && file_exists('../assets/images/'.$food['gambar'])) {
            unlink('../assets/images/'.$food['gambar']);
        }
    }
}

header("Location: index.php");
exit;
?>
