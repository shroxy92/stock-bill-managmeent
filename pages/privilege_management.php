<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

// only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header('Location: dashboard.php');
  exit;
}

require_once __DIR__ . '/../config/db.php';

// create privileges tables if not exists
$conn->query("CREATE TABLE IF NOT EXISTS privileges (
  id INT AUTO_INCREMENT PRIMARY KEY,
  priv_key VARCHAR(100) NOT NULL UNIQUE,
  label VARCHAR(255) NOT NULL,
  description TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$conn->query("CREATE TABLE IF NOT EXISTS user_privileges (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  priv_key VARCHAR(100) NOT NULL,
  allowed TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY user_priv_unique (user_id, priv_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// default privileges (match sidebar keys)
$defaultPrivileges = [
  ['priv_key' => 'dashboard', 'label' => 'Dashboard', 'description' => 'Access to dashboard'],
  ['priv_key' => 'assets', 'label' => 'Assets', 'description' => 'Manage assets'],
  ['priv_key' => 'inventory', 'label' => 'Inventory', 'description' => 'Manage inventory'],
  ['priv_key' => 'category', 'label' => 'Category', 'description' => 'Manage categories'],
  ['priv_key' => 'sub_category', 'label' => 'Sub Category', 'description' => 'Manage sub-categories'],
  ['priv_key' => 'create_user', 'label' => 'User Management', 'description' => 'Create / edit users'],
  ['priv_key' => 'purchases', 'label' => 'Purchases', 'description' => 'Manage purchases'],
  ['priv_key' => 'archive', 'label' => 'Inventory Archive', 'description' => 'View inventory archive'],
  ['priv_key' => 'vendor', 'label' => 'Vendor Archive', 'description' => 'View vendor archive'],
  ['priv_key' => 'bill', 'label' => 'Bill', 'description' => 'Manage bills'],
  ['priv_key' => 'privilege', 'label' => 'Privilege Management', 'description' => 'Manage user privileges'],
];

// seed privileges table if missing
$ins = $conn->prepare('INSERT IGNORE INTO privileges (priv_key, label, description) VALUES (?, ?, ?)');
foreach ($defaultPrivileges as $p) {
  $ins->bind_param('sss', $p['priv_key'], $p['label'], $p['description']);
  $ins->execute();
}
$ins->close();

// Auto-seed user_privileges based on roles (if user has no privileges yet)
$rolePrivileges = [
  'admin' => ['dashboard', 'assets', 'inventory', 'category', 'sub_category', 'create_user', 'purchases', 'archive', 'vendor', 'bill', 'privilege'],
  'hr_user' => ['dashboard', 'assets', 'inventory', 'category', 'sub_category', 'create_user', 'purchases', 'archive'],
  'accounce_user' => ['dashboard', 'vendor', 'bill'],
];

// Get all users
$allUsers = $conn->query('SELECT id, role FROM users');
while ($user = $allUsers->fetch_assoc()) {
  // Check if user has any privileges already
  $checkStmt = $conn->prepare('SELECT COUNT(*) as cnt FROM user_privileges WHERE user_id = ?');
  $checkStmt->bind_param('i', $user['id']);
  $checkStmt->execute();
  $checkRes = $checkStmt->get_result();
  $checkRow = $checkRes->fetch_assoc();
  $checkStmt->close();
  
  // If no privileges exist for this user, seed them based on role
  if ($checkRow['cnt'] == 0 && isset($rolePrivileges[$user['role']])) {
    $seedStmt = $conn->prepare('INSERT INTO user_privileges (user_id, priv_key, allowed) VALUES (?, ?, 1)');
    foreach ($rolePrivileges[$user['role']] as $privKey) {
      $seedStmt->bind_param('is', $user['id'], $privKey);
      $seedStmt->execute();
    }
    $seedStmt->close();
  }
}

// handle AJAX actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  $action = $_POST['action'];
  if ($action === 'get_user_privs' && isset($_POST['user_id'])) {
    $uid = intval($_POST['user_id']);
    $stmt = $conn->prepare('SELECT priv_key FROM user_privileges WHERE user_id = ? AND allowed = 1');
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    $keys = [];
    while ($r = $res->fetch_assoc()) $keys[] = $r['priv_key'];
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'privs' => $keys]);
    exit;
  }

  if ($action === 'save_user_privs' && isset($_POST['user_id'])) {
    $uid = intval($_POST['user_id']);
    $privs = isset($_POST['privs']) && is_array($_POST['privs']) ? $_POST['privs'] : [];
    // start transaction
    $conn->begin_transaction();
    try {
      // remove existing for user
      $del = $conn->prepare('DELETE FROM user_privileges WHERE user_id = ?');
      $del->bind_param('i', $uid);
      $del->execute();
      $del->close();

      if (count($privs) > 0) {
        $ins = $conn->prepare('INSERT INTO user_privileges (user_id, priv_key, allowed) VALUES (?, ?, 1)');
        foreach ($privs as $pk) {
          $key = substr($pk, 0, 100);
          $ins->bind_param('is', $uid, $key);
          $ins->execute();
        }
        $ins->close();
      }

      $conn->commit();
      header('Content-Type: application/json');
      echo json_encode(['success' => true]);
    } catch (Exception $e) {
      $conn->rollback();
      header('Content-Type: application/json');
      echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
  }
}

// fetch all privileges and users for the UI
$privRes = $conn->query('SELECT priv_key, label, description FROM privileges ORDER BY id ASC');
$privileges = [];
while ($r = $privRes->fetch_assoc()) $privileges[] = $r;

$usersRes = $conn->query('SELECT id, username, role FROM users ORDER BY username ASC');

?>
<?php include __DIR__ . '/header.php'; ?>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <?php
        $activePage = 'privilege';
        include 'sidebar.php';
      ?>
      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <h3 class="mb-4 fw-semibold">Privilege Management</h3>
        <p class="text-muted">Grant or revoke individual privileges to users.</p>

        <div class="card">
          <div class="card-body">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>User</th>
                  <th>Role</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  // Reset pointer to fetch users again
                  $usersRes = $conn->query('SELECT id, username, role FROM users ORDER BY username ASC');
                  while ($u = $usersRes->fetch_assoc()) : 
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars($u['username']); ?></td>
                    <td><?php echo htmlspecialchars($u['role']); ?></td>
                    <td>
                      <button class="btn btn-sm btn-primary edit-privs" data-user-id="<?php echo $u['id']; ?>" data-username="<?php echo htmlspecialchars($u['username']); ?>">Edit Privileges</button>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="privModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Edit Privileges for <span id="privUsername"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form id="privForm">
                  <input type="hidden" name="user_id" id="privUserId" value="">
                  <div class="row">
                    <?php foreach ($privileges as $p) : ?>
                      <div class="col-md-4 mb-3">
                        <div class="form-check">
                          <input class="form-check-input priv-checkbox" type="checkbox" value="<?php echo htmlspecialchars($p['priv_key']); ?>" id="priv_<?php echo htmlspecialchars($p['priv_key']); ?>" name="privs[]">
                          <label class="form-check-label" for="priv_<?php echo htmlspecialchars($p['priv_key']); ?>"><?php echo htmlspecialchars($p['label']); ?></label>
                          <div class="small text-muted"><?php echo htmlspecialchars($p['description']); ?></div>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </form>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="savePrivs" class="btn btn-primary">Save Changes</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function initPrivilegeModal() {
  console.log('Initializing privilege modal...');
  
  var privModal = new bootstrap.Modal(document.getElementById('privModal'), {backdrop: 'static'});
  var editButtons = document.querySelectorAll('.edit-privs');
  var saveButton = document.getElementById('savePrivs');
  
  console.log('Found ' + editButtons.length + ' edit buttons');
  
  // Event listener for Edit Privileges buttons
  editButtons.forEach(function(btn, index){
    btn.addEventListener('click', function(e){
      e.preventDefault();
      console.log('Edit button clicked for user ID:', this.getAttribute('data-user-id'));
      
      var uid = this.getAttribute('data-user-id');
      var username = this.getAttribute('data-username');
      
      document.getElementById('privUserId').value = uid;
      document.getElementById('privUsername').textContent = username;
      
      // Clear all checkboxes
      document.querySelectorAll('.priv-checkbox').forEach(function(cb){
        cb.checked = false;
      });
      
      // Fetch current user privileges via AJAX
      var requestBody = new URLSearchParams();
      requestBody.append('action', 'get_user_privs');
      requestBody.append('user_id', uid);
      
      fetch(window.location.href, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: requestBody
      })
      .then(function(response){ 
        console.log('Response status:', response.status);
        return response.json(); 
      })
      .then(function(data){
        console.log('Received data:', data);
        if (data.success) {
          // Check the privileges this user has
          data.privs.forEach(function(privKey){
            var checkbox = document.querySelector('.priv-checkbox[value="' + privKey + '"]');
            if (checkbox) {
              checkbox.checked = true;
              console.log('Checked privilege:', privKey);
            }
          });
        }
        // Show modal
        console.log('Showing modal...');
        privModal.show();
      })
      .catch(function(error){
        console.error('Error fetching privileges:', error);
        alert('Error loading user privileges: ' + error.message);
      });
    });
  });

  // Event listener for Save button
  if (saveButton) {
    saveButton.addEventListener('click', function(e){
      e.preventDefault();
      console.log('Save button clicked');
      
      var userId = document.getElementById('privUserId').value;
      var selectedPrivs = [];
      
      document.querySelectorAll('.priv-checkbox:checked').forEach(function(cb){
        selectedPrivs.push(cb.value);
      });
      
      console.log('Selected privileges:', selectedPrivs);
      
      var formData = new FormData();
      formData.append('action', 'save_user_privs');
      formData.append('user_id', userId);
      selectedPrivs.forEach(function(priv){
        formData.append('privs[]', priv);
      });
      
      fetch(window.location.href, {
        method: 'POST',
        body: formData
      })
      .then(function(response){ 
        console.log('Save response status:', response.status);
        return response.json(); 
      })
      .then(function(data){
        console.log('Save response data:', data);
        if (data.success) {
          privModal.hide();
          alert('Privileges updated successfully');
          location.reload();
        } else {
          alert('Error: ' + (data.error || 'Failed to update privileges'));
        }
      })
      .catch(function(error){
        console.error('Error saving privileges:', error);
        alert('Error saving privileges: ' + error.message);
      });
    });
  }
}

// Run when DOM is ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initPrivilegeModal);
} else {
  initPrivilegeModal();
}
</script>
