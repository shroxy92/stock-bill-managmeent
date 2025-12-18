<?php
// vendor_list.php
// ----------------------
// DATABASE CONNECTION
// ----------------------
$mysqli = new mysqli("localhost", "root", "", "assetflow");
if ($mysqli->connect_error) {
  die("DB connection failed: " . $mysqli->connect_error);
}

include 'header.php';

// fetch all vendors (you can change ORDER or add LIMIT later)
$result = $mysqli->query("SELECT `id`,`Vendor_Name`,`TIN`,`BIN`,`Phone`,`E_mail`,`Office_Address` FROM `vendor_archive` ORDER BY `id` DESC");
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Vendor List</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <!-- Bootstrap CSS (you likely have this in header.php already; harmless to include) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      overflow-x: hidden;
    }

    .card {
      border-radius: 8px;
    }

    .table-fixed-head thead th {
      position: sticky;
      top: 0;
      z-index: 2;
      background: #212529;
      color: #fff;
    }

    .table-wrap {
      max-height: 560px;
      overflow-y: auto;
    }
  </style>
</head>

<body class="bg-light">
  <div class="container-fluid">
    <div class="row">
      <?php
      $activePage = 'vendor';
      include 'sidebar.php';
      ?>
      <div class="col-md-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="mb-0">Vendors</h3>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#vendorWizardModal">
            <i class="bi bi-plus-circle me-1"></i> Add Vendor
          </button>
        </div>
          <?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
          <?php if (!empty($_SESSION['vendor_success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['vendor_success']); unset($_SESSION['vendor_success']); ?></div>
          <?php endif; ?>
          <?php if (!empty($_SESSION['vendor_error'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['vendor_error']); unset($_SESSION['vendor_error']); ?></div>
          <?php endif; ?>
        <!-- modal start to add new vendor -->
        <!-- VENDOR FORM WIZARD MODAL -->
        <div class="modal fade" id="vendorWizardModal" tabindex="-1">
          <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content shadow-lg">

              <!-- HEADER -->
              <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>New Vendor Registration</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>

              <!-- PROGRESS BAR -->
              <div class="progress" style="height: 8px;">
                <div class="progress-bar bg-secondary" id="vendorProgress" style="width: 20%;"></div>
              </div>

              <div class="modal-body p-4">

                <!-- STEP CONTAINER -->
                <form id="vendorForm" action="submit_vendor.php" method="POST">

                  <!-- STEP 1 -->
                  <div class="step" id="step1">
                    <h5 class="fw-semibold mb-3"><i class="bi bi-person-badge me-2"></i>Vendor Basic Information</h5>
                    <div class="card shadow-sm p-3 mb-3 rounded">
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label">Vendor Name *</label>
                          <input type="text" class="form-control" name="Vendor_Name" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Status</label>
                          <select class="form-select" name="Regular_Adhok_Not_Active">
                            <option disabled selected>Select</option>
                            <option>Regular</option>
                            <option>Adhoc</option>
                            <option>Not Active</option>
                          </select>
                        </div>
                        <div class="col-md-12">
                          <label class="form-label">Service Nature (Job Based)</label>
                          <input type="text" class="form-control" name="Service_Nature_Should_Be_As_Per_Job_Nature">
                        </div>

                        <div class="col-md-6">
                          <label class="form-label">Phone</label>
                          <input type="text" class="form-control" name="Phone">
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Email</label>
                          <input type="email" class="form-control" name="E_mail">
                        </div>
                        <div class="col-md-12">
                          <label class="form-label">Office Address</label>
                          <textarea class="form-control" rows="2" name="Office_Address"></textarea>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- STEP 2 -->
                  <div class="step d-none" id="step2">
                    <h5 class="fw-semibold mb-3"><i class="bi bi-id-card me-2"></i>Tax Identification</h5>
                    <div class="card shadow-sm p-3 mb-3 rounded">
                      <div class="row g-3">
                        <div class="col-md-3">
                          <label class="form-label">TIN</label>
                          <input class="form-control" name="TIN">
                        </div>
                        <div class="col-md-3">
                          <label class="form-label">BIN</label>
                          <input class="form-control" name="BIN">
                        </div>
                        <div class="col-md-3">
                          <label class="form-label">Trade License</label>
                          <input class="form-control" name="Trade_License">
                        </div>
                        <div class="col-md-3">
                          <label class="form-label">Fiscal Year</label>
                          <input class="form-control" name="fiscal_year">
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- STEP 3 -->
                  <div class="step d-none" id="step3">
                    <h5 class="fw-semibold mb-3"><i class="bi bi-percent me-2"></i>TDS Information</h5>
                    <div class="card shadow-sm p-3 mb-3 rounded">
                      <div class="row g-3">
                        <div class="col-md-4">
                          <label class="form-label">Tax Service Name</label>
                          <input class="form-control" name="TDS_Ref_Section">
                        </div>
                        <div class="col-md-2">
                          <label class="form-label">TDS Applicable?</label>
                          <select class="form-select" name="TDS_Applicable">
                            <option disabled selected>Select</option>
                            <option>Yes</option>
                            <option>No</option>
                          </select>
                        </div>

                        <div class="col-md-2">
                          <label class="form-label">TDS Rate(%)</label>
                          <input type="number" class="form-control" name="TDS_Rate" step="0.01">
                        </div>

                        <div class="col-md-4">
                          <label class="form-label">Ref. Section</label>
                          <input class="form-control" name="TDS_Ref_Section">
                        </div>

                        <div class="col-md-12">
                          <label class="form-label">Special Circular on TDS</label>
                          <textarea class="form-control" rows="2" name="Special_Circular_on_TDS"></textarea>
                        </div>

                        <div class="col-md-12">
                          <label class="form-label">Remarks on TDS</label>
                          <textarea class="form-control" rows="2" name="Remarks_on_TDS"></textarea>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- STEP 4 -->
                  <div class="step d-none" id="step4">
                    <h5 class="fw-semibold mb-3"><i class="bi bi-cash-coin me-2"></i>VAT Information</h5>
                    <div class="card shadow-sm p-3 mb-3 rounded">
                      <div class="row g-3">
                        <div class="col-md-4">
                          <label class="form-label">VAT Applicable?</label>
                          <select class="form-select" name="VAT_Applicable">
                            <option disabled selected>Select</option>
                            <option>Yes</option>
                            <option>No</option>
                          </select>
                        </div>

                        <div class="col-md-4">
                          <label class="form-label">VAT Rate (%)</label>
                          <input type="number" step="0.01" class="form-control" name="Vat_Rate">
                        </div>

                        <div class="col-md-4">
                          <label class="form-label">VAT Service Name</label>
                          <input class="form-control" name="VAT_Service_Product_Name">
                        </div>

                        <div class="col-md-12">
                          <label class="form-label">HS/Service Code</label>
                          <input class="form-control" name="Service_code_HS_code_for_VAT">
                        </div>

                        <div class="col-md-12">
                          <label class="form-label">Special VAT Circular</label>
                          <textarea class="form-control" rows="2" name="Special_Circulars_for_VAT"></textarea>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- STEP 5 -->
                  <div class="step d-none" id="step5">
                    <h5 class="fw-semibold mb-3"><i class="bi bi-chat-dots me-2"></i>Final Remarks</h5>
                    <div class="card shadow-sm p-3 mb-3 rounded">
                      <label class="form-label">Quick Reference</label>
                      <input class="form-control mb-3" name="Quick_Ref">

                      <label class="form-label">Remarks</label>
                      <textarea class="form-control" rows="3" name="Remarks"></textarea>
                    </div>
                  </div>

                </form>

              </div>

              <!-- FOOTER BUTTONS -->
              <div class="modal-footer d-flex justify-content-between">

                <button class="btn btn-secondary" id="prevBtn" onclick="prevStep()" disabled>
                  <i class="bi bi-arrow-left-circle"></i> Previous
                </button>

                <button class="btn btn-success" id="nextBtn" onclick="nextStep()">
                  Next <i class="bi bi-arrow-right-circle"></i>
                </button>

              </div>

            </div>
          </div>
        </div>
        <!-- modal end to ad new vendor -->
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="mb-3">
              <input id="searchInput" class="form-control" placeholder="Search (searches whole row)..." />
            </div>

            <div class="table-wrap">
              <table class="table table-bordered table-hover table-fixed-head" id="vendorTable">
                <thead class="table-dark">
                  <tr>
                    <th style="width:70px">ID</th>
                    <th>Vendor Name</th>
                    <th style="width:140px">TIN</th>
                    <th style="width:140px">BIN</th>
                    <th style="width:160px">Phone</th>
                    <th style="width:220px">E-mail</th>
                    <th>Office Address</th>
                    <th style="width:120px">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                      <td><?= htmlspecialchars($row['id']) ?></td>
                      <td><?= htmlspecialchars($row['Vendor_Name']) ?></td>
                      <td><?= htmlspecialchars($row['TIN']) ?></td>
                      <td><?= htmlspecialchars($row['BIN']) ?></td>
                      <td><?= htmlspecialchars($row['Phone']) ?></td>
                      <td><?= htmlspecialchars($row['E_mail']) ?></td>
                      <td><?= htmlspecialchars($row['Office_Address']) ?></td>
                      <td>
                        <button type="button" class="btn btn-sm btn-success viewVendor" data-id="<?= (int) $row['id'] ?>">
                          Details
                        </button>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="vendorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Vendor Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="vendorDetails">
          <!-- ajax content -->
        </div>
      </div>
    </div>
  </div>

  <!-- jQuery and Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
  <!-- JS LOGIC -->
  <script>
    let step = 1;
    const totalSteps = 5;

    function showStep() {
      document.querySelectorAll(".step").forEach(s => s.classList.add("d-none"));
      document.getElementById("step" + step).classList.remove("d-none");

      document.getElementById("prevBtn").disabled = step === 1;

      if (step === totalSteps) {
        document.getElementById("nextBtn").innerHTML = 'Submit <i class="bi bi-check2-circle"></i>';
      } else {
        document.getElementById("nextBtn").innerHTML = 'Next <i class="bi bi-arrow-right-circle"></i>';
      }

      document.getElementById("vendorProgress").style.width = (step * 20) + "%";
    }

    function nextStep() {
      if (step < totalSteps) {
        step++;
        showStep();
      } else {
        document.getElementById("vendorForm").submit();
      }
    }

    function prevStep() {
      if (step > 1) {
        step--;
        showStep();
      }
    }

    showStep();
  </script>

  <script>
    // live search across rows
    $("#searchInput").on("keyup", function () {
      var v = $(this).val().toLowerCase();
      $("#vendorTable tbody tr").each(function () {
        $(this).toggle($(this).text().toLowerCase().indexOf(v) !== -1);
      });
    });

    // click -> load details via AJAX
    $(document).on("click", ".viewVendor", function () {
      var id = parseInt($(this).data("id")) || 0;
      if (!id) return alert("Invalid vendor ID");

      $.get("vendor_details.php", { id: id }, function (resp) {
        $("#vendorDetails").html(resp);
        var modal = new bootstrap.Modal(document.getElementById('vendorModal'));
        modal.show();
      }).fail(function () {
        alert("Failed to load vendor details.");
      });
    });
  </script>
</body>

</html>