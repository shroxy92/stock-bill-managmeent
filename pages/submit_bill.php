<?php
include 'db.php';

// Collect form data
$data = $_POST;
$ref = $data['ref_no'];

// Check if bill already exists
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bills WHERE ref_no = ?");
$stmt->execute([$ref]);
$exists = $stmt->fetchColumn();

// Prepare SQL
if ($exists) {
  // UPDATE existing bill
  $sql = "UPDATE bills SET
    vendor_name = :vendor_name,
    tin_bin = :tin_bin,
    tin_status = :tin_status,
    mushok_submitted = :mushok_submitted,
    mushok_no = :mushok_no,
    need_proof_return = :need_proof_return,
    vat_service_1 = :vat_service_1,
    vat_service_2 = :vat_service_2,
    amount_before_vat = :amount_before_vat,
    vat_amount = :vat_amount,
    total_amount = :total_amount,
    gross_amount = :gross_amount,
    tds_amount = :tds_amount,
    applicable_tds = :applicable_tds,
    applicable_vds = :applicable_vds,
    other_adjustment = :other_adjustment,
    net_payable = :net_payable,
    bill_date = :bill_date,
    remarks = :remarks
    WHERE ref_no = :ref_no";
} else {
  // INSERT new bill
  $sql = "INSERT INTO bills (
    ref_no, vendor_name, tin_bin, tin_status, mushok_submitted, mushok_no,
    need_proof_return, vat_service_1, vat_service_2, amount_before_vat, vat_amount,
    total_amount, gross_amount, tds_amount, applicable_tds, applicable_vds,
    other_adjustment, net_payable, bill_date, remarks
  ) VALUES (
    :ref_no, :vendor_name, :tin_bin, :tin_status, :mushok_submitted, :mushok_no,
    :need_proof_return, :vat_service_1, :vat_service_2, :amount_before_vat, :vat_amount,
    :total_amount, :gross_amount, :tds_amount, :applicable_tds, :applicable_vds,
    :other_adjustment, :net_payable, :bill_date, :remarks
  )";
}

// Execute
$stmt = $pdo->prepare($sql);
$stmt->execute($data);

// Redirect to report
header("Location: bill_report.php?ref=" . $ref);
exit;
?>