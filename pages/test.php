<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../config/db.php';

// Create tables if not exist
$conn->query("CREATE TABLE IF NOT EXISTS vat_rate_service (
  id INT AUTO_INCREMENT PRIMARY KEY,
  VAT_Service_Name VARCHAR(255) NOT NULL,
  VAT DECIMAL(10,2) NOT NULL,
  Service_code_for_VAT VARCHAR(255),
  Remarks TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$conn->query("CREATE TABLE IF NOT EXISTS tax_rate_service (
  id INT AUTO_INCREMENT PRIMARY KEY,
  Tax_Service_Name VARCHAR(255) NOT NULL,
  TAX DECIMAL(10,2) NOT NULL,
  Section_for_TAX VARCHAR(255),
  Remarks TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Handle AJAX requests for service options
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  header('Content-Type: application/json');
  if ($_POST['action'] === 'get_vat_services') {
    $result = $conn->query("SELECT VAT_Service_Name, VAT FROM vat_rate_service ORDER BY VAT_Service_Name");
    $services = [];
    while ($row = $result->fetch_assoc()) {
      $services[] = $row;
    }
    echo json_encode($services);
    exit;
  } elseif ($_POST['action'] === 'get_tax_services') {
    $result = $conn->query("SELECT Tax_Service_Name, TAX FROM tax_rate_service ORDER BY Tax_Service_Name");
    $services = [];
    while ($row = $result->fetch_assoc()) {
      $services[] = $row;
    }
    echo json_encode($services);
    exit;
  } elseif ($_POST['action'] === 'get_vendor_suggestions') {
    $query = isset($_POST['query']) ? trim($_POST['query']) : '';
    if (strlen($query) >= 1) {
      $stmt = $conn->prepare("SELECT Vendor_Name FROM vendor WHERE Vendor_Name LIKE ? ORDER BY Vendor_Name LIMIT 10");
      $likeQuery = $query . '%';
      $stmt->bind_param('s', $likeQuery);
      $stmt->execute();
      $result = $stmt->get_result();
      $suggestions = [];
      while ($row = $result->fetch_assoc()) {
        $suggestions[] = $row['Vendor_Name'];
      }
      echo json_encode($suggestions);
    } else {
      echo json_encode([]);
    }
    exit;
  } elseif ($_POST['action'] === 'get_vendor_details') {
    $vendorName = isset($_POST['vendor_name']) ? trim($_POST['vendor_name']) : '';
    $stmt = $conn->prepare("SELECT TIN, BIN FROM vendor WHERE LOWER(TRIM(Vendor_Name)) = LOWER(?) LIMIT 1");
    $stmt->bind_param('s', $vendorName);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
      $tin = !empty($row['TIN']) ? $row['TIN'] : 'not available';
      $bin = !empty($row['BIN']) ? $row['BIN'] : 'not available';
      echo json_encode(['TIN' => $tin, 'BIN' => $bin]);
    } else {
      echo json_encode(['TIN' => 'not available', 'BIN' => 'not available']);
    }
    exit;
  }
}

// Fetch all bills for summary
$result = $conn->query("SELECT * FROM bills ORDER BY bill_date DESC");
$bills = [];
while ($row = $result->fetch_assoc()) {
    $row['actual_month_formatted'] = date('Y-m', strtotime($row['actual_month'] ?? 'now'));
    $bills[] = $row;
}
$result->close();

?>
<?php include 'header.php'; ?>

