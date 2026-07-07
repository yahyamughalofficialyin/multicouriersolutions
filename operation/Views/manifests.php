<?php
/**
 * Operations Handovers Manifests View
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Handovers Booking Manifests</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Monitor daily manifests dispatched from booking desks with status <strong style="color:var(--accent-orange);">underoperation</strong>.</p>
</div>

<div class="grid grid-2" style="grid-template-columns: 1fr 1fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- Left Column: Manifest Directory -->
  <div class="card-glass" style="padding:1.75rem;">
    <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Active Handovers Manifests</h3>
    <p style="color:var(--text-muted); font-size:0.85rem; margin-bottom:1.5rem;">These manifests are currently in sorting/operation phase.</p>

    <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0;">
      <table style="width:100%; font-size:0.85rem; border-collapse:collapse; text-align:left;">
        <thead>
          <tr style="border-bottom:1.5px solid var(--border-color); font-weight:700; color:var(--primary-navy);">
            <th style="padding:0.5rem 0.25rem;">Manifest ID</th>
            <th style="padding:0.5rem 0.25rem;">Created By</th>
            <th style="padding:0.5rem 0.25rem;">Created Date</th>
            <th style="padding:0.5rem 0.25rem; text-align:center;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($manifests)): ?>
            <?php foreach ($manifests as $man): ?>
              <tr style="border-bottom:1px solid var(--border-color);">
                <td style="font-weight:800; color:var(--primary-royal); padding:0.65rem 0.25rem;"><?= htmlspecialchars($man['manifest_no']) ?></td>
                <td style="padding:0.65rem 0.25rem; font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($man['employee_name']) ?></td>
                <td style="font-size:0.8rem; color:var(--text-muted); padding:0.65rem 0.25rem; font-weight:600;"><?= date('d M Y, h:i A', strtotime($man['created_at'])) ?></td>
                <td style="padding:0.65rem 0.25rem; text-align:center;">
                  <a href="<?= OPERATION_URL ?>/manifests?no=<?= htmlspecialchars($man['manifest_no']) ?>" class="btn btn-outline" style="padding:0.3rem 0.6rem; font-size:0.75rem; border-radius:var(--radius-sm);">View Details</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" style="text-align:center; color:var(--text-muted); padding:2rem 0;">No active booking manifests with status 'underoperation' found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right Column: Selected Manifest Details -->
  <div class="card-glass" style="padding:2rem;">
    <?php if ($selectedManifest): ?>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.75rem;">
        <div>
          <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.25rem;">
            <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:0;"><?= htmlspecialchars($selectedManifest['manifest_no']) ?></h3>
            <span style="background-color:#FEF3C7; color:#D97706; padding:0.2rem 0.6rem; border-radius:30px; font-size:0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:0.02em;">
              <?= htmlspecialchars($selectedManifest['status']) ?>
            </span>
          </div>
          <span style="font-size:0.8rem; color:var(--text-muted); font-weight:600;">Generated: <?= date('d M Y, h:i A', strtotime($selectedManifest['created_at'])) ?></span>
        </div>
        
        <div style="display:flex; gap:0.5rem; align-items:center;">
          <button onclick="printBookingManifest();" class="btn btn-outline" style="padding:0.5rem 1rem; border-color:#2F80ED; color:var(--primary-royal); display:inline-flex; align-items:center; gap:0.25rem;">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
            Print Sheet
          </button>
          
          <form action="<?= OPERATION_URL ?>/manifests/arrive" method="POST" style="margin:0;">
            <input type="hidden" name="manifest_no" value="<?= htmlspecialchars($selectedManifest['manifest_no']) ?>">
            <button type="submit" class="btn btn-primary" style="background:#10B981; border-color:#10B981; padding:0.5rem 1rem; display:inline-flex; align-items:center; gap:0.25rem;">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
              Mark Arrived at Origin
            </button>
          </form>
        </div>
      </div>

      <!-- Printable area wrapper -->
      <div id="booking-manifest-print-area">
        <div style="text-align:center; margin-bottom:2rem; display:none;" class="print-header-bm">
          <h2>MULTI COURIER SOLUTIONS</h2>
          <h4>BOOKING DESK HANDOVER MANIFEST - <?= htmlspecialchars($selectedManifest['manifest_no']) ?></h4>
          <p>Status: Under Operation | Date Generated: <?= date('d M Y, h:i A', strtotime($selectedManifest['created_at'])) ?></p>
        </div>

        <div style="margin-bottom:1.5rem; font-size:0.85rem; line-height:1.6; color:var(--primary-navy);">
          <div style="font-weight:700;">Total Shipments: <span style="color:var(--primary-royal);"><?= count($manifestShipments) ?></span></div>
          <div style="font-weight:700;">Weight sum: 
            <span>
              <?php 
                $total_w = 0;
                foreach ($manifestShipments as $s) { $total_w += $s['weight']; }
                echo number_format($total_w, 2) . ' kg';
              ?>
            </span>
          </div>
        </div>

        <div class="table-wrapper" style="box-shadow:none; border-radius:0;">
          <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.82rem;">
            <thead>
              <tr style="border-bottom:1.5px solid #000000; font-weight:bold;">
                <th style="padding:0.4rem;">Waybill</th>
                <th style="padding:0.4rem;">Shipper / Account</th>
                <th style="padding:0.4rem;">Receiver Info</th>
                <th style="padding:0.4rem; text-align:center;">Attached</th>
                <th style="padding:0.4rem; text-align:right;">Charges</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($manifestShipments as $s): ?>
                <tr style="border-bottom:1px solid #E2E8F0;">
                  <td style="font-weight:800; color:var(--primary-navy); padding:0.5rem 0.4rem;"><?= htmlspecialchars($s['tracking_id']) ?></td>
                  <td style="padding:0.5rem 0.4rem;">
                    <div style="font-weight:700;"><?= htmlspecialchars($s['sender_name']) ?></div>
                    <div style="font-size:0.7rem; color:var(--text-muted);">Acc: <?= htmlspecialchars($s['account_no']) ?></div>
                  </td>
                  <td style="padding:0.5rem 0.4rem;">
                    <div style="font-weight:700;"><?= htmlspecialchars($s['receiver_name']) ?> (<?= htmlspecialchars($s['receiver_phone']) ?>)</div>
                    <div style="font-size:0.7rem; color:var(--text-muted);"><?= htmlspecialchars($s['receiver_address']) ?></div>
                  </td>
                  <td style="padding:0.5rem 0.4rem; text-align:center; font-weight:700;">
                    <?php if ($s['booking_attached'] === 'Yes'): ?>
                      <span style="color:#16A34A;">Yes</span>
                    <?php else: ?>
                      <span style="color:#D97706;">No</span>
                    <?php endif; ?>
                  </td>
                  <td style="padding:0.5rem 0.4rem; text-align:right; font-weight:800; color:var(--primary-royal);">
                    <?php if ($s['product_type'] === 'International'): ?>
                      $ <?= number_format($s['total_cost'] / 280.0, 2) ?>
                    <?php else: ?>
                      Rs. <?= number_format($s['total_cost']) ?>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div style="display:flex; justify-content:space-between; margin-top:4rem;" class="print-signatures-row">
          <div style="text-align:center; width:200px; border-top:1px solid #000000; padding-top:0.5rem; font-weight:bold; font-size:0.9rem;">
            Prepared By (Booking)
          </div>
          <div style="text-align:center; width:200px; border-top:1px solid #000000; padding-top:0.5rem; font-weight:bold; font-size:0.9rem;">
            Received By (Operations)
          </div>
        </div>
      </div>

    <?php else: ?>
      <div style="text-align:center; padding:5rem 2rem; color:var(--text-muted);">
        <svg viewBox="0 0 24 24" width="48" height="48" fill="currentColor" style="opacity:0.3; margin-bottom:1rem;"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
        <p style="font-size:1.05rem; font-weight:700;">No Manifest Selected</p>
        <p style="font-size:0.85rem;">Select any booking manifest from the active handovers list on the left to review packages and cost metrics.</p>
      </div>
    <?php endif; ?>
  </div>

</div>

<script>
  function printBookingManifest() {
    const printContents = document.getElementById('booking-manifest-print-area').innerHTML;
    
    const style = `
      <style>
        body { font-family: sans-serif; padding: 2rem; }
        .table-wrapper { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        table { width: 100%; border: 1px solid #CBD5E1; border-collapse: collapse; }
        th, td { padding: 8px 12px; border: 1px solid #CBD5E1; text-align: left; }
        th { background: #F8FAFC; font-weight: bold; }
        .print-header-bm { display: block !important; }
        .print-signatures-row { display: flex !important; justify-content: space-between; margin-top: 6rem; }
      </style>
    `;
    
    const win = window.open('', '_blank');
    win.document.write(style + printContents);
    win.document.close();
    win.focus();
    setTimeout(() => {
      win.print();
      win.close();
    }, 500);
  }
</script>
