<?php include 'header.php'; ?>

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
                  <!-- Sample Row -->
                  <tr>
                    <td>1</td>
                    <td>Printer Ink</td>
                    <td>Office Supplies</td>
                    <td>Ink cartridges for printers</td>
                    <td>
                      <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editSubCategoryModal1">
                        <i class="bi bi-pencil"></i>
                      </button>
                      <button class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                      </button>
                    </td>
                  </tr>
                  <!-- Add dynamic rows here -->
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
                  <form>
                    <div class="mb-3">
                      <label for="parentCategory" class="form-label">Select Category</label>
                      <select id="parentCategory" class="form-select">
                        <option value="">Choose...</option>
                        <option value="Office Supplies">Office Supplies</option>
                        <option value="Electronics">Electronics</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="subCategoryName" class="form-label">Sub-Category Name</label>
                      <input type="text" id="subCategoryName" class="form-control" placeholder="Enter sub-category name" />
                    </div>
                    <div class="mb-3">
                      <label for="subDescription" class="form-label">Description</label>
                      <textarea id="subDescription" class="form-control" rows="3" placeholder="Enter description"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Sub-Category</button>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <!-- Edit Sub-Category Modal -->
          <div class="modal fade" id="editSubCategoryModal1" tabindex="-1" aria-labelledby="editSubCategoryModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Sub-Category</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form>
                    <div class="mb-3">
                      <label class="form-label">Parent Category</label>
                      <select class="form-select">
                        <option selected>Office Supplies</option>
                        <option>Electronics</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Sub-Category Name</label>
                      <input type="text" class="form-control" value="Printer Ink" />
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Description</label>
                      <textarea class="form-control" rows="3">Ink cartridges for printers</textarea>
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
</body>
</html>