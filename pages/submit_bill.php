<?php
include '../config/db.php';

// Add missing columns to bills table if not exist
$conn->query("ALTER TABLE bills ADD COLUMN IF NOT EXISTS tvch_no VARCHAR(255) DEFAULT NULL");
$conn->query("ALTER TABLE bills ADD COLUMN IF NOT EXISTS invoice_no VARCHAR(255) DEFAULT NULL");

// Collect form data
$ref_no = $_POST['ref_no'] ?? '';
$vendor_name = $_POST['vendor_name'] ?? '';
$payment_type = $_POST['payment_type'] ?? '';
$vendor_bin = $_POST['vendor_bin'] ?? '';
$vendor_tin = $_POST['vendor_tin'] ?? '';
$vat_service_name = $_POST['vat_service_name'] ?? '';
$mushok_submitted = $_POST['mushok_submitted'] ?? '';
$mushok_no = $_POST['mushok_no'] ?? '';
$applicable_vds = $_POST['applicable_vds'] ?? 0;
$vat_amount = $_POST['vat_amount'] ?? 0;
$tax_service = $_POST['tax_service'] ?? '';
$need_proof_return = $_POST['need_proof_return'] ?? '';
$submission_return = $_POST['submission_return'] ?? '';
$applicable_tds = $_POST['applicable_tds'] ?? 0;
$tds_amount = $_POST['tds_amount'] ?? 0;
$amount_before_vat = $_POST['amount_before_vat'] ?? 0;
$gross_amount = $_POST['gross_amount'] ?? 0;
$positive_adjustment = $_POST['positive_adjustment'] ?? 0;
$negative_adjustment = $_POST['negative_adjustment'] ?? 0;
$net_payable = $_POST['net_payable'] ?? 0;
$bill_date = $_POST['bill_date'] ?? '';
$due_date = $_POST['due_date'] ?? '';
$actual_month = $_POST['actual_month'] ?? '';
$remarks = $_POST['remarks'] ?? '';
$tvch_no = $_POST['tvch_no'] ?? '';
$invoice_no = $_POST['invoice_no'] ?? '';

// Check if bill already exists
$stmt = $conn->prepare("SELECT COUNT(*) FROM bills WHERE ref_no = ?");
$stmt->bind_param('s', $ref_no);
$stmt->execute();
$stmt->bind_result($exists);
$stmt->fetch();
$stmt->close();

if ($exists > 0) {
    // UPDATE existing bill
    $sql = "UPDATE bills SET
        vendor_name = ?, payment_type = ?, vendor_bin = ?, vendor_tin = ?, vat_service_name = ?, mushok_submitted = ?, mushok_no = ?,
        applicable_vds = ?, vat_amount = ?, tax_service = ?, need_proof_return = ?, submission_return = ?, applicable_tds = ?, tds_amount = ?,
        amount_before_vat = ?, gross_amount = ?, positive_adjustment = ?, negative_adjustment = ?, net_payable = ?, bill_date = ?, due_date = ?, actual_month = ?, remarks = ?, tvch_no = ?, invoice_no = ?
        WHERE ref_no = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssssssddssddddddddssssss', $vendor_name, $payment_type, $vendor_bin, $vendor_tin, $vat_service_name, $mushok_submitted, $mushok_no,
        $applicable_vds, $vat_amount, $tax_service, $need_proof_return, $submission_return, $applicable_tds, $tds_amount,
        $amount_before_vat, $gross_amount, $positive_adjustment, $negative_adjustment, $net_payable, $bill_date, $due_date, $actual_month, $remarks, $tvch_no, $invoice_no, $ref_no);
} else {
    // INSERT new bill
    $sql = "INSERT INTO bills (
        ref_no, vendor_name, payment_type, vendor_bin, vendor_tin, vat_service_name, mushok_submitted, mushok_no,
        applicable_vds, vat_amount, tax_service, need_proof_return, submission_return, applicable_tds, tds_amount,
        amount_before_vat, gross_amount, positive_adjustment, negative_adjustment, net_payable, bill_date, due_date, actual_month, remarks, tvch_no, invoice_no
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssssssddssddddddddssssss', $ref_no, $vendor_name, $payment_type, $vendor_bin, $vendor_tin, $vat_service_name, $mushok_submitted, $mushok_no,
        $applicable_vds, $vat_amount, $tax_service, $need_proof_return, $submission_return, $applicable_tds, $tds_amount,
        $amount_before_vat, $gross_amount, $positive_adjustment, $negative_adjustment, $net_payable, $bill_date, $due_date, $actual_month, $remarks, $tvch_no, $invoice_no);
}

if ($stmt->execute()) {
    // Redirect to report
    header("Location: report_bill.php?ref=" . urlencode($ref_no));
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>