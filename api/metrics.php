<?php
header('Content-Type: application/json');
include '../config/db.php';

$role = $_GET['role'] ?? '';

$data = [];

if ($role == 'accounce_user') {
    // Fetch data for accounce_user
    $data = [
        'total_vendor' => 50, // Placeholder
        'total_bill_generate' => 120, // Placeholder
        'pending_bill' => 15, // Placeholder
        'total_tds' => 5000, // Placeholder
        'total_vds' => 7500  // Placeholder
    ];
} else if ($role == 'hr_user') {
    // Fetch data for hr_user
    $data = [
        'total_assets' => 302, // Placeholder
        'inventory_items' => 1247, // Placeholder
        'total_purchases' => 328000, // Placeholder
        'asset_value' => 2400000 // Placeholder
    ];
} else { // Administrator
    // Fetch all data for Administrator
    $data = [
        'total_assets' => 302, // Placeholder
        'inventory_items' => 1247, // Placeholder
        'total_purchases' => 328000, // Placeholder
        'asset_value' => 2400000, // Placeholder
        'total_vendor' => 50, // Placeholder
        'total_bill_generate' => 120, // Placeholder
        'pending_bill' => 15, // Placeholder
        'total_tds' => 5000, // Placeholder
        'total_vds' => 7500  // Placeholder
    ];
}

echo json_encode($data);
?>
