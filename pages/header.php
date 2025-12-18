<?php
// Check authentication
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AssetFlow Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <!-- Montserrat Font -->
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body {
    font-family: 'Open Sans', sans-serif;
    background-color: #f4f6f9;
    color: #333;
  }

  .sidebar {
    height: 100vh;
    background-color: #1f1f2e;
    color: white;
  }

  .sidebar a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 15px 20px;
    border-radius: 8px;
    transition: background 0.3s, transform 0.2s;
    font-weight: bold;
    font-size: 0.875rem; /* Smaller font */
    padding: 10px 16px;  /* Reduced padding */
    margin-bottom: 4px;  /* Tighter spacing */
    border-radius: 10px;
    position: relative;
    overflow: hidden;
  }

  .sidebar a:hover {
    background-color: #096e4cba; /* Mint green */
    color: #1f1f2e;
    transform: translateX(4px);
  }

  .sidebar a.active {
    background-color: #22cf95;
    color: #1f1f2e;
    font-weight: 600;
  }

  .metric-card {
  background-color: #ffffff;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: pointer;
}
.metric-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}
.metric-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background-color: #f0f2f5;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
  color: #6c757d;
}
.metric-label {
  font-size: 0.9rem;
  color: #6c757d;
  margin-bottom: 4px;
}
.metric-value {
  font-size: 1.5rem;
  font-weight: 600;
}
.metric-change {
  font-size: 0.85rem;
  color: #28a745;
}

  .chart-container {
    background-color: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  }


/* Material ripple effect */
.sidebar a::after {
  content: '';
  position: absolute;
  left: 50%;
  top: 50%;
  width: 0;
  height: 0;
  background: rgba(0, 0, 0, 0.1);
  border-radius: 100%;
  transform: translate(-50%, -50%);
  transition: width 0.4s ease-out, height 0.4s ease-out;
}

.sidebar a:active::after {
  width: 200%;
  height: 500%;
}
</style>
</head>