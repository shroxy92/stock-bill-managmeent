<?php
  include('header.php');

  $ID = "id";
$REF_NO = "ref_no";
$VENDOR_NAME = "vendor_name";
$TIN_BIN = "tin_bin";
$TIN_STATUS = "tin_status";
$MUSHOK_SUBMITTED = "mushok_submitted";
$MUSHOK_NO = "mushok_no";
$NEED_PROOF_RETURN = "need_proof_return";
$VAT_SERVICE_1 = "vat_service_1";
$VAT_SERVICE_2 = "vat_service_2";
$AMOUNT_BEFORE_VAT = "amount_before_vat";
$VAT_AMOUNT = "vat_amount";
$TOTAL_AMOUNT = "total_amount";
$GROSS_AMOUNT = "gross_amount";
$TDS_AMOUNT = "tds_amount";
$APPLICABLE_TDS = "applicable_tds";
$APPLICABLE_VDS = "applicable_vds";
$OTHER_ADJUSTMENT = "other_adjustment";
$NET_PAYABLE = "net_payable";
$BILL_DATE = "bill_date";
$REMARKS = "remarks";
$CHECKED_BY = "checked_by";

?>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <?php
        $activePage = 'test';
        include 'sidebar.php';
      ?>  

      <!-- Main -->
      <div class="col-md-10 p-4">
        <h3 class="fw-semibold mb-4"><i class="bi bi-file-earmark-text me-2"></i> Taxation Check Form</h3>

        <form class="form-section" method="POST" action="taxation_report.php" target="_blank">
          <div class="row mb-3">
            <div class="col-md-6">
              <label>Reference No.</label>
              <input type="text" name="ref" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label>Vendor Name</label>
              <input type="text" name="vendor_name" class="form-control" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label>TIN & BIN</label>
              <input type="text" name="tin_bin" class="form-control">
            </div>
            <div class="col-md-4">
              <label>TIN Status</label>
              <input type="text" name="tin_status" class="form-control">
            </div>
            <div class="col-md-4">
              <label>Mushok 6.3 Submitted</label>
              <select name="mushok" class="form-select">
                <option value="Yes">Yes</option>
                <option value="No">No</option>
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label>Mushok No.</label>
              <input type="text" name="mushok_no" class="form-control">
            </div>
            <div class="col-md-6">
              <label>T. VCH</label>
              <input type="text" name="tvch" class="form-control">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label>Need Proof Of Return</label>
              <select name="proof_return" class="form-select">
                <option value="Yes">Yes</option>
                <option value="No">No</option>
              </select>
            </div>
            <div class="col-md-6">
              <label>VAT Service Name</label>
              <input type="text" name="vat_service" class="form-control">
            </div>
          </div>

          <hr>

          <div class="row mb-3">
            <div class="col-md-4">
              <label>Amount Before VAT</label>
              <input type="number" step="0.01" name="before_vat" class="form-control">
            </div>
            <div class="col-md-4">
              <label>Add: VAT</label>
              <input type="number" step="0.01" name="vat" class="form-control">
            </div>
            <div class="col-md-4">
              <label>Total Amount Including VAT</label>
              <input type="number" step="0.01" name="total_amount" class="form-control">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label>Invoice No.</label>
              <input type="text" name="invoice_no" class="form-control">
            </div>
            <div class="col-md-6">
              <label>Bill Date</label>
              <input type="date" name="bill_date" class="form-control">
            </div>
          </div>

          <hr>

          <div class="row mb-3">
            <div class="col-md-3">
              <label>Gross Amount</label>
              <input type="number" step="0.01" name="gross_amount" class="form-control">
            </div>
            <div class="col-md-3">
              <label>TDS Amount</label>
              <input type="number" step="0.01" name="tds_amount" class="form-control">
            </div>
            <div class="col-md-3">
              <label>Applicable TDS %</label>
              <input type="number" step="0.01" name="app_tds" class="form-control">
            </div>
            <div class="col-md-3">
              <label>Applicable VDS %</label>
              <input type="number" step="0.01" name="app_vds" class="form-control">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-9">
              <label>Remarks</label>
              <input type="text" name="remarks" class="form-control">
            </div>
            <div class="col-md-3">
              <label>Net Payable</label>
              <input type="number" step="0.01" name="net_payable" class="form-control">
            </div>
          </div>

          <div class="text-end">
            <button type="submit" class="btn btn-success">
              <i class="bi bi-printer me-1"></i> Generate Report
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
