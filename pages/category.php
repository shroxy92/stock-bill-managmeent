<?php
// ----------------------
// CATEGORY INSERT HANDLER
// ----------------------
$mysqli = new mysqli("localhost", "root", "", "assetflow");
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

$error_message = '';

// ADD CATEGORY
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_category') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $cat_code = isset($_POST['cat_code']) ? trim($_POST['cat_code']) : '';

    if ($name === '') {
        $error_message = 'Category name is required.';
    } else {
        $stmt = $mysqli->prepare("INSERT INTO category (`name`,`description`,`cat_code`) VALUES (?,?,?)");
        if (!$stmt) {
            $error_message = 'Prepare failed: ' . $mysqli->error;
        } else {
            $stmt->bind_param('sss', $name, $description, $cat_code);
            if ($stmt->execute()) {
                $stmt->close();
                header('Location: category.php?added=1');
                exit;
            } else {
                $error_message = 'Insert failed: ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

// EDIT CATEGORY
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_category') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $cat_code = isset($_POST['cat_code']) ? trim($_POST['cat_code']) : '';

    if ($id <= 0) {
        $error_message = 'Invalid category ID.';
    } elseif ($name === '') {
        $error_message = 'Category name is required.';
    } else {
        $stmt = $mysqli->prepare("UPDATE category SET `name`=?, `description`=?, `cat_code`=? WHERE `id`=?");
        if (!$stmt) {
            $error_message = 'Prepare failed: ' . $mysqli->error;
        } else {
            $stmt->bind_param('sssi', $name, $description, $cat_code, $id);
            if ($stmt->execute()) {
                $stmt->close();
                header('Location: category.php?updated=1');
                exit;
            } else {
                $error_message = 'Update failed: ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

// DELETE CATEGORY
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_category') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id <= 0) {
        $error_message = 'Invalid category ID.';
    } else {
        $stmt = $mysqli->prepare("DELETE FROM category WHERE `id`=?");
        if (!$stmt) {
            $error_message = 'Prepare failed: ' . $mysqli->error;
        } else {
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $stmt->close();
                header('Location: category.php?deleted=1');
                exit;
            } else {
                $error_message = 'Delete failed: ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

include 'header.php';

// Fetch all categories with sub-category count
$categories = $mysqli->query("
    SELECT c.`id`, c.`name`, c.`description`, c.`cat_code`, 
           COUNT(s.`id`) AS sub_count 
    FROM category c 
    LEFT JOIN sub_category s ON c.`name` = s.`category` 
    GROUP BY c.`id` 
    ORDER BY c.`id` DESC
");
if (!$categories) {
    die("Query failed: " . $mysqli->error);
}
?>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php
            $activePage = 'category';
            include 'sidebar.php';
            ?>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="container my-4">
                    <?php if (isset($_GET['added'])): ?>
                        <div class="alert alert-success">Category added successfully.</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['updated'])): ?>
                        <div class="alert alert-success">Category updated successfully.</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['deleted'])): ?>
                        <div class="alert alert-success">Category deleted successfully.</div>
                    <?php endif; ?>
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                    <?php endif; ?>
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="fw-bold">Categories</h1>
                            <p class="text-muted-foreground mb-0">Manage product categories</p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                            <i class="bi bi-plus-lg me-2"></i>Add Category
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
                                        <th>Category ID</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Sub-Categories</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($categories && $categories->num_rows > 0): ?>
                                        <?php while ($row = $categories->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['cat_code'] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                                <td class="text-muted"><?php echo htmlspecialchars($row['description'] ?? ''); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-link text-primary sub-count-btn" data-bs-toggle="modal" data-bs-target="#subCategoryModal" data-category="<?php echo htmlspecialchars($row['name']); ?>">
                                                        <?php echo intval($row['sub_count']); ?>
                                                    </button>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-secondary btn-icon" data-bs-toggle="modal" data-bs-target="#editCategoryModal" data-id="<?php echo $row['id']; ?>" data-name="<?php echo htmlspecialchars($row['name']); ?>" data-desc="<?php echo htmlspecialchars($row['description'] ?? ''); ?>" data-code="<?php echo htmlspecialchars($row['cat_code'] ?? ''); ?>">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger btn-icon delete-btn" data-id="<?php echo $row['id']; ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">No categories found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Add Category Modal -->
                <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addCategoryModalLabel">
                                    Add New Category
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="post" id="addCategoryForm">
                                    <input type="hidden" name="action" value="add_category">
                                    <div class="mb-3">
                                        <label for="categoryName" class="form-label">Category Name</label>
                                        <input type="text" id="categoryName" name="name" class="form-control"
                                            placeholder="Enter category name" required />
                                    </div>
                                    <div class="mb-3">
                                        <label for="catCode" class="form-label">Category Code</label>
                                        <input type="text" id="catCode" name="cat_code" class="form-control"
                                            placeholder="Enter category code (e.g. CAT-005)" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea id="description" name="description" class="form-control" rows="3"
                                            placeholder="Enter category description"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        Save Category
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Category Modal -->
                <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="editCategoryForm" method="post">
                                    <input type="hidden" name="action" value="edit_category">
                                    <input type="hidden" name="id" id="editCatId">
                                    <div class="mb-3">
                                        <label class="form-label">Category Name</label>
                                        <input type="text" name="name" id="editCatName" class="form-control" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Category Code</label>
                                        <input type="text" name="cat_code" id="editCatCode" class="form-control" />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" id="editCatDesc" class="form-control" rows="3"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        Save Changes
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sub-Categories Modal -->
                <div class="modal fade" id="subCategoryModal" tabindex="-1" aria-labelledby="subCategoryModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="subCategoryModalLabel">Sub-Categories</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" id="subCategoryList">
                                <!-- Loaded via JS -->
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
            // Populate edit modal with category data
            document.getElementById('editCategoryModal').addEventListener('show.bs.modal', function (e) {
                const btn = e.relatedTarget;
                const id = btn.getAttribute('data-id');
                const name = btn.getAttribute('data-name');
                const desc = btn.getAttribute('data-desc');
                const code = btn.getAttribute('data-code');

                document.getElementById('editCatId').value = id;
                document.getElementById('editCatName').value = name;
                document.getElementById('editCatCode').value = code;
                document.getElementById('editCatDesc').value = desc;
            });

            // Delete category with confirmation
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (confirm('Are you sure you want to delete this category?')) {
                        const id = this.getAttribute('data-id');
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.innerHTML = `
                            <input type="hidden" name="action" value="delete_category">
                            <input type="hidden" name="id" value="${id}">
                        `;
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            });

            // Load sub-categories when modal opens
            document.getElementById('subCategoryModal').addEventListener('show.bs.modal', function (e) {
                const btn = e.relatedTarget;
                const category = btn.getAttribute('data-category');

                fetch('get_subcategories.php?category=' + encodeURIComponent(category))
                    .then(response => response.json())
                    .then(data => {
                        let html = '';
                        if (data.length > 0) {
                            html = '<ul class="list-group">';
                            data.forEach(name => {
                                html += `<li class="list-group-item">${escapeHtml(name)}</li>`;
                            });
                            html += '</ul>';
                        } else {
                            html = '<p class="text-muted">No sub-categories found.</p>';
                        }
                        document.getElementById('subCategoryList').innerHTML = html;
                    })
                    .catch(err => {
                        document.getElementById('subCategoryList').innerHTML = '<p class="text-danger">Error loading sub-categories.</p>';
                    });
            });

            // Helper function to escape HTML
            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }
        </script>

    </body>
</html>