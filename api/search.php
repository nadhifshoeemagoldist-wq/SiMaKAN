<?php
// api/search.php
require_once '../config.php';

header('Content-Type: application/json');

$keyword = isset($_GET['q']) ? $_GET['q'] : '';
$category = isset($_GET['cat']) ? $_GET['cat'] : 'all';

$query = "SELECT * FROM makanan WHERE 1=1";
$params = [];

if (!empty($keyword)) {
    $query .= " AND (nama LIKE :keyword OR daerah LIKE :keyword)";
    $params[':keyword'] = '%' . $keyword . '%';
}

if ($category !== 'all') {
    $query .= " AND kategori = :category";
    $params[':category'] = $category;
}

$query .= " ORDER BY id DESC";

try {
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($results);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
