<!-- Button to open report -->
<button class="btn btn-success" onclick="generateReport()">Print Report</button>

<script>
function generateReport() {
    // Get all input/select values from modal
    const refNo = document.querySelector('#editBillModal input[placeholder="Reference No."]')?.value || document.querySelector('#editBillModal input:nth-child(1)').value;
    const vendorName = document.querySelector('#editBillModal input[placeholder="Vendor Name"]')?.value || document.querySelector('#editBillModal input:nth-child(2)').value;
    const tinBin = document.querySelector('#editBillModal input[placeholder="TIN & BIN"]')?.value || document.querySelector('#editBillModal input:nth-child(3)').value;
    const mushokSubmitted = document.querySelector('#editBillModal select:nth-child(1)')?.value || 'No';
    const tvchNo = document.querySelector('#editBillModal input[placeholder="T.VCH No."]')?.value || '';
    const invoiceNo = document.querySelector('#editBillModal input[placeholder="Invoice No."]')?.value || '';
    const billDate = document.querySelector('#editBillModal input[type="date"]')?.value || '';
    const actualMonth = document.querySelector('#editBillModal select:nth-child(2)')?.value || '';
    const dueDate = document.querySelector('#editBillModal input[type="date"]:nth-child(2)')?.value || '';
    const taxService = document.querySelector('#editBillModal input[placeholder="Tax Service Name"]')?.value || '';
    const vatService = document.querySelector('#editBillModal input[placeholder="VAT Service Name"]')?.value || '';

    // Generate HTML for report
    const reportHtml = `
    <html>
    <head>
        <title>Taxation Check Report</title>
        <style>
            @page { size: A4; margin: 12mm; }
            body { font-family: "Open Sans", "Segoe UI", sans-serif; font-size:10pt; margin:0; padding:0; color:#000; background:#fff;}
            .watermark { position: fixed; top:50%; left:50%; width:200px; opacity:0.05; transform:translate(-50%,-50%); z-index:0; pointer-events:none; }
            .report { width:100%; max-width:190mm; margin:0 auto; padding:8mm 10mm; border:1px solid #bbb; position:relative; z-index:1; }
            .header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px; }
            .logo img { height:45px; }
            .title { font-size:16pt; font-weight:700; text-align:right; margin-left:10px; }
            .section { margin-bottom:10px; }
            .section h4 { background:#eef0f3; padding:5px 8px; margin:0; border-left:4px solid #198754; }
            table { width:100%; border-collapse:collapse; margin-top:4px; }
            td, th { border:1px solid #c9c9c9; padding:5px 6px; font-size:10pt; vertical-align:top; }
            .footer { display:flex; justify-content:space-between; margin-top:14mm; }
            .footer div { width:45%; border-top:1px solid #000; padding-top:5px; text-align:center; font-weight:600; font-size:10pt; }
            .note { text-align:center; margin-top:6px; font-size:9pt; color:#555; }
        </style>
    </head>
    <body>
        <div class="watermark">
            <img src="https://famfasolution.com/public/img/famfa_logo.png" alt="Logo">
        </div>
        <div class="report">
            <div class="header">
                <div class="logo">
                    <img src="https://famfasolution.com/public/img/famfa_logo.png" alt="Logo">
                </div>
                <div style="text-align:right;">
                    <div><strong>Ref:</strong> ${refNo}</div>
                    <div><strong>Vendor:</strong> ${vendorName}</div>
                </div>
                <div class="title">TAXATION CHECK FORM</div>
            </div>

            <div class="section">
                <h4>1. Vendor Details</h4>
                <table>
                    <tr>
                        <td><strong>Vendor Name</strong><br>${vendorName}</td>
                        <td><strong>TIN & BIN</strong><br>${tinBin}</td>
                        <td><strong>Mushok Submitted</strong><br>${mushokSubmitted}</td>
                    </tr>
                    <tr>
                        <td><strong>Invoice No.</strong><br>${invoiceNo}</td>
                        <td><strong>Bill Date</strong><br>${billDate}</td>
                        <td><strong>Actual Month</strong><br>${actualMonth}</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <h4>2. Tax & VAT</h4>
                <table>
                    <tr>
                        <td><strong>Tax Service Name</strong><br>${taxService}</td>
                        <td><strong>VAT Service Name</strong><br>${vatService}</td>
                        <td><strong>TVCH No.</strong><br>${tvchNo}</td>
                        <td><strong>Due Date</strong><br>${dueDate}</td>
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
    `;

    // Open report in new window
    const printWindow = window.open('', '_blank');
    printWindow.document.open();
    printWindow.document.write(reportHtml);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
}
</script>
