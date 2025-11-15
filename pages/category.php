<?php include 'header.php'; ?>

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
                                    <tr>
                                        <td>CAT-001</td>
                                        <td>Office Supplies</td>
                                        <td class="text-muted">General office supplies and stationery</td>
                                        <td>3</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-secondary btn-icon"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal1">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger btn-icon">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>CAT-002</td>
                                        <td>Electronics</td>
                                        <td class="text-muted">Electronic devices and accessories</td>
                                        <td>5</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-secondary btn-icon"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal2">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger btn-icon">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>CAT-003</td>
                                        <td>Furniture</td>
                                        <td class="text-muted">Office furniture and fixtures</td>
                                        <td>2</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-secondary btn-icon"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal3">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger btn-icon">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>CAT-004</td>
                                        <td>Hardware Tools</td>
                                        <td class="text-muted">Tools and hardware equipment</td>
                                        <td>4</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-secondary btn-icon"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal4">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger btn-icon">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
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
                                <form>
                                    <div class="mb-3">
                                        <label for="categoryName" class="form-label">Category Name</label>
                                        <input type="text" id="categoryName" class="form-control"
                                            placeholder="Enter category name" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea id="description" class="form-control" rows="3"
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

                <!-- Example Edit Modal -->
                <div class="modal fade" id="editCategoryModal1" tabindex="-1" aria-labelledby="editCategoryModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Category</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form>
                                    <div class="mb-3">
                                        <label class="form-label">Category Name</label>
                                        <input type="text" class="form-control" value="Office Supplies" />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" rows="3">
General office supplies and stationery</textarea>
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

    </body>
</html>