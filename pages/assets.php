<?php include 'header.php'; ?>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <?php
            $activePage = 'assets';
            include 'sidebar.php';
            ?>

      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <h3 class="mb-4 fw-semibold">Asset Overview</h3>

        <!-- Asset Table -->
        <div class="card p-4 mb-4 shadow-sm rounded">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">Asset List</h5>
            <button class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Add Asset</button>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <input type="text" class="form-control w-50" placeholder="Search assets...">
            <button class="btn btn-outline-secondary"><i class="bi bi-funnel-fill me-1"></i> Filters</button>
          </div>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>Asset ID</th>
                  <th>Name</th>
                  <th>Category</th>
                  <th>Value</th>
                  <th>Status</th>
                  <th>Location</th>
                  <th>Purchase Date</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>AST-001</td>
                  <td>Dell Laptop XPS 15</td>
                  <td>Electronics</td>
                  <td>$1,500</td>
                  <td><span class="badge bg-success">Active</span></td>
                  <td>Office A</td>
                  <td>2023-10-15</td>
                  <td><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                </tr>
                <tr>
                  <td>AST-002</td>
                  <td>Toyota Camry 2023</td>
                  <td>Vehicles</td>
                  <td>$25,000</td>
                  <td><span class="badge bg-success">Active</span></td>
                  <td>Parking Lot</td>
                  <td>2023-11-05</td>
                  <td><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                </tr>
                <tr>
                  <td>AST-003</td>
                  <td>Office Desk</td>
                  <td>Furniture</td>
                  <td>$600</td>
                  <td><span class="badge bg-success">Active</span></td>
                  <td>Office B</td>
                  <td>2024-02-10</td>
                  <td><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                </tr>
                <tr>
                  <td>AST-004</td>
                  <td>MacBook Pro 16"</td>
                  <td>Electronics</td>
                  <td>$2,399</td>
                  <td><span class="badge bg-warning text-dark">Maintenance</span></td>
                  <td>IT Department</td>
                  <td>2023-09-20</td>
                  <td><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                </tr>
                <tr>
                  <td>AST-005</td>
                  <td>Conference Table</td>
                  <td>Furniture</td>
                  <td>$1,200</td>
                  <td><span class="badge bg-success">Active</span></td>
                  <td>Meeting Room</td>
                  <td>2023-12-01</td>
                  <td><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Charts -->
        <!-- <div class="row g-4">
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
        </div> -->
      </div>
    </div>
  </div>
</body>
</html>