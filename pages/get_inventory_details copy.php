<?php
// ----------------------
// DATABASE CONNECTION
// ----------------------
$mysqli = new mysqli("localhost", "root", "", "assetflow");
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

// -------------------------------------------------------------
// AJAX REQUEST: RETURN FULL INFORMATION IN MODAL
// -------------------------------------------------------------
if (isset($_GET["ajax"]) && $_GET["ajax"] == "view" && isset($_GET["id"])) {

    $id = intval($_GET["id"]);

    // Use column aliases to make PHP access easier
    $q = $mysqli->query("
        SELECT 
            ID,
            Item,
            `Sub-Cat` AS sub_cat,
            Cat,
            `Br.` AS br,
            Location,
            Owner,
            `Acquired Date` AS acquired_date,
            `Purchase Price` AS purchase_price,
            Manufacturer,
            Model,
            `Asset Code` AS asset_code,
            `Sub-Cat (Code Wise)` AS sub_cat_code_wise,
            `User Company` AS user_company,
            Remarks,
            `Owner Company` AS owner_company,
            `Wrong Tag` AS wrong_tag
        FROM inventory
        WHERE ID=$id
    ");

    $d = $q->fetch_assoc();

    if (!$d) {
        echo "<div class='alert alert-danger'>Inventory item not found.</div>";
        exit;
    }
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-6 mb-3">
            <h6><b>ID:</b> <?= $d['ID'] ?></h6>
            <h6><b>Item:</b> <?= $d['Item'] ?></h6>
            <h6><b>Sub-Cat:</b> <?= $d['sub_cat'] ?></h6>
            <h6><b>Cat:</b> <?= $d['Cat'] ?></h6>
            <h6><b>Branch:</b> <?= $d['br'] ?></h6>
            <h6><b>Location:</b> <?= $d['Location'] ?></h6>
            <h6><b>Owner:</b> <?= $d['Owner'] ?></h6>
            <h6><b>Acquired Date:</b> <?= $d['acquired_date'] ?></h6>
        </div>

        <div class="col-6 mb-3">
            <h6><b>Purchase Price:</b> <?= number_format(floatval($d['purchase_price']), 2) ?></h6>
            <h6><b>Manufacturer:</b> <?= $d['Manufacturer'] ?></h6>
            <h6><b>Model:</b> <?= $d['Model'] ?></h6>
            <h6><b>Asset Code:</b> <?= $d['asset_code'] ?></h6>
            <h6><b>Sub-Cat (Code Wise):</b> <?= $d['sub_cat_code_wise'] ?></h6>
            <h6><b>User Company:</b> <?= $d['user_company'] ?></h6>
            <h6><b>Owner Company:</b> <?= $d['owner_company'] ?></h6>
            <h6><b>Wrong Tag:</b> <?= $d['wrong_tag'] ?></h6>
        </div>

        <div class="col-12">
            <h6><b>Remarks:</b> <?= $d['Remarks'] ?></h6>
        </div>
    </div>
</div>

<?php
    exit;
}
?>
