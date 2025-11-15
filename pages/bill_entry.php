<?php include 'get_bill.php'; ?>
<div class="card p-4 mb-4 shadow-sm rounded">
  <h5 class="mb-3 fw-semibold"><?= isset($bill) ? 'Edit Bill' : 'Bill Entry' ?></h5>
  <form action="submit_bill.php" method="POST">
    <div class="row g-3">
      <div class="col-md-4"><label>Ref.</label><input name="ref_no" class="form-control" required value="<?= $bill['ref_no'] ?? '' ?>"></div>
      <div class="col-md-4"><label>Vendor Name</label><input name="vendor_name" class="form-control" required value="<?= $bill['vendor_name'] ?? '' ?>"></div>
      <div class="col-md-4"><label>TIN & BIN</label><input name="tin_bin" class="form-control" value="<?= $bill['tin_bin'] ?? '' ?>"></div>
      <div class="col-md-4"><label>TIN Status</label><input name="tin_status" class="form-control" value="<?= $bill['tin_status'] ?? '' ?>"></div>
      <div class="col-md-4">
        <label>Mushok 6.3 Submitted</label>
        <select name="mushok_submitted" class="form-select">
          <option value="1" <?= isset($bill) && $bill['mushok_submitted'] == 1 ? 'selected' : '' ?>>Yes</option>
          <option value="0" <?= isset($bill) && $bill['mushok_submitted'] == 0 ? 'selected' : '' ?>>No</option>
        </select>
      </div>
      <div class="col-md-4"><label>Mushok No.</label><input name="mushok_no" class="form-control" value="<?= $bill['mushok_no'] ?? '' ?>"></div>
      <div class="col-md-4">
        <label>Need Proof of Return</label>
        <select name="need_proof_return" class="form-select">
          <option value="1" <?= isset($bill) && $bill['need_proof_return'] == 1 ? 'selected' : '' ?>>Yes</option>
          <option value="0" <?= isset($bill) && $bill['need_proof_return'] == 0 ? 'selected' : '' ?>>No</option>
        </select>
      </div>
      <div class="col-md-4"><label>VAT Service Name 1</label><input name="vat_service_1" class="form-control" value="<?= $bill['vat_service_1'] ?? '' ?>"></div>
      <div class="col-md-4"><label>VAT Service Name 2</label><input name="vat_service_2" class="form-control" value="<?= $bill['vat_service_2'] ?? '' ?>"></div>
      <div class="col-md-4"><label>Amount Before VAT</label><input name="amount_before_vat" type="number" class="form-control" value="<?= $bill['amount_before_vat'] ?? '' ?>"></div>
      <div class="col-md-4"><label>VAT Amount</label><input name="vat_amount" type="number" class="form-control" value="<?= $bill['vat_amount'] ?? '' ?>"></div>
      <div class="col-md-4"><label>Total Amount</label><input name="total_amount" type="number" class="form-control" value="<?= $bill['total_amount'] ?? '' ?>"></div>
      <div class="col-md-4"><label>Gross Amount</label><input name="gross_amount" type="number" class="form-control" value="<?= $bill['gross_amount'] ?? '' ?>"></div>
      <div class="col-md-4"><label>TDS Amount</label><input name="tds_amount" type="number" class="form-control" value="<?= $bill['tds_amount'] ?? '' ?>"></div>
      <div class="col-md-4"><label>Applicable TDS (%)</label><input name="applicable_tds" type="number" class="form-control" value="<?= $bill['applicable_tds'] ?? '' ?>"></div>
      <div class="col-md-4"><label>Applicable VDS (%)</label><input name="applicable_vds" type="number" class="form-control" value="<?= $bill['applicable_vds'] ?? '' ?>"></div>
      <div class="col-md-4"><label>Other Adjustment</label><input name="other_adjustment" type="number" class="form-control" value="<?= $bill['other_adjustment'] ?? '' ?>"></div>
      <div class="col-md-4"><label>Net Payable</label><input name="net_payable" type="number" class="form-control" value="<?= $bill['net_payable'] ?? '' ?>"></div>
      <div class="col-md-4"><label>Bill Date</label><input name="bill_date" type="date" class="form-control" value="<?= $bill['bill_date'] ?? '' ?>"></div>
      <div class="col-md-12"><label>Remarks</label><textarea name="remarks" class="form-control"><?= $bill['remarks'] ?? '' ?></textarea></div>
      <div class="col-md-12 text-end">
        <button type="submit" class="btn btn-success px-4"><?= isset($bill) ? 'Update Bill' : 'Submit Bill' ?></button>
      </div>
    </div>
  </form>
</div>