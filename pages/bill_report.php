<?php
include 'db.php';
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
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 40px;
      background: #fff;
      color: #000;
    }
    .report {
      max-width: 1000px;
      margin: auto;
      border: 1px solid #ccc;
      padding: 30px;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }
    .logo img {
      height: 60px;
    }
    .title {
      text-align: right;
      font-size: 1.6em;
      font-weight: bold;
    }
    .section {
      margin-bottom: 25px;
    }
    .section h4 {
      background: #f4f6f9;
      padding: 8px 12px;
      margin: 0;
      font-size: 1.1em;
      border-left: 4px solid #198754;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    td, th {
      border: 1px solid #ccc;
      padding: 8px 10px;
      vertical-align: top;
    }
    .footer {
      display: flex;
      justify-content: space-between;
      margin-top: 40px;
    }
    .footer div {
      width: 45%;
      border-top: 1px solid #000;
      padding-top: 10px;
      text-align: center;
    }
    .note {
      text-align: center;
      font-size: 0.9em;
      color: #555;
      margin-top: 20px;
    }
    .watermark-diagonal {
  position: fixed;
  top: 50%;
  left: 50%;
  width: 500px;
  opacity: 0.05;
  transform: translate(-50%, -50%) rotate(-45deg);
  z-index: 0;
  pointer-events: none;
}
  </style>
</head>
<body>
    <div class="watermark-diagonal">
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

