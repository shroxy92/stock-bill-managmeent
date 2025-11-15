<?php
header('Content-Type: application/json');
include '../config/db.php';

$result = $conn->query("SELECT * FROM metrics");
$metrics = [];

while ($row = $result->fetch_assoc()) {
  $metrics[] = $row;
}

echo json_encode($metrics);
?>