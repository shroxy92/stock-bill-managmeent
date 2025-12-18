<div class="col-md-2 sidebar d-flex flex-column">
  <h4 class="py-4">AssetFlow
    <hr>
  </h4>
  <a href="dashboard.php" class="<?= ($activePage == 'dashboard') ? 'active' : '' ?>">
    <i class="bi bi-speedometer2 me-2"></i> Dashboard
  </a>
  <a href="assets.php" class="<?= ($activePage == 'assets') ? 'active' : '' ?>">
    <i class="bi bi-box-seam me-2"></i> Assets
  </a>
  <a href="inventory.php" class="<?= ($activePage == 'inventory') ? 'active' : '' ?>">
    <i class="bi bi-archive me-2"></i> Inventory
  </a>
  <a href="category.php" class="<?= ($activePage == 'category') ? 'active' : '' ?>">
    <i class="bi bi-archive me-2"></i> Category
  </a>
  <a href="sub_category.php" class="<?= ($activePage == 'sub_category') ? 'active' : '' ?>">
    <i class="bi bi-archive me-2"></i> Sub Category
  </a>
  <a href="create_user.php" class="<?= ($activePage == 'create_user') ? 'active' : '' ?>">
    <i class="bi bi-archive me-2"></i> User Management
  </a>
  <a href="purchases.php" class="<?= ($activePage == 'purchases') ? 'active' : '' ?>">
    <i class="bi bi-cart-check me-2"></i> Purchases
  </a>
  <a href="inventory_details.php" class="<?= ($activePage == 'archive') ? 'active' : '' ?>">
    <i class="bi bi-cart-check me-2"></i>Inventory Archive
  </a>
  <!-- <a href="depreciation.php" class="<?= ($activePage == 'depreciation') ? 'active' : '' ?>">
    <i class="bi bi-bar-chart-line me-2"></i> Depreciation
  </a> -->
  <a href="vendor_list.php" class="<?= ($activePage == 'vendor') ? 'active' : '' ?>">
    <i class="bi bi-file-earmark-text me-2"></i> Vendor Archive
  </a>
  <a href="test.php" class="<?= ($activePage == 'bill') ? 'active' : '' ?>">
    <i class="bi bi-file-earmark-text me-2"></i> Bill
  </a>
  <hr class="my-3">
  <div class="mt-auto pb-3">
    <small class="text-light d-block mb-2">Logged in as:</small>
    <small class="text-success d-block mb-3"><?php echo htmlspecialchars($_SESSION['username']); ?></small>
    <a href="logout.php" class="btn btn-danger btn-sm w-100">
      <i class="bi bi-box-arrow-right me-2"></i>Logout
    </a>
  </div>
</div>