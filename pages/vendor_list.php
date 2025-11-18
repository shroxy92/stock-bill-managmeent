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
$result = $mysqli->query("SELECT `id`,`Vendor_Name`,`TIN`,`BIN`,`Phone`,`E_mail`,`Office_Address` FROM `vendor` ORDER BY `id` DESC");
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
    body { overflow-x: hidden; }
    .card { border-radius: 8px; }
    .table-fixed-head thead th { position: sticky; top: 0; z-index: 2; background:#212529; color:#fff; }
    .table-wrap { max-height: 560px; overflow-y: auto; }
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
      </div>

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
                    <button type="button"
                            class="btn btn-sm btn-primary viewVendor"
                            data-id="<?= (int)$row['id'] ?>">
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

<script>
// live search across rows
$("#searchInput").on("keyup", function(){
  var v = $(this).val().toLowerCase();
  $("#vendorTable tbody tr").each(function(){
    $(this).toggle($(this).text().toLowerCase().indexOf(v) !== -1);
  });
});

// click -> load details via AJAX
$(document).on("click", ".viewVendor", function(){
  var id = parseInt($(this).data("id")) || 0;
  if (!id) return alert("Invalid vendor ID");

  $.get("vendor_details.php", { id: id }, function(resp){
    $("#vendorDetails").html(resp);
    var modal = new bootstrap.Modal(document.getElementById('vendorModal'));
    modal.show();
  }).fail(function(){
    alert("Failed to load vendor details.");
  });
});
</script>
</body>
</html>
