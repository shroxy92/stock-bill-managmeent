<div class="col-md-2 sidebar d-flex flex-column">
  <h4 class="py-4">AssetFlow
    <hr>
  </h4>
  <?php
  // determine current active page key
  $active = isset($activePage) ? $activePage : '';

  // ensure role and username exist in session
  $role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';
  $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
      $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

  // connect to DB and fetch per-user privileges (if not admin)
  $userAllowed = [];
  if ($role !== 'admin' && $user_id) {
    require_once __DIR__ . '/../config/db.php';
    $stmt = $conn->prepare("SELECT priv_key FROM user_privileges WHERE user_id = ? AND allowed = 1");
    if ($stmt) {
      $stmt->bind_param('i', $user_id);
      $stmt->execute();
      $res = $stmt->get_result();
      while ($row = $res->fetch_assoc()) {
        $userAllowed[$row['priv_key']] = true;
      }
      $stmt->close();
    }
  }

  // define all menu items with allowed roles
  $menuItems = [
    ['key' => 'dashboard', 'href' => 'dashboard.php', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard', 'roles' => ['admin','hr_user','accounce_user']],
    ['key' => 'assets', 'href' => 'assets.php', 'icon' => 'bi-box-seam', 'label' => 'Assets', 'roles' => ['admin','hr_user']],
    ['key' => 'inventory', 'href' => 'inventory.php', 'icon' => 'bi-archive', 'label' => 'Inventory', 'roles' => ['admin','hr_user']],
    ['key' => 'category', 'href' => 'category.php', 'icon' => 'bi-list-ul', 'label' => 'Category', 'roles' => ['admin','hr_user']],
    ['key' => 'sub_category', 'href' => 'sub_category.php', 'icon' => 'bi-tags', 'label' => 'Sub Category', 'roles' => ['admin','hr_user']],
    ['key' => 'create_user', 'href' => 'create_user.php', 'icon' => 'bi-people', 'label' => 'User Management', 'roles' => ['admin','hr_user']],
    ['key' => 'purchases', 'href' => 'purchases.php', 'icon' => 'bi-cart-check', 'label' => 'Purchases', 'roles' => ['admin','hr_user']],
    ['key' => 'archive', 'href' => 'inventory_details.php', 'icon' => 'bi-archive', 'label' => 'Inventory Archive', 'roles' => ['admin','hr_user']],
    ['key' => 'vendor', 'href' => 'vendor_list.php', 'icon' => 'bi-file-earmark-text', 'label' => 'Vendor Archive', 'roles' => ['admin','accounce_user']],
    ['key' => 'bill', 'href' => 'test.php', 'icon' => 'bi-file-earmark-text', 'label' => 'Bill', 'roles' => ['admin','accounce_user']],
    // Privilege Management is admin-only
    ['key' => 'privilege', 'href' => 'privilege_management.php', 'icon' => 'bi-shield-lock', 'label' => 'Privilege Management', 'roles' => ['admin']],
  ];

  // render menu items allowed for current role
  foreach ($menuItems as $item) {
    // allow if role explicitly allowed OR admin OR user has explicit privilege
    $allow = in_array($role, $item['roles']) || $role === 'admin' || isset($userAllowed[$item['key']]);
    if ($allow) {
      $isActive = ($active === $item['key']) ? 'active' : '';
      echo "<a href=\"{$item['href']}\" class=\"$isActive\">";
      echo "<i class=\"bi {$item['icon']} me-2\"></i> {$item['label']}";
      echo "</a>\n";
    }
  }
  ?>
  <hr class="my-3">
  <div class="mt-auto pb-3">
    <small class="text-light d-block mb-1">Logged in as:</small>
    <small class="text-success d-block mb-1"><?php echo htmlspecialchars($username); ?></small>
    <small class="text-light d-block mb-2">Role: <span class="text-warning"><?php echo htmlspecialchars($role); ?></span></small>
    <a href="logout.php" class="btn btn-danger btn-sm w-100">
      <i class="bi bi-box-arrow-right me-2"></i>Logout
    </a>
  </div>
</div>