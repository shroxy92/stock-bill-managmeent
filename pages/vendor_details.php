<?php 
// $ID = "id";
// $VENDOR_NAME = "Vendor_Name";
// $REGULAR_ADHOK_NOT_ACTIVE = "Regular_Adhok_Not_Active";
// $SERVICE_NATURE_AS_PER_TRADE_LICENSE = "Service_Nature_As_Per_Trade_License";
// $SERVICE_NATURE_SHOULD_BE_AS_PER_JOB_NATURE = "Service_Nature_Should_Be_As_Per_Job_Nature";
// $TIN = "TIN";
// $BIN = "BIN";
// $TRADE_LICENSE = "Trade_License";
// $SPECIAL_CERTIFICATE = "Special_Certificate";
// $CONTRACT_REF = "Contract_Ref";
// $GENERAL_CONTACT_PERSON_NAME = "General_Contact_person_Name";
// $GENERAL_CONTACT_PERSON_DESIGNATION = "General_Contact_Person_Designation";
// $PHONE = "Phone";
// $E_MAIL = "E_mail";
// $ACCOUNTS_RELATED_PERSON = "Accounts_Related_Person";
// $DESIGNATION = "Designation";
// $PHONE_1 = "Phone_1";
// $E_MAIL_1 = "E_mail_1";
// $OFFICE_ADDRESS = "Office_Address";
// $ADDRESS_VERIFIED_BY = "Address_verified_by";
// $TAX_SERVICE_NAME = "Tax_Service_Name";
// $VAT_SERVICE_PRODUCT_NAME = "VAT_Service_Product_Name";
// $TDS_APPLICABLE = "TDS_Applicable";
// $TDS_RATE = "TDS_Rate";
// $TDS_REF_SECTION = "TDS_Ref_Section";
// $QUICK_REF = "Quick_Ref";
// $SPECIAL_CIRCULAR_ON_TDS = "Special_Circular_on_TDS";
// $REMARKS_ON_TDS = "Remarks_on_TDS";
// $VAT_APPLICABLE = "VAT_Applicable";
// $VAT_RATE = "Vat_Rate";
// $VDS_APPLICABLE = "VDS_Applicable";
// $SERVICE_CODE_HS_CODE_FOR_VAT = "Service_code_HS_code_for_VAT";
// $SPECIAL_CIRCULARS_FOR_VAT = "Special_Circulars_for_VAT";
// $REMARKS = "Remarks";
// $PRESENT_SCENARIO_ON_TDS = "Present_Scenario_on_TDS";
// $RECOMMENDATION_ON_TDS = "Recommendation_on_TDS";
// $ACTION_TO_BE_TAKEN_BY = "Action_to_be_taken_by";
// $PRESENT_SCENARIO_VAT = "Present_Scenario_VAT";
// $RECOMMENDATION_ON_VAT_ = "Recommendation_on_VAT_";
// $ACTION_TO_BE_TAKEN_BY_1 = "Action_to_be_taken_by_1";
// $REMARKS_1 = "Remarks_1";
// $UNNAMED__40 = "Unnamed__40";

?>
<?php
// vendor_details.php
$mysqli = new mysqli("localhost", "root", "", "assetflow");
if ($mysqli->connect_error) {
    echo "<div class='alert alert-danger'>DB connection failed.</div>";
    exit;
}

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-warning'>Missing vendor id.</div>";
    exit;
}

