<?php
// ----------------------
// DATABASE CONNECTION
// ----------------------
$mysqli = new mysqli("localhost", "root", "", "assetflow");

if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}
else
{
    include 'header.php';
// -------------------------------------------------------------
// FETCH ALL INVENTORY DATA
// -------------------------------------------------------------
$data = $mysqli->query("SELECT * FROM inventory ORDER BY ID DESC");
}
?>
<body class="bg-light">
    <div class="row">
      <?php
        $activePage = 'purchases';
        include 'sidebar.php';
      ?>
       <div class="col-md-10 p-4">
        <h3 class="mb-4 fw-semibold">Purchases Overview</h3>
<div class="container mt-4">

    <h3 class="mb-4">Inventory List</h3>

    <table class="table table-bordered table-striped table-hover">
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
        <?php $i = 1; while ($row = $data->fetch_assoc()): ?>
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
        <!-- AJAX loads here -->
      </div>

    </div>
  </div>
</div>
</div>

<script>
$(document).ready(function() {

    $(".viewBtn").click(function () {
        let id = $(this).data("ID");

        $.get("get_inventory_details.php", { ajax: "view", id: id }, function (response) {
            $("#modalContent").html(response);
            $("#viewModal").modal("show");
        });
    });

});
</script>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
