<?php
// ----------------------
// DATABASE CONNECTION
// ----------------------
$mysqli = new mysqli("localhost", "root", "", "assetflow");

if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

include 'header.php';

// Fetch full data — DataTables will handle pagination
$data = $mysqli->query("SELECT * FROM inventory ORDER BY ID DESC");
?>
<body class="bg-light">

<!-- DATATABLE CSS -->
<link rel="stylesheet" 
href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" 
href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css">
<link rel="stylesheet" 
href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css">

<style>
.table-container {
    height: 560px;
    overflow-y: auto;
}
.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 6px 12px;
    border-radius: 6px;
}
</style>

<div class="row">
<?php
$activePage = 'archive';
include 'sidebar.php';
?>
<div class="col-md-10 p-4">

<h3 class="mb-4 fw-semibold">Inventory Overview</h3>

<div class="d-flex justify-content-end mb-2">
    <button class="btn btn-success" id="addInventoryBtn">Add Inventory</button>
</div>
<div class="table-container">
<table id="inventoryTable" 
       class="table table-striped table-hover table-bordered nowrap" 
       style="width:100%">
    <thead class="table-dark">
        <tr>
            <th>SL</th>
            <th>Item</th>
            <th>Cat</th>
            <th>Sub-Cat</th>
            <th>Location</th>
            <th>Owner</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
    <?php 
    $i = 1;
    while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= $row['Item'] ?></td>
            <td><?= $row['Cat'] ?></td>
            <td><?= $row['Sub-Cat'] ?></td>
            <td><?= $row['Location'] ?></td>
            <td><?= $row['Owner'] ?></td>
            <td><?= $row['Purchase Price'] ?></td>
            <td>
                <button class="btn btn-primary btn-sm viewBtn" 
                        data-id="<?= $row['ID'] ?>">
                    View
                </button>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>

</table>
</div>

<!-- VIEW MODAL -->
<div class="modal fade" id="viewModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Inventory Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="modalContent">
      </div>

    </div>
  </div>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Inventory Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="addInventoryForm">
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">Item</label>
                        <input name="item" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Cat</label>
                        <input name="cat" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sub-Cat</label>
                        <input name="sub_cat" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Branch</label>
                        <input name="br" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input name="location" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Owner</label>
                        <input name="owner" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Acquired Date</label>
                        <input name="acquired_date" type="date" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Purchase Price</label>
                        <input name="purchase_price" type="number" step="0.01" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Manufacturer</label>
                        <input name="manufacturer" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Model</label>
                        <input name="model" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Asset Code</label>
                        <input name="asset_code" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sub-Cat (Code Wise)</label>
                        <input name="sub_cat_code_wise" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">User Company</label>
                        <input name="user_company" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Owner Company</label>
                        <input name="owner_company" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Wrong Tag</label>
                        <input name="wrong_tag" class="form-control">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Save</button>
            </div>
            </form>

        </div>
    </div>
</div>

</div> <!-- col -->
</div> <!-- row -->


<!-- JS LIBRARIES -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {

    $('#inventoryTable').DataTable({
        responsive: true,
        pageLength: 20,
        lengthMenu: [10, 20, 50, 100],
        scrollY: "420px",
        scrollCollapse: true,
        dom: 'Bfrtip',
        buttons: ['copy', 'excel', 'print'],
    });

    // VIEW MODAL AJAX
    $(document).on("click", ".viewBtn", function () {
        let id = $(this).data("id");

        $.get("get_inventory_details.php",
            { ajax: "view", id: id },
            function (response) {
                $("#modalContent").html(response);
                $("#viewModal").modal("show");
            }
        );
    });

    // OPEN ADD MODAL
    $(document).on('click', '#addInventoryBtn', function() {
        $('#addModal').modal('show');
    });

    // SUBMIT ADD FORM
    $('#addInventoryForm').on('submit', function(e) {
        e.preventDefault();

        let formData = $(this).serialize();
        formData += '&action=create';

        $.ajax({
            url: 'get_inventory_details.php',
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert('Inventory added successfully');
                    location.reload();
                } else {
                    alert('Error: ' + res.message);
                }
            },
            error: function(xhr, status, err) {
                alert('Request failed: ' + err);
            }
        });
    });

});
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
