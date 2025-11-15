<?php
// Capture POST data
$data = $_POST;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Taxation Report</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fff;
      color: #000;
      margin: 40px;
    }
    .form-container { border: 1px solid #ccc; padding: 20px; max-width: 900px; margin: auto; }
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .title { font-size: 1.5em; font-weight: bold; text-align: right; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    td, th { border: 1px solid #999; padding: 8px; vertical-align: top; }
    .footer { display: flex; justify-content: space-between; margin-top: 30px; }
    .footer div { width: 45%; border-top: 1px solid #000; padding-top: 10px; text-align: center; }
    .note { font-size: 0.9em; color: #555; margin-top: 10px; text-align: center; }
  </style>
</head>
<body>
  <div class="form-container">
    <div class="header">
      <div><img src="../images/famfa_logo.png" alt="Logo" style="height:50px;"></div>
      <div>
        <div><strong>Ref:</strong> <?= htmlspecialchars($data['ref']) ?></div>
        <div><strong>Vendor Name:</strong> <?= htmlspecialchars($data['vendor_name']) ?></div>
      </div>
      <div class="title">TAXATION CHECK FORM</div>
    </div>

    <table>
      <tr>
        <td><strong>TIN & BIN</strong><br><?= htmlspecialchars($data['tin_bin']) ?></td>
        <td><strong>TIN Status</strong><br><?= htmlspecialchars($data['tin_status']) ?></td>
        <td><strong>Mushok 6.3 Submitted</strong><br><?= htmlspecialchars($data['mushok']) ?></td>
        <td><strong>Mushok No.</strong><br><?= htmlspecialchars($data['mushok_no']) ?></td>
        <td><strong>T. VCH</strong><br><?= htmlspecialchars($data['tvch']) ?></td>
      </tr>
      <tr>
        <td><strong>Need Proof Of Return</strong><br><?= htmlspecialchars($data['proof_return']) ?></td>
        <td colspan="2"><strong>VAT Service Name</strong><br><?= htmlspecialchars($data['vat_service']) ?></td>
        <td colspan="2"><strong>VAT Service Name</strong><br><?= htmlspecialchars($data['vat_service']) ?></td>
      </tr>
    </table>

    <table>
      <tr>
        <td><strong>Amount Before VAT</strong><br><?= htmlspecialchars($data['before_vat']) ?></td>
        <td><strong>Add: VAT</strong><br><?= htmlspecialchars($data['vat']) ?></td>
        <td><strong>Total Amount Including VAT</strong><br><?= htmlspecialchars($data['total_amount']) ?></td>
        <td><strong>Invoice No.</strong><br><?= htmlspecialchars($data['invoice_no']) ?></td>
        <td><strong>Bill Date</strong><br><?= htmlspecialchars($data['bill_date']) ?></td>
      </tr>
    </table>

    <table>
      <tr>
        <td><strong>Gross Amount</strong><br><?= htmlspecialchars($data['gross_amount']) ?></td>
        <td><strong>TDS Amount</strong><br><?= htmlspecialchars($data['tds_amount']) ?></td>
        <td><strong>Applicable TDS</strong><br><?= htmlspecialchars($data['app_tds']) ?>%</td>
        <td><strong>Applicable VDS</strong><br><?= htmlspecialchars($data['app_vds']) ?>%</td>
      </tr>
      <tr>
        <td colspan="3"><strong>Remarks:</strong> <?= htmlspecialchars($data['remarks']) ?></td>
        <td><strong>Net Payable</strong><br><?= htmlspecialchars($data['net_payable']) ?></td>
      </tr>
    </table>

    <div class="footer">
      <div>Prepared By</div>
      <div>Checked By</div>
    </div>

    <div class="note">NB: Please attach additional sheet if necessary.</div>
  </div>

  <script>window.print();</script>
</body>
</html>
