<?php
// Example: $bill fetched from DB
$bill = [
    'ref_no' => '2308003',
    'vendor_name' => 'Markpro Solution',
    'tin' => '7439674347227',
    'bin' => '123455468588',
    'tin_status' => 'Not available',
    'mushok_submitted' => 1,
    'mushok_no' => 'Markpro-8532/Mar-24',
    'need_proof_return' => 0,
    'tvch_no' => '2407001',
    'tax_service_name' => 'Servicing & Maintenance',
    'vat_service_name' => 'Repair & Servicing',
    'invoice_no' => 'Markpro-8532/Mar-24',
    'bill_date' => '2024-09-08',
    'actual_month' => 'Sep-24',
    'due_date' => '2024-09-08',
    'amount_before_vat' => 11111.11,
    'vat_amount' => 1666.67,
    'total_amount' => 12777.78,
    'gross_amount' => 12777.78,
    'tds_amount' => 127.78,
    'applicable_tds' => 1.00,
    'applicable_vds' => 0.00,
    'other_adjustment' => 1777.78,
    'net_payable' => 10000.00,
    'remarks' => '',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Taxation Check Report</title>
<style>
@page { size: A4; margin: 12mm; }
body { font-family: 'Open Sans', sans-serif; font-size: 10pt; margin:0; padding:0; color:#000; background:#fff;}
.watermark { position: fixed; top:50%; left:50%; width:200px; opacity:0.05; transform:translate(-50%,-50%) rotate(-45deg); z-index:0; pointer-events:none; }
.report { width:100%; max-width:190mm; margin:0 auto; padding:8mm 10mm; border:1px solid #bbb; position:relative; z-index:1; }
.header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px; }
.logo img { height:50px; }
.title { font-size:16pt; font-weight:700; text-align:right; margin-left:10px; }
.section { margin-bottom:10px; }
.section h4 { background:#eef0f3; padding:5px 8px; margin:0; border-left:4px solid #198754; }
table { width:100%; border-collapse:collapse; margin-top:4px; }
td, th { border:1px solid #c9c9c9; padding:5px 6px; vertical-align:top; font-size:10pt; }
.footer { display:flex; justify-content:space-between; margin-top:14mm; }
.footer div { width:45%; border-top:1px solid #000; padding-top:5px; text-align:center; font-weight:600; font-size:10pt; }
.note { text-align:center; font-size:9pt; color:#555; margin-top:6px; }
</style>
</head>
<body>

<div class="watermark">
    <img src="../images/famfa_logo23.png" alt="Famfa Logo" style="width:100%;">
</div>

<div class="report">
    <!-- Header -->
    <div class="header">
        <div class="logo"><img src="../images/famfa_logo23.png" alt="Logo"></div>
        <div>
            <div><strong>Ref:</strong> <?= $bill['ref_no'] ?></div>
            <div><strong>Vendor:</strong> <?= $bill['vendor_name'] ?></div>
        </div>
        <div class="title">TAXATION CHECK FORM</div>
    </div>

    <!-- 1. Vendor Details -->
    <div class="section">
        <h4>1. Vendor Details</h4>
        <table>
            <tr>
                <td><strong>Vendor Name</strong><br><?= $bill['vendor_name'] ?></td>
                <td><strong>TIN </strong>:<?= $bill['tin'] ?><br>
                <strong>BIN </strong>:<?= $bill['bin'] ?></td>
                <td><strong>TVCH No.</strong><br><?= $bill['tvch_no'] ?></td>
                <td><strong>Mushok Submitted</strong><br><?= $bill['mushok_submitted'] ? 'Yes' : 'No' ?></td>
                <td><strong>Mushok No.</strong><br><?= $bill['mushok_no'] ?></td>
            </tr>
            <tr>
                <td><strong>Need Proof Return</strong><br><?= $bill['need_proof_return'] ? 'Yes' : 'No' ?></td>
                <td><strong>Status on Submission of Return</strong><br><?= $bill['tin_status'] ?></td>
                <td><strong>Invoice No.</strong><br><?= $bill['invoice_no'] ?></td>
                <td><strong>Bill Date</strong><br><?= date('d/M/Y', strtotime($bill['bill_date'])) ?></td>
                <td><strong>Actual Month</strong><br><?= $bill['actual_month'] ?></td>
            </tr>
        </table>
    </div>

    <!-- 2. Tax & VAT -->
    <div class="section">
        <h4>2. Tax & VAT Details</h4>
        <table>
            <tr>
                <td><strong>Tax Service Name</strong><br><?= $bill['tax_service_name'] ?></td>
                <td><strong>VAT Service Name</strong><br><?= $bill['vat_service_name'] ?></td>
                <td><strong>Applicable TDS (%)</strong><br><?= number_format($bill['applicable_tds'],2) ?>%</td>
                <td><strong>Applicable VDS (%)</strong><br><?= number_format($bill['applicable_vds'],2) ?>%</td>
                <td><strong>Due Date</strong><br><?= date('d/M/Y', strtotime($bill['due_date'])) ?></td>
            </tr>
        </table>
    </div>

    <!-- 3. Amount Summary -->
    <div class="section">
        <h4>3. Amount Summary</h4>
        <table>
            <tr>
                <td><strong>Amount Before VAT</strong><br><?= number_format($bill['amount_before_vat'],2) ?></td>
                <td><strong>VAT Amount</strong><br><?= number_format($bill['vat_amount'],2) ?></td>
                <td><strong>Gross Amount</strong><br><?= number_format($bill['gross_amount'],2) ?></td>
            </tr>
        </table>
    </div>

    <!-- 4. Deductions -->
    <div class="section">
        <h4>4. Deductions</h4>
        <table>
            <tr>
                <td><strong>TDS Amount</strong><br><?= number_format($bill['tds_amount'],2) ?></td>
                <td><strong>Other Adjustment</strong><br><?= number_format($bill['other_adjustment'],2) ?></td>
                <td><strong>Total Deduction</strong><br><?= number_format($bill['tds_amount'] + $bill['other_adjustment'],2) ?></td>
            </tr>
        </table>
    </div>

    <!-- 5. Net Payable -->
    <div class="section">
        <h4>5. Net Payable</h4>
        <table>
            <tr>
                <td><strong>Net Payable</strong><br><?= number_format($bill['net_payable'],2) ?></td>
            </tr>
        </table>
    </div>

    <!-- 6. Remarks & Signatures -->
    <div class="section">
        <h4>6. Remarks & Signatures</h4>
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
</div>
</body>
</html>
