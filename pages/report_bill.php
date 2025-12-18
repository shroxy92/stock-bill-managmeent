<?php
require_once __DIR__ . '/../config/db.php';

$ref = $_GET['ref'] ?? '';
if (empty($ref)) {
    die('Invalid reference number.');
}

$stmt = $conn->prepare("SELECT * FROM bills WHERE ref_no = ?");
$stmt->bind_param('s', $ref);
$stmt->execute();
$result = $stmt->get_result();
$bill = $result->fetch_assoc();
$stmt->close();

if (!$bill) {
    die('Bill not found.');
}

// Map database fields to report fields
$bill['tin'] = $bill['vendor_tin'] ?? 'Not available';
$bill['bin'] = $bill['vendor_bin'] ?? 'Not available';
$bill['tin_status'] = (!empty($bill['vendor_tin']) && !empty($bill['vendor_bin'])) ? 'Available' : 'Not available';
$bill['tvch_no'] = $bill['tvch_no'] ?? '';
$bill['tax_service_name'] = $bill['tax_service'] ?? '';
$bill['vat_service_name'] = $bill['vat_service_name'] ?? '';
$bill['invoice_no'] = $bill['invoice_no'] ?? ($bill['ref_no'] . '/' . date('M-y', strtotime($bill['bill_date'] ?? 'now')));
$bill['actual_month'] = date('M-y', strtotime($bill['actual_month'] ?? 'now'));
$bill['bill_date'] = date('Y-m-d', strtotime($bill['bill_date'] ?? 'now'));
$bill['due_date'] = date('Y-m-d', strtotime($bill['due_date'] ?? 'now'));
$bill['other_adjustment'] = ($bill['positive_adjustment'] ?? 0) - ($bill['negative_adjustment'] ?? 0); // Net adjustment
$bill['payment_type'] = $bill['payment_type'] == 1 ? 'Cash' : ($bill['payment_type'] == 2 ? 'Cheque' : 'PO');

// if($bill['payment_type'] == 1){
//         $bill['payment_type'] = 'Cash';
//     } elseif($bill['payment_type'] == 2){
//         $bill['payment_type'] = 'Cheque';
//     } else {
//         $bill['payment_type'] = 'N/A'; 
//     }
    ?>

    <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Taxation Check Report</title>
    <style>
        @page {
            size: A4;
            margin: 25mm;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            font-size: 9pt;
            margin: 0;
            padding: 0;
            color: #000;
            background: #fff;
        }

        .watermark {
            position: fixed;
            top: 35%;
            left: 50%;
            width: 600px;
            opacity: 0.09;
            transform: translate(-50%, -50%) rotate(-45deg);
            z-index: 0;
            pointer-events: none;
        }

        .report {
            width: 100%;
            max-width: 190mm;
            margin: 0 auto;
            padding: 8mm 10mm;
            border: 1px solid #bbb;
            position: relative;
            z-index: 1;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .logo img {
            height: 50px;
        }

        .title {
            font-size: 16pt;
            font-weight: 700;
            text-align: right;
            margin-left: 10px;
        }
        .tl {
            font-size: 12pt;
            font-weight: 400;
            text-align: right;
            margin-left: 10px;
        }

        .section {
            margin-bottom: 10px;
        }

        .section h4 {
            background: #eef0f3;
            padding: 5px 8px;
            margin: 0;
            border-left: 4px solid #198754;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        td,
        th {
            border: 1px solid #c9c9c9;
            padding: 5px 6px;
            vertical-align: top;
            font-size: 10pt;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            margin-top: 14mm;
        }

        .footer div {
            width: 25%;
            border-top: 1px solid #000;
            padding-top: 5px;
            text-align: center;
            font-weight: 600;
            font-size: 10pt;
        }

        .note {
            text-align: center;
            font-size: 9pt;
            color: #555;
            margin-top: 6px;
        }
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
            <div >
                <div class="title">TAXATION CHECK FORM</div>
                <div class="tl"><strong>Ref:</strong> <?= $bill['ref_no'] ?></div>
                <div class="tl"><strong>Vendor:</strong> <?= $bill['vendor_name'] ?></div>
            </div>
            
        </div>

        <!-- 1. Vendor Details -->
        <div class="section">
            <h4>1. Vendor Details</h4>
            <table>
                <tr>
                    <td><strong>Vendor Name</strong><br><?= $bill['vendor_name'] ?></td>
                    <td><strong>TIN </strong>:<?= $bill['tin'] ?><br>
                        <strong>BIN </strong>:<?= $bill['bin'] ?>
                    </td>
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
        <!-- 2. Amount Summary -->
        <div class="section">
            <h4>2. Account Summary</h4>
            <table>
                <tr>
                    <td><strong>Invoice Amount</strong><br><?= number_format($bill['amount_before_vat'], 2) ?></td>
                    <td><strong>VAT Amount</strong><br><?= number_format($bill['vat_amount'], 2) ?></td>
                    <td><strong>Gross Amount</strong><br><?= number_format($bill['gross_amount'], 2) ?></td>
                    <td><strong>Payment Type</strong><br><?= $bill['payment_type'] ?></td>
                </tr>
            </table>
        </div>

        <!-- 3. Tax & VAT -->
        <div class="section">
            <h4>3. Tax & VAT Details</h4>
            <table>
                <tr>
                    <td><strong>Tax Service Name</strong><br><?= $bill['tax_service_name'] ?></td>
                    <td><strong>Applicable TDS (%)</strong><br><?= number_format($bill['applicable_tds'], 2) ?>%</td>
                    <td><strong>VAT Service Name</strong><br><?= $bill['vat_service_name'] ?></td>
                    <td><strong>Applicable VDS (%)</strong><br><?= number_format($bill['applicable_vds'], 2) ?>%</td>
                    <td><strong>Due Date</strong><br><?= date('d/M/Y', strtotime($bill['due_date'])) ?></td>
                </tr>
            </table>
        </div>

        <!-- 4. Deductions -->
        <div class="section">
            <h4>4. Deductions</h4>
            <table>
                <tr>
                    <td><strong>TDS Amount</strong><br><?= number_format($bill['tds_amount'], 2) ?></td>
                    <td><strong>Other Adjustment</strong><br><?= number_format($bill['other_adjustment'], 2) ?></td>
                    <td><strong>Total
                            Deduction</strong><br><?= number_format($bill['tds_amount'] + $bill['other_adjustment'], 2) ?>
                    </td>
                </tr>
            </table>
        </div>

        <!-- 5. Net Payable -->
        <div class="section">
            <h4>5. Net Payable</h4>
            <table>
                <tr>
                    <td><strong>Net Payable</strong><br><?= number_format($bill['net_payable'], 2) ?></td>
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