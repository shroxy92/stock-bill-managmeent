<?php
include 'header.php';
?>

<body>
  <div class="container-fluid">
    <div class="row">
      <?php
      $activePage = 'purchases';
      include 'sidebar.php';
      ?>

      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <h3 class="mb-4 fw-semibold">Purchases Overview</h3>

        <!-- Purchase Table -->
        <div class="card p-4 mb-4 shadow-sm rounded">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">Purchase List</h5>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPurchaseModal">
              <i class="bi bi-plus-circle"></i> Add Purchase
            </button>
            <!-- Modal -->
            <div class="modal fade" id="addPurchaseModal" tabindex="-1" aria-labelledby="addPurchaseModalLabel"
              aria-hidden="true">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addPurchaseModalLabel"><i class="bi bi-cart-plus"></i> Add New Purchase
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                      aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <form id="purchaseForm">
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label">Purchase ID</label>
                          <input type="text" class="form-control" placeholder="e.g. PR-003" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Item</label>
                          <input type="text" class="form-control" placeholder="e.g. HP EliteBook" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Category</label>
                          <select class="form-select" required>
                            <option value="">Select Category</option>
                            <option>Electronics</option>
                            <option>Furniture</option>
                            <option>Stationery</option>
                            <option>Software</option>
                          </select>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Vendor</label>
                          <input type="text" class="form-control" placeholder="e.g. TechZone Ltd" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Amount ($)</label>
                          <input type="number" class="form-control" placeholder="e.g. 1200" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Date</label>
                          <input type="date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Status</label>
                          <select class="form-select" required>
                            <option value="">Select Status</option>
                            <option>Pending</option>
                            <option>Completed</option>
                            <option>Cancelled</option>
                          </select>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="purchaseForm" class="btn btn-success">Insert Purchase</button>
                  </div>
                </div>
              </div>
            </div>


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
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>