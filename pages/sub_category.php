<?php
// DB CONNECTION & HANDLERS
$mysqli = new mysqli("localhost", "root", "", "assetflow");
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

$error_message = '';

// ADD SUB-CATEGORY
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_subcategory') {
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $sub_cat_code = isset($_POST['sub_cat_code']) ? trim($_POST['sub_cat_code']) : '';

    if ($category === '' || $name === '') {
        $error_message = 'Category and Sub-Category Name are required.';
    } else {
        // Check for duplicate entry (category + name)
        $check_stmt = $mysqli->prepare("SELECT `id` FROM sub_category WHERE `category`=? AND `name`=?");
        if ($check_stmt) {
            $check_stmt->bind_param('ss', $category, $name);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            if ($check_result->num_rows > 0) {
                $error_message = 'Duplicate entry: A sub-category with this name already exists under the selected category.';
                $check_stmt->close();
            } else {
                $check_stmt->close();
                $stmt = $mysqli->prepare("INSERT INTO sub_category (`category`, `name`, `description`, `sub_cat_code`) VALUES (?, ?, ?, ?)");
                if (!$stmt) {
                    $error_message = 'Prepare failed: ' . $mysqli->error;
                } else {
                    $stmt->bind_param('ssss', $category, $name, $description, $sub_cat_code);
                    if ($stmt->execute()) {
                        $stmt->close();
                        header('Location: sub_category.php?added=1');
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

// EDIT SUB-CATEGORY
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_subcategory') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $sub_cat_code = isset($_POST['sub_cat_code']) ? trim($_POST['sub_cat_code']) : '';

    if ($id <= 0 || $category === '' || $name === '') {
        $error_message = 'Invalid data. Category and Name are required.';
    } else {
        // Check for duplicate entry (category + name) excluding current record
        $check_stmt = $mysqli->prepare("SELECT `id` FROM sub_category WHERE `category`=? AND `name`=? AND `id`!=?");
        if ($check_stmt) {
            $check_stmt->bind_param('ssi', $category, $name, $id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            if ($check_result->num_rows > 0) {
                $error_message = 'Duplicate entry: A sub-category with this name already exists under the selected category.';
                $check_stmt->close();
            } else {
                $check_stmt->close();
                $stmt = $mysqli->prepare("UPDATE sub_category SET `category`=?, `name`=?, `description`=?, `sub_cat_code`=? WHERE `id`=?");
                if (!$stmt) {
                    $error_message = 'Prepare failed: ' . $mysqli->error;
                } else {
                    $stmt->bind_param('ssssi', $category, $name, $description, $sub_cat_code, $id);
                    if ($stmt->execute()) {
                        $stmt->close();
                        header('Location: sub_category.php?updated=1');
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

// DELETE SUB-CATEGORY
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_subcategory') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id <= 0) {
        $error_message = 'Invalid ID.';
    } else {
        $stmt = $mysqli->prepare("DELETE FROM sub_category WHERE `id`=?");
        if (!$stmt) {
            $error_message = 'Prepare failed: ' . $mysqli->error;
        } else {
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $stmt->close();
                header('Location: sub_category.php?deleted=1');
                exit;
            } else {
                $error_message = 'Delete failed: ' . $stmt->error;
                $stmt->close();
            }
        }
    }
}

include 'header.php';

// Fetch categories for dropdown
$categories_result = $mysqli->query("SELECT `id`, `name` FROM category ORDER BY `name` ASC");
if (!$categories_result) {
    die("Query failed: " . $mysqli->error);
}

// Fetch sub-categories for table
$subcategories_result = $mysqli->query("SELECT `id`, `category`, `name`, `description`, `sub_cat_code` FROM sub_category ORDER BY `id` DESC");
if (!$subcategories_result) {
    die("Query failed: " . $mysqli->error);
}
?>

<body>
  <div class="container-fluid">
    <div class="row">
      <?php
      $activePage = 'sub_category';
      include 'sidebar.php';
      ?>

      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <div class="container my-4">
          <?php if (isset($_GET['added'])): ?>
              <div class="alert alert-success">Sub-Category added successfully.</div>
          <?php endif; ?>
          <?php if (isset($_GET['updated'])): ?>
              <div class="alert alert-success">Sub-Category updated successfully.</div>
          <?php endif; ?>
          <?php if (isset($_GET['deleted'])): ?>
              <div class="alert alert-success">Sub-Category deleted successfully.</div>
          <?php endif; ?>
          <?php if (!empty($error_message)): ?>
              <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
          <?php endif; ?>
          <!-- Header -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
              <h1 class="fw-bold">Sub-Categories</h1>
              <p class="text-muted-foreground mb-0">Manage sub-categories under each category</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubCategoryModal">
              <i class="bi bi-plus-lg me-2"></i>Add Sub-Category
            </button>
          </div>

          <!-- Search -->
          <div class="card mb-4">
            <div class="card-body">
              <div class="position-relative">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" class="form-control ps-5" placeholder="Search sub-categories..." />
              </div>
            </div>
          </div>

          <!-- Sub-Category Table -->
          <div class="card">
            <div class="card-body">
              <table class="table table-bordered">
                <thead class="table-light">
                  <tr>
                    <th>#</th>
                    <th>Sub-Category Name</th>
                    <th>Parent Category</th>
                    <th>Description</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($subcategories_result && $subcategories_result->num_rows > 0): ?>
                      <?php $i = 1; while ($row = $subcategories_result->fetch_assoc()): ?>
                          <tr>
                              <td><?php echo $i++; ?></td>
                              <td><?php echo htmlspecialchars($row['name']); ?></td>
                              <td><?php echo htmlspecialchars($row['category']); ?></td>
                              <td><?php echo htmlspecialchars($row['description'] ?? ''); ?></td>
                              <td>
                                  <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editSubCategoryModal" data-id="<?php echo $row['id']; ?>" data-category="<?php echo htmlspecialchars($row['category']); ?>" data-name="<?php echo htmlspecialchars($row['name']); ?>" data-desc="<?php echo htmlspecialchars($row['description'] ?? ''); ?>" data-code="<?php echo htmlspecialchars($row['sub_cat_code'] ?? ''); ?>">
                                      <i class="bi bi-pencil"></i>
                                  </button>
                                  <button class="btn btn-sm btn-outline-danger delete-subcategory" data-id="<?php echo $row['id']; ?>">
                                      <i class="bi bi-trash"></i>
                                  </button>
                              </td>
                          </tr>
                      <?php endwhile; ?>
                  <?php else: ?>
                      <tr>
                          <td colspan="5" class="text-center text-muted py-3">No sub-categories found.</td>
                      </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Add Sub-Category Modal -->
          <div class="modal fade" id="addSubCategoryModal" tabindex="-1" aria-labelledby="addSubCategoryModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="addSubCategoryModalLabel">Add New Sub-Category</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form method="post" id="addSubCategoryForm">
                    <input type="hidden" name="action" value="add_subcategory">
                    <div class="mb-3">
                      <label for="parentCategory" class="form-label">Select Category</label>
                      <select id="parentCategory" name="category" class="form-select" required>
                        <option value="">Choose...</option>
                        <?php 
                        $categories_result->data_seek(0);
                        while ($cat = $categories_result->fetch_assoc()): 
                        ?>
                          <option value="<?php echo htmlspecialchars($cat['name']); ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endwhile; ?>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="subCategoryName" class="form-label">Sub-Category Name</label>
                      <input type="text" id="subCategoryName" name="name" class="form-control" placeholder="Enter sub-category name" required />
                    </div>
                    <div class="mb-3">
                      <label for="subCatCode" class="form-label">Sub-Category Code</label>
                      <input type="text" id="subCatCode" name="sub_cat_code" class="form-control" placeholder="Enter sub-category code" />
                    </div>
                    <div class="mb-3">
                      <label for="subDescription" class="form-label">Description</label>
                      <textarea id="subDescription" name="description" class="form-control" rows="3" placeholder="Enter description"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Sub-Category</button>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <!-- Edit Sub-Category Modal -->
          <div class="modal fade" id="editSubCategoryModal" tabindex="-1" aria-labelledby="editSubCategoryModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Sub-Category</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form id="editSubCategoryForm" method="post">
                    <input type="hidden" name="action" value="edit_subcategory">
                    <input type="hidden" name="id" id="editSubId">
                    <div class="mb-3">
                      <label class="form-label">Parent Category</label>
                      <select name="category" id="editSubCategory" class="form-select" required>
                        <option value="">Choose...</option>
                        <?php 
                        $categories_result->data_seek(0);
                        while ($cat = $categories_result->fetch_assoc()): 
                        ?>
                          <option value="<?php echo htmlspecialchars($cat['name']); ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endwhile; ?>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Sub-Category Name</label>
                      <input type="text" name="name" id="editSubName" class="form-control" required />
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Sub-Category Code</label>
                      <input type="text" name="sub_cat_code" id="editSubCode" class="form-control" />
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Description</label>
                      <textarea name="description" id="editSubDesc" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                  </form>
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

    <script>
        // Populate edit modal with sub-category data
        document.getElementById('editSubCategoryModal').addEventListener('show.bs.modal', function (e) {
            const btn = e.relatedTarget;
            const id = btn.getAttribute('data-id');
            const category = btn.getAttribute('data-category');
            const name = btn.getAttribute('data-name');
            const desc = btn.getAttribute('data-desc');
            const code = btn.getAttribute('data-code');

            document.getElementById('editSubId').value = id;
            document.getElementById('editSubCategory').value = category;
            document.getElementById('editSubName').value = name;
            document.getElementById('editSubCode').value = code;
            document.getElementById('editSubDesc').value = desc;
        });

        // Delete sub-category with confirmation
        document.querySelectorAll('.delete-subcategory').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete this sub-category?')) {
                    const id = this.getAttribute('data-id');
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.innerHTML = `
                        <input type="hidden" name="action" value="delete_subcategory">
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