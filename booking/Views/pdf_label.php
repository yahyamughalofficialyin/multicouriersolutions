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
            return '$' . number_format($value / 280.0, 2);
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
  <title>Shipping Label - <?= htmlspecialchars($shipment['tracking_id']) ?></title>
  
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
      border: 3px solid #000000;
      padding: 12px;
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
      height: 35px;
      object-fit: contain;
    }
    
    .label-title-box {
      text-align: right;
    }
    
    .label-title-box h2 {
      margin: 0 0 2px 0;
      font-size: 16px;
      font-weight: 900;
      letter-spacing: 0.5px;
    }
    
    .label-title-box span {
      font-size: 9px;
      font-weight: 700;
      color: #555555;
    }

    .routing-banner {
      background: #000000;
      color: #ffffff;
      text-align: center;
      padding: 6px;
      font-size: 15px;
      font-weight: 900;
      margin-bottom: 10px;
      letter-spacing: 1px;
    }
    
    .info-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 8px;
      margin-bottom: 10px;
    }
    
    .info-box {
      border: 1px solid #000000;
      padding: 6px;
      border-radius: 4px;
    }
    
    .info-box-title {
      font-weight: 900;
      font-size: 10px;
      margin-bottom: 4px;
      border-bottom: 1px solid #000000;
      padding-bottom: 2px;
    }

    .info-box.receiver-box {
      border: 2px solid #000000;
      background: #fdfdfd;
    }
    
    .info-box.receiver-box .info-box-title {
      border-bottom: 2px solid #000000;
      font-size: 11px;
    }

    .receiver-address-large {
      font-size: 12px;
      font-weight: 800;
      line-height: 1.3;
      margin-top: 4px;
    }
    
    .barcode-qr-section {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-top: 2px solid #000000;
      border-bottom: 2px solid #000000;
      padding: 10px 0;
      margin-bottom: 10px;
      gap: 15px;
    }
    
    .barcode-area {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    
    .barcode-area img {
      max-width: 100%;
      height: 48px;
      object-fit: contain;
    }
    
    .tracking-code-text {
      font-family: 'Courier New', Courier, monospace;
      font-size: 14px;
      font-weight: 900;
      letter-spacing: 1px;
      margin-top: 4px;
    }
    
    .qr-area {
      width: 75px;
      height: 75px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 1px solid #000000;
      padding: 2px;
      background: #ffffff;
    }
    
    .qr-area img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .specs-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 10px;
      font-size: 9px;
    }
    
    .specs-table th, .specs-table td {
      border: 1px solid #000000;
      padding: 4px 6px;
      text-align: left;
    }
    
    .specs-table th {
      background: #f2f2f2;
      font-weight: 800;
      width: 35%;
    }

    .instructions-box {
      border: 1px dashed #000000;
      padding: 6px;
      font-size: 9px;
      margin-bottom: 8px;
      background: #fafafa;
    }

    .footer-text {
      text-align: center;
      font-size: 7.5px;
      font-weight: 700;
      color: #555555;
      border-top: 1px solid #000000;
      padding-top: 6px;
      margin-top: 6px;
    }
  </style>
</head>
<body>

  <div class="label-container">
    <!-- Header -->
    <div class="label-header">
      <img src="<?= BASE_URL ?>/public/assets/images/logo.png" alt="MCS Logo">
      <div class="label-title-box">
        <h2>SHIPPING LABEL</h2>
        <span>Multi Courier Solutions</span>
      </div>
    </div>

    <!-- Routing Banner -->
    <div class="routing-banner">
      <?= htmlspecialchars($shipment['origin'] ?: 'KHI') ?> TO <?= htmlspecialchars($shipment['destination'] ?: 'LHE') ?>
    </div>

    <!-- Info Blocks -->
    <div class="info-grid">
      <!-- Shipper Info -->
      <div class="info-box">
        <div class="info-box-title">Shipper details</div>
        <strong>Sender:</strong> <?= htmlspecialchars($shipment['sender_name']) ?><br>
        <strong>Phone:</strong> <?= htmlspecialchars($shipment['sender_phone']) ?><br>
        <strong>Address:</strong> <?= htmlspecialchars($shipment['sender_address']) ?>
      </div>
      
      <!-- Receiver Info -->
      <div class="info-box receiver-box">
        <div class="info-box-title">Receiver details (Deliver To)</div>
        <strong>Name:</strong> <?= htmlspecialchars($shipment['receiver_name']) ?><br>
        <strong>Phone:</strong> <?= htmlspecialchars($shipment['receiver_phone']) ?><br>
        <div class="receiver-address-large">
          <strong>Address:</strong> <?= htmlspecialchars($shipment['receiver_address']) ?>
        </div>
      </div>
    </div>

    <!-- Barcode & QR Code Section -->
    <div class="barcode-qr-section">
      <div class="barcode-area">
        <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text=<?= urlencode($shipment['tracking_id']) ?>&scale=2&rotate=N&includetext" alt="AWB Barcode">
        <div class="tracking-code-text"><?= htmlspecialchars($shipment['tracking_id']) ?></div>
      </div>
      <div class="qr-area">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($shipment['tracking_id']) ?>" alt="QR Code">
      </div>
    </div>

    <!-- Specifications Table -->
    <table class="specs-table">
      <tr>
        <th>Service Type</th>
        <td><?= htmlspecialchars($shipment['product_type']) ?> - <?= htmlspecialchars($shipment['product_subtype']) ?></td>
      </tr>
      <tr>
        <th>Weight</th>
        <td>Net: <?= htmlspecialchars($shipment['weight']) ?> kg | Dim: <?= floatval($shipment['dim_weight']) ?> kg</td>
      </tr>
      <tr>
        <th>Pieces (Pcs)</th>
        <td><?= htmlspecialchars($shipment['pieces']) ?> pcs</td>
      </tr>
      <?php if ($shipment['product_type'] === 'COD'): ?>
        <tr>
          <th>COD Amount</th>
          <td style="font-size: 11px; font-weight: 900;"><?= formatCurrency($shipment['cod_amount'], $isInternational) ?></td>
        </tr>
      <?php endif; ?>
      <tr>
        <th>Booking Date</th>
        <td><?= date('d-M-Y H:i', strtotime($shipment['created_at'])) ?></td>
      </tr>
    </table>

    <!-- Instructions Block -->
    <div class="instructions-box">
      <strong>Special Instructions:</strong><br>
      <?= nl2br(htmlspecialchars($shipment['delivery_instructions'] ?: 'No instructions provided.')) ?>
      <?php if (($shipment['booking_type'] ?? 'Normal') === 'Cut of Time'): ?>
        <div style="color:#FF0000; font-weight:bold; margin-top:4px; font-size:8px;">The Delivery will Dispatch on Next Working Day</div>
      <?php endif; ?>
    </div>

    <!-- Footer -->
    <div class="footer-text">
      Visit www.multicouriersolutions.com | Carrier Terms Apply
    </div>
  </div>

  <script>
    window.onload = function() {
      window.print();
    };
  </script>
</body>
</html>