<body class="bg-light">
  <style>
    .page-title {
      font-weight: 600;
      font-size: 1.8rem;
    }

    .bill-card {
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 1rem;
      margin-bottom: 1rem;
      background-color: #fff;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .bill-label {
      font-weight: 500;
      color: #6c757d;
    }

    .bill-value {
      font-weight: 600;
    }

    .btn-report {
      background-color: #198754;
      color: white;
    }

    .btn-edit {
      background-color: #0d6efd;
      color: white;
    }

    .ts {
      font-family: 'Open Sans', sans-serif;
      font-size: small;
      font-weight: bold;
    }

    .fs {
      font-size: medium;
      font-weight: 600;
    }

    .re:hover {
      background-color: #22cf95;
      color: white;
    }

    .list-group-item-action:hover {
      background-color: #f8f9fa;
      cursor: pointer;
    }
  </style>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <?php
      $activePage = 'bill';
      include 'sidebar.php';
      ?>

      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <div class="container py-4">
          <!-- Header -->
          <!-- Header -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
              <h2 class="page-title mb-0">Taxation & Bills</h2>
              <p class="text-muted mb-0">Manage taxation check forms and billing records.</p>
            </div>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#newBillModal">
              <i class="bi bi-plus-circle me-1"></i> New Bill
            </button>
          </div>

          <!-- Search Bar -->
          <div class="input-group mb-4">
            <input type="text" class="form-control" placeholder="Search vendor, invoice, or reference">
            <button class="btn btn-outline-secondary" type="button"><i class="bi bi-search"></i></button>
          </div>

          <div class="container my-4">
            <?php if (empty($bills)): ?>
              <p>No bills found.</p>
            <?php else: ?>
              <?php foreach ($bills as $bill): ?>
                <div class="card shadow-sm border-0 mb-3">
              <div class="card-body d-flex flex-wrap justify-content-between align-items-start">

                <!-- Left Info -->
                <div>
                  <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-file-earmark-text text-success fs-4 me-2"></i>
                    <h5 class="mb-0 fw-semibold"><?php echo htmlspecialchars($bill['vendor_name'] ?? 'No Bills Found'); ?></h5>
                  </div>
                  <div class="text-muted small">
                    <span>Ref: <?php echo htmlspecialchars($bill['ref_no'] ?? 'N/A'); ?></span> &nbsp;&nbsp;
                    <span>Invoice: <?php echo htmlspecialchars($bill['invoice_no'] ?? ($bill['ref_no'] . '/' . date('M-y', strtotime($bill['bill_date'] ?? 'now')))); ?></span> &nbsp;&nbsp;
                    <span>T.VCH: <?php echo htmlspecialchars($bill['tvch_no'] ?? ''); ?></span>
                  </div>
                </div>

                <!-- Right Buttons -->
                <div class="d-flex align-items-center gap-2">
                  <a href="report_bill.php?ref=<?php echo urlencode($bill['ref_no'] ?? ''); ?>"><button class="btn btn-sm me-2 re"><i
                        class="bi bi-file-earmark-bar-graph"></i><b>View Report</b></button></a>
                  <button class="btn btn-sm btn-success edit-btn" data-ref="<?php echo htmlspecialchars($bill['ref_no']); ?>  </button>" data-bs-toggle="modal" data-bs-target="#editBillModal">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>
                </div>
              </div>

              <div class="card-body d-flex flex-wrap justify-content-between align-items-center"
                style="font-family:'Open Sans', sans-serif;">
                <div class="flex-fill">
                  <p class="text-muted mb-1 ts">Invoice Amount</p>
                  <h5 class="fw-semibold fs">৳ <?php echo number_format($bill['amount_before_vat'] ?? 0, 2); ?></h5>
                </div>
                <div class="flex-fill">
                  <p class="text-muted mb-1 ts">Gross Amount</p>
                  <h5 class="fw-semibold fs">৳ <?php echo number_format($bill['gross_amount'] ?? 0, 2); ?></h5>
                </div>
                <div class="flex-fill">
                  <p class="text-muted mb-1 ts">Net Payable</p>
                  <h5 class="fw-semibold text-success fs">৳ <?php echo number_format($bill['net_payable'] ?? 0, 2); ?></h5>
                </div>
                <div class="flex-fill">
                  <p class="text-muted mb-1 ts">Due Date</p>
                  <h5 class="fw-semibold fs"><?php echo date('m/d/Y', strtotime($bill['due_date'] ?? 'now')); ?></h5>
                </div>
              </div>
            </div>
              <?php endforeach; ?>
            <?php endif; ?>

            <div class="col-md-4 d-flex align-items-end justify-content-end">

              <div class="modal fade" id="editBillModal" tabindex="-1" aria-labelledby="editBillModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                      <h5 class="modal-title" id="editBillModalLabel"><i class="bi bi-pencil-square"></i> Edit
                        Taxation Bill</h5>
                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <form action="submit_bill.php" method="POST">
                        <input type="hidden" name="ref_no" value="<?php echo htmlspecialchars($bill['ref_no'] ?? ''); ?>">
                        <div class="row g-3">
                          <div class="col-md-6">
                            <label class="form-label">Reference No.</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($bill['ref_no'] ?? ''); ?>" readonly>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Vendor Name</label>
                            <input type="text" class="form-control" name="vendor_name" value="<?php echo htmlspecialchars($bill['vendor_name'] ?? ''); ?>">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">TIN & BIN</label>
                            <input type="text" class="form-control" name="vendor_tin" value="<?php echo htmlspecialchars(($bill['vendor_tin'] ?? '') . ' ' . ($bill['vendor_bin'] ?? '')); ?>">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Mushok 6.3 Submitted</label>
                            <select class="form-select" name="mushok_submitted">
                              <option value="1" <?php echo ($bill['mushok_submitted'] ?? 0) == 1 ? 'selected' : ''; ?>>Yes</option>
                              <option value="0" <?php echo ($bill['mushok_submitted'] ?? 0) == 0 ? 'selected' : ''; ?>>No</option>
                            </select>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">T.VCH No.</label>
                            <input type="text" class="form-control" name="tvch_no" value="<?php echo htmlspecialchars($bill['tvch_no'] ?? ''); ?>">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Invoice No.</label>
                            <input type="text" class="form-control" name="invoice_no" value="<?php echo htmlspecialchars($bill['invoice_no'] ?? ''); ?>">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Bill Date</label>
                            <input type="date" class="form-control" name="bill_date" value="<?php echo htmlspecialchars($bill['bill_date'] ?? ''); ?>">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Actual Month</label>
                            <input type="month" class="form-control" name="actual_month" value="<?php echo htmlspecialchars($bill['actual_month_formatted'] ?? ''); ?>">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Due Date</label>
                            <input type="date" class="form-control" name="due_date" value="<?php echo htmlspecialchars($bill['due_date'] ?? ''); ?>">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Tax Service Name</label>
                            <input type="text" class="form-control" name="tax_service" value="<?php echo htmlspecialchars($bill['tax_service'] ?? ''); ?>">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">VAT Service Name</label>
                            <input type="text" class="form-control" name="vat_service_1" value="<?php echo htmlspecialchars($bill['vat_service_1'] ?? ''); ?>">
                          </div>
                        </div>
                        <div class="text-end mt-4">
                          <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Update Bill
                          </button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="modal fade" id="newBillModal" tabindex="-1" aria-labelledby="newBillModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header bg-success text-white">
                  <h5 class="modal-title" id="newBillModalLabel"><i class="bi bi-file-earmark-plus"></i> New Taxation
                    Bill</h5>
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form action="submit_bill.php" method="POST" class="p-3">
                    <!-- Step 1 -->
                    <div class="p-3 mb-4 rounded bg-light">
                      <h6 class="fw-semibold text-secondary mb-3"><i class="bi bi-person-badge me-2"></i>Vendor Details
                      </h6>
                      <div class="row g-3">
                        <div class="col-md-4"><input class="form-control" placeholder="Ref. No" name="ref_no" id="refNoInput" readonly required>
                        </div>
                        <div class="col-md-8">
                          <input type="text" class="form-control" placeholder="Vendor Name" name="vendor_name" id="vendorNameInput" autocomplete="off" required>
                          <div id="vendorSuggestions" class="list-group position-absolute w-100" style="z-index: 1000; display: none;"></div>
                        </div>
                        <div class="col-md-4">
                          <select name="payment_type" class="form-select">
                            <option selected disabled>Payment Type?</option>
                            <option value="1">Cash</option>
                            <option value="2">Check</option>
                            <option value="3">PO</option>
                          </select>
                        </div>
                        <div class="col-md-4"><input class="form-control" placeholder="BIN" name="vendor_bin" id="binInput" readonly></div>
                        <div class="col-md-4"><input class="form-control" placeholder="TIN" name="vendor_tin" id="tinInput" readonly></div>
                      </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="p-3 mb-4 rounded bg-light-subtle">
                      <h6 class="fw-semibold text-success mb-3"><i class="bi bi-receipt me-2"></i>VAT Information</h6>
                      <div class="row g-3">
                        <div class="col-md-4">
                          <select class="form-select" name="vat_service_name" id="vatServiceSelect" required>
                            <option selected disabled>Select VAT Service Name</option>
                          </select>
                        </div>
                        <div class="col-md-4">
                          <select name="mushok_submitted" class="form-select">
                            <option selected disabled>Mushok 6.3 Submitted?</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                          </select>
                        </div>
                        <div class="col-md-4"><input class="form-control" placeholder="Mushok No." name="mushok_no" id="mushokNoInput">
                        </div>

                        <div class="col-md-4"><input type="number" class="form-control" placeholder="Applicable VDS (%)"
                            name="applicable_vds" id="applicableVds" readonly></div>
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="VDS Amount"
                            name="vat_amount" readonly></div>
                      </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="p-3 mb-4 rounded bg-light">
                      <h6 class="fw-semibold text-warning mb-3"><i class="bi bi-percent me-2"></i>Tax Information</h6>
                      <div class="row g-3">
                        <div class="col-md-4">
                          <select class="form-select" name="tax_service" id="taxServiceSelect" required>
                            <option selected disabled>Select Tax Service Name</option>
                          </select>
                        </div>
                        <div class="col-md-4">
                          <select name="need_proof_return" class="form-select">
                            <option selected disabled>Need Proof of Return?</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                          </select>
                        </div>
                        <div class="col-md-4">
                          <select name="submission_return" class="form-select">
                            <option selected disabled>Status on Submission of Return?</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                          </select>
                        </div>

                        <div class="col-md-4"><input type="number" class="form-control" placeholder="Applicable TDS (%)"
                            name="applicable_tds" id="applicableTds" readonly></div>
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="TDS Amount"
                            name="tds_amount" readonly></div>
                      </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="p-3 mb-4 rounded bg-light-subtle">
                      <h6 class="fw-semibold text-info mb-3"><i class="bi bi-cash-coin me-2"></i>Amount Summary</h6>
                      <div class="row g-3">
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="Invoice Amount"
                            name="amount_before_vat"></div>
                        <div class="col-md-4"><input type="number" class="form-control"
                            placeholder="Gross Amount Inc. Vat" name="gross_amount" readonly></div>
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="(+) Adjustment"
                            name="positive_adjustment"></div>
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="(-) Adjustment"
                            name="negative_adjustment"></div>
                      </div>
                      <div class="row g-3 mt-2">
                        <div class="col-md-12"><input type="number" class="form-control text-success fw-bold"
                            placeholder="Net Payable" name="net_payable" readonly></div>
                      </div>
                    </div>

                    <!-- Step 5 -->
                    <div class="p-3 rounded bg-light">
                      <h6 class="fw-semibold text-muted mb-3"><i class="bi bi-calendar-event me-2"></i>Important Dates
                      </h6>
                      <div class="row g-3">
                        <div class="col-md-4">
                          <label class="form-label">Bill Date</label>
                          <input type="date" class="form-control" name="bill_date">
                        </div>
                        <div class="col-md-4">
                          <label class="form-label">Due Date</label>
                          <input type="date" class="form-control" name="due_date">
                        </div>
                        <div class="col-md-4">
                          <label class="form-label">Actual Month</label>
                          <input type="month" class="form-control" name="actual_month">
                        </div>
                        <div class="col-md-12">
                          <label class="form-label">Remarks</label>
                          <textarea class="form-control" name="remarks" rows="3"></textarea>
                        </div>
                      </div>
                    </div>

                    <!-- Submit -->
                    <div class="modal-footer text-end mt-4">
                      <button type="button" class="btn btn-secondary px-2" data-bs-dismiss="modal"><i class="bi bi-x-octagon-fill me-2"></i>Cancel</button>
                      <button type="submit" class="btn btn-info bg-gradient px-2">
                        <i class="bi bi-check-circle-fill me-2"></i>Submit Bill
                      </button>
                    </div>
                  </form>
                </div>



                <!-- <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-success bg-gradient px-4">
                    <i class="bi bi-check-circle me-2">Save Bill</i>
                  </button>
                </div> -->
              </div>
            </div>
          </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <script>
          document.addEventListener('DOMContentLoaded', function() {
            // Auto-generate reference number when modal opens
            document.getElementById('newBillModal').addEventListener('show.bs.modal', function() {
              const refNo = 'REF' + Date.now();
              document.getElementById('refNoInput').value = refNo;
            });

            // Load VAT services
            fetch(window.location.href, {
              method: 'POST',
              headers: {'Content-Type': 'application/x-www-form-urlencoded'},
              body: 'action=get_vat_services'
            })
            .then(response => response.json())
            .then(data => {
              const select = document.getElementById('vatServiceSelect');
              data.forEach(service => {
                const option = document.createElement('option');
                option.value = service.VAT_Service_Name;
                option.textContent = service.VAT_Service_Name;
                option.dataset.rate = service.VAT;
                select.appendChild(option);
              });
            })
            .catch(error => console.error('Error loading VAT services:', error));

            // Load Tax services
            fetch(window.location.href, {
              method: 'POST',
              headers: {'Content-Type': 'application/x-www-form-urlencoded'},
              body: 'action=get_tax_services'
            })
            .then(response => response.json())
            .then(data => {
              const select = document.getElementById('taxServiceSelect');
              data.forEach(service => {
                const option = document.createElement('option');
                option.value = service.Tax_Service_Name;
                option.textContent = service.Tax_Service_Name;
                option.dataset.rate = service.TAX;
                select.appendChild(option);
              });
            })
            .catch(error => console.error('Error loading Tax services:', error));

            // Handle VAT service selection
            document.getElementById('vatServiceSelect').addEventListener('change', function() {
              const selectedOption = this.options[this.selectedIndex];
              const rate = parseFloat(selectedOption.dataset.rate) || 0;
              document.getElementById('applicableVds').dataset.base = rate;
              calculateVDS();
            });

            // Handle Tax service selection
            document.getElementById('taxServiceSelect').addEventListener('change', function() {
              const selectedOption = this.options[this.selectedIndex];
              const rate = parseFloat(selectedOption.dataset.rate) || 0;
              document.getElementById('applicableTds').dataset.base = rate;
              calculateTDS();
            });

            // Function to calculate VDS based on conditions
            function calculateVDS() {
              const base = parseFloat(document.getElementById('applicableVds').dataset.base) || 0;
              let vds = base;
              if (base === 15) {
                vds = 15;
              } else {
                const mushok = document.querySelector('[name="mushok_submitted"]').value;
                const payment = document.querySelector('[name="payment_type"]').value;
                if (mushok === '0') { // Mushok No and Cash
                  vds = 15;
                } else { // Mushok No and not Cash
                  vds = base;
                }
                // Cap at 15
                if (vds > 15) vds = 15;
              }
              document.getElementById('applicableVds').value = vds;
            }

            // Function to calculate TDS based on conditions
            function calculateTDS() {
              const base = parseFloat(document.getElementById('applicableTds').dataset.base) || 0;
              let tds = base;
              const submission = document.querySelector('[name="submission_return"]').value;
              const payment = document.querySelector('[name="payment_type"]').value;
              if (submission === '0' && payment === '1') { // Submission No and Cash
                tds = base * 2;
              } else if (submission === '1' && payment === '1') { // Submission Yes and Cash
                tds = base * 1.5;
              } else if (submission === '0' && payment !== '1') { // Submission No and not Cash
                tds = base * 1.5;
              }
              // Cap at base * 2
              const maxTds = base * 2;
              if (tds > maxTds) tds = maxTds;
              document.getElementById('applicableTds').value = tds;
            }

            // Add listeners for mushok_submitted and payment_type
            document.querySelector('[name="mushok_submitted"]').addEventListener('change', function() {
              calculateVDS();
              // Handle Mushok No. field
              const mushokInput = document.getElementById('mushokNoInput');
              if (this.value === '0') {
                mushokInput.value = 'Not Applicable';
                mushokInput.setAttribute('readonly', true);
              } else {
                mushokInput.value = '';
                mushokInput.removeAttribute('readonly');
              }
            });
            document.querySelector('[name="payment_type"]').addEventListener('change', calculateVDS);

            // Add listeners for submission_return and payment_type
            document.querySelector('[name="submission_return"]').addEventListener('change', calculateTDS);
            document.querySelector('[name="payment_type"]').addEventListener('change', calculateTDS);

            // Function to calculate net payable
            function calculateNet() {
              const invoiceAmount = parseFloat(document.querySelector('[name="amount_before_vat"]').value) || 0;
              const positive = parseFloat(document.querySelector('[name="positive_adjustment"]').value) || 0;
              const negative = parseFloat(document.querySelector('[name="negative_adjustment"]').value) || 0;
              const net = invoiceAmount + positive - negative;
              document.querySelector('[name="net_payable"]').value = net.toFixed(2);
            }

            // Calculate amount summary when amount_before_vat changes
            document.querySelector('[name="amount_before_vat"]').addEventListener('input', function() {
              const invoiceAmount = parseFloat(this.value) || 0;
              const vdsRate = parseFloat(document.getElementById('applicableVds').value) || 0;
              const tdsRate = parseFloat(document.getElementById('applicableTds').value) || 0;
              const vdsAmount = (invoiceAmount * vdsRate) / 100;
              const tdsAmount = (invoiceAmount * tdsRate) / 100;
              const gross = invoiceAmount + vdsAmount;
              document.querySelector('[name="vat_amount"]').value = vdsAmount.toFixed(2);
              document.querySelector('[name="tds_amount"]').value = tdsAmount.toFixed(2);
              document.querySelector('[name="gross_amount"]').value = gross.toFixed(2);
              calculateNet();
            });

            // Listeners for adjustments
            document.querySelector('[name="positive_adjustment"]').addEventListener('input', calculateNet);
            document.querySelector('[name="negative_adjustment"]').addEventListener('input', calculateNet);

            // Vendor autocomplete
            const vendorInput = document.getElementById('vendorNameInput');
            const suggestionsDiv = document.getElementById('vendorSuggestions');
            let currentFocus = -1;

            vendorInput.addEventListener('input', function() {
              const query = this.value.trim();
              if (query.length >= 1) {
                fetch(window.location.href, {
                  method: 'POST',
                  headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                  body: 'action=get_vendor_suggestions&query=' + encodeURIComponent(query)
                })
                .then(response => response.json())
                .then(suggestions => {
                  suggestionsDiv.innerHTML = '';
                  if (suggestions.length > 0) {
                    suggestions.forEach((suggestion, index) => {
                      const item = document.createElement('a');
                      item.className = 'list-group-item list-group-item-action';
                      item.textContent = suggestion;
                      item.addEventListener('click', function() {
                        vendorInput.value = suggestion;
                        suggestionsDiv.style.display = 'none';
                        // Fetch and fill BIN/TIN
                        fetch(window.location.href, {
                          method: 'POST',
                          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                          body: 'action=get_vendor_details&vendor_name=' + encodeURIComponent(suggestion)
                        })
                        .then(response => response.json())
                        .then(details => {
                          console.log('Vendor details:', details);
                          document.getElementById('binInput').value = details.BIN || 'not available';
                          document.getElementById('tinInput').value = details.TIN || 'not available';
                        })
                        .catch(error => console.error('Error fetching vendor details:', error));
                      });
                      suggestionsDiv.appendChild(item);
                    });
                    suggestionsDiv.style.display = 'block';
                  } else {
                    suggestionsDiv.style.display = 'none';
                  }
                })
                .catch(error => console.error('Error fetching suggestions:', error));
              } else {
                suggestionsDiv.style.display = 'none';
              }
            });

            // Hide suggestions when clicking outside
            document.addEventListener('click', function(e) {
              if (!vendorInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
                suggestionsDiv.style.display = 'none';
              }
            });
          });
        </script>

        <script>
          var bills = <?php echo json_encode($bills); ?>;

          document.addEventListener('DOMContentLoaded', function() {
            // Edit button handler
            document.querySelectorAll('.edit-btn').forEach(btn => {
              btn.addEventListener('click', function() {
                const ref = this.getAttribute('data-ref');
                const bill = bills.find(b => b.ref_no === ref);
                if (bill) {
                  document.querySelector('#editBillModal [name="ref_no"]').value = bill.ref_no;
                  document.querySelector('#editBillModal [name="vendor_name"]').value = bill.vendor_name;
                  document.querySelector('#editBillModal [name="vendor_tin"]').value = (bill.vendor_tin || '') + ' ' + (bill.vendor_bin || '');
                  document.querySelector('#editBillModal [name="mushok_submitted"]').value = bill.mushok_submitted;
                  document.querySelector('#editBillModal [name="tvch_no"]').value = bill.tvch_no || '';
                  document.querySelector('#editBillModal [name="invoice_no"]').value = bill.invoice_no || '';
                  document.querySelector('#editBillModal [name="bill_date"]').value = bill.bill_date;
                  document.querySelector('#editBillModal [name="actual_month"]').value = bill.actual_month_formatted;
                  document.querySelector('#editBillModal [name="due_date"]').value = bill.due_date;
                  document.querySelector('#editBillModal [name="tax_service"]').value = bill.tax_service;
                  document.querySelector('#editBillModal [name="vat_service_1"]').value = bill.vat_service_1;
                }
              });
            });
          });
        </script>

</body>

</html>