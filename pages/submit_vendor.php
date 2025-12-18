<?php
// submit_vendor.php - insert vendor record into `vendor` table
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: vendor_list.php');
  exit;
}

// Helper to safely fetch POST values
function pv($key) {
  return isset($_POST[$key]) ? trim($_POST[$key]) : null;
}

// Map form fields to DB columns, with a few fallbacks for inconsistent names
$Vendor_Name = pv('Vendor_Name');
$Regular_Adhok_Not_Active = pv('Regular_Adhok_Not_Active');
$Service_Nature = pv('Service_Nature_Should_Be_As_Per_Job_Nature');
$TIN = pv('TIN');
$BIN = pv('BIN');
$Trade_License = pv('Trade_License');
$fiscal_year = pv('fiscal_year');
$Phone = pv('Phone');
$E_mail = pv('E_mail');
$Office_Address = pv('Office_Address');

// Tax / TDS fields: the form used TDS_Ref_Section in two places; handle gracefully
$Tax_Service_Name = pv('Tax_Service_Name');
if (empty($Tax_Service_Name)) {
  // fallback to a possibly-misnamed field
  $Tax_Service_Name = pv('TDS_Ref_Section');
}

$VAT_Service_Product_Name = pv('VAT_Service_Product_Name');
$TDS_Applicable = pv('TDS_Applicable');
$TDS_Rate = pv('TDS_Rate');
$TDS_Ref_Section = pv('TDS_Ref_Section');
$Quick_Ref = pv('Quick_Ref');
$Special_Circular_on_TDS = pv('Special_Circular_on_TDS');
$Remarks_on_TDS = pv('Remarks_on_TDS');

$VAT_Applicable = pv('VAT_Applicable');
$Vat_Rate = pv('Vat_Rate');
$Service_code_HS_code_for_VAT = pv('Service_code_HS_code_for_VAT');
$Special_Circulars_for_VAT = pv('Special_Circulars_for_VAT');
$Remarks = pv('Remarks');

// Ensure vendor table exists (create if missing)
$createSql = "CREATE TABLE IF NOT EXISTS `vendor` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `Vendor_Name` VARCHAR(255) NULL,
  `Regular_Adhok_Not_Active` VARCHAR(50) NULL,
  `Service_Nature_Should_Be_As_Per_Job_Nature` TEXT NULL,
  `TIN` VARCHAR(100) NULL,
  `BIN` VARCHAR(100) NULL,
  `Trade_License` VARCHAR(255) NULL,
  `fiscal_year` VARCHAR(50) NULL,
  `Phone` VARCHAR(100) NULL,
  `E_mail` VARCHAR(255) NULL,
  `Office_Address` TEXT NULL,
  `Tax_Service_Name` VARCHAR(255) NULL,
  `VAT_Service_Product_Name` VARCHAR(255) NULL,
  `TDS_Applicable` VARCHAR(10) NULL,
  `TDS_Rate` DECIMAL(10,2) NULL,
  `TDS_Ref_Section` VARCHAR(100) NULL,
  `Quick_Ref` VARCHAR(255) NULL,
  `Special_Circular_on_TDS` TEXT NULL,
  `Remarks_on_TDS` TEXT NULL,
  `VAT_Applicable` VARCHAR(10) NULL,
  `Vat_Rate` DECIMAL(10,2) NULL,
  `Service_code_HS_code_for_VAT` VARCHAR(255) NULL,
  `Special_Circulars_for_VAT` TEXT NULL,
  `Remarks` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

$conn->query($createSql);

// Prepare insert statement
$sql = "INSERT INTO `vendor` (
  `Vendor_Name`, `Regular_Adhok_Not_Active`, `Service_Nature_Should_Be_As_Per_Job_Nature`,
  `TIN`, `BIN`, `Trade_License`, `fiscal_year`, `Phone`, `E_mail`, `Office_Address`,
  `Tax_Service_Name`, `VAT_Service_Product_Name`, `TDS_Applicable`, `TDS_Rate`, `TDS_Ref_Section`,
  `Quick_Ref`, `Special_Circular_on_TDS`, `Remarks_on_TDS`, `VAT_Applicable`, `Vat_Rate`,
  `Service_code_HS_code_for_VAT`, `Special_Circulars_for_VAT`, `Remarks`
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
  error_log('Prepare failed: ' . $conn->error);
  $_SESSION['vendor_error'] = 'Database error (prepare).';
  header('Location: vendor_list.php');
  exit;
}

$types = str_repeat('s', 23);
$params = [
  $Vendor_Name, $Regular_Adhok_Not_Active, $Service_Nature,
  $TIN, $BIN, $Trade_License, $fiscal_year, $Phone, $E_mail, $Office_Address,
  $Tax_Service_Name, $VAT_Service_Product_Name, $TDS_Applicable, $TDS_Rate, $TDS_Ref_Section,
  $Quick_Ref, $Special_Circular_on_TDS, $Remarks_on_TDS, $VAT_Applicable, $Vat_Rate,
  $Service_code_HS_code_for_VAT, $Special_Circulars_for_VAT, $Remarks
];

// bind params dynamically
$bind_names = [];
$bind_names[] = $types;
for ($i = 0; $i < count($params); $i++) {
  $bind_names[] = &$params[$i];
}
// Use a reference-compatible call
if (!call_user_func_array([$stmt, 'bind_param'], $bind_names)) {
  error_log('bind_param failed: ' . $stmt->error);
  $_SESSION['vendor_error'] = 'Database error (bind).';
  $stmt->close();
  header('Location: vendor_list.php');
  exit;
}

$ok = $stmt->execute();
if (!$ok) {
  error_log('Execute failed: ' . $stmt->error);
  $_SESSION['vendor_error'] = 'Database error (execute): ' . $stmt->error;
  $stmt->close();
  header('Location: vendor_list.php');
  exit;
}

$stmt->close();
$_SESSION['vendor_success'] = 'Vendor added successfully.';
header('Location: vendor_list.php');
exit;
