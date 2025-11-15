<?php
include 'db.php';
$ref = $_GET['ref'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM bills WHERE ref_no = ?");
$stmt->execute([$ref]);
$bill = $stmt->fetch(PDO::FETCH_ASSOC);
?>