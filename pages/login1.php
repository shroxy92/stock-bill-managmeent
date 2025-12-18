<?php
session_start();

// Prevent back button access if already logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit;
}

// Prevent back button caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$error_message = '';

// DB CONNECTION
$mysqli = new mysqli("localhost", "root", "", "assetflow");
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

// LOGIN HANDLER
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($username === '' || $password === '') {
        $error_message = 'Username and password are required.';
    } else {
        $stmt = $mysqli->prepare("SELECT `id`, `username`, `password`, `role` FROM users WHERE `username`=?");
        if (!$stmt) {
            $error_message = 'Query failed.';
        } else {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                // Verify password (assuming plain text or MD5 hash)
                if ($password === $user['password'] || md5($password) === $user['password']) {
                    // Login successful
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Update login time
                    $update_stmt = $mysqli->prepare("UPDATE users SET `time`=NOW() WHERE `id`=?");
                    if ($update_stmt) {
                        $update_stmt->bind_param('i', $user['id']);
                        $update_stmt->execute();
                        $update_stmt->close();
                    }
                    
                    $stmt->close();
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error_message = 'Invalid username or password.';
                }
            } else {
                $error_message = 'Invalid username or password.';
            }
            $stmt->close();
        }
    }
}

$mysqli->close();
?>
<!DOCTYPE html>>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AssetFlow Shipping Portal</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
  background: linear-gradient(to right, #22cf95, #0f172a);
  color: #fff;
  font-family: 'Segoe UI', sans-serif;
}
.btn-primary {
  background-color: #22cf95;
  border-color: #22cf95;
}
.btn-primary:hover {
  background-color: #1bbd85;
  border-color: #1bbd85;
}
.text-primary {
  color: #22cf95 !important;
}
.icon-box i {
  color: #22cf95;
}
.login-card {
  background-color: #ffffff;
  color: #000;
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}
.hero-section {
  background: linear-gradient(to right, #22cf95, #0f172a);
  color: #fff;
  padding: 60px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 10px;
}
.stats-box {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  padding: 20px;
  text-align: center;
}
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row min-vh-100">
      <!-- Login Section -->                            
      <div class="col-lg-6 d-flex align-items-center justify-content-center">
        <div class="login-card w-100 mx-4 mx-md-5" style="max-width: 400px;">
          <div class="text-center mb-4">
            <div class="icon-box mx-auto">
              <i class="bi bi-ship fs-3 text-primary"></i>
            </div>
            <h2 class="fw-bold">AssetFlow</h2>
            <p class="text-muted">Global Shipping & Logistics Excellence</p>
          </div>
          <form method="post">
            <?php if (!empty($error_message)): ?>
              <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required />
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" placeholder="••••••••••••" required />
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign In to Dashboard</button>
          </form>
          <div class="text-center mt-3">
            <small><a href="#" class="text-primary">Contact Admin</a></small>
          </div>
        </div>
      </div>

      <!-- Hero Section -->
      <div class="col-lg-6 hero-section d-none d-lg-flex flex-column justify-content-center">
        <div class="mb-5">
          <h1 class="display-5 fw-bold">Ship Smarter,<br><span class="text-info">Deliver Faster</span></h1>
          <p class="lead">Transform your logistics operations with cutting-edge asset management. Real supply chains.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="stats-box">
              <i class="bi bi-graph-up fs-4 mb-2"></i>
              <h4>99.9%</h4>
              <p class="small">Uptime</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="stats-box">
              <i class="bi bi-people fs-4 mb-2"></i>
              <h4>50K+</h4>
              <p class="small">Users</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="stats-box">
              <i class="bi bi-geo-alt fs-4 mb-2"></i>
              <h4>120+</h4>
              <p class="small">Countries</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>