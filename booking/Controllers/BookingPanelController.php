<?php

namespace Booking\Controllers;

use Config\Database;
use App\Models\Shipment;
use App\Models\Setting;
use PDO;

class BookingPanelController {
    /**
     * unified render helper for Booking Panel views
     */
    protected function render($view, $data = []) {
        extract($data);
        
        $site_name = Setting::get('site_name', 'Multi Courier Solutions');
        $employee_name = $_SESSION['booking_employee_name'] ?? 'Booking Agent';
        
        require_once __DIR__ . '/../Views/layouts/header.php';
        require_once __DIR__ . '/../Views/' . $view . '.php';
        require_once __DIR__ . '/../Views/layouts/footer.php';
    }

    /**
     * Helper to generate next unique consignment number sequentially based on last submission
     */
    private function generateNextConsignmentNo() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT tracking_id FROM shipments WHERE tracking_id LIKE 'MCS-%-PK' ORDER BY id DESC LIMIT 1");
        $lastConsignment = $stmt->fetchColumn();
        
        if ($lastConsignment && preg_match('/MCS-(\d+)-PK/i', $lastConsignment, $matches)) {
            $lastNum = intval($matches[1]);
            return sprintf("MCS-%07d-PK", $lastNum + 1);
        }
        return "MCS-1000001-PK";
    }

    /**
     * Dashboard / Booking Slide Form view
     */
    public function dashboard() {
        $db = Database::getConnection();
        
        // Fetch walking bookings count to suggest next walk-in account number (0, 1, 2, 3...)
        $walkingCount = $db->query("SELECT COUNT(*) FROM shipments WHERE customer_type = 'Walking'")->fetchColumn();
        $suggestedWalkingAcc = (int)$walkingCount;

        // Fetch corporate bookings count to suggest next corporate account number (MCS0001, MCS0002...)
        $corpCount = $db->query("SELECT COUNT(*) FROM shipments WHERE customer_type = 'Corporate'")->fetchColumn();
        $suggestedCorpAcc = sprintf("MCS%04d", $corpCount + 1);

        // Generate unique consignment number sequentially based on last submission
        $suggestedConsignmentNo = $this->generateNextConsignmentNo();

        // Fetch Fuel Percentage from settings
        $fuelPercentage = floatval(\App\Models\Setting::get('fuel_percentage', '0'));

        $this->render('dashboard', [
            'walkingAcc' => $suggestedWalkingAcc,
            'corpAcc' => $suggestedCorpAcc,
            'consignmentNo' => $suggestedConsignmentNo,
            'fuelPercentage' => $fuelPercentage
        ]);
    }

    /**
     * Save new shipment booking
     */
    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getConnection();
            
            // Consignment details - auto-generate unique based on last submission to prevent conflicts
            $consignment_no = trim($_POST['consignment_no'] ?? '');
            if (!$consignment_no) {
                $consignment_no = $this->generateNextConsignmentNo();
            } else {
                $stmt_check = $db->prepare("SELECT COUNT(*) FROM shipments WHERE tracking_id = :tracking_id");
                $stmt_check->execute([':tracking_id' => $consignment_no]);
                if ($stmt_check->fetchColumn() > 0) {
                    $_SESSION['flash_msg'] = "Error: Consignment Number " . $consignment_no . " already exists in the system.";
                    header('Location: ' . BOOKING_URL . '/dashboard');
                    exit();
                }
            }
            
            // Re-verify and enforce customer type and account number rules
            $shipper_phone = trim($_POST['shipper_phone'] ?? '');
            $shipper_name = trim($_POST['shipper_name'] ?? '');
            $shipper_address = trim($_POST['shipper_address'] ?? '');
            
            $receiver_phone = trim($_POST['receiver_phone'] ?? '');
            $receiver_name = trim($_POST['receiver_name'] ?? '');
            $receiver_address = trim($_POST['receiver_address'] ?? '');

            if (empty($shipper_name) || empty($shipper_phone) || empty($shipper_address) ||
                empty($receiver_name) || empty($receiver_phone) || empty($receiver_address)) {
                $_SESSION['flash_msg'] = "Error: Shipper/Receiver Name, Contact Number, and Address are mandatory fields.";
                header('Location: ' . BOOKING_URL . '/dashboard');
                exit();
            }

            // Phone Validation checks
            $validatePhoneBackend = function($phone, $fieldName) {
                if ($phone === '') {
                    return "Error: {$fieldName} cannot be empty.";
                }
                if (!preg_match('/^[0-9]+$/', $phone)) {
                    return "Error: {$fieldName} must contain only numbers (0-9).";
                }
                if (preg_match('/^0+$/', $phone)) {
                    return "Error: {$fieldName} cannot consist only of zeros.";
                }
                return null;
            };

            $shipperPhoneErr = $validatePhoneBackend($shipper_phone, 'Shipper Phone Number');
            $receiverPhoneErr = $validatePhoneBackend($receiver_phone, 'Receiver Phone Number');

            if ($shipperPhoneErr || $receiverPhoneErr) {
                $_SESSION['flash_msg'] = $shipperPhoneErr ?: $receiverPhoneErr;
                header('Location: ' . BOOKING_URL . '/dashboard');
                exit();
            }

            $customer_type = trim($_POST['customer_type'] ?? 'Walking');
            if ($customer_type === 'Walking') {
                $account_no = '0';
            } else {
                $account_no = trim($_POST['account_no'] ?? '');
            }
            
            $booking_attached = (isset($_POST['booking_attached']) && $_POST['booking_attached'] === 'Yes') ? 'Yes' : 'No';

            // Packaging materials multiple parse
            $packaging_materials_json = $_POST['packaging_materials'] ?? '[]';
            $materials = json_decode($packaging_materials_json, true) ?: [];
            
            $box_charge = 0;
            $cellophane_charge = 0;
            $flyer_charge = 0;
            
            foreach ($materials as $mat) {
                $type = $mat['type'] ?? '';
                $total = intval($mat['total'] ?? 0);
                if ($type === 'box') {
                    $box_charge += $total;
                } elseif ($type === 'cellophane') {
                    $cellophane_charge += $total;
                } elseif ($type === 'flyer') {
                    $flyer_charge += $total;
                }
            }

            // Charges parameters
            $service_charges = intval($_POST['service_charges'] ?? 0);
            $insurance_charge = intval($_POST['insurance_charge'] ?? 0);
            $others_charge = intval($_POST['others_charge'] ?? 0);
            $fuel_charge = intval($_POST['fuel_charge'] ?? 0);
            
            // Custom dynamic charges parsing
            $custom_charges_json = trim($_POST['custom_charges'] ?? '[]');
            $custom_charges = json_decode($custom_charges_json, true) ?: [];
            $custom_charges_total = 0;
            foreach ($custom_charges as $cc) {
                $custom_charges_total += intval($cc['amount'] ?? 0);
            }

            $gst_charge = intval($_POST['gst_charge'] ?? 0);
            $total_cost = intval($_POST['total_cost'] ?? 0);
            
            $initial_status = 'underoperation';

            // Flyer number(s) formatting (could be array from dynamic fields)
            $flyer_number_input = $_POST['flyer_number'] ?? '';
            if (is_array($flyer_number_input)) {
                $flyer_numbers = array_filter(array_map('trim', $flyer_number_input));
                $flyer_number = implode(', ', $flyer_numbers);
            } else {
                $flyer_number = trim($flyer_number_input);
            }

            // Volumetric dimensions calculations
            $length = floatval($_POST['length'] ?? 0);
            $width = floatval($_POST['width'] ?? 0);
            $height = floatval($_POST['height'] ?? 0);
            $dim_weight = ($length * $width * $height) / 5000;

            // Origin and Destination
            $origin = trim($_POST['origin'] ?? '');
            $destination = trim($_POST['destination'] ?? '');

            // International details
            $product_type = trim($_POST['product_type'] ?? 'Domestic');
            $invoice_type = null;
            $international_items_json = null;

            if ($product_type === 'International') {
                $shipper_cnic = trim($_POST['shipper_cnic'] ?? '');
                if (empty($shipper_cnic)) {
                    $_SESSION['flash_msg'] = "Error: Shipper CNIC is mandatory for International bookings.";
                    header('Location: ' . BOOKING_URL . '/dashboard');
                    exit();
                }
                $invoice_type = trim($_POST['invoice_type'] ?? 'Gift Invoice');
                
                // Parse dynamic item arrays
                $intl_items = [];
                if (isset($_POST['item_qty']) && is_array($_POST['item_qty'])) {
                    for ($i = 0; $i < count($_POST['item_qty']); $i++) {
                        $qty = intval($_POST['item_qty'][$i] ?? 0);
                        $hs = trim($_POST['item_hs_code'][$i] ?? '');
                        $desc = trim($_POST['item_desc'][$i] ?? '');
                        $unit = floatval($_POST['item_unit_val'][$i] ?? 0);
                        $total = $qty * $unit;
                        if ($qty > 0) {
                            $intl_items[] = [
                                'qty' => $qty,
                                'hs_code' => $hs,
                                'description' => $desc,
                                'unit_value' => $unit,
                                'total_value' => $total
                            ];
                        }
                    }
                }
                $international_items_json = !empty($intl_items) ? json_encode($intl_items) : null;
            }

            $stmt = $db->prepare("INSERT INTO shipments (
                tracking_id, sender_name, sender_phone, sender_address, sender_cnic, sender_email,
                receiver_name, receiver_phone, receiver_address, receiver_cnic, receiver_email,
                weight, length, width, height, dim_weight, speed, insurance, base_cost, tax, total_cost, current_status, current_location,
                customer_type, account_no, product_type, product_subtype, delivery_instructions,
                contents_items, contents_value, insurance_covered, insurance_type, pieces,
                box_charge, cellophane_charge, flyer_charge, fuel_charge, custom_charges, booked_by_employee_id, booking_attached,
                cod_amount, flyer_number, packaging_materials, booking_type, delivery_partner, partner_tracking_number,
                origin, destination, invoice_type, international_items
            ) VALUES (
                :tracking_id, :sender_name, :sender_phone, :sender_address, :sender_cnic, :sender_email,
                :receiver_name, :receiver_phone, :receiver_address, :receiver_cnic, :receiver_email,
                :weight, :length, :width, :height, :dim_weight, :speed, :insurance, :base_cost, :tax, :total_cost, :initial_status, :location,
                :customer_type, :account_no, :product_type, :product_subtype, :delivery_instructions,
                :contents_items, :contents_value, :insurance_covered, :insurance_type, :pieces,
                :box_charge, :cellophane_charge, :flyer_charge, :fuel_charge, :custom_charges, :booked_by, :booking_attached,
                :cod_amount, :flyer_number, :packaging_materials, :booking_type, :delivery_partner, :partner_tracking_number,
                :origin, :destination, :invoice_type, :international_items
            )");
            
            $result = $stmt->execute([
                ':tracking_id' => $consignment_no,
                ':sender_name' => trim($_POST['shipper_name'] ?? ''),
                ':sender_phone' => $shipper_phone,
                ':sender_address' => trim($_POST['shipper_address'] ?? ''),
                ':sender_cnic' => trim($_POST['shipper_cnic'] ?? ''),
                ':sender_email' => trim($_POST['shipper_email'] ?? ''),
                ':receiver_name' => trim($_POST['receiver_name'] ?? ''),
                ':receiver_phone' => trim($_POST['receiver_phone'] ?? ''),
                ':receiver_address' => trim($_POST['receiver_address'] ?? ''),
                ':receiver_cnic' => trim($_POST['receiver_cnic'] ?? ''),
                ':receiver_email' => trim($_POST['receiver_email'] ?? ''),
                ':weight' => floatval($_POST['weight'] ?? 0.5),
                ':length' => $length,
                ':width' => $width,
                ':height' => $height,
                ':dim_weight' => $dim_weight,
                ':speed' => trim($_POST['product_subtype'] ?? 'Express Service'),
                ':insurance' => (trim($_POST['insurance_covered'] ?? 'No') === 'Yes') ? 1 : 0,
                ':base_cost' => $service_charges + $box_charge + $cellophane_charge + $flyer_charge + $others_charge + $fuel_charge + $custom_charges_total,
                ':tax' => $gst_charge,
                ':total_cost' => $total_cost,
                ':location' => 'Booking Office terminal',
                ':customer_type' => $customer_type,
                ':account_no' => $account_no,
                ':product_type' => $product_type,
                ':product_subtype' => trim($_POST['product_subtype'] ?? 'Express Service'),
                ':delivery_instructions' => trim($_POST['delivery_instructions'] ?? ''),
                ':contents_items' => trim($_POST['contents_items'] ?? ''),
                ':contents_value' => intval($_POST['contents_value'] ?? 0),
                ':insurance_covered' => (trim($_POST['insurance_covered'] ?? 'No') === 'Yes') ? 1 : 0,
                ':insurance_type' => (trim($_POST['insurance_covered'] ?? 'No') === 'Yes') ? trim($_POST['insurance_type'] ?? '') : null,
                ':pieces' => intval($_POST['pieces'] ?? 1),
                ':box_charge' => $box_charge,
                ':cellophane_charge' => $cellophane_charge,
                ':flyer_charge' => $flyer_charge,
                ':fuel_charge' => $fuel_charge,
                ':custom_charges' => $custom_charges_json,
                ':booked_by' => $_SESSION['booking_employee_id'],
                ':booking_attached' => $booking_attached,
                ':initial_status' => $initial_status,
                ':cod_amount' => ($product_type === 'COD') ? intval($_POST['cod_amount'] ?? 0) : 0,
                ':flyer_number' => $flyer_number,
                ':packaging_materials' => $packaging_materials_json,
                ':booking_type' => trim($_POST['booking_type'] ?? 'Normal'),
                ':delivery_partner' => ($dp = trim($_POST['delivery_partner'] ?? '')) ?: null,
                ':partner_tracking_number' => ($pt = trim($_POST['partner_tracking_number'] ?? '')) ?: null,
                ':origin' => $origin ?: null,
                ':destination' => $destination ?: null,
                ':invoice_type' => $invoice_type,
                ':international_items' => $international_items_json
            ]);
            
            if ($result) {
                $shipment_id = $db->lastInsertId();
                // Add tracking milestone history
                $log_description = ($booking_attached === 'Yes') 
                    ? 'Consignment booked successfully at regional terminal point. Parcel received at booking desk.'
                    : 'Consignment booked successfully. Pickup scheduled from shipper\'s premises.';
                $stmt_log = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (:shipment_id, 'underoperation', 'Booking Office Terminal', :description)");
                $stmt_log->execute([
                    ':shipment_id' => $shipment_id,
                    ':description' => $log_description
                ]);
                
                // Generate Excel Invoice if product_type is International and there are items
                if ($product_type === 'International' && !empty($intl_items)) {
                    try {
                        $templatePath = __DIR__ . '/../../public/assets/Template/InvoiceTemplate.xls';
                        if (file_exists($templatePath)) {
                            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');
                            $spreadsheet = $reader->load($templatePath);
                            
                            $shipperAddressLines = $this->splitAddressTo4Lines(trim($_POST['shipper_address'] ?? ''));
                            $receiverAddressLines = $this->splitAddressTo4Lines(trim($_POST['receiver_address'] ?? ''));
                            
                            // Net or Dim Weight
                            $netWeight = floatval($_POST['weight'] ?? 0.5);
                            $finalWeight = max($netWeight, $dim_weight);
                            
                            $shipperName = trim($_POST['shipper_name'] ?? '');
                            $shipperPhone = trim($_POST['shipper_phone'] ?? '');
                            $shipperCnic = trim($_POST['shipper_cnic'] ?? '');
                            
                            $receiverName = trim($_POST['receiver_name'] ?? '');
                            $receiverPhone = trim($_POST['receiver_phone'] ?? '');
                            $receiverCnic = trim($_POST['receiver_cnic'] ?? '');
                            
                            $bookingDate = date('Y-m-d');
                            
                            if ($invoice_type === 'Commercial Invoice') {
                                $sheet = $spreadsheet->getSheet(1);
                                $spreadsheet->removeSheetByIndex(0);
                                
                                // Fill Commercial Details
                                $sheet->setCellValue('F6', $consignment_no); // AWB
                                $sheet->setCellValue('S6', 'Date: ' . $bookingDate); // Date
                                
                                // Shipper
                                $sheet->setCellValue('A12', $shipperName);
                                $sheet->setCellValue('A14', $shipperAddressLines[0]);
                                $sheet->setCellValue('A16', implode(' ', array_filter(array_slice($shipperAddressLines, 1))));
                                $sheet->setCellValue('H18', $shipperCnic); // CNIC
                                $sheet->setCellValue('F21', $shipperPhone); // Cell phone
                                $sheet->setCellValue('H24', $origin); // Origin
                                
                                // Consignee
                                $sheet->setCellValue('P12', $receiverName);
                                $sheet->setCellValue('P14', $receiverAddressLines[0]);
                                $sheet->setCellValue('P16', implode(' ', array_filter(array_slice($receiverAddressLines, 1))));
                                $sheet->setCellValue('U21', $receiverPhone); // Cell phone
                                $sheet->setCellValue('V24', $destination); // Destination
                                
                                if ($receiverCnic !== '') {
                                    $sheet->setCellValue('W18', 'C.N.I.C. ' . $receiverCnic);
                                }
                                
                                // Clear items (rows 28 to 38)
                                for ($r = 28; $r <= 38; $r++) {
                                    $sheet->setCellValue('A' . $r, null);
                                    $sheet->setCellValue('C' . $r, null);
                                    $sheet->setCellValue('I' . $r, null);
                                    $sheet->setCellValue('U' . $r, null);
                                    $sheet->setCellValue('W' . $r, null);
                                    $sheet->setCellValue('Z' . $r, null);
                                }
                                
                                $r = 28;
                                $totalQty = 0;
                                $totalVal = 0;
                                foreach ($intl_items as $item) {
                                    if ($r > 38) break; // limit to template rows
                                    $sheet->setCellValue('A' . $r, $item['qty']);
                                    $sheet->setCellValue('C' . $r, $item['hs_code']);
                                    $sheet->setCellValue('I' . $r, $item['description']);
                                    $sheet->setCellValue('W' . $r, $item['unit_value'] / 280.0);
                                    $sheet->setCellValue('Z' . $r, $item['total_value'] / 280.0);
                                    $sheet->getStyle('W' . $r)->getNumberFormat()->setFormatCode('$#,##0.00');
                                    $sheet->getStyle('Z' . $r)->getNumberFormat()->setFormatCode('$#,##0.00');
                                    $totalQty += $item['qty'];
                                    $totalVal += $item['total_value'] / 280.0;
                                    $r++;
                                }
                                
                                $sheet->setCellValue('A41', $totalQty);
                                $sheet->setCellValue('U41', $finalWeight); // Weight
                                $sheet->setCellValue('Z41', $totalVal);
                                $sheet->getStyle('Z41')->getNumberFormat()->setFormatCode('$#,##0.00');
                                $sheet->setCellValue('A54', $shipperName); // Shipper Signature
                                
                            } else {
                                $sheet = $spreadsheet->getSheet(0);
                                $spreadsheet->removeSheetByIndex(1);
                                
                                // Unsolicited type shipment title
                                $displayType = strtoupper(str_replace(' Invoice', '', $invoice_type));
                                $sheet->setCellValue('A2', "UNSOLICITED {$displayType} SHIPMENT");
                                $sheet->setCellValue('N40', "UNSOLICITED {$displayType} NOT FOR SALE");
                                $sheet->setCellValue('A43', "The above mention items are unsolicited " . strtolower($displayType) . " for consignee. The item have no commercial value & not for sale.");

                                // AWB and Date
                                $sheet->setCellValue('E3', $consignment_no);
                                $sheet->setCellValue('AB3', 'Date of Booking: ' . $bookingDate);
                                
                                // Shipper
                                $sheet->setCellValue('A8', 'Name: ' . $shipperName);
                                $sheet->setCellValue('A10', 'Address: ' . $shipperAddressLines[0]);
                                $sheet->setCellValue('A12', $shipperAddressLines[1]);
                                $sheet->setCellValue('A14', $shipperAddressLines[2]);
                                $sheet->setCellValue('A16', $shipperAddressLines[3]);
                                $sheet->setCellValue('G19', $shipperPhone); // Cell phone
                                $sheet->setCellValue('G20', $shipperCnic); // CNIC
                                $sheet->setCellValue('I23', $origin); // Origin
                                
                                // Consignee
                                $sheet->setCellValue('W8', 'Receiver Name: ' . $receiverName);
                                $sheet->setCellValue('W10', 'Receiver Address: ' . $receiverAddressLines[0]);
                                $sheet->setCellValue('W12', $receiverAddressLines[1]);
                                $sheet->setCellValue('W14', $receiverAddressLines[2]);
                                $sheet->setCellValue('W16', $receiverAddressLines[3]);
                                $sheet->setCellValue('AB19', $receiverPhone); // Cell phone
                                $sheet->setCellValue('AB20', $receiverCnic); // CNIC / Other number
                                $sheet->setCellValue('AE23', $destination); // Destination
                                
                                // Clear items (rows 27 to 39)
                                for ($r = 27; $r <= 39; $r++) {
                                    $sheet->setCellValue('A' . $r, null);
                                    $sheet->setCellValue('D' . $r, null);
                                    $sheet->setCellValue('N' . $r, null);
                                    $sheet->setCellValue('AF' . $r, null);
                                    $sheet->setCellValue('AJ' . $r, null);
                                }
                                
                                $r = 27;
                                $totalQty = 0;
                                $totalVal = 0;
                                foreach ($intl_items as $item) {
                                    if ($r > 39) break; // limit to template rows
                                    $sheet->setCellValue('A' . $r, $item['qty']);
                                    $sheet->setCellValue('D' . $r, $item['hs_code']);
                                    $sheet->setCellValue('N' . $r, $item['description']);
                                    $sheet->setCellValue('AF' . $r, $item['unit_value'] / 280.0);
                                    $sheet->setCellValue('AJ' . $r, $item['total_value'] / 280.0);
                                    $sheet->getStyle('AF' . $r)->getNumberFormat()->setFormatCode('$#,##0.00');
                                    $sheet->getStyle('AJ' . $r)->getNumberFormat()->setFormatCode('$#,##0.00');
                                    $totalQty += $item['qty'];
                                    $totalVal += $item['total_value'] / 280.0;
                                    $r++;
                                }
                                
                                $sheet->setCellValue('A40', $totalQty);
                                $sheet->setCellValue('AJ41', $finalWeight); // Weight
                                $sheet->setCellValue('AJ40', $totalVal);
                                $sheet->getStyle('AJ40')->getNumberFormat()->setFormatCode('$#,##0.00');
                                $sheet->setCellValue('D49', $shipperName); // Shipper Signature
                                
                                // Dynamic Weight label in Unit Value bottom column (AF41)
                                $weightVal = ($netWeight >= $dim_weight) ? $netWeight : $dim_weight;
                                $weightLabel = $weightVal . ' KG';
                                $sheet->setCellValue('AF41', $weightLabel);
                            }
                            
                            // Convert all non-formula string values in the active sheet to uppercase
                            foreach ($sheet->getRowIterator() as $row) {
                                $cellIterator = $row->getCellIterator();
                                $cellIterator->setIterateOnlyExistingCells(true);
                                foreach ($cellIterator as $cell) {
                                    $val = $cell->getValue();
                                    if (is_string($val) && $val !== '' && $val[0] !== '=') {
                                        $cell->setValue(strtoupper($val));
                                    }
                                }
                            }
                            
                            $outDir = __DIR__ . '/../../public/assets/Invoices';
                            if (!is_dir($outDir)) {
                                mkdir($outDir, 0777, true);
                            }
                            
                            $outPath = $outDir . '/' . $consignment_no . '_Invoice.xls';
                            $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
                            $writer->save($outPath);
                            
                            $_SESSION['download_invoice'] = BASE_URL . '/public/assets/Invoices/' . $consignment_no . '_Invoice.xls';
                            
                            // Generate Word Undertaking (.docx)
                            $undertakingTemplatePath = __DIR__ . '/../../public/assets/Template/UndertakingTemplate.docx';
                            if (file_exists($undertakingTemplatePath)) {
                                $undertakingOutPath = $outDir . '/' . $consignment_no . '_Undertaking.docx';
                                if (copy($undertakingTemplatePath, $undertakingOutPath)) {
                                    $zip = new \ZipArchive();
                                    if ($zip->open($undertakingOutPath) === TRUE) {
                                        $xmlContent = $zip->getFromName('word/document.xml');
                                        
                                        // Convert variables to uppercase
                                        $uShipperName = strtoupper($shipperName);
                                        $uShipperCnic = strtoupper($shipperCnic);
                                        $uConsignmentNo = strtoupper($consignment_no);
                                        $uShipperPhone = strtoupper($shipperPhone);
                                        
                                        // 1. Replace Date XML block
                                        $bookingDateFormatted = date('d / m / Y');
                                        $replaceDateXml = 'DATE:</w:t></w:r><w:r><w:rPr><w:rFonts w:ascii="Arial"/><w:b/><w:bCs/><w:sz w:val="24"/><w:szCs w:val="24"/></w:rPr><w:t xml:space="preserve"> ' . $bookingDateFormatted . '</w:t></w:r></w:p>';
                                        
                                        $posDate = strpos($xmlContent, 'DATE:');
                                        if ($posDate !== false) {
                                            $endPara = strpos($xmlContent, '</w:p>', $posDate);
                                            $actualDateXml = substr($xmlContent, $posDate, $endPara - $posDate + 6);
                                            $xmlContent = str_replace($actualDateXml, $replaceDateXml, $xmlContent);
                                        }
                                        
                                        // 2. Replace Shipper Name split XML run
                                        $searchShipperNameXml = 'I, </w:t></w:r><w:r w:rsidR="005F488E"><w:rPr><w:b/><w:bCs/><w:u w:val="single"/></w:rPr><w:t xml:space="preserve">Shipper </w:t></w:r><w:r w:rsidR="005F488E"><w:rPr><w:b/><w:bCs/><w:u w:val="single"/></w:rPr><w:t>Name</w:t></w:r>';
                                        $replaceShipperNameXml = 'I, </w:t></w:r><w:r><w:rPr><w:b/><w:bCs/><w:u w:val="single"/></w:rPr><w:t xml:space="preserve">' . $uShipperName . '</w:t></w:r>';
                                        $xmlContent = str_replace($searchShipperNameXml, $replaceShipperNameXml, $xmlContent);
                                        
                                        // 3. Replace text placeholders
                                        $xmlContent = str_replace('Shipper Name', $uShipperName, $xmlContent);
                                        $xmlContent = str_replace('Shipper CNIC', $uShipperCnic, $xmlContent);
                                        $xmlContent = str_replace('Booking Consignment No', $uConsignmentNo, $xmlContent);
                                        $xmlContent = str_replace('Shipper Phone Number', $uShipperPhone, $xmlContent);
                                        
                                        // 4. Force all text elements in the entire Word XML document to uppercase
                                        $xmlContent = preg_replace_callback('/<w:t([^>]*)>(.*?)<\/w:t>/s', function($matches) {
                                            return '<w:t' . $matches[1] . '>' . strtoupper($matches[2]) . '</w:t>';
                                        }, $xmlContent);
                                        
                                        $zip->addFromString('word/document.xml', $xmlContent);
                                        $zip->close();
                                        
                                        $_SESSION['download_undertaking'] = BASE_URL . '/public/assets/Invoices/' . $consignment_no . '_Undertaking.docx';
                                    }
                                }
                            }
                        }
                    } catch (\Exception $ex) {
                        // Let booking succeed even if invoice generation fails
                    }
                }
                $_SESSION['flash_msg'] = "Consignment " . $consignment_no . " booked successfully!";
                $_SESSION['print_slip'] = $consignment_no;
                if ($product_type === 'COD') {
                    $_SESSION['print_label'] = $consignment_no;
                }
                header('Location: ' . BOOKING_URL . '/dashboard');
                exit();
            } else {
                $_SESSION['flash_msg'] = "Error: Failed to save booking record.";
                header('Location: ' . BOOKING_URL . '/dashboard');
                exit();
            }
        }
    }

    /**
     * Print Airway Bill label (PDF layout printable page)
     */
    public function pdf() {
        $tracking_id = trim($_GET['id'] ?? '');
        
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT s.*, e.name AS booked_by_employee_name 
            FROM shipments s 
            LEFT JOIN employees e ON s.booked_by_employee_id = e.id 
            WHERE s.tracking_id = :tracking_id 
            LIMIT 1
        ");
        $stmt->execute([':tracking_id' => $tracking_id]);
        $shipment = $stmt->fetch();
        
        if (!$shipment) {
            echo "<h1>Consignment not found</h1>";
            exit();
        }
        
        // Render print view directly
        require_once __DIR__ . '/../Views/pdf_print.php';
    }

    /**
     * Print Shipping Label (PDF layout printable page)
     */
    public function labelPrint() {
        $tracking_id = trim($_GET['id'] ?? '');
        
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT s.*, e.name AS booked_by_employee_name 
            FROM shipments s 
            LEFT JOIN employees e ON s.booked_by_employee_id = e.id 
            WHERE s.tracking_id = :tracking_id 
            LIMIT 1
        ");
        $stmt->execute([':tracking_id' => $tracking_id]);
        $shipment = $stmt->fetch();
        
        if (!$shipment) {
            echo "<h1>Consignment not found</h1>";
            exit();
        }

        if (($shipment['product_type'] ?? '') !== 'COD') {
            echo "<h1>Labels can only be generated for COD shipments.</h1>";
            exit();
        }
        
        // Render label view directly
        require_once __DIR__ . '/../Views/pdf_label.php';
    }

    /**
     * Handover Manifests Listing
     */
    public function manifests() {
        $db = Database::getConnection();
        
        // Fetch all generated manifests
        $manifests = $db->query("SELECT m.*, e.name AS employee_name 
                                 FROM manifests m 
                                 JOIN employees e ON m.generated_by = e.id 
                                 ORDER BY m.created_at DESC")->fetchAll();
        
        // Fetch count of pending shipments ready for manifest handover (status 'booked', 'picked_up', 'underoperation' and no manifest assigned)
        $pendingCount = $db->query("SELECT COUNT(*) FROM shipments WHERE current_status IN ('booked', 'picked_up', 'underoperation') AND manifest_no IS NULL")->fetchColumn();
        
        // Fetch list of pending shipments for selection check
        $pendingShipments = $db->query("SELECT id, tracking_id, receiver_name, current_location, pieces, weight FROM shipments WHERE current_status IN ('booked', 'picked_up', 'underoperation') AND manifest_no IS NULL ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        
        // If manifest details requested
        $selectedManifest = null;
        $manifestShipments = [];
        if (isset($_GET['no'])) {
            $manifest_no = trim($_GET['no']);
            $stmt = $db->prepare("SELECT * FROM manifests WHERE manifest_no = :no LIMIT 1");
            $stmt->execute([':no' => $manifest_no]);
            $selectedManifest = $stmt->fetch();
            
            if ($selectedManifest) {
                $stmt_s = $db->prepare("SELECT * FROM shipments WHERE manifest_no = :no");
                $stmt_s->execute([':no' => $manifest_no]);
                $manifestShipments = $stmt_s->fetchAll();
            }
        }

        $this->render('manifests', [
            'manifests' => $manifests,
            'pendingCount' => $pendingCount,
            'pendingShipments' => $pendingShipments,
            'selectedManifest' => $selectedManifest,
            'manifestShipments' => $manifestShipments
        ]);
    }

    /**
     * Generate new Manifest handover record for selected shipments
     */
    public function manifestCreate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BOOKING_URL . '/manifests');
            exit();
        }

        $shipment_ids = $_POST['shipment_ids'] ?? [];
        if (empty($shipment_ids)) {
            $_SESSION['flash_msg'] = "Error: Please select at least one booking to include in the manifest.";
            header('Location: ' . BOOKING_URL . '/manifests');
            exit();
        }

        $db = Database::getConnection();
        
        // Sanitize shipment IDs
        $shipment_ids = array_map('intval', $shipment_ids);
        $placeholders = implode(',', array_fill(0, count($shipment_ids), '?'));
        
        // Verify selected shipments
        $stmt_verify = $db->prepare("SELECT id FROM shipments WHERE id IN ($placeholders) AND current_status IN ('booked', 'picked_up', 'underoperation') AND manifest_no IS NULL");
        $stmt_verify->execute($shipment_ids);
        $validShipmentIds = $stmt_verify->fetchAll(PDO::FETCH_COLUMN);

        if (empty($validShipmentIds)) {
            $_SESSION['flash_msg'] = "Error: None of the selected shipments are valid for manifest generation.";
            header('Location: ' . BOOKING_URL . '/manifests');
            exit();
        }
        
        // Create unique Manifest number
        $manifest_no = sprintf("MN-%06d", rand(100000, 999999));
        
        $db->beginTransaction();
        try {
            // 1. Insert into manifests table with status = 'underoperation'
            $stmt = $db->prepare("INSERT INTO manifests (manifest_no, generated_by, status) VALUES (:manifest_no, :employee_id, 'underoperation')");
            $stmt->execute([
                ':manifest_no' => $manifest_no,
                ':employee_id' => $_SESSION['booking_employee_id']
            ]);
            
            // 2. Update shipments table to assign manifest_no and change status to operations handoff
            $validPlaceholders = implode(',', array_fill(0, count($validShipmentIds), '?'));
            $stmt_update = $db->prepare("UPDATE shipments SET manifest_no = ?, current_status = 'underoperation', current_location = 'Operations Dispatch Sorting Hub' WHERE id IN ($validPlaceholders)");
            $updateParams = array_merge([$manifest_no], $validShipmentIds);
            $stmt_update->execute($updateParams);
            
            // 3. Add timeline status log to each shipment
            foreach ($validShipmentIds as $shipment_id) {
                $stmt_log = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (:shipment_id, 'underoperation', 'Operations Dispatch Sorting Hub', 'Handed over to operations staff. Manifest generated.')");
                $stmt_log->execute([':shipment_id' => $shipment_id]);
            }
            
            $db->commit();
            $_SESSION['flash_msg'] = "Manifest " . $manifest_no . " generated successfully with " . count($validShipmentIds) . " shipments!";
            header('Location: ' . BOOKING_URL . '/manifests?no=' . $manifest_no);
            exit();
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['flash_msg'] = "Error generating manifest: " . $e->getMessage();
            header('Location: ' . BOOKING_URL . '/manifests');
            exit();
        }
    }

    /**
     * Cash Deposit Sheets Listing
     */
    public function cashSheets() {
        $db = Database::getConnection();
        
        // Fetch all generated cash sheets
        $cashSheets = $db->query("SELECT cs.*, e.name AS employee_name 
                                  FROM cash_sheets cs 
                                  JOIN employees e ON cs.generated_by = e.id 
                                  ORDER BY cs.created_at DESC")->fetchAll();
        
        // Fetch sum of cash ready for deposit (all shipments cash/COD without cash_sheet_no)
        $pendingCash = $db->query("SELECT SUM(total_cost) FROM shipments WHERE cash_sheet_no IS NULL")->fetchColumn() ?: 0;
        $pendingCount = $db->query("SELECT COUNT(*) FROM shipments WHERE cash_sheet_no IS NULL")->fetchColumn();

        // If sheet details requested
        $selectedSheet = null;
        $sheetShipments = [];
        if (isset($_GET['no'])) {
            $sheet_no = trim($_GET['no']);
            $stmt = $db->prepare("SELECT * FROM cash_sheets WHERE cash_sheet_no = :no LIMIT 1");
            $stmt->execute([':no' => $sheet_no]);
            $selectedSheet = $stmt->fetch();
            
            if ($selectedSheet) {
                $stmt_s = $db->prepare("SELECT * FROM shipments WHERE cash_sheet_no = :no");
                $stmt_s->execute([':no' => $sheet_no]);
                $sheetShipments = $stmt_s->fetchAll();
            }
        }

        $this->render('cash_sheets', [
            'cashSheets' => $cashSheets,
            'pendingCash' => $pendingCash,
            'pendingCount' => $pendingCount,
            'selectedSheet' => $selectedSheet,
            'sheetShipments' => $sheetShipments
        ]);
    }

    /**
     * Generate new Cash Deposit Sheet handover record
     */
    public function cashSheetCreate() {
        $db = Database::getConnection();
        
        // Fetch pending shipments to check if any cash is collectable
        $pendingShipments = $db->query("SELECT id, total_cost FROM shipments WHERE cash_sheet_no IS NULL")->fetchAll();
        
        if (empty($pendingShipments)) {
            $_SESSION['flash_msg'] = "No pending cash collections available for deposit sheet.";
            header('Location: ' . BOOKING_URL . '/cash_sheets');
            exit();
        }
        
        $total_cash = 0;
        foreach ($pendingShipments as $s) {
            $total_cash += intval($s['total_cost']);
        }
        
        // Create unique Cash Sheet number
        $cash_sheet_no = sprintf("CD-%06d", rand(100000, 999999));
        
        $db->beginTransaction();
        try {
            // 1. Insert into cash_sheets table
            $stmt = $db->prepare("INSERT INTO cash_sheets (cash_sheet_no, total_cash, generated_by) VALUES (:cash_sheet_no, :total_cash, :employee_id)");
            $stmt->execute([
                ':cash_sheet_no' => $cash_sheet_no,
                ':total_cash' => $total_cash,
                ':employee_id' => $_SESSION['booking_employee_id']
            ]);
            
            // 2. Update shipments table to assign cash_sheet_no
            $stmt_update = $db->prepare("UPDATE shipments SET cash_sheet_no = :cash_sheet_no WHERE cash_sheet_no IS NULL");
            $stmt_update->execute([':cash_sheet_no' => $cash_sheet_no]);
            
            $db->commit();
            $_SESSION['flash_msg'] = "Cash Deposit Sheet " . $cash_sheet_no . " generated successfully!";
            header('Location: ' . BOOKING_URL . '/cash_sheets?no=' . $cash_sheet_no);
            exit();
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['flash_msg'] = "Error generating cash deposit sheet: " . $e->getMessage();
            header('Location: ' . BOOKING_URL . '/cash_sheets');
            exit();
        }
    }

    /**
     * Bookings list table view
     */
    public function shipmentsList() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM shipments ORDER BY id DESC");
        $shipments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->render('shipments', [
            'shipments' => $shipments
        ]);
    }

    /**
     * Booking detailed record view
     */
    public function shipmentDetail() {
        $tracking_id = trim($_GET['id'] ?? '');
        
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM shipments WHERE tracking_id = :tracking_id LIMIT 1");
        $stmt->execute([':tracking_id' => $tracking_id]);
        $shipment = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$shipment) {
            $_SESSION['flash_msg'] = "Error: Booking record not found.";
            header('Location: ' . BOOKING_URL . '/shipments');
            exit();
        }

        // Fetch logs
        $stmt_logs = $db->prepare("SELECT * FROM shipment_logs WHERE shipment_id = :shipment_id ORDER BY log_time DESC");
        $stmt_logs->execute([':shipment_id' => $shipment['id']]);
        $logs = $stmt_logs->fetchAll(PDO::FETCH_ASSOC);

        $this->render('shipment_detail', [
            'shipment' => $shipment,
            'logs' => $logs
        ]);
    }

    /**
     * Fetch previous shipper info or generate the next unique account number based on customer type
     */
    public function shipperInfo() {
        header('Content-Type: application/json');
        
        $phone = trim($_GET['phone'] ?? '');
        $type = trim($_GET['type'] ?? 'Walking');
        
        $db = Database::getConnection();
        
        // 1. Check if shipper with this phone exists in previous shipments
        if ($phone !== '') {
            $normalizedPhone = preg_replace('/[^0-9]/', '', $phone);
            $stmt = $db->prepare("
                SELECT customer_type, account_no, sender_name, sender_cnic, sender_address, sender_email 
                FROM shipments 
                WHERE sender_phone = :phone 
                   OR REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(sender_phone, ' ', ''), '-', ''), '(', ''), ')', ''), '+', '') = :normalized 
                ORDER BY id DESC LIMIT 1
            ");
            $stmt->execute([
                ':phone' => $phone,
                ':normalized' => $normalizedPhone
            ]);
            $prevShipment = $stmt->fetch();
            
            if ($prevShipment) {
                echo json_encode([
                    'exists' => true,
                    'account_no' => $prevShipment['account_no'],
                    'customer_type' => $prevShipment['customer_type'],
                    'shipper_name' => $prevShipment['sender_name'],
                    'shipper_cnic' => $prevShipment['sender_cnic'],
                    'shipper_address' => $prevShipment['sender_address'],
                    'shipper_email' => $prevShipment['sender_email']
                ]);
                exit();
            }
        }
        
        // 2. Not found or no phone provided -> generate next available unique account number
        $nextAcc = '0';
        if ($type === 'Walking') {
            $stmt = $db->prepare("SELECT account_no FROM shipments WHERE customer_type = 'Walking' AND account_no REGEXP '^[0-9]+$' ORDER BY CAST(account_no AS UNSIGNED) DESC LIMIT 1");
            $stmt->execute();
            $row = $stmt->fetch();
            if ($row) {
                $nextAcc = (string)(intval($row['account_no']) + 1);
            } else {
                $nextAcc = '0';
            }
        } else { // Corporate
            $stmt = $db->prepare("SELECT account_no FROM shipments WHERE customer_type = 'Corporate' AND account_no LIKE 'MCS%' ORDER BY id DESC LIMIT 1");
            $stmt->execute();
            $row = $stmt->fetch();
            if ($row) {
                $lastNum = intval(substr($row['account_no'], 3));
                $nextAcc = sprintf("MCS%04d", $lastNum + 1);
            } else {
                $nextAcc = 'MCS0001';
            }
        }
        
        echo json_encode([
            'exists' => false,
            'account_no' => $nextAcc,
            'customer_type' => $type,
            'shipper_name' => '',
            'shipper_cnic' => '',
            'shipper_address' => '',
            'shipper_email' => ''
        ]);
        exit();
    }

    /**
     * Fetch corporate shipper info by account number
     */
    public function shipperInfoByAccount() {
        header('Content-Type: application/json');
        
        $account_no = trim($_GET['account_no'] ?? '');
        
        if ($account_no === '') {
            echo json_encode(['exists' => false]);
            exit();
        }
        
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT sender_name, sender_phone, sender_cnic, sender_address, sender_email 
            FROM shipments 
            WHERE account_no = :account_no AND customer_type = 'Corporate'
            ORDER BY id DESC LIMIT 1
        ");
        $stmt->execute([':account_no' => $account_no]);
        $shipper = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($shipper) {
            echo json_encode([
                'exists' => true,
                'shipper_name' => $shipper['sender_name'],
                'shipper_phone' => $shipper['sender_phone'],
                'shipper_cnic' => $shipper['sender_cnic'],
                'shipper_address' => $shipper['sender_address'],
                'shipper_email' => $shipper['sender_email']
            ]);
        } else {
            echo json_encode(['exists' => false]);
        }
        exit();
    }

    /**
     * Fetch receiver info by phone number
     */
    public function receiverInfo() {
        header('Content-Type: application/json');
        
        $phone = trim($_GET['phone'] ?? '');
        
        $db = Database::getConnection();
        
        if ($phone !== '') {
            $normalizedPhone = preg_replace('/[^0-9]/', '', $phone);
            $stmt = $db->prepare("
                SELECT receiver_name, receiver_cnic, receiver_address, receiver_email, destination 
                FROM shipments 
                WHERE receiver_phone = :phone 
                   OR REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(receiver_phone, ' ', ''), '-', ''), '(', ''), ')', ''), '+', '') = :normalized 
                ORDER BY id DESC LIMIT 1
            ");
            $stmt->execute([
                ':phone' => $phone,
                ':normalized' => $normalizedPhone
            ]);
            $prevShipment = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($prevShipment) {
                echo json_encode([
                    'exists' => true,
                    'receiver_name' => $prevShipment['receiver_name'],
                    'receiver_cnic' => $prevShipment['receiver_cnic'],
                    'receiver_address' => $prevShipment['receiver_address'],
                    'receiver_email' => $prevShipment['receiver_email'],
                    'destination' => $prevShipment['destination']
                ]);
                exit();
            }
        }
        
        echo json_encode(['exists' => false]);
        exit();
    }

    /**
     * Cancel a shipment request
     */
    public function cancelShipment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tracking_id = trim($_POST['tracking_id'] ?? '');
            $reason = trim($_POST['reason'] ?? '');
            
            if (!$tracking_id || !$reason) {
                $_SESSION['flash_msg'] = "Error: Tracking ID and cancellation reason are required.";
                header('Location: ' . BOOKING_URL . '/shipments');
                exit();
            }
            
            $db = Database::getConnection();
            
            // Check if the shipment exists and is eligible for cancellation (just booked: underoperation or picked_up, and not in manifest)
            $stmt = $db->prepare("SELECT id, current_status, manifest_no, rider_manifest_no FROM shipments WHERE tracking_id = ?");
            $stmt->execute([$tracking_id]);
            $shipment = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$shipment) {
                $_SESSION['flash_msg'] = "Error: Shipment record not found.";
                header('Location: ' . BOOKING_URL . '/shipments');
                exit();
            }
            
            $status = $shipment['current_status'];
            $manifest = $shipment['manifest_no'];
            $rider_manifest = $shipment['rider_manifest_no'];
            
            // Check eligibility
            $is_eligible = (in_array($status, ['underoperation', 'picked_up']) && empty($manifest) && empty($rider_manifest));
            
            if (!$is_eligible) {
                $_SESSION['flash_msg'] = "Error: Shipment cannot be canceled as it has already been processed or dispatched.";
                header('Location: ' . BOOKING_URL . '/shipments');
                exit();
            }
            
            // Update status and reason
            $stmt_update = $db->prepare("UPDATE shipments SET current_status = 'cancelrequest', cancellation_reason = ? WHERE tracking_id = ?");
            $result = $stmt_update->execute([$reason, $tracking_id]);
            
            if ($result) {
                // Add timeline history log
                $stmt_log = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (:shipment_id, 'cancelrequest', 'Booking Office Terminal', :description)");
                $stmt_log->execute([
                    ':shipment_id' => $shipment['id'],
                    ':description' => 'Booking cancellation request submitted. Reason: ' . $reason
                ]);
                
                $_SESSION['flash_msg'] = "Consignment " . $tracking_id . " has been canceled successfully.";
            } else {
                $_SESSION['flash_msg'] = "Error: Failed to update shipment status.";
            }
            
            header('Location: ' . BOOKING_URL . '/shipments');
            exit();
        }
    }

    /**
     * Helper to split address into up to 4 lines of maximum 45 characters
     */
    private function splitAddressTo4Lines($address) {
        $lines = preg_split('/\r\n|\r|\n/', $address);
        $finalLines = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $wrapped = wordwrap($trimmed, 45, "\n");
                $sublines = explode("\n", $wrapped);
                foreach ($sublines as $sub) {
                    if (trim($sub) !== '') {
                        $finalLines[] = trim($sub);
                    }
                }
            }
        }
        return array_pad(array_slice($finalLines, 0, 4), 4, '');
    }
}
