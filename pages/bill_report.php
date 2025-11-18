<?php
//include 'db.php';
/*$ref = $_GET['ref'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM bills WHERE ref_no = ?");
$stmt->execute([$ref]);
$bill = $stmt->fetch(PDO::FETCH_ASSOC);*/
$bill = [
  'ref_no' => '2308003',
  'vendor_name' => 'Markpro Solution',
  'tin_bin' => '7439674347227',
  'tin_status' => 'Not available',
  'mushok_submitted' => 1,
  'mushok_no' => 'Markpro-8532/Mar-24',
  'need_proof_return' => 0,
  'vat_service_1' => 'Servicing & Maintenance',
  'vat_service_2' => 'Repair & Servicing',
  'amount_before_vat' => 11111.11,
  'vat_amount' => 1666.67,
  'total_amount' => 12777.78,
  'gross_amount' => 12777.78,
  'tds_amount' => 127.78,
  'applicable_tds' => 1.00,
  'applicable_vds' => 0.00,
  'other_adjustment' => 1777.78,
  'net_payable' => 10000.00,
  'bill_date' => '2024-09-08',
  'remarks' => '',
];
if (!$bill) {
  echo "<h3>Bill not found for Ref: $ref</h3>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Taxation Check Report</title>
<style>
/* Professional A4 layout (C version) */
@page {
    size: A4;
    margin: 12mm;
}

body {
    font-family: "Open Sans", "Segoe UI", sans-serif;
    margin: 25px;
    padding: 0;
    background: #fff;
    color: #000;
    font-size: 10pt;
}

/* Watermark */
.watermark {
    position: fixed;
    top: 50%;
    left: 50%;
    width: 200px; /* Adjust size */
    opacity: 0.05; /* Faint */
    transform: translate(-50%, -50%);
    z-index: 0;
    pointer-events: none;
}

/* Container */
.report {
    width: 100%;
    max-width: 190mm;
    margin: 0 auto;
    padding: 8mm 10mm;
    border: 1px solid #bbb;
    box-sizing: border-box;
    position: relative; /* so watermark is behind */
    z-index: 1;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 10px;
}

.logo img {
    height: 45px;
}

.title {
    font-size: 16pt;
    font-weight: 700;
    text-align: right;
    margin-left: 10px;
}

/* Section blocks */
.section {
    margin-bottom: 10px;
}

.section h4 {
    background: #eef0f3;
    padding: 5px 8px;
    margin: 0;
    font-size: 11pt;
    border-left: 4px solid #198754;
}

/* Tables */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 4px;
}

td, th {
    border: 1px solid #c9c9c9;
    padding: 5px 6px;
    font-size: 10pt;
    vertical-align: top;
}

/* Footer signatures */
.footer {
    display: flex;
    justify-content: space-between;
    margin-top: 14mm;
}

.footer div {
    width: 45%;
    border-top: 1px solid #000;
    padding-top: 5px;
    text-align: center;
    font-weight: 600;
    font-size: 10pt;
}

/* Notes */
.note {
    text-align: center;
    margin-top: 6px;
    font-size: 9pt;
    color: #555;
}

/* Print handling */
@media print {
    .report {
        page-break-inside: avoid;
        page-break-after: always;
    }
}
</style>


</head>
<body>
<div class="watermark">
    <img src="https://famfasolution.com/public/img/famfa_logo.png" alt="Famfa Logo" style="width:100%;">
</div>


  <div class="report">
    <div class="header">
      <div class="logo">
        <img src="https://famfasolution.com/public/img/famfa_logo.png" alt="Famfa Solution Logo">
      </div>
      <div>
        <div><strong>Ref:</strong> <?= $bill['ref_no'] ?></div>
        <div><strong>Vendor:</strong> <?= $bill['vendor_name'] ?></div>
      </div>
      <div class="title">TAXATION CHECK FORM</div>
    </div>

    <!-- Inside bill_report.php -->
<div class="section">
  <h4>1. Vendor Details</h4>
  <table>
    <tr>
      <td><strong>Vendor Name</strong><br><?= $bill['vendor_name'] ?></td>
      <td><strong>TIN & BIN</strong><br><?= $bill['tin_bin'] ?></td>
      <td><strong>TIN Status</strong><br><?= $bill['tin_status'] ?></td>
    </tr>
    <tr>
      <td><strong>Invoice No.</strong><br><?= $bill['mushok_no'] ?></td>
      <td><strong>Bill Date</strong><br><?= date('d/M/y', strtotime($bill['bill_date'])) ?></td>
      <td><strong>Ref No.</strong><br><?= $bill['ref_no'] ?></td>
    </tr>
  </table>
</div>

<div class="section">
  <h4>2. Tax Details</h4>
  <table>
    <tr>
      <td><strong>Mushok 6.3 Submitted</strong><br><?= $bill['mushok_submitted'] ? 'Yes' : 'No' ?></td>
      <td><strong>Need Proof of Return</strong><br><?= $bill['need_proof_return'] ? 'Yes' : 'No' ?></td>
      <td><strong>Applicable TDS (%)</strong><br><?= number_format($bill['applicable_tds'], 2) ?>%</td>
      <td><strong>Applicable VDS (%)</strong><br><?= number_format($bill['applicable_vds'], 2) ?>%</td>
    </tr>
  </table>
</div>

<div class="section">
  <h4>3. VAT Details</h4>
  <table>
    <tr>
      <td><strong>VAT Service Name 1</strong><br><?= $bill['vat_service_1'] ?></td>
      <td><strong>VAT Service Name 2</strong><br><?= $bill['vat_service_2'] ?></td>
      <td><strong>VAT Amount</strong><br><?= number_format($bill['vat_amount'], 2) ?></td>
    </tr>
  </table>
</div>

<div class="section">
  <h4>4. Amount Summary</h4>
  <table>
    <tr>
      <td><strong>Amount Before VAT</strong><br><?= number_format($bill['amount_before_vat'], 2) ?></td>
      <td><strong>Total Including VAT</strong><br><?= number_format($bill['total_amount'], 2) ?></td>
      <td><strong>Gross Amount</strong><br><?= number_format($bill['gross_amount'], 2) ?></td>
    </tr>
  </table>
</div>

<div class="section">
  <h4>5. Deductions</h4>
  <table>
    <tr>
      <td><strong>TDS Amount</strong><br><?= number_format($bill['tds_amount'], 2) ?></td>
      <td><strong>Other Adjustment</strong><br><?= number_format($bill['other_adjustment'], 2) ?></td>
      <td><strong>Total Deduction</strong><br><?= number_format($bill['tds_amount'] + $bill['other_adjustment'], 2) ?></td>
    </tr>
  </table>
</div>

<div class="section">
  <h4>6. Net Payable</h4>
  <table>
    <tr>
      <td><strong>Net Payable</strong><br><?= number_format($bill['net_payable'], 2) ?></td>
      <td><strong>Due Date</strong><br><?= date('d/M/y', strtotime($bill['bill_date'])) ?></td>
    </tr>
  </table>
</div>

<div class="section">
  <h4>7. Remarks & Signatures</h4>
  <table>
    <tr>
      <td colspan="4"><strong>Remarks:</strong><br><?= $bill['remarks'] ?></td>
    </tr>
  </table>
</div>

<div class="footer">
  <div>Prepared By</div>
  <div>Checked By</div>
</div>

<div class="note">NB: Please attach additional sheet if necessary.</div>
</body>
</html>