$id = intval($_GET['id']);
$stmt = $mysqli->prepare("SELECT
  `id`,
  `Vendor_Name`,
  `Regular_Adhok_Not_Active`,
  `Service_Nature_As_Per_Trade_License`,
  `Service_Nature_Should_Be_As_Per_Job_Nature`,
  `TIN`,
  `BIN`,
  `Trade_License`,
  `Special_Certificate`,
  `Contract_Ref`,
  `General_Contact_person_Name`,
  `General_Contact_Person_Designation`,
  `Phone`,
  `E_mail`,
  `Accounts_Related_Person`,
  `Designation`,
  `Phone_1`,
  `E_mail_1`,
  `Office_Address`,
  `Address_verified_by`,
  `Tax_Service_Name`,
  `VAT_Service_Product_Name`,
  `TDS_Applicable`,
  `TDS_Rate`,
  `TDS_Ref_Section`,
  `Quick_Ref`,
  `Special_Circular_on_TDS`,
  `Remarks_on_TDS`,
  `VAT_Applicable`,
  `Vat_Rate`,
  `VDS_Applicable`,
  `Service_code_HS_code_for_VAT`,
  `Special_Circulars_for_VAT`,
  `Remarks`,
  `Present_Scenario_on_TDS`,
  `Recommendation_on_TDS`,
  `Action_to_be_taken_by`,
  `Present_Scenario_VAT`,
  `Recommendation_on_VAT_`,
  `Action_to_be_taken_by_1`,
  `Remarks_1`,
  `Unnamed__40`
FROM `vendor_archive` WHERE `id` = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$v = $res->fetch_assoc();
if (!$v) {
    echo "<div class='alert alert-danger'>Vendor not found.</div>";
    exit;
}

// helper to safely print
function h($s){ return htmlspecialchars($s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
?>

<div class="container-fluid">
  <div class="row mb-3">
    <div class="col-md-6">
      <h5><?= h($v['Vendor_Name']) ?> <small class="text-muted">(#<?= h($v['id']) ?>)</small></h5>
      <dl class="row">
        <dt class="col-4">Regular / Adhok</dt>
        <dd class="col-8"><?= h($v['Regular_Adhok_Not_Active']) ?></dd>

        <dt class="col-4">Service (License)</dt>
        <dd class="col-8"><?= h($v['Service_Nature_As_Per_Trade_License']) ?></dd>

        <dt class="col-4">Service (Job)</dt>
        <dd class="col-8"><?= h($v['Service_Nature_Should_Be_As_Per_Job_Nature']) ?></dd>

        <dt class="col-4">TIN</dt><dd class="col-8"><?= h($v['TIN']) ?></dd>
        <dt class="col-4">BIN</dt><dd class="col-8"><?= h($v['BIN']) ?></dd>
        <dt class="col-4">Trade License</dt><dd class="col-8"><?= h($v['Trade_License']) ?></dd>
        <dt class="col-4">Special Cert.</dt><dd class="col-8"><?= h($v['Special_Certificate']) ?></dd>

        <dt class="col-4">Contact Person</dt><dd class="col-8"><?= h($v['General_Contact_person_Name']) ?></dd>
        <dt class="col-4">Designation</dt><dd class="col-8"><?= h($v['General_Contact_Person_Designation']) ?></dd>
        <dt class="col-4">Phone</dt><dd class="col-8"><?= h($v['Phone']) ?></dd>
        <dt class="col-4">Phone (alt)</dt><dd class="col-8"><?= h($v['Phone_1']) ?></dd>
        <dt class="col-4">E-mail</dt><dd class="col-8"><?= h($v['E_mail']) ?></dd>
        <dt class="col-4">E-mail (alt)</dt><dd class="col-8"><?= h($v['E_mail_1']) ?></dd>
      </dl>
    </div>

    <div class="col-md-6">
      <dl class="row">
        <dt class="col-4">Accounts Person</dt><dd class="col-8"><?= h($v['Accounts_Related_Person']) ?></dd>
        <dt class="col-4">Designation (Acc.)</dt><dd class="col-8"><?= h($v['Designation']) ?></dd>
        <dt class="col-4">Office Address</dt><dd class="col-8"><?= h($v['Office_Address']) ?></dd>
        <dt class="col-4">Address Verified</dt><dd class="col-8"><?= h($v['Address_verified_by']) ?></dd>
        <dt class="col-4">Tax Service Name</dt><dd class="col-8"><?= h($v['Tax_Service_Name']) ?></dd>
        <dt class="col-4">VAT Product Name</dt><dd class="col-8"><?= h($v['VAT_Service_Product_Name']) ?></dd>

        <dt class="col-4">TDS Applicable</dt><dd class="col-8"><?= h($v['TDS_Applicable']) ?></dd>
        <dt class="col-4">TDS Rate</dt><dd class="col-8"><?= h($v['TDS_Rate']) ?></dd>
        <dt class="col-4">TDS Ref</dt><dd class="col-8"><?= h($v['TDS_Ref_Section']) ?></dd>

        <dt class="col-4">VAT Applicable</dt><dd class="col-8"><?= h($v['VAT_Applicable']) ?></dd>
        <dt class="col-4">VAT Rate</dt><dd class="col-8"><?= h($v['Vat_Rate']) ?></dd>
        <dt class="col-4">VDS Applicable</dt><dd class="col-8"><?= h($v['VDS_Applicable']) ?></dd>
      </dl>
    </div>
  </div>

  <div class="row mb-2">
    <div class="col-12">
      <h6>References & Codes</h6>
      <div class="small text-muted mb-2">
        Quick Ref: <?= h($v['Quick_Ref']) ?> |
        Service Code: <?= h($v['Service_code_HS_code_for_VAT']) ?> |
        Special Circulars: <?= h($v['Special_Circulars_for_VAT']) ?>
      </div>
      <div class="row">
        <div class="col-md-6">
          <strong>Remarks on TDS</strong>
          <div class="p-2 bg-light border rounded"><?= nl2br(h($v['Remarks_on_TDS'])) ?></div>
        </div>
        <div class="col-md-6">
          <strong>Remarks</strong>
          <div class="p-2 bg-light border rounded"><?= nl2br(h($v['Remarks'])) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-2">
    <div class="col-md-4">
      <strong>Present Scenario on TDS</strong>
      <div class="p-2 bg-white border rounded small"><?= nl2br(h($v['Present_Scenario_on_TDS'])) ?></div>
    </div>
    <div class="col-md-4">
      <strong>Recommendation on TDS</strong>
      <div class="p-2 bg-white border rounded small"><?= nl2br(h($v['Recommendation_on_TDS'])) ?></div>
    </div>
    <div class="col-md-4">
      <strong>Action to be taken by</strong>
      <div class="p-2 bg-white border rounded small"><?= nl2br(h($v['Action_to_be_taken_by'])) ?></div>
    </div>
  </div>

  <div class="row mt-3">
    <div class="col-12">
      <strong>Present Scenario VAT / Recommendation / Actions</strong>
      <div class="p-2 bg-white border rounded small">
        <?= nl2br(h($v['Present_Scenario_VAT'])) ?><br><br>
        <strong>Recommendation on VAT:</strong> <?= nl2br(h($v['Recommendation_on_VAT_'])) ?><br>
        <strong>Action:</strong> <?= nl2br(h($v['Action_to_be_taken_by_1'])) ?>
      </div>
    </div>
  </div>

  <?php if (!empty($v['Remarks_1']) || !empty($v['Unnamed__40'])): ?>
  <div class="row mt-3">
    <div class="col-md-12">
      <strong>Other Notes</strong>
      <div class="p-2 bg-light border rounded small">
        <?= nl2br(h($v['Remarks_1'])) ?><br><?= nl2br(h($v['Unnamed__40'])) ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

</div>

