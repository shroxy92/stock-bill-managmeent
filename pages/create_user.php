<?php
session_start();

// DB CONNECTION
$mysqli = new mysqli("localhost", "root", "", "assetflow");
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

$error_message = '';

// ADD USER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_user') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $password_confirm = isset($_POST['password_confirm']) ? trim($_POST['password_confirm']) : '';
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';

    if ($username === '' || $password === '' || $role === '') {
        $error_message = 'Username, password, and role are required.';
    } elseif ($password !== $password_confirm) {
        $error_message = 'Passwords do not match.';
    } else {
        // Check for duplicate username
        $check_stmt = $mysqli->prepare("SELECT `id` FROM users WHERE `username`=?");
        if ($check_stmt) {
            $check_stmt->bind_param('s', $username);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            if ($check_result->num_rows > 0) {
                $error_message = 'Username already exists.';
                $check_stmt->close();
            } else {
                $check_stmt->close();
                // Hash password
                $hashed_password = md5($password);
                $stmt = $mysqli->prepare("INSERT INTO users (`username`, `password`, `role`, `time`) VALUES (?, ?, ?, NOW())");
                if (!$stmt) {
                    $error_message = 'Prepare failed: ' . $mysqli->error;
                } else {
                    $stmt->bind_param('sss', $username, $hashed_password, $role);
                    if ($stmt->execute()) {
                        $stmt->close();
                        header('Location: create_user.php?added=1');
                        exit;
                    } else {
                        $error_message = 'Insert failed: ' . $stmt->error;
                        $stmt->close();
                    }
                }
            }
        } else {
            $error_message = 'Check failed: ' . $mysqli->error;
        }
    }
}

// EDIT USER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_user') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';

    if ($id <= 0 || $username === '' || $role === '') {
        $error_message = 'Invalid data. Username and role are required.';
    } else {
        // Check for duplicate username (excluding current user)
        $check_stmt = $mysqli->prepare("SELECT `id` FROM users WHERE `username`=? AND `id`!=?");
        if ($check_stmt) {
            $check_stmt->bind_param('si', $username, $id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            if ($check_result->num_rows > 0) {
                $error_message = 'Username already exists.';
                $check_stmt->close();
            } else {
                $check_stmt->close();
                
                // If password is provided, update it
                if ($password !== '') {
                    $hashed_password = md5($password);
                    $stmt = $mysqli->prepare("UPDATE users SET `username`=?, `password`=?, `role`=? WHERE `id`=?");
                    $stmt->bind_param('sssi', $username, $hashed_password, $role, $id);
                } else {
                    $stmt = $mysqli->prepare("UPDATE users SET `username`=?, `role`=? WHERE `id`=?");
                    $stmt->bind_param('ssi', $username, $role, $id);
                }
                
                if (!$stmt) {
                    $error_message = 'Prepare failed: ' . $mysqli->error;
                } else {
                    if ($stmt->execute()) {
                        $stmt->close();
                        header('Location: create_user.php?updated=1');
                        exit;
                    } else {
                        $error_message = 'Update failed: ' . $stmt->error;
                        $stmt->close();
                    }
                }
            }
        } else {
            $error_message = 'Check failed: ' . $mysqli->error;
        }
    }
}

