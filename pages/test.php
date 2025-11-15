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
            <div class="card shadow-sm border-0 mb-3">
              <div class="card-body d-flex flex-wrap justify-content-between align-items-start">

                <!-- Left Info -->
                <div>
                  <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-file-earmark-text text-success fs-4 me-2"></i>
                    <h5 class="mb-0 fw-semibold">Markpro Solution</h5>
                  </div>
                  <div class="text-muted small">
                    <span>Ref: 2308003</span> &nbsp;&nbsp;
                    <span>Invoice: Markpro-8532/Mar-24</span> &nbsp;&nbsp;
                    <span>T.VCH: 2407001</span>
                  </div>
                </div>

                <!-- Right Buttons -->
                <div class="d-flex align-items-center gap-2">
                  <a href="report_bill.php"><button class="btn btn-sm me-2 re"><i
                        class="bi bi-file-earmark-bar-graph"></i><b>View Report</b></button></a>
                  <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#editBillModal">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>
                </div>
              </div>

              <div class="card-body d-flex flex-wrap justify-content-between align-items-center"
                style="font-family:'Open Sans', sans-serif;">
                <div class="flex-fill">
                  <p class="text-muted mb-1 ts">Invoice Amount</p>
                  <h5 class="fw-semibold fs">৳ 11,111.11</h5>
                </div>
                <div class="flex-fill">
                  <p class="text-muted mb-1 ts">Gross Amount</p>
                  <h5 class="fw-semibold fs">৳ 12,777.78</h5>
                </div>
                <div class="flex-fill">
                  <p class="text-muted mb-1 ts">Net Payable</p>
                  <h5 class="fw-semibold text-success fs">৳ 10,000</h5>
                </div>
                <div class="flex-fill">
                  <p class="text-muted mb-1 ts">Due Date</p>
                  <h5 class="fw-semibold fs">9/8/2024</h5>
                </div>
              </div>
            </div>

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
                      <form>
                        <div class="row g-3">
                          <div class="col-md-6">
                            <label class="form-label">Reference No.</label>
                            <input type="text" class="form-control" value="238003">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Vendor Name</label>
                            <input type="text" class="form-control" value="Markpop Solution">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">TIN & BIN</label>
                            <input type="text" class="form-control" value="123456789">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Mushok 6.3 Submitted</label>
                            <select class="form-select">
                              <option value="Yes">Yes</option>
                              <option value="No" selected>No</option>
                            </select>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">T.VCH No.</label>
                            <input type="text" class="form-control" value="240011">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Invoice No.</label>
                            <input type="text" class="form-control" value="Markpop-45230-Inv-24">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Bill Date</label>
                            <input type="date" class="form-control" value="2024-08-09">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Actual Month</label>
                            <select class="form-select">
                              <option>Aug-24</option>
                              <option selected>Sep-24</option>
                              <option>Oct-24</option>
                            </select>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Due Date</label>
                            <input type="date" class="form-control" value="2024-09-08">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Tax Service Name</label>
                            <input type="text" class="form-control" value="Servicing & Maintenance">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">VAT Service Name</label>
                            <input type="text" class="form-control" value="Repair & Servicing">
                          </div>
                        </div>
                      </form>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      <button type="submit" class="btn btn-primary">Update Bill</button>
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
                        <div class="col-md-4"><input class="form-control" placeholder="Ref. No" name="ref_no" required>
                        </div>
                        <div class="col-md-8"><input class="form-control" placeholder="Vendor Name" name="vendor_name"
                            required></div>
                            <div class="col-md-4">
                          <select name="payment_type" class="form-select">
                            <option selected disabled>Payment Type?</option>
                            <option value="1">Cash</option>
                            <option value="2">Check</option>
                            <option value="3">PO</option>
                          </select>
                        </div>                        
                      </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="p-3 mb-4 rounded bg-light-subtle">
                      <h6 class="fw-semibold text-success mb-3"><i class="bi bi-receipt me-2"></i>VAT Information</h6>
                      <div class="row g-3">
                        <div class="col-md-4"><input class="form-control" placeholder="VAT Service Name"
                            name="vat_service_1"></div>
                        <div class="col-md-4">
                          <select name="mushok_submitted" class="form-select">
                            <option selected disabled>Mushok 6.3 Submitted?</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                          </select>
                        </div>
                        <div class="col-md-4"><input class="form-control" placeholder="Mushok No." name="mushok_no">
                        </div>
                       <div class="col-md-4"><input class="form-control" placeholder="BIN" name="bin"></div>

                        <div class="col-md-4"><input type="number" class="form-control" placeholder="Applicable VDS (%)"
                            name="applicable_vds"></div>
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="VDS Amount"
                            name="vat_amount"></div>
                      </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="p-3 mb-4 rounded bg-light">
                      <h6 class="fw-semibold text-warning mb-3"><i class="bi bi-percent me-2"></i>Tax Information</h6>
                      <div class="row g-3">
                        <div class="col-md-4"><input class="form-control" placeholder="Tax Service Name"
                            name="tax_service"></div>
                            <div class="col-md-4">
                          <select name="need_proof_return" class="form-select">
                            <option selected disabled>Need Proof of Return?</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                          </select>
                        </div>
                        <div class="col-md-4"><input class="form-control" placeholder="TIN" name="tin"></div>
                        <div class="col-md-4">
                          <select name="submission_return" class="form-select">
                            <option selected disabled>Status on Submission of Return?</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                          </select>
                        </div>
                      
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="Applicable TDS (%)"
                            name="applicable_tds"></div>
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="TDS Amount"
                            name="tds_amount"></div>
                      </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="p-3 mb-4 rounded bg-light-subtle">
                      <h6 class="fw-semibold text-info mb-3"><i class="bi bi-cash-coin me-2"></i>Amount Summary</h6>
                      <div class="row g-3">
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="Amount Before VAT"
                            name="amount_before_vat"></div>
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="Gross Amount Inc. Vat"
                            name="gross_amount"></div>
                        <div class="col-md-4"><input type="number" class="form-control" placeholder="Other Adjustment"
                            name="other_adjustment"></div>
                        <div class="col-md-4"><input type="number" class="form-control text-success fw-bold"
                            placeholder="Net Payable" name="net_payable"></div>
                      </div>
                    </div>

                    <!-- Step 5 -->
                    <div class="p-3 rounded bg-light">
                      <h6 class="fw-semibold text-muted mb-3"><i class="bi bi-calendar-event me-2"></i>Bill Metadata
                      </h6>
                      <div class="row g-3">
                        <div class="col-md-4"><input type="date" class="form-control" name="bill_date"></div>
                        <div class="col-md-12"><textarea class="form-control" placeholder="Remarks" name="remarks"
                            rows="3"></textarea></div>
                      </div>
                    </div>

                    <!-- Submit -->
                    <div class="text-end mt-4">
                      <button type="submit" class="btn btn-primary bg-gradient px-5">
                        <i class="bi bi-check-circle me-2"></i>Submit Bill
                      </button>
                    </div>
                  </form>
                </div>



                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-success">Save Bill</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>