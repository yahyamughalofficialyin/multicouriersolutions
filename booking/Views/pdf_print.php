<?php
define('EXCHANGE_RATE', 280.0);
$isInternational = ($shipment['product_type'] === 'International');

// Helper to format currency
function formatCurrency($value, $isInternational) {
    if ($isInternational) {
        return '$ ' . number_format($value / EXCHANGE_RATE, 2);
    } else {
        return 'Rs. ' . number_format($value);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Airway Bill - <?= htmlspecialchars($shipment['tracking_id']) ?></title>
  
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 10px;
      color: #000000;
      background: #ffffff;
      font-size: 11px;
      text-transform: uppercase;
    }
    
    .label-container {
      width: 100%;
      max-width: 450px;
      border: 2px solid #000000;
      padding: 15px;
      margin: 0 auto;
      box-sizing: border-box;
    }
    
    .label-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #000000;
      padding-bottom: 8px;
      margin-bottom: 10px;
    }
    
    .label-header img {
      height: 38px;
      object-fit: contain;
    }
    
    .label-title-box {
      text-align: right;
    }
    
    .label-title-box h2 {
      margin: 0 0 3px 0;
      font-size: 14px;
      font-weight: 900;
    }
    
    .label-title-box span {
      font-size: 9px;
      font-weight: 700;
      text-transform: uppercase;
      color: #555555;
    }
    
    .barcode-section {
      text-align: center;
      margin-bottom: 12px;
      padding: 8px 0;
      border-bottom: 1px dashed #000000;
    }
    
    /* Mock Barcode using simple CSS lines */
    .mock-barcode {
      display: inline-flex;
      height: 32px;
      align-items: stretch;
      margin-bottom: 4px;
    }
    .mock-barcode span {
      background: #000;
      margin-right: 1px;
    }
    
    .tracking-code-text {
      font-family: 'Courier New', Courier, monospace;
      font-size: 14px;
      font-weight: 900;
      letter-spacing: 1px;
    }
    
    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 10px;
      border-bottom: 1px solid #000000;
      padding-bottom: 8px;
    }
    
    .info-box {
      border: 1px solid #000000;
      padding: 6px;
      border-radius: 4px;
      min-height: 80px;
    }
    
    .info-box-title {
      font-weight: 800;
      font-size: 9px;
      text-transform: uppercase;
      margin-bottom: 4px;
      border-bottom: 1px solid #000000;
      padding-bottom: 2px;
    }
    
    .details-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 10px;
      border-bottom: 1px solid #000000;
      font-size: 8px;
    }
    .details-table th, .details-table td {
      border: 1px solid #000000;
      padding: 2px 3px;
      text-align: left;
      word-break: break-all;
    }
    .details-table th {
      background: #f2f2f2;
      font-weight: 800;
    }
    
    .charges-grid {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 15px;
      align-items: start;
    }
    
    .charges-table {
      width: 100%;
      border-collapse: collapse;
    }
    .charges-table td {
      padding: 3px 6px;
      font-size: 10px;
    }
    .charges-table tr.total-row td {
      border-top: 1.5px solid #000000;
      font-weight: 900;
      font-size: 11px;
    }
    
    .instructions-box {
      border: 1px solid #000000;
      padding: 6px;
      border-radius: 4px;
      font-size: 9px;
      line-height: 1.3;
    }
  </style>
</head>
<body>

<div class="label-container">
  <!-- Header -->
  <div class="label-header">
    <img src="<?= BASE_URL ?>/public/assets/logo.png" alt="MCS Logo">
    <div class="label-title-box">
      <h2>MULTI COURIER</h2>
      <span>Airway Bill Label Receipt</span>
      <div style="font-size: 9px; font-weight:800; color:#000000; margin-top:3px;">Booking Date: <?= date('d M Y, h:i A', strtotime($shipment['created_at'])) ?></div>
      <div style="font-size: 9px; font-weight:800; color:#000000; margin-top:3px;">Booked By: <?= htmlspecialchars($shipment['booked_by_employee_name'] ?? 'SYSTEM') ?></div>
    </div>
  </div>
  
  <!-- Barcode & QR Code Section -->
  <div class="barcode-section" style="display:flex; justify-content:space-around; align-items:center; padding: 6px 15px;">
    <!-- Barcode Column -->
    <div style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
      <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text=<?= urlencode($shipment['tracking_id']) ?>&scale=2&height=10&includetext=false" alt="Barcode" style="height: 35px; width: auto; max-width: 220px; object-fit: contain;">
      <div class="tracking-code-text" style="margin-top: 6px;"><?= htmlspecialchars($shipment['tracking_id']) ?></div>
    </div>
    
    <!-- QR Code Column -->
    <div style="display:flex; flex-direction:column; align-items:center;">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=65x65&data=<?= urlencode($shipment['tracking_id']) ?>" alt="QR Code" style="width:65px; height:65px; border:1px solid #000000; padding:2px; background:#ffffff;">
      <div style="font-size: 8px; font-weight:800; text-transform:uppercase; margin-top:4px; letter-spacing:0.5px;">Scan Tracking</div>
    </div>
  </div>
  
  <!-- Shipper & Receiver info -->
  <div class="info-grid">
    <div class="info-box">
      <div class="info-box-title">Shipper details</div>
      <strong>Name:</strong> <?= htmlspecialchars($shipment['sender_name']) ?><br>
      <strong>Phone:</strong> <?= htmlspecialchars($shipment['sender_phone']) ?><br>
      <strong>CNIC:</strong> <?= htmlspecialchars($shipment['sender_cnic']) ?><br>
      <strong>Origin:</strong> <?= htmlspecialchars($shipment['origin'] ?: 'N/A') ?><br>
      <strong>Address:</strong> <?= htmlspecialchars($shipment['sender_address']) ?>
    </div>
    
    <div class="info-box">
      <div class="info-box-title">Receiver details</div>
      <strong>Name:</strong> <?= htmlspecialchars($shipment['receiver_name']) ?><br>
      <strong>Phone:</strong> <?= htmlspecialchars($shipment['receiver_phone']) ?><br>
      <strong>CNIC:</strong> <?= htmlspecialchars($shipment['receiver_cnic']) ?><br>
      <strong>Destination:</strong> <?= htmlspecialchars($shipment['destination'] ?: 'N/A') ?><br>
      <strong>Address:</strong> <?= htmlspecialchars($shipment['receiver_address']) ?>
    </div>
  </div>
  
  <!-- Product details -->
  <table class="details-table">
    <thead>
      <tr>
        <th>Customer</th>
        <th>Product Type</th>
        <th>Sub-service</th>
        <th>Net Wt</th>
        <th>Dim Wt</th>
        <th>Dimensions</th>
        <th>Pcs</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><?= htmlspecialchars($shipment['customer_type']) ?> (<?= htmlspecialchars($shipment['account_no']) ?>)</td>
        <td><?= htmlspecialchars($shipment['product_type']) ?></td>
        <td><?= htmlspecialchars($shipment['product_subtype']) ?></td>
        <td><?= htmlspecialchars($shipment['weight']) ?> kg</td>
        <td><?= floatval($shipment['dim_weight']) ?> kg</td>
        <td><?= floatval($shipment['length']) ?>x<?= floatval($shipment['width']) ?>x<?= floatval($shipment['height']) ?> cm</td>
        <td><?= htmlspecialchars($shipment['pieces']) ?></td>
      </tr>
    </tbody>
  </table>
  
  <div style="font-size: 10px; font-weight: 900; margin-top: -5px; margin-bottom: 10px; padding: 5px; border: 1px solid #000000; background: #F8FAFC; text-align: left; text-transform: uppercase;">
    <?php 
      $netWt = floatval($shipment['weight']);
      $dimWt = floatval($shipment['dim_weight']);
      if ($dimWt > $netWt) {
          echo "Chargeable Weight: Dimensional Weight (" . number_format($dimWt, 2) . " KG)";
      } else {
          echo "Chargeable Weight: Net Weight (" . number_format($netWt, 2) . " KG)";
      }
    ?>
  </div>
  
  <!-- Charges & Instructions breakdown -->
  <div class="charges-grid">
    <div class="instructions-box">
      <strong>Special Delivery Instructions:</strong><br>
      <?= nl2br(htmlspecialchars($shipment['delivery_instructions'] ?: 'No instructions provided.')) ?><br>
      <?php if (($shipment['booking_type'] ?? 'Normal') === 'Cut of Time'): ?>
        <div style="color:#FF0000; font-weight:bold; margin-top:4px; margin-bottom:4px; font-size:8.5px;">The Delivery will Dispatch on Next Working Day</div>
      <?php endif; ?>
      <br>
      <strong>Contents Category:</strong> <?= htmlspecialchars($shipment['contents_items']) ?><br>
      <strong>Declared Value:</strong> <?= formatCurrency($shipment['contents_value'], $isInternational) ?><br>
      <?php if ($shipment['product_type'] === 'COD'): ?>
        <strong>COD Amount:</strong> <?= formatCurrency($shipment['cod_amount'], $isInternational) ?><br>
      <?php endif; ?>
      <?php if ($shipment['product_type'] === 'International'): ?>
        <strong>Invoice Type:</strong> <?= htmlspecialchars($shipment['invoice_type']) ?><br>
      <?php endif; ?>
      <?php if ($shipment['flyer_number']): ?>
        <strong>Flyer Number:</strong> <?= htmlspecialchars($shipment['flyer_number']) ?><br>
      <?php endif; ?>
      <br><strong>Packaging Materials:</strong><br>
      <?php
        $materials = json_decode($shipment['packaging_materials'] ?? '[]', true) ?: [];
        if (!empty($materials)):
          foreach ($materials as $m):
            echo "- " . htmlspecialchars($m['name']) . " (Qty: " . intval($m['qty']) . ")<br>";
          endforeach;
        else:
          echo "None";
        endif;
      ?>
      <?php if ($shipment['product_type'] === 'International'): ?>
        <br><strong>International Items Breakdown:</strong><br>
        <table style="width:100%; border-collapse:collapse; margin-top:4px; font-size:8px; border:1px solid #000;">
          <thead>
            <tr style="background:#f2f2f2; border-bottom:1px solid #000;">
              <th style="padding:2px; border:1px solid #000; text-align:left;">Description</th>
              <th style="padding:2px; border:1px solid #000; text-align:left;">HS Code</th>
              <th style="padding:2px; border:1px solid #000; text-align:center;">Qty</th>
              <th style="padding:2px; border:1px solid #000; text-align:right;">Unit Val</th>
              <th style="padding:2px; border:1px solid #000; text-align:right;">Total</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $intlItems = json_decode($shipment['international_items'] ?? '[]', true) ?: [];
              foreach ($intlItems as $item):
            ?>
              <tr>
                <td style="padding:2px; border:1px solid #000;"><?= htmlspecialchars($item['description']) ?></td>
                <td style="padding:2px; border:1px solid #000; font-family:monospace;"><?= htmlspecialchars($item['hs_code']) ?></td>
                <td style="padding:2px; border:1px solid #000; text-align:center;"><?= intval($item['qty']) ?></td>
                <td style="padding:2px; border:1px solid #000; text-align:right;"><?= $isInternational ? ('$ ' . number_format($item['unit_value'] / EXCHANGE_RATE, 2)) : number_format($item['unit_value']) ?></td>
                <td style="padding:2px; border:1px solid #000; text-align:right; font-weight:bold;"><?= $isInternational ? ('$ ' . number_format($item['total_value'] / EXCHANGE_RATE, 2)) : number_format($item['total_value']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
    
    <div>
      <?php
        $fuel = intval($shipment['fuel_charge'] ?? 0);
        $custom_charges = json_decode($shipment['custom_charges'] ?? '[]', true) ?: [];
        $custom_total = 0;
        foreach ($custom_charges as $cc) {
            $custom_total += intval($cc['amount'] ?? 0);
        }
        $base_service_chg = $shipment['base_cost'] - $shipment['box_charge'] - $shipment['cellophane_charge'] - $shipment['flyer_charge'] - $fuel - $custom_total;
      ?>
      <table class="charges-table">
        <tr>
          <td>Service Chg:</td>
          <td style="text-align:right;"><?= formatCurrency($base_service_chg, $isInternational) ?></td>
        </tr>
        <tr>
          <td>Box Packing:</td>
          <td style="text-align:right;"><?= formatCurrency($shipment['box_charge'], $isInternational) ?></td>
        </tr>
        <tr>
          <td>Cellophane:</td>
          <td style="text-align:right;"><?= formatCurrency($shipment['cellophane_charge'], $isInternational) ?></td>
        </tr>
        <tr>
          <td>Flyer Box:</td>
          <td style="text-align:right;"><?= formatCurrency($shipment['flyer_charge'], $isInternational) ?></td>
        </tr>
        <?php foreach ($custom_charges as $cc): ?>
          <tr>
            <td><?= htmlspecialchars($cc['name']) ?>:</td>
            <td style="text-align:right;"><?= formatCurrency(intval($cc['amount']), $isInternational) ?></td>
          </tr>
        <?php endforeach; ?>
        <tr>
          <td>Fuel Surcharge:</td>
          <td style="text-align:right;"><?= formatCurrency($fuel, $isInternational) ?></td>
        </tr>
        <tr>
          <td>Insurance:</td>
          <td style="text-align:right;"><?= formatCurrency($shipment['insurance_charge'], $isInternational) ?></td>
        </tr>
        <tr>
          <td>GST (16%):</td>
          <td style="text-align:right;"><?= formatCurrency($shipment['tax'], $isInternational) ?></td>
        </tr>
        <tr class="total-row">
          <td>Total:</td>
          <td style="text-align:right;"><?= formatCurrency($shipment['total_cost'], $isInternational) ?></td>
        </tr>
      </table>
    </div>
  </div>
  
  <!-- Signature Lines -->
  <div style="display: flex; justify-content: space-between; margin-top: 25px; padding-top: 10px; border-top: 1px solid #000000;">
    <div style="text-align: center; width: 45%;">
      <div style="border-bottom: 1px solid #000000; height: 18px; margin-bottom: 4px;"></div>
      <span style="font-size: 8px; font-weight: 800; text-transform: uppercase;">Shipper's Signature</span>
    </div>
    <div style="text-align: center; width: 45%;">
      <div style="border-bottom: 1px solid #000000; height: 18px; margin-bottom: 4px;"></div>
      <span style="font-size: 8px; font-weight: 800; text-transform: uppercase;">Authorized Signature (MCS)</span>
    </div>
  </div>

  <!-- Insurance Warning -->
  <?php if (empty($shipment['insurance_charge']) || floatval($shipment['insurance_charge']) == 0 || $shipment['insurance_covered'] == 0): ?>
    <div style="text-align: center; color: #EF4444; font-size: 9px; font-weight: 900; margin-top: 15px; text-transform: uppercase; letter-spacing: 0.5px;">
      No Insurance Added (On Shipper Risk)
    </div>
  <?php endif; ?>

  <!-- Terms and Conditions Footer -->
  <div style="text-align: center; font-size: 8px; color: #555555; margin-top: 15px; border-top: 1px dashed #000000; padding-top: 6px; font-weight: 700; text-transform: uppercase;">
    Terms & Conditions Applied. For Terms & Conditions, visit www.multicouriersolutions.com
  </div>
</div>

<script>
  window.addEventListener('load', () => {
    window.print();
  });
</script>

</body>
</html>
