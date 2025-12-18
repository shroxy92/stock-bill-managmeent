<?php
header('Content-Type: application/json');

$mysqli = new mysqli("localhost", "root", "", "assetflow");
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'DB connection failed']);
    exit;
}

$category = isset($_GET['category']) ? trim($_GET['category']) : '';

if ($category === '') {
    echo json_encode([]);
    exit;
}

$stmt = $mysqli->prepare("SELECT `name` FROM sub_category WHERE `category`=? ORDER BY `name` ASC");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed']);
    exit;
}

$stmt->bind_param('s', $category);
$stmt->execute();
$result = $stmt->get_result();

$subcategories = [];
while ($row = $result->fetch_assoc()) {
    $subcategories[] = $row['name'];
}

$stmt->close();
$mysqli->close();

echo json_encode($subcategories);
?>
