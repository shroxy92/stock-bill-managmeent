<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    // Redirect to login if not authenticated
    header('Location: index.php');
    exit;
}
?>
