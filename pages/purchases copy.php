<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AssetFlow Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Open Sans', sans-serif;
      background-color: #f4f6f9;
      color: #333;
    }
    .sidebar {
      height: 100vh;
      background-color: #1f1f2e;
      color: white;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px 16px;
      margin-bottom: 4px;
      border-radius: 10px;
      font-size: 0.875rem;
      font-weight: bold;
      position: relative;
      overflow: hidden;
      transition: background 0.3s, transform 0.2s;
    }
    .sidebar a:hover {
    background-color: #096e4cba; /* Mint green */
    color: #1f1f2e;
    transform: translateX(4px);
  }

  .sidebar a.active {
    background-color: #22cf95;
    color: #1f1f2e;
    font-weight: 600;
  }
    .sidebar a::after {
      content: '';
      position: absolute;
      left: 50%;
      top: 50%;
      width: 0;
      height: 0;
      background: rgba(0, 0, 0, 0.1);
      border-radius: 100%;
      transform: translate(-50%, -50%);
      transition: width 0.4s ease-out, height 0.4s ease-out;
    }
    .sidebar a:active::after {
      width: 200%;
      height: 500%;
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-2 sidebar d-flex flex-column">
        <h4 class="text-center py-4">AssetFlow</h4>
        <a href="#"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="#"><i class="bi bi-box-seam me-2"></i> Assets</a>
        <a href="#"><i class="bi bi-archive me-2"></i> Inventory</a>
        <a href="#" class="active"><i class="bi bi-cart-check me-2"></i> Purchases</a>
        <a href="#"><i class="bi bi-bar-chart-line me-2"></i> Depreciation</a>
      </div>

      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <h3 class="mb-4 fw-semibold">Purchases Overview</h3>

        <!-- Purchase Table -->
        <div class="card p-4 mb-4 shadow-sm rounded">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">Purchase List</h5>
            <button class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Add Purchase</button>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <input type="text" class="form-control w-50" placeholder="Search purchases...">
            <button class="btn btn-outline-secondary"><i class="bi bi-funnel-fill me-1"></i> Filters</button>
          </div>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>Purchase ID</th>
                  <th>Item</th>
                  <th>Category</th>
                  <th>Vendor</th>
                  <th>Amount</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>PR-001</td>
                  <td>Dell Latitude 5420</td>
                  <td>Electronics</td>
                  <td>TechZone Ltd.</td>
                  <td>$1,200</td>
                  <td>2023-10-10</td>
                  <td><span class="badge bg-success">Completed</span></td>
                  <td><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                </tr>
                <tr>
                  <td>PR-002</td>
                  <td>Office Chairs</td>
                  <td>Furniture</td>
                  <td>FurniMart</td>
                  <td>$850</td>
                  <td>2023-11-02</td>
                  <td><span class="badge bg-warning text-dark">Pending</span></td>
                  <td><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Inventory Table -->
        <div class="card p-4 mb-4 shadow-sm rounded">
          <!-- <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">Inventory List</h5>
            <button class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Add Inventory</button>
          </div> -->
          <div class="d-flex justify-content-between mb-3">
            <input type="text" class="form-control w-50" placeholder="Search inventory...">
            <button class="btn btn-outline-secondary"><i class="bi bi-funnel-fill me-1"></i> Filters</button>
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
</body>
</html>