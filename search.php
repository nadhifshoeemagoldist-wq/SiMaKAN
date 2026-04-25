<?php
require_once 'koneksi.php';

$q = isset($_GET['q']) ? $_GET['q'] : '';
$cat = isset($_GET['cat']) ? $_GET['cat'] : 'all';

$query = "SELECT * FROM makanan WHERE 1=1";
$params = [];

if ($q !== '') {
    $query .= " AND (nama LIKE :q OR daerah LIKE :q)";
    $params[':q'] = "%$q%";
}

if ($cat !== 'all') {
    $query .= " AND kategori = :cat";
    $params[':cat'] = $cat;
}

$query .= " ORDER BY id DESC";

$stmt = $conn->prepare($query);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($result);
?>
