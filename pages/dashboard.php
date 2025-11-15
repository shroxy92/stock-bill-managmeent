<?php
  session_start();
  include 'header.php';
  // Simulate user authentication for testing
  if (!isset($_SESSION['user'])) {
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
 <div class="col-md-3">
  <div class="metric-card d-flex align-items-center gap-3">
    <div class="metric-icon"><i class="bi bi-box-seam"></i></div>
    <div>
      <div class="metric-label">Total Assets</div>
      <div class="metric-value">302 <span class="metric-change">+12%</span></div>
    </div>
  </div>
</div>

<div class="col-md-3">
  <div class="metric-card d-flex align-items-center gap-3">
    <div class="metric-icon"><i class="bi bi-archive"></i></div>
    <div>
      <div class="metric-label">Inventory Items</div>
      <div class="metric-value">1,247 <span class="metric-change">+8%</span></div>
    </div>
  </div>
</div>

<div class="col-md-3">
  <div class="metric-card d-flex align-items-center gap-3">
    <div class="metric-icon"><i class="bi bi-cart-check"></i></div>
    <div>
      <div class="metric-label">Total Purchases</div>
      <div class="metric-value">$328K <span class="metric-change">+22%</span></div>
    </div>
  </div>
</div>

<div class="col-md-3">
  <div class="metric-card d-flex align-items-center gap-3">
    <div class="metric-icon"><i class="bi bi-cash-stack"></i></div>
    <div>
      <div class="metric-label">Asset Value</div>
      <div class="metric-value">$2.4M <span class="metric-change">+15%</span></div>
    </div>
  </div>
</div>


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