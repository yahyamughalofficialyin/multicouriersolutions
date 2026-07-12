<?php
// Prevent direct access
if (!defined('BASE_URL')) {
    exit('No direct script access allowed');
}

// Check if USD formatting is needed (for international)
$isInternational = ($shipment['product_type'] === 'International');

if (!function_exists('formatCurrency')) {
    function formatCurrency($value, $isInternational) {
        if ($isInternational) {
            return '$ ' . number_format($value / 280.0, 2);
        }
        return 'Rs. ' . number_format($value);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($shipment['tracking_id']) ?>_Label</title>
  
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      color: #000000;
      background: #ffffff;
      font-size: 11px;
      text-transform: uppercase;
    }
    
    .label-container {
      width: 100%;
      max-width: 420px;
      border: 3px solid #000000;
      margin: 10px auto;
      box-sizing: border-box;
      background: #ffffff;
    }
    
    /* Grid sections separated by thick borders */
    .section-border {
      border-bottom: 2px solid #000000;
      padding: 8px;
    }
    
    .section-border:last-child {
      border-bottom: none;
    }
    
    /* Top Header Section styling */
    .top-header-row {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 5px;
    }
    
    .logo-name-col {
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    
    .logo-name-col img {
      height: 30px;
      object-fit: contain;
      align-self: flex-start;
      margin-bottom: 4px;
    }
    
    .logo-name-col h1 {
      margin: 0;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.5px;
    }
    
    .tracking-code-header {
      font-size: 18px;
      font-weight: 900;
      margin: 4px 0 0 0;
      letter-spacing: 0.5px;
    }
    
    .barcode-qr-row {
      display: grid;
      grid-template-columns: 1fr 65px;
      gap: 10px;
      align-items: center;
      margin-top: 6px;
    }
    
    .barcode-col {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    
    .barcode-col img {
      width: 100%;
      height: 40px;
      object-fit: contain;
    }
    
    .qr-col {
      width: 65px;
      height: 65px;
      border: 1px solid #000000;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #ffffff;
    }
    
    .qr-col img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    
    /* Section Headings */
    .heading-title {
      font-size: 12px;
      font-weight: 900;
      letter-spacing: 1px;
      border-bottom: 1.5px solid #000000;
      padding-bottom: 2px;
      margin-bottom: 6px;
    }
    
    .details-list {
      margin: 0;
      padding: 0;
      list-style: none;
      line-height: 1.4;
    }
    
    .details-list li {
      margin-bottom: 2px;
    }
    
    .details-list strong {
      display: inline-block;
      width: 75px;
    }
    
    /* Receiver address needs to be bold and large */
    .receiver-address-block {
      font-size: 12px;
      font-weight: 800;
      line-height: 1.3;
      margin-top: 4px;
    }
    
    /* Prominent COD Amount Box styling */
    .cod-amount-box {
      background: #000000;
      color: #ffffff;
      text-align: center;
      padding: 10px 5px;
      margin-top: 2px;
    }
    
    .cod-amount-title {
      font-size: 14px;
      font-weight: 900;
      letter-spacing: 2px;
      margin-bottom: 3px;
    }
    
    .cod-amount-value {
      font-size: 26px;
      font-weight: 900;
      letter-spacing: 0.5px;
    }
    
    /* Instructions card style */
    .instructions-card {
      font-size: 9px;
      line-height: 1.4;
    }
    
    .footer-section {
      text-align: center;
      font-size: 8px;
      font-weight: 700;
      color: #333333;
      padding: 6px;
      border-top: 2px solid #000000;
    }
  </style>
</head>
<body>

  <div class="label-container">
    <!-- Top Header Section -->
    <div class="section-border">
      <div class="top-header-row">
        <div class="logo-name-col">
          <img src="<?= BASE_URL ?>/public/assets/logo.png" alt="MCS Logo">
          <h1>MULTI COURIER SOLUTIONS</h1>
        </div>
        <div style="text-align: right; display:flex; flex-direction:column; justify-content:center;">
          <span style="font-size: 9px; font-weight: 800; color: #555555;">SHIPPING LABEL</span>
          <span style="font-size: 8px; font-weight: 700; color: #777777;">ROUTE: <?= htmlspecialchars($shipment['origin'] ?: 'KHI') ?> - <?= htmlspecialchars($shipment['destination'] ?: 'LHE') ?></span>
        </div>
      </div>
      
      <div class="barcode-qr-row">
        <div class="barcode-col">
          <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text=<?= urlencode($shipment['tracking_id']) ?>&scale=2&rotate=N&includetext" alt="Barcode">
          <div class="tracking-code-header"><?= htmlspecialchars($shipment['tracking_id']) ?></div>
        </div>
        <div class="qr-col">
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode($shipment['tracking_id']) ?>" alt="QR">
        </div>
      </div>
    </div>

    <!-- Receiver Details Section -->
    <div class="section-border">
      <div class="heading-title">RECEIVER DETAILS</div>
      <ul class="details-list">
        <li><strong>NAME:</strong> <?= htmlspecialchars($shipment['receiver_name']) ?></li>
        <li><strong>PHONE:</strong> <?= htmlspecialchars($shipment['receiver_phone']) ?></li>
        <li><strong>CITY:</strong> <?= htmlspecialchars($shipment['destination'] ?: 'N/A') ?></li>
        <li class="receiver-address-block"><strong>ADDRESS:</strong> <?= htmlspecialchars($shipment['receiver_address']) ?></li>
      </ul>
    </div>

    <!-- Shipper Details Section -->
    <div class="section-border">
      <div class="heading-title">SHIPPER DETAILS</div>
      <ul class="details-list">
        <li><strong>NAME:</strong> <?= htmlspecialchars($shipment['sender_name']) ?></li>
        <li><strong>PHONE:</strong> <?= htmlspecialchars($shipment['sender_phone']) ?></li>
        <li><strong>CITY:</strong> <?= htmlspecialchars($shipment['origin'] ?: 'N/A') ?></li>
        <li><strong>ADDRESS:</strong> <?= htmlspecialchars($shipment['sender_address']) ?></li>
      </ul>
    </div>

    <!-- Shipment Details Section -->
    <div class="section-border">
      <div class="heading-title">SHIPMENT DETAILS</div>
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:8px; line-height: 1.4;">
        <div>
          <div><strong>CONTENTS:</strong> <?= htmlspecialchars($shipment['contents_items']) ?></div>
          <div><strong>SERVICE:</strong> <?= htmlspecialchars($shipment['product_type']) ?> - <?= htmlspecialchars($shipment['product_subtype']) ?></div>
          <div><strong>WEIGHT:</strong> <?= htmlspecialchars($shipment['weight']) ?> KG</div>
          <div><strong>PCS:</strong> <?= htmlspecialchars($shipment['pieces']) ?></div>
        </div>
        <div>
          <div><strong>DATE:</strong> <?= date('d-M-Y', strtotime($shipment['created_at'])) ?></div>
          <div><strong>TIME:</strong> <?= date('h:i A', strtotime($shipment['created_at'])) ?></div>
          <div><strong>TYPE:</strong> <?= htmlspecialchars($shipment['booking_type'] ?? 'Normal') ?></div>
          <div><strong>DEST:</strong> <?= htmlspecialchars($shipment['destination'] ?: 'N/A') ?></div>
        </div>
      </div>
    </div>

    <!-- COD Amount Section (Prominent Bold Highlight) -->
    <div class="section-border" style="padding: 0;">
      <div class="cod-amount-box">
        <div class="cod-amount-title">COD AMOUNT</div>
        <div class="cod-amount-value">Rs. <?= number_format($shipment['cod_amount']) ?> /-</div>
      </div>
    </div>

    <!-- Special Instructions Section -->
    <div class="section-border">
      <div class="heading-title" style="font-size: 10px; margin-bottom: 4px;">SPECIAL INSTRUCTIONS</div>
      <div class="instructions-card">
        <?= nl2br(htmlspecialchars($shipment['delivery_instructions'] ?: 'No Special Instructions')) ?>
        <?php if (($shipment['booking_type'] ?? 'Normal') === 'Cut of Time'): ?>
          <div style="color:#FF0000; font-weight:bold; margin-top:4px; font-size:9.5px;">The Delivery will Dispatch on Next Working Day</div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Footer Section -->
    <div class="footer-section">
      <div style="font-size:9px; font-weight:800; margin-bottom:2px;">THANK YOU FOR CHOOSING MULTI COURIER SOLUTIONS</div>
      <div>VISIT: WWW.MULTICOURIERSOLUTIONS.COM</div>
    </div>
  </div>

  <script>
    window.onload = function() {
      window.print();
    };
  </script>
</body>
</html>
