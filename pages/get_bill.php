<?php
include '../config/db.php';
$ref = $_GET['ref'] ?? '';
$stmt = $conn->prepare("SELECT * FROM bills WHERE ref_no = ?");
$stmt->execute([$ref]);
$bill = $stmt->fetch_assoc();
?>