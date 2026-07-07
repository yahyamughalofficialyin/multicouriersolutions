<?php
/**
 * Admin Dashboard Home View
 */
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
  <div>
    <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Dashboard Overview</h1>
    <p style="color:var(--text-muted); font-size:0.95rem;">Real-time analytics monitor for Multi Courier Solutions terminal points.</p>
  </div>
</div>

<!-- Metrics Summary Grid -->
<div class="metrics-grid">
  <!-- Card 1: COD Volume -->
  <div class="metric-card" style="border-left: 4px solid var(--primary-royal);">
    <div class="metric-card-title">Logistics Volume (COD)</div>
    <div class="metric-card-value">Rs. <?= number_format($stats['volume']) ?></div>
  </div>
  
  <!-- Card 2: Total Waybills -->
  <div class="metric-card" style="border-left: 4px solid var(--primary-navy);">
    <div class="metric-card-title">Total Waybills</div>
    <div class="metric-card-value"><?= number_format($stats['total']) ?></div>
  </div>
  
  <!-- Card 3: In Transit -->
  <div class="metric-card" style="border-left: 4px solid var(--primary-sky);">
    <div class="metric-card-title">Active (Transit/Dispatched)</div>
    <div class="metric-card-value"><?= number_format($stats['in_transit'] + $stats['out_for_delivery']) ?></div>
  </div>

  <!-- Card 4: Delivered -->
  <div class="metric-card" style="border-left: 4px solid #10B981;">
    <div class="metric-card-title">Completed (Delivered)</div>
    <div class="metric-card-value"><?= number_format($stats['delivered']) ?></div>
  </div>
</div>

<div class="grid grid-2" style="grid-template-columns: 2fr 1fr; gap:2rem; align-items:flex-start;">
  <!-- Left Side: Recent Waybills List -->
  <div class="card-glass" style="padding:1.75rem;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.75rem;">
      <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy);">Recent Shipments</h3>
      <a href="<?= ADMIN_URL ?>/shipments" style="font-size:0.85rem; font-weight:700; color:var(--primary-royal);">View All &rarr;</a>
    </div>
    
    <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0;">
      <table>
        <thead>
          <tr>
            <th>Waybill ID</th>
            <th>Recipient</th>
            <th>Destination</th>
            <th>Status</th>
            <th>Total Cost</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($recentShipments)): ?>
            <?php foreach ($recentShipments as $shipment): ?>
              <?php
                // Status badge logic
                $badge = 'badge-primary';
                if ($shipment['current_status'] === 'delivered') $badge = 'badge-primary" style="background:#DEF7EC; color:#03543F;';
                if ($shipment['current_status'] === 'underoperation') $badge = 'badge-primary" style="background:#FEF3C7; color:#D97706;';
                if ($shipment['current_status'] === 'out_for_delivery') $badge = 'badge-primary" style="background:#FEF3C7; color:#D97706;';
                if ($shipment['current_status'] === 'booked') $badge = 'badge-primary" style="background:#E0F2FE; color:#0369A1;';
              ?>
              <tr>
                <td style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($shipment['tracking_id']) ?></td>
                <td><?= htmlspecialchars($shipment['receiver_name']) ?></td>
                <td><?= htmlspecialchars($shipment['current_location']) ?></td>
                <td><span class="badge <?= $badge ?>"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $shipment['current_status']))) ?></span></td>
                <td style="font-weight:700;">Rs. <?= number_format($shipment['total_cost']) ?></td>
                <td>
                  <a href="<?= ADMIN_URL ?>/shipment/edit?id=<?= $shipment['id'] ?>" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.8rem;">Manage</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" style="text-align:center; color:var(--text-muted); padding:2rem 0;">No shipments generated yet.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right Side: HR & Support Portal Quick Links -->
  <div style="display:flex; flex-direction:column; gap:2rem;">
    <!-- Careers Portal card -->
    <div class="card-glass" style="padding:1.5rem; border-left:4px solid var(--accent-orange);">
      <h4 style="font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Careers & Jobs</h4>
      <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:1rem;">Manage active vacancies and applicant CV files.</p>
      <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-color); padding-top:0.75rem;">
        <span style="font-size:0.9rem; font-weight:700; color:var(--text-dark);"><?= number_format($stats['applications']) ?> Applications</span>
        <a href="<?= ADMIN_URL ?>/applications" class="btn btn-primary" style="padding:0.4rem 0.8rem; font-size:0.8rem;">Review</a>
      </div>
    </div>

    <!-- Support Inquiries card -->
    <div class="card-glass" style="padding:1.5rem; border-left:4px solid var(--accent-yellow);">
      <h4 style="font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Customer inquiries</h4>
      <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:1rem;">Track messages submitted from the contact panel.</p>
      <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-color); padding-top:0.75rem;">
        <span style="font-size:0.9rem; font-weight:700; color:var(--text-dark);"><?= number_format($stats['inquiries']) ?> Inquiries</span>
        <span style="font-size:0.8rem; font-weight:700; color:#10B981;">● Online</span>
      </div>
    </div>
  </div>
</div>
