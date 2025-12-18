<?php
include 'header.php';

// Check if user is admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "assetflow");
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

$error_message = '';
$success_message = '';

// UPDATE USER ROLE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_role') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';

    if ($id <= 0 || $role === '') {
        $error_message = 'Invalid data.';
    } else {
        $stmt = $mysqli->prepare("UPDATE users SET `role`=? WHERE `id`=?");
        if (!$stmt) {
            $error_message = 'Prepare failed: ' . $mysqli->error;
        } else {
            $stmt->bind_param('si', $role, $id);
            if ($stmt->execute()) {
                $stmt->close();
                $success_message = 'User role updated successfully.';
            } else {
                $error_message = 'Update failed: ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

// Fetch all users
$users = $mysqli->query("SELECT `id`, `username`, `role`, `time` FROM users ORDER BY `id` DESC");
if (!$users) {
    die("Query failed: " . $mysqli->error);
}

// Define available roles
$available_roles = ['admin', 'hr_user', 'account_user'];
?>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php
            $activePage = 'privilege';
            include 'sidebar.php';
            ?>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="container my-4">
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                    <?php endif; ?>

                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="fw-bold">Privilege Management</h1>
                            <p class="text-muted-foreground mb-0">Manage user roles and access permissions</p>
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="card">
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Username</th>
                                        <th>Current Role</th>
                                        <th>Change Role</th>
                                        <th>Last Login</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($users && $users->num_rows > 0): ?>
                                        <?php while ($row = $users->fetch_assoc()): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                                                    <?php if ($row['id'] === $_SESSION['user_id']): ?>
                                                        <span class="badge bg-success ms-2">You</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo ucfirst(str_replace('_', ' ', $row['role'])); ?></span>
                                                </td>
                                                <td>
                                                    <form method="post" class="d-flex gap-2" style="width: 300px;">
                                                        <input type="hidden" name="action" value="update_role">
                                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                        <select name="role" class="form-select form-select-sm" <?php echo ($row['id'] === $_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                                            <?php foreach ($available_roles as $available_role): ?>
                                                                <option value="<?php echo $available_role; ?>" <?php echo ($row['role'] === $available_role) ? 'selected' : ''; ?>>
                                                                    <?php echo ucfirst(str_replace('_', ' ', $available_role)); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <button type="submit" class="btn btn-sm btn-primary" <?php echo ($row['id'] === $_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                                            Save
                                                        </button>
                                                    </form>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?php echo $row['time'] ? date('M d, Y H:i', strtotime($row['time'])) : 'Never'; ?>
                                                    </small>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">No users found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Role Definitions -->
                    <div class="row mt-5">
                        <div class="col-md-12">
                            <h5 class="fw-bold mb-3">Role Access Definitions</h5>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-danger text-white">
                                    <strong>Admin</strong>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled">
                                        <li><i class="bi bi-check text-success"></i> Dashboard</li>
                                        <li><i class="bi bi-check text-success"></i> Assets</li>
                                        <li><i class="bi bi-check text-success"></i> Inventory</li>
                                        <li><i class="bi bi-check text-success"></i> Category</li>
                                        <li><i class="bi bi-check text-success"></i> Sub Category</li>
                                        <li><i class="bi bi-check text-success"></i> User Management</li>
                                        <li><i class="bi bi-check text-success"></i> Purchases</li>
                                        <li><i class="bi bi-check text-success"></i> Inventory Archive</li>
                                        <li><i class="bi bi-check text-success"></i> Vendor Archive</li>
                                        <li><i class="bi bi-check text-success"></i> Bill</li>
                                        <li><i class="bi bi-check text-success"></i> Privilege Management</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <strong>HR User</strong>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled">
                                        <li><i class="bi bi-check text-success"></i> Dashboard</li>
                                        <li><i class="bi bi-check text-success"></i> Assets</li>
                                        <li><i class="bi bi-check text-success"></i> Inventory</li>
                                        <li><i class="bi bi-check text-success"></i> Category</li>
                                        <li><i class="bi bi-check text-success"></i> Sub Category</li>
                                        <li><i class="bi bi-check text-success"></i> User Management</li>
                                        <li><i class="bi bi-check text-success"></i> Purchases</li>
                                        <li><i class="bi bi-check text-success"></i> Inventory Archive</li>
                                        <li><i class="bi bi-x text-danger"></i> Vendor Archive</li>
                                        <li><i class="bi bi-x text-danger"></i> Bill</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-warning text-dark">
                                    <strong>Account User</strong>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled">
                                        <li><i class="bi bi-check text-success"></i> Dashboard</li>
                                        <li><i class="bi bi-x text-danger"></i> Assets</li>
                                        <li><i class="bi bi-x text-danger"></i> Inventory</li>
                                        <li><i class="bi bi-x text-danger"></i> Category</li>
                                        <li><i class="bi bi-x text-danger"></i> Sub Category</li>
                                        <li><i class="bi bi-x text-danger"></i> User Management</li>
                                        <li><i class="bi bi-x text-danger"></i> Purchases</li>
                                        <li><i class="bi bi-x text-danger"></i> Inventory Archive</li>
                                        <li><i class="bi bi-check text-success"></i> Vendor Archive</li>
                                        <li><i class="bi bi-check text-success"></i> Bill</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
