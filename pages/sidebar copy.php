<?php
// Define role-based menu access
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// Menu structure with role permissions
$menu_items = [
    ['url' => 'dashboard.php', 'label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'page' => 'dashboard', 'roles' => ['admin', 'hr_user', 'account_user']],
    ['url' => 'assets.php', 'label' => 'Assets', 'icon' => 'bi-box-seam', 'page' => 'assets', 'roles' => ['admin', 'hr_user']],
    ['url' => 'inventory.php', 'label' => 'Inventory', 'icon' => 'bi-archive', 'page' => 'inventory', 'roles' => ['admin', 'hr_user']],
    ['url' => 'category.php', 'label' => 'Category', 'icon' => 'bi-archive', 'page' => 'category', 'roles' => ['admin', 'hr_user']],
    ['url' => 'sub_category.php', 'label' => 'Sub Category', 'icon' => 'bi-archive', 'page' => 'sub_category', 'roles' => ['admin', 'hr_user']],
    ['url' => 'create_user.php', 'label' => 'User Management', 'icon' => 'bi-people', 'page' => 'create_user', 'roles' => ['admin', 'hr_user']],
    ['url' => 'purchases.php', 'label' => 'Purchases', 'icon' => 'bi-cart-check', 'page' => 'purchases', 'roles' => ['admin', 'hr_user']],
    ['url' => 'inventory_details.php', 'label' => 'Inventory Archive', 'icon' => 'bi-cart-check', 'page' => 'archive', 'roles' => ['admin', 'hr_user']],
    ['url' => 'vendor_list.php', 'label' => 'Vendor Archive', 'icon' => 'bi-file-earmark-text', 'page' => 'vendor', 'roles' => ['admin', 'account_user']],
    ['url' => 'test.php', 'label' => 'Bill', 'icon' => 'bi-file-earmark-text', 'page' => 'bill', 'roles' => ['admin', 'account_user']],
];

// Admin-only menu
$admin_items = [
    ['url' => 'privilege_management.php', 'label' => 'Privilege Management', 'icon' => 'bi-shield-lock', 'page' => 'privilege', 'roles' => ['admin']],
];
?>

<div class="col-md-2 sidebar d-flex flex-column">
  <h4 class="py-4">AssetFlow
    <hr>
  </h4>
  
  <?php foreach ($menu_items as $item): ?>
    <?php if (in_array($role, $item['roles'])): ?>
      <a href="<?php echo $item['url']; ?>" class="<?= ($activePage == $item['page']) ? 'active' : '' ?>">
        <i class="bi <?php echo $item['icon']; ?> me-2"></i> <?php echo $item['label']; ?>
      </a>
    <?php endif; ?>
  <?php endforeach; ?>

  <?php if ($role === 'admin'): ?>
    <hr class="my-3">
    <small class="text-light ms-3 mb-2 d-block"><strong>Admin Panel</strong></small>
    <?php foreach ($admin_items as $item): ?>
      <a href="<?php echo $item['url']; ?>" class="<?= ($activePage == $item['page']) ? 'active' : '' ?>">
        <i class="bi <?php echo $item['icon']; ?> me-2"></i> <?php echo $item['label']; ?>
      </a>
    <?php endforeach; ?>
  <?php endif; ?>

  <hr class="my-3">
  <div class="mt-auto pb-3">
    <small class="text-light d-block mb-2">Logged in as:</small>
    <small class="text-success d-block mb-1"><?php echo htmlspecialchars($_SESSION['username']); ?></small>
    <small class="text-info d-block mb-3"><?php echo ucfirst(str_replace('_', ' ', $role)); ?></small>
    <a href="logout.php" class="btn btn-danger btn-sm w-100">
      <i class="bi bi-box-arrow-right me-2"></i>Logout
    </a>
  </div>
</div>