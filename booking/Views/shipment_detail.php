<?php
/**
 * Booking Record Detailed View
 */
define('EXCHANGE_RATE', 280.0);
$isInternational = ($shipment['product_type'] === 'International');

function formatCurrency($value, $isInternational) {
    if ($isInternational) {
        return '$ ' . number_format($value / EXCHANGE_RATE, 2);
    } else {
        return 'Rs. ' . number_format($value);
    }
}
?>

<div style="margin-bottom:2.5rem; display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem;">
  <div>
    <a href="<?= BOOKING_URL ?>/shipments" style="font-weight:700; color:var(--primary-royal); font-size:0.9rem; display:inline-flex; align-items:center; gap:0.25rem; margin-bottom:0.75rem; text-decoration:none;">&larr; Back to Directory</a>
    <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Consignment Waybill Detailed Record</h1>
    <p style="color:var(--text-muted); font-size:0.95rem;">Waybill tracking ID: <strong style="color:var(--primary-royal); text-transform:uppercase;"><?= htmlspecialchars($shipment['tracking_id']) ?></strong> | Booked on: <?= date('d M Y, h:i A', strtotime($shipment['created_at'])) ?></p>
  </div>
  <div style="display:flex; gap:0.75rem;">
    <button onclick="window.open('<?= BOOKING_URL ?>/pdf?id=<?= urlencode($shipment['tracking_id']) ?>', '_blank');" class="btn btn-outline" style="display:inline-flex; align-items:center; gap:0.5rem; border-color:var(--primary-royal); color:var(--primary-royal);">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
      Print Booking Slip
    </button>
    <?php if (($shipment['product_type'] ?? '') === 'COD'): ?>
      <button onclick="window.open('<?= BOOKING_URL ?>/label?id=<?= urlencode($shipment['tracking_id']) ?>', '_blank');" class="btn btn-outline" style="display:inline-flex; align-items:center; gap:0.5rem; border-color:var(--primary-navy); color:var(--primary-navy);">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
        Print Shipping Label
      </button>
    <?php endif; ?>
    <?php if ($isInternational): ?>
      <a href="<?= BASE_URL ?>/public/assets/Invoices/<?= urlencode($shipment['tracking_id']) ?>_Invoice.xls" download class="btn btn-outline" style="display:inline-flex; align-items:center; gap:0.5rem; border-color:#10B981; color:#10B981; text-decoration:none;">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19.35 10.04A7.49 7.49 0 0 0 12 4C9.11 4 6.6 5.64 5.35 8.04A5.994 5.994 0 0 0 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM17 13l-5 5-5-5h3V9h4v4h3z"/></svg>
        Download Invoice
      </a>
      <a href="<?= BASE_URL ?>/public/assets/Invoices/<?= urlencode($shipment['tracking_id']) ?>_Undertaking.docx" download class="btn btn-outline" style="display:inline-flex; align-items:center; gap:0.5rem; border-color:#8B5CF6; color:#8B5CF6; text-decoration:none;">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
        Download Undertaking
      </a>
    <?php endif; ?>
    <a href="<?= BOOKING_URL ?>/dashboard" class="btn btn-primary btn-magnetic" style="display:inline-flex; align-items:center; gap:0.5rem;">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
      Book Another Consignment
    </a>
  </div>
</div>

<div class="grid grid-2" style="grid-template-columns: 1.3fr 0.7fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- LEFT COLUMN: SHIPMENT DETAILS -->
  <div style="display:flex; flex-direction:column; gap:2rem;">
    
    <!-- 1. Shipper & Receiver Details Side-by-Side -->
    <div class="grid grid-2" style="gap:1.5rem;">
      <!-- Shipper Card -->
      <div class="card-glass" style="padding:1.5rem; border-top: 4px solid var(--primary-royal);">
        <h3 style="font-size:1.05rem; font-weight:800; color:var(--primary-navy); margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" style="color:var(--primary-royal);"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
          Shipper (Sender) Info
        </h3>
        <table style="width:100%; font-size:0.85rem; border-collapse:collapse;">
          <tr style="border-bottom:1px solid #F1F5F9;"><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted); width:35%;">Full Name:</td><td style="padding:0.5rem 0; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['sender_name']) ?></td></tr>
          <tr style="border-bottom:1px solid #F1F5F9;"><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted);">Telephone:</td><td style="padding:0.5rem 0; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['sender_phone']) ?></td></tr>
          <tr style="border-bottom:1px solid #F1F5F9;"><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted);">CNIC:</td><td style="padding:0.5rem 0; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['sender_cnic'] ?: 'N/A') ?></td></tr>
          <tr style="border-bottom:1px solid #F1F5F9;"><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted);">Origin:</td><td style="padding:0.5rem 0; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['origin'] ?: 'N/A') ?></td></tr>
          <tr style="border-bottom:1px solid #F1F5F9;"><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted);">Email:</td><td style="padding:0.5rem 0; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['sender_email'] ?: 'N/A') ?></td></tr>
          <tr><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted); vertical-align:top;">Address:</td><td style="padding:0.5rem 0; font-weight:700; color:var(--primary-navy); line-height:1.4;"><?= htmlspecialchars($shipment['sender_address']) ?></td></tr>
        </table>
      </div>
      
      <!-- Receiver Card -->
      <div class="card-glass" style="padding:1.5rem; border-top: 4px solid var(--primary-sky);">
        <h3 style="font-size:1.05rem; font-weight:800; color:var(--primary-navy); margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" style="color:var(--primary-sky);"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
          Receiver (Consignee) Info
        </h3>
        <table style="width:100%; font-size:0.85rem; border-collapse:collapse;">
          <tr style="border-bottom:1px solid #F1F5F9;"><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted); width:35%;">Full Name:</td><td style="padding:0.5rem 0; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['receiver_name']) ?></td></tr>
          <tr style="border-bottom:1px solid #F1F5F9;"><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted);">Telephone:</td><td style="padding:0.5rem 0; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['receiver_phone']) ?></td></tr>
          <tr style="border-bottom:1px solid #F1F5F9;"><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted);">CNIC:</td><td style="padding:0.5rem 0; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['receiver_cnic'] ?: 'N/A') ?></td></tr>
          <tr style="border-bottom:1px solid #F1F5F9;"><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted);">Destination:</td><td style="padding:0.5rem 0; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['destination'] ?: 'N/A') ?></td></tr>
          <tr style="border-bottom:1px solid #F1F5F9;"><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted);">Email:</td><td style="padding:0.5rem 0; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['receiver_email'] ?: 'N/A') ?></td></tr>
          <tr><td style="padding:0.5rem 0; font-weight:700; color:var(--text-muted); vertical-align:top;">Address:</td><td style="padding:0.5rem 0; font-weight:700; color:var(--primary-navy); line-height:1.4;"><?= htmlspecialchars($shipment['receiver_address']) ?></td></tr>
        </table>
      </div>
    </div>

    <!-- 2. Package Specifications & Service Details -->
    <div class="card-glass" style="padding:1.75rem;">
      <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Package & Material Specification</h3>
      
      <div class="grid grid-4" style="gap:1rem; margin-bottom:1.25rem;">
        <div style="background:#F8FAFC; padding:0.75rem; border-radius:var(--radius-sm); border:1px solid #E2E8F0; text-align:center;">
          <span style="font-size:0.75rem; font-weight:700; color:var(--text-muted); display:block; margin-bottom:0.25rem; text-transform:uppercase;">Contents Category</span>
          <strong style="color:var(--primary-navy); font-size:0.9rem;"><?= htmlspecialchars($shipment['contents_items'] ?: 'N/A') ?></strong>
        </div>
        
        <div style="background:#F8FAFC; padding:0.75rem; border-radius:var(--radius-sm); border:1px solid #E2E8F0; text-align:center;">
          <span style="font-size:0.75rem; font-weight:700; color:var(--text-muted); display:block; margin-bottom:0.25rem; text-transform:uppercase;">Declared Value</span>
          <strong style="color:var(--primary-royal); font-size:0.9rem;"><?= formatCurrency($shipment['contents_value'], $isInternational) ?></strong>
        </div>
        
        <div style="background:#F8FAFC; padding:0.75rem; border-radius:var(--radius-sm); border:1px solid #E2E8F0; text-align:center;">
          <span style="font-size:0.75rem; font-weight:700; color:var(--text-muted); display:block; margin-bottom:0.25rem; text-transform:uppercase;">Net Weight</span>
          <strong style="color:var(--primary-navy); font-size:0.9rem;"><?= htmlspecialchars($shipment['weight']) ?> kg</strong>
        </div>
        
        <div style="background:#F8FAFC; padding:0.75rem; border-radius:var(--radius-sm); border:1px solid #E2E8F0; text-align:center;">
          <span style="font-size:0.75rem; font-weight:700; color:var(--text-muted); display:block; margin-bottom:0.25rem; text-transform:uppercase;">Total Pieces</span>
          <strong style="color:var(--primary-navy); font-size:0.9rem;"><?= htmlspecialchars($shipment['pieces']) ?> pcs</strong>
        </div>
      </div>

      <div class="grid grid-5" style="gap:1rem; margin-bottom:1.25rem; grid-template-columns: repeat(5, 1fr);">
        <div style="background:#F8FAFC; padding:0.75rem; border-radius:var(--radius-sm); border:1px solid #E2E8F0; text-align:center;">
          <span style="font-size:0.75rem; font-weight:700; color:var(--text-muted); display:block; margin-bottom:0.25rem; text-transform:uppercase;">Dimensions (LxWxH)</span>
          <strong style="color:var(--primary-navy); font-size:0.85rem;"><?= floatval($shipment['length']) ?> &times; <?= floatval($shipment['width']) ?> &times; <?= floatval($shipment['height']) ?> cm</strong>
        </div>
        
        <div style="background:#F8FAFC; padding:0.75rem; border-radius:var(--radius-sm); border:1px solid #E2E8F0; text-align:center;">
          <span style="font-size:0.75rem; font-weight:700; color:var(--text-muted); display:block; margin-bottom:0.25rem; text-transform:uppercase;">Dimensional Weight</span>
          <strong style="color:var(--primary-navy); font-size:0.85rem;"><?= floatval($shipment['dim_weight']) ?> kg</strong>
        </div>
        
        <div style="background:#F8FAFC; padding:0.75rem; border-radius:var(--radius-sm); border:1px solid #E2E8F0; text-align:center;">
          <span style="font-size:0.75rem; font-weight:700; color:var(--text-muted); display:block; margin-bottom:0.25rem; text-transform:uppercase;">Flyer Number</span>
          <strong style="color:var(--primary-navy); font-size:0.85rem;"><?= htmlspecialchars($shipment['flyer_number'] ?: 'None') ?></strong>
        </div>

        <div style="background:#F8FAFC; padding:0.75rem; border-radius:var(--radius-sm); border:1px solid #E2E8F0; text-align:center;">
          <span style="font-size:0.75rem; font-weight:700; color:var(--text-muted); display:block; margin-bottom:0.25rem; text-transform:uppercase;">Booking Attached?</span>
          <strong style="color:<?= (($shipment['booking_attached'] ?? 'Yes') === 'Yes') ? '#10B981' : '#F59E0B' ?>; font-size:0.85rem;"><?= htmlspecialchars($shipment['booking_attached'] ?? 'Yes') ?></strong>
        </div>

        <div style="background:#F8FAFC; padding:0.75rem; border-radius:var(--radius-sm); border:1px solid #E2E8F0; text-align:center;">
          <span style="font-size:0.75rem; font-weight:700; color:var(--text-muted); display:block; margin-bottom:0.25rem; text-transform:uppercase;">Booking Type</span>
          <strong style="color:var(--primary-royal); font-size:0.85rem;"><?= htmlspecialchars($shipment['booking_type'] ?? 'Normal') ?></strong>
        </div>
      </div>

      <?php if ($shipment['product_type'] === 'COD'): ?>
        <div style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:var(--radius-sm); padding:0.75rem; margin-bottom:1.25rem; font-size:0.85rem; font-weight:700; color:#1E40AF; display:flex; justify-content:space-between; align-items:center;">
          <span>COD Collectable Amount:</span>
          <span style="font-size:1.15rem; font-weight:800; color:var(--primary-royal);"><?= formatCurrency($shipment['cod_amount'], $isInternational) ?></span>
        </div>
      <?php endif; ?>

      <?php if (!empty($shipment['delivery_partner'])): ?>
        <div style="background:#F0FDF4; border:1px solid #BBF7D0; border-radius:var(--radius-sm); padding:0.75rem; margin-bottom:1.25rem; font-size:0.85rem; font-weight:700; color:#166534; display:flex; justify-content:space-between; align-items:center;">
          <span>Delivery Partner: <strong style="color:var(--primary-navy);"><?= htmlspecialchars($shipment['delivery_partner']) ?></strong></span>
          <span>Partner Tracking Number: <strong style="color:var(--primary-royal);"><?= htmlspecialchars($shipment['partner_tracking_number'] ?: 'N/A') ?></strong></span>
        </div>
      <?php endif; ?>

      <!-- International Shipment Commodities list -->
      <?php if ($shipment['product_type'] === 'International'): ?>
        <div style="margin-bottom:1.25rem;">
          <span style="font-size:0.75rem; font-weight:800; color:var(--primary-navy); display:block; margin-bottom:0.5rem; text-transform:uppercase; letter-spacing:0.02em;">International Invoice & Items (<?= htmlspecialchars($shipment['invoice_type'] ?? 'N/A') ?>)</span>
          <div class="table-wrapper" style="box-shadow:none; border-radius:var(--radius-sm); margin-bottom:0; border:1px solid var(--border-color); overflow-x:auto;">
            <table style="width:100%; font-size:0.85rem; border-collapse:collapse;">
              <thead>
                <tr style="background:#F8FAFC; border-bottom:1px solid var(--border-color); font-weight:700; color:var(--primary-navy);">
                  <th style="padding:0.5rem 0.75rem;">Commodity Description</th>
                  <th style="padding:0.5rem 0.75rem;">HS Code</th>
                  <th style="padding:0.5rem 0.75rem; text-align:center;">Qty</th>
                  <th style="padding:0.5rem 0.75rem; text-align:right;">Unit Value</th>
                  <th style="padding:0.5rem 0.75rem; text-align:right;">Total Value</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  $intlItems = json_decode($shipment['international_items'] ?? '[]', true) ?: [];
                  if (!empty($intlItems)):
                    foreach ($intlItems as $item):
                ?>
                  <tr style="border-bottom:1px solid #F1F5F9;">
                    <td style="padding:0.5rem 0.75rem; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($item['description']) ?></td>
                    <td style="padding:0.5rem 0.75rem; font-family:monospace; font-weight:700; color:var(--text-muted);"><?= htmlspecialchars($item['hs_code']) ?></td>
                    <td style="padding:0.5rem 0.75rem; text-align:center; font-weight:700;"><?= intval($item['qty']) ?></td>
                    <td style="padding:0.5rem 0.75rem; text-align:right; font-weight:700; color:var(--text-muted);"><?= formatCurrency($item['unit_value'], $isInternational) ?></td>
                    <td style="padding:0.5rem 0.75rem; text-align:right; font-weight:800; color:var(--primary-royal);"><?= formatCurrency($item['total_value'], $isInternational) ?></td>
                  </tr>
                <?php
                    endforeach;
                  else:
                ?>
                  <tr>
                    <td colspan="5" style="text-align:center; color:var(--text-muted); padding:1rem 0;">No items declared.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif; ?>

      <!-- Dynamic Multiple Packaging List -->
      <div style="margin-bottom:1.25rem;">
        <span style="font-size:0.75rem; font-weight:800; color:var(--primary-navy); display:block; margin-bottom:0.5rem; text-transform:uppercase; letter-spacing:0.02em;">Selected Packaging Materials</span>
        <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:var(--radius-sm); padding:0.75rem;">
          <?php
            $materials = json_decode($shipment['packaging_materials'] ?? '[]', true) ?: [];
            if (!empty($materials)):
          ?>
            <div style="display:flex; flex-direction:column; gap:0.4rem;">
              <?php foreach ($materials as $m): ?>
                <div style="display:flex; justify-content:space-between; font-size:0.85rem; font-weight:600; color:var(--primary-navy); border-bottom:1px solid #F1F5F9; padding-bottom:0.25rem;">
                  <span><?= htmlspecialchars($m['name']) ?> (Qty: <?= intval($m['qty']) ?>)</span>
                  <strong style="color:var(--primary-royal);"><?= formatCurrency($m['total'], $isInternational) ?></strong>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <span style="font-size:0.82rem; color:var(--text-muted); font-weight:600;">No custom packaging materials added.</span>
          <?php endif; ?>
        </div>
      </div>

      <div style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:var(--radius-sm); padding:1rem;">
        <span style="font-size:0.8rem; font-weight:800; color:#B45309; display:block; margin-bottom:0.35rem; text-transform:uppercase;">Special Delivery Instructions</span>
        <p style="font-size:0.85rem; color:#78350F; font-weight:600; line-height:1.5; margin:0;">
          <?= htmlspecialchars($shipment['delivery_instructions'] ?: 'No special handling instructions specified.') ?>
        </p>
      </div>
    </div>

  </div>
  
  <!-- RIGHT COLUMN: BILLING & STATUS TIMELINE -->
  <div style="display:flex; flex-direction:column; gap:2rem;">
    
    <!-- 1. Billing Charges Reconciliations -->
    <div class="card-glass" style="padding:1.75rem; border:1px solid rgba(47,128,237,0.25); background:#ffffff;">
      <h3 style="font-size:1.1rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Billing Reconciliations</h3>
      
      <?php
        // Re-calculate the billing items based on base_cost and total_cost saved
        $tax = intval($shipment['tax']);
        $total = intval($shipment['total_cost']);
        $addons = intval($shipment['box_charge']) + intval($shipment['cellophane_charge']) + intval($shipment['flyer_charge']);
        $insurance = intval($shipment['insurance_charge'] ?? 0);
        $fuel = intval($shipment['fuel_charge'] ?? 0);
        
        $custom_charges = json_decode($shipment['custom_charges'] ?? '[]', true) ?: [];
        $custom_total = 0;
        foreach ($custom_charges as $cc) {
            $custom_total += intval($cc['amount'] ?? 0);
        }
        
        // Retrieve base service charges
        $base = intval($shipment['base_cost']) - $addons - $fuel - $custom_total;
        if ($base < 0) $base = 0;
      ?>
      <div style="display:flex; flex-direction:column; gap:0.75rem; font-weight:700; font-size:0.9rem;">
        <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
          <span>Service Type:</span>
          <span style="color:var(--primary-navy); font-weight:800; text-transform:uppercase;"><?= htmlspecialchars($shipment['product_type']) ?></span>
        </div>
        <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
          <span>Base Charges:</span>
          <span><?= formatCurrency($base, $isInternational) ?></span>
        </div>
        <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
          <span>Add-on Materials:</span>
          <span><?= formatCurrency($addons, $isInternational) ?></span>
        </div>
        <?php foreach ($custom_charges as $cc): ?>
          <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
            <span><?= htmlspecialchars($cc['name']) ?>:</span>
            <span><?= formatCurrency(intval($cc['amount']), $isInternational) ?></span>
          </div>
        <?php endforeach; ?>
        <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
          <span>Fuel Charges:</span>
          <span><?= formatCurrency($fuel, $isInternational) ?></span>
        </div>
        <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
          <span>Insurance (<?= ($shipment['insurance_covered'] == 1 && $shipment['insurance_type']) ? htmlspecialchars($shipment['insurance_type']) : (($shipment['insurance_covered'] == 1) ? 'Yes' : 'No') ?>):</span>
          <span><?= formatCurrency($insurance, $isInternational) ?></span>
        </div>
        
        <div style="border-top:1px solid var(--border-color); padding-top:0.5rem; display:flex; justify-content:space-between; color:var(--primary-navy);">
          <span>GST Tax (16%):</span>
          <span><?= formatCurrency($tax, $isInternational) ?></span>
        </div>
        
        <div style="border-top:2px solid var(--primary-royal); padding-top:0.75rem; font-size:1.3rem; color:var(--primary-royal); display:flex; justify-content:space-between;">
          <span>Grand Total:</span>
          <span><?= formatCurrency($total, $isInternational) ?></span>
        </div>
      </div>
      
      <div style="border-top:1px solid var(--border-color); margin-top:1.5rem; padding-top:1rem; font-size:0.8rem; font-weight:700; color:var(--text-muted);">
        <div style="display:flex; justify-content:space-between; margin-bottom:0.4rem;">
          <span>Account No:</span>
          <span style="font-family:monospace; color:var(--primary-navy);"><?= htmlspecialchars($shipment['account_no']) ?></span>
        </div>
        <div style="display:flex; justify-content:space-between;">
          <span>Customer Type:</span>
          <span style="color:var(--primary-navy); text-transform:uppercase;"><?= htmlspecialchars($shipment['customer_type']) ?></span>
        </div>
      </div>
    </div>

    <!-- 2. Consignment Handover Scans / Timeline Logs -->
    <div class="card-glass" style="padding:1.5rem;">
      <h3 style="font-size:1.1rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Tracking Checkpoints Log</h3>
      
      <div style="position:relative; padding-left:1.5rem; margin-top:0.5rem;">
        <!-- vertical line -->
        <div style="position:absolute; top:8px; left:5px; height:calc(100% - 16px); width:2px; background:#CBD5E1;"></div>
        
        <?php if (!empty($logs)): ?>
          <?php foreach ($logs as $log): ?>
            <?php
              // Highlight circle color
              $circleColor = 'var(--primary-sky)';
              if ($log['status'] === 'delivered') $circleColor = '#10B981';
              if ($log['status'] === 'booked') $circleColor = 'var(--primary-navy)';
            ?>
            <div style="position:relative; margin-bottom:1.5rem;">
              <!-- Circle Dot -->
              <div style="position:absolute; left:-1.85rem; top:4px; width:12px; height:12px; border-radius:50%; background-color:<?= $circleColor ?>; border:2px solid #ffffff;"></div>
              
              <!-- Event Data -->
              <span style="font-size:0.72rem; color:var(--text-muted); font-weight:800; display:block;"><?= date('d M Y, h:i A', strtotime($log['log_time'])) ?></span>
              <span style="font-weight:800; font-size:0.9rem; color:var(--primary-navy); display:block; margin-bottom:0.15rem;"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $log['status']))) ?> — <?= htmlspecialchars($log['location']) ?></span>
              <p style="font-size:0.8rem; color:var(--text-muted); line-height:1.45; margin:0;"><?= htmlspecialchars($log['description']) ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p style="color:var(--text-muted); font-size:0.85rem;">No scans or history recorded yet.</p>
        <?php endif; ?>
      </div>
    </div>

  </div>

</div>
