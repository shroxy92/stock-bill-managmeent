<?php
session_start();
include 'header.php';
// Simulate user authentication for testing
if (!isset($_SESSION['username'])) {
  $_SESSION['user'] = [
    'username' => 'admin',
    'role' => 'Administrator'
  ];

}
?>

<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <?php
      $activePage = 'dashboard';
      include 'sidebar.php';
      ?>
      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <h3 class="mb-4 fw-semibold">Dashboard Overview</h3>

        <!-- Metrics -->
        <div class="row g-4 mb-4" id="metrics-container">
          <?php
          include '../config/db.php';
          $role = $_SESSION['role'];

          if ($role == 'accounce_user') {
            // Fetch data for accounce_user
            $total_vendor_query = "SELECT COUNT(*) as total_vendor FROM vendor";
            $total_vendor_result = $conn->query($total_vendor_query);
            $total_vendor = $total_vendor_result->fetch_assoc()['total_vendor'];

            $total_bill_query = "SELECT COUNT(*) as total_bill FROM bills";
            $total_bill_result = $conn->query($total_bill_query);
            $total_bill = $total_bill_result->fetch_assoc()['total_bill'];

            $pending_bill_query = "SELECT COUNT(*) as pending_bill FROM bills WHERE checked_by = ''";
            $pending_bill_result = $conn->query($pending_bill_query);
            $pending_bill = $pending_bill_result->fetch_assoc()['pending_bill'];

            $total_tds_query = "SELECT SUM(tds_amount) as total_tds FROM bills";
            $total_tds_result = $conn->query($total_tds_query);
            $total_tds = $total_tds_result->fetch_assoc()['total_tds'];

            $total_vds_query = "SELECT SUM(vat_amount) as total_vds FROM bills";
            $total_vds_result = $conn->query($total_vds_query);
            $total_vds = $total_vds_result->fetch_assoc()['total_vds'];
          ?>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-people"></i></div>
                <div>
                  <div class="metric-label">Total Vendor</div>
                  <div class="metric-value"><?php echo $total_vendor; ?></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-file-earmark-text"></i></div>
                <div>
                  <div class="metric-label">Total Bill Generate</div>
                  <div class="metric-value"><?php echo $total_bill; ?></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-clock-history"></i></div>
                <div>
                  <div class="metric-label">Pending Bill</div>
                  <div class="metric-value"><?php echo $pending_bill; ?></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-receipt"></i></div>
                <div>
                  <div class="metric-label">Total TDS</div>
                  <div class="metric-value">$<?php echo number_format($total_tds, 2); ?></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-receipt-cutoff"></i></div>
                <div>
                  <div class="metric-label">Total VDS</div>
                  <div class="metric-value">$<?php echo number_format($total_vds, 2); ?></div>
                </div>
              </div>
            </div>
          <?php
          } else if ($role == 'hr_user') {
            // Fetch data for hr_user
            $total_assets_query = "SELECT COUNT(*) as total_assets FROM inventory";
            $total_assets_result = $conn->query($total_assets_query);
            $total_assets = $total_assets_result->fetch_assoc()['total_assets'];

            $inventory_items_query = "SELECT SUM(`Sub-Cat`) as inventory_items FROM inventory";
            $inventory_items_result = $conn->query($inventory_items_query);
            $inventory_items = $inventory_items_result->fetch_assoc()['inventory_items'];

            $total_purchases_query = "SELECT SUM(price) as total_purchases FROM purchases";
            $total_purchases_result = $conn->query($total_purchases_query);
            $total_purchases = $total_purchases_result->fetch_assoc()['total_purchases'];

            $asset_value_query = "SELECT SUM(price) as asset_value FROM assets";
            $asset_value_result = $conn->query($asset_value_query);
            $asset_value = $asset_value_result->fetch_assoc()['asset_value'];
          ?>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-box-seam"></i></div>
                <div>
                  <div class="metric-label">Total Assets</div>
                  <div class="metric-value"><?php echo $total_assets; ?> <span class="metric-change">+12%</span></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-archive"></i></div>
                <div>
                  <div class="metric-label">Inventory Items</div>
                  <div class="metric-value"><?php echo $inventory_items; ?> <span class="metric-change">+8%</span></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-cart-check"></i></div>
                <div>
                  <div class="metric-label">Total Purchases</div>
                  <div class="metric-value">$<?php echo number_format($total_purchases, 2); ?> <span class="metric-change">+22%</span></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-cash-stack"></i></div>
                <div>
                  <div class="metric-label">Asset Value</div>
                  <div class="metric-value">$<?php echo number_format($asset_value, 2); ?> <span class="metric-change">+15%</span></div>
                </div>
              </div>
            </div>
          <?php
          } else { // Administrator
            // Fetch all data
            $total_assets_query = "SELECT COUNT(*) as total_assets FROM inventory";
            $total_assets_result = $conn->query($total_assets_query);
            $total_assets = $total_assets_result->fetch_assoc()['total_assets'];

            $inventory_items_query = "SELECT SUM(`Sub-Cat`) as inventory_items FROM inventory";
            $inventory_items_result = $conn->query($inventory_items_query);
            $inventory_items = $inventory_items_result->fetch_assoc()['inventory_items'];

            $total_purchases_query = "SELECT SUM(`Purchase Price`) as total_purchases FROM inventory";
            $total_purchases_result = $conn->query($total_purchases_query);
            $total_purchases = $total_purchases_result->fetch_assoc()['total_purchases'];

            $asset_value_query = "SELECT SUM(`Purchase Price`) as asset_value FROM inventory";
            $asset_value_result = $conn->query($asset_value_query);
            $asset_value = $asset_value_result->fetch_assoc()['asset_value'];

            $total_vendor_query = "SELECT COUNT(*) as total_vendor FROM vendor";
            $total_vendor_result = $conn->query($total_vendor_query);
            $total_vendor = $total_vendor_result->fetch_assoc()['total_vendor'];

            $total_bill_query = "SELECT COUNT(*) as total_bill FROM bills";
            $total_bill_result = $conn->query($total_bill_query);
            $total_bill = $total_bill_result->fetch_assoc()['total_bill'];

            $pending_bill_query = "SELECT COUNT(*) as pending_bill FROM bills WHERE checked_by = ''";
            $pending_bill_result = $conn->query($pending_bill_query);
            $pending_bill = $pending_bill_result->fetch_assoc()['pending_bill'];

            $total_tds_query = "SELECT SUM(tds_amount) as total_tds FROM bills";
            $total_tds_result = $conn->query($total_tds_query);
            $total_tds = $total_tds_result->fetch_assoc()['total_tds'];

            $total_vds_query = "SELECT SUM(applicable_tds) as total_vds FROM bills";
            $total_vds_result = $conn->query($total_vds_query);
            $total_vds = $total_vds_result->fetch_assoc()['total_vds'];
          ?>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-box-seam"></i></div>
                <div>
                  <div class="metric-label">Total Assets</div>
                  <div class="metric-value"><?php echo $total_assets; ?> <span class="metric-change">+12%</span></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-archive"></i></div>
                <div>
                  <div class="metric-label">Inventory Items</div>
                  <div class="metric-value"><?php echo $inventory_items; ?> <span class="metric-change">+8%</span></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-cart-check"></i></div>
                <div>
                  <div class="metric-label">Total Purchases</div>
                  <div class="metric-value">$<?php echo number_format($total_purchases, 2); ?> <span class="metric-change">+22%</span></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-cash-stack"></i></div>
                <div>
                  <div class="metric-label">Asset Value</div>
                  <div class="metric-value">$<?php echo number_format($asset_value, 2); ?> <span class="metric-change">+15%</span></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-people"></i></div>
                <div>
                  <div class="metric-label">Total Vendor</div>
                  <div class="metric-value"><?php echo $total_vendor; ?></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-file-earmark-text"></i></div>
                <div>
                  <div class="metric-label">Total Bill Generate</div>
                  <div class="metric-value"><?php echo $total_bill; ?></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-clock-history"></i></div>
                <div>
                  <div class="metric-label">Pending Bill</div>
                  <div class="metric-value"><?php echo $pending_bill; ?></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-receipt"></i></div>
                <div>
                  <div class="metric-label">Total TDS</div>
                  <div class="metric-value">$<?php echo number_format($total_tds, 2); ?></div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="metric-card d-flex align-items-center gap-3">
                <div class="metric-icon"><i class="bi bi-receipt-cutoff"></i></div>
                <div>
                  <div class="metric-label">Total VDS</div>
                  <div class="metric-value">$<?php echo number_format($total_vds, 2); ?></div>
                </div>
              </div>
            </div>
          <?php
          }
          ?>
        </div>

        <!-- Charts -->
        <div class="row g-4">
          <div class="col-md-6">
            <div class="chart-container">
              <canvas id="purchaseChart"></canvas>
            </div>
          </div>
          <div class="col-md-6">
            <div class="chart-container">
              <canvas id="categoryChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const purchaseChart = new Chart(document.getElementById('purchaseChart'), {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Purchases ($)',
          data: [45, 60, 75, 90, 110, 130],
          borderColor: '#0dcaf0',
          backgroundColor: 'rgba(13, 202, 240, 0.2)',
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: true }
        }
      }
    });

    const categoryChart = new Chart(document.getElementById('categoryChart'), {
      type: 'bar',
      data: {
        labels: ['Equipment', 'Vehicles', 'Furniture', 'Electronics'],
        datasets: [{
          label: 'Asset Count',
          data: [80, 45, 60, 120],
          backgroundColor: ['#198754', '#ffc107', '#0d6efd', '#dc3545']
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        }
      }
    });
  </script>
</body>

</html>