// DELETE USER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id <= 0) {
        $error_message = 'Invalid user ID.';
    } else {
        $stmt = $mysqli->prepare("DELETE FROM users WHERE `id`=?");
        if (!$stmt) {
            $error_message = 'Prepare failed: ' . $mysqli->error;
        } else {
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $stmt->close();
                header('Location: create_user.php?deleted=1');
                exit;
            } else {
                $error_message = 'Delete failed: ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

include 'header.php';

// Fetch all users
$users = $mysqli->query("SELECT `id`, `username`, `role`, `time` FROM users ORDER BY `id` DESC");
if (!$users) {
    die("Query failed: " . $mysqli->error);
}
?>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php
            $activePage = 'create_user';
            include 'sidebar.php';
            ?>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="container my-4">
                    <?php if (isset($_GET['added'])): ?>
                        <div class="alert alert-success">User added successfully.</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['updated'])): ?>
                        <div class="alert alert-success">User updated successfully.</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['deleted'])): ?>
                        <div class="alert alert-success">User deleted successfully.</div>
                    <?php endif; ?>
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                    <?php endif; ?>
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="fw-bold">Users</h1>
                            <p class="text-muted-foreground mb-0">Manage System User</p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                            <i class="bi bi-plus-lg me-2"></i>Add User
                        </button>
                    </div>

                    <!-- Search -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="position-relative">
                                <i
                                    class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                <input type="text" class="form-control ps-5" placeholder="Search categories..." />
                            </div>
                        </div>
                    </div>

                    <!-- Categories Table -->
                    <div class="card">
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>User Name</th>
                                        <th>Role</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($users && $users->num_rows > 0): ?>
                                        <?php while ($row = $users->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                                <td><?php echo htmlspecialchars($row['role']); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-secondary btn-icon" data-bs-toggle="modal" data-bs-target="#editUserModal" data-id="<?php echo $row['id']; ?>" data-username="<?php echo htmlspecialchars($row['username']); ?>" data-role="<?php echo htmlspecialchars($row['role']); ?>">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger btn-icon delete-user-btn" data-id="<?php echo $row['id']; ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">No users found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Add User Modal -->
                <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addCategoryModalLabel">
                                    Add New User
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="post" id="addUserForm">
                                    <input type="hidden" name="action" value="add_user">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" id="username" name="username" class="form-control"
                                            placeholder="Enter username" required />
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" id="password" name="password" class="form-control"
                                            placeholder="Enter password" required />
                                        <small class="text-muted" id="passwordHint"></small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="password_confirm" class="form-label">Confirm Password</label>
                                        <input type="password" id="password_confirm" name="password_confirm" class="form-control"
                                            placeholder="Confirm password" required />
                                        <small class="text-muted" id="confirmHint"></small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <select id="role" name="role" class="form-select" required>
                                            <option value="">Choose...</option>
                                            <option value="admin">Admin</option>
                                            <option value="hr_user">HR - User</option>
                                            <option value="account_user">Account - User</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        Save User
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit User Modal -->
                <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="post" id="editUserForm">
                                    <input type="hidden" name="action" value="edit_user">
                                    <input type="hidden" name="id" id="editUserId">
                                    <input type="hidden" name="username" id="editUsernameHidden">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" id="editUsername" class="form-control" readonly />
                                        <small class="text-muted">Username cannot be changed</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password (leave blank to keep current)</label>
                                        <input type="password" name="password" id="editPassword" class="form-control" />
                                        <small class="text-muted">Optional: Only fill if you want to change the password</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Role</label>
                                        <select name="role" id="editRole" class="form-select" required>
                                            <option value="">Choose...</option>
                                            <option value="admin">Admin</option>
                                            <option value="hr_user">HR - User</option>
                                            <option value="account_user">Account - User</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        Save Changes
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            // Real-time password validation in Add User modal
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirm');
            const passwordHint = document.getElementById('passwordHint');
            const confirmHint = document.getElementById('confirmHint');

            if (passwordInput && confirmInput) {
                confirmInput.addEventListener('input', function() {
                    if (passwordInput.value !== confirmInput.value) {
                        confirmHint.textContent = 'Passwords do not match!';
                        confirmHint.classList.remove('text-muted');
                        confirmHint.classList.add('text-danger');
                        confirmInput.classList.add('is-invalid');
                    } else {
                        confirmHint.textContent = 'Passwords match!';
                        confirmHint.classList.remove('text-danger');
                        confirmHint.classList.add('text-success');
                        confirmInput.classList.remove('is-invalid');
                        confirmInput.classList.add('is-valid');
                    }
                });
            }

            // Populate edit modal with user data
            document.getElementById('editUserModal').addEventListener('show.bs.modal', function (e) {
                const btn = e.relatedTarget;
                const id = btn.getAttribute('data-id');
                const username = btn.getAttribute('data-username');
                const role = btn.getAttribute('data-role');

                document.getElementById('editUserId').value = id;
                document.getElementById('editUsernameHidden').value = username;
                document.getElementById('editUsername').value = username;
                document.getElementById('editRole').value = role;
                document.getElementById('editPassword').value = '';
            });

            // Delete user with confirmation
            document.querySelectorAll('.delete-user-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (confirm('Are you sure you want to delete this user?')) {
                        const id = this.getAttribute('data-id');
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.innerHTML = `
                            <input type="hidden" name="action" value="delete_user">
                            <input type="hidden" name="id" value="${id}">
                        `;
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            });
        </script>

</body>

</html>