<?php
include 'header.php';

$ITEM_CODE = "item_code";
$ITEM_NAME = "item_name";
$SUB_CATEGORY = "sub_category";
$CATEGORY = "category";
$BRANCH = "branch";
$LOCATION = "location";
$OWNER = "owner";
$ACQUIRED_DATE = "acquired_date";
$PURCHASE_PRICE = "purchase_price";
$MANUFACTURER = "manufacturer";
$MODEL = "model";
$ASSET_CODE = "asset_code";
$SUB_CATEGORY_CODE = "sub_category_code";
$USER_COMPANY = "user_company";
$REMARKS = "remarks";
$OWNER_COMPANY = "owner_company";
$CREATED_AT = "created_at";
$UPDATED_AT = "updated_at";

?>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php
            $activePage = 'inventory';
            include 'sidebar.php';
            ?>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <h3 class="mb-4 fw-semibold">Inventory Overview</h3>

                <!-- Inventory Table -->
                <div class="card p-4 mb-4 shadow-sm rounded">
                    <!-- <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">Inventory List</h5>
            <button class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Add Inventory</button>
          </div> -->
                    <div class="d-flex justify-content-between mb-3">
                        <input type="text" class="form-control w-50" placeholder="Search inventory...">
                        <button class="btn btn-outline-secondary"><i class="bi bi-funnel-fill me-1"></i>
                            Filters</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Inventory ID</th>
                                    <th>Item</th>
                                    <th>Category</th>
                                    <th>Quantity</th>
                                    <th>Location</th>
                                    <th>Last Updated</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>INV-001</td>
                                    <td>HP EliteBook</td>
                                    <td>Electronics</td>
                                    <td>15</td>
                                    <td>Office A</td>
                                    <td>2023-10-20</td>
                                    <td><span class="badge bg-success">In Stock</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                                </tr>
                                <tr>
                                    <td>INV-002</td>
                                    <td>Whiteboards</td>
                                    <td>Stationery</td>
                                    <td>8</td>
                                    <td>Meeting Room</td>
                                    <td>2023-11-01</td>
                                    <td><span class="badge bg-danger">Low Stock</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>