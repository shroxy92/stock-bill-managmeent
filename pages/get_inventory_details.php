<?php
// ----------------------
// DATABASE CONNECTION
// ----------------------
$mysqli = new mysqli("localhost", "root", "", "assetflow");
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

// -------------------------------------------------------------
// POST: CREATE NEW INVENTORY ITEM
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {

    // Collect inputs safely (basic trimming)
    $item = isset($_POST['item']) ? trim($_POST['item']) : '';
    $sub_cat = isset($_POST['sub_cat']) ? trim($_POST['sub_cat']) : '';
    $cat = isset($_POST['cat']) ? trim($_POST['cat']) : '';
    $br = isset($_POST['br']) ? trim($_POST['br']) : '';
    $location = isset($_POST['location']) ? trim($_POST['location']) : '';
    $owner = isset($_POST['owner']) ? trim($_POST['owner']) : '';
    $acquired_date = isset($_POST['acquired_date']) ? trim($_POST['acquired_date']) : '';
    $purchase_price = isset($_POST['purchase_price']) && $_POST['purchase_price'] !== '' ? floatval($_POST['purchase_price']) : null;
    $manufacturer = isset($_POST['manufacturer']) ? trim($_POST['manufacturer']) : '';
    $model = isset($_POST['model']) ? trim($_POST['model']) : '';
    $asset_code = isset($_POST['asset_code']) ? trim($_POST['asset_code']) : '';
    $sub_cat_code_wise = isset($_POST['sub_cat_code_wise']) ? trim($_POST['sub_cat_code_wise']) : '';
    $user_company = isset($_POST['user_company']) ? trim($_POST['user_company']) : '';
    $remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : '';
    $owner_company = isset($_POST['owner_company']) ? trim($_POST['owner_company']) : '';
    $wrong_tag = isset($_POST['wrong_tag']) ? trim($_POST['wrong_tag']) : '';

    // Basic validation
    if ($item === '') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Item is required']);
        exit;
    }

    $sql = "INSERT INTO inventory (`Item`, `Sub-Cat`, `Cat`, `Br.`, `Location`, `Owner`, `Acquired Date`, `Purchase Price`, `Manufacturer`, `Model`, `Asset Code`, `Sub-Cat (Code Wise)`, `User Company`, `Remarks`, `Owner Company`, `Wrong Tag`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
        exit;
    }

    // types: 7 strings, 1 double, 8 strings = total 16
    $types = 'sssssssdssssssss';

    // Ensure purchase_price is a float; if null set to 0.0
    $pp = $purchase_price !== null ? $purchase_price : 0.0;

    $stmt->bind_param($types,
        $item,
        $sub_cat,
        $cat,
        $br,
        $location,
        $owner,
        $acquired_date,
        $pp,
        $manufacturer,
        $model,
        $asset_code,
        $sub_cat_code_wise,
        $user_company,
        $remarks,
        $owner_company,
        $wrong_tag
    );

    $exec = $stmt->execute();

    if ($exec) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
        $stmt->close();
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $stmt->error]);
        $stmt->close();
        exit;
    }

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
