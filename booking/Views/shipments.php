<?php
/**
 * Bookings List Table View
 */
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
  <div>
    <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Bookings Directory</h1>
    <p style="color:var(--text-muted); font-size:0.95rem;">Browse and search all booked consignments registered in the system.</p>
  </div>
  <a href="<?= BOOKING_URL ?>/dashboard" class="btn btn-primary btn-magnetic" style="display:inline-flex; align-items:center; gap:0.5rem;">
    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
    New Booking
  </a>
</div>

<!-- Search Widget Card -->
<div class="card-glass" style="padding:1.25rem; margin-bottom:2rem; display:flex; gap:1rem; align-items:center;">
  <div style="position:relative; flex:1;">
    <span style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:var(--text-muted);">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
    </span>
    <input type="text" id="directory-search-input" placeholder="Search by consignment no, shipper name, telephone, or receiver..." style="width:100%; padding:0.8rem 1rem 0.8rem 2.75rem; border:1px solid var(--border-color); border-radius:var(--radius-sm); font-size:0.95rem; font-weight:600; outline:none; transition:var(--transition-fast);" onkeyup="filterDirectoryTable();">
  </div>
  <div style="font-size:0.9rem; font-weight:700; color:var(--text-muted); background:var(--bg-light-gray); padding:0.8rem 1.25rem; border-radius:var(--radius-sm); border:1px solid var(--border-color);">
    Total Records: <span id="record-count-badge" style="color:var(--primary-royal);"><?= count($shipments) ?></span>
  </div>
</div>

<!-- Bookings Table Grid -->
<div class="card-glass" style="padding:0; overflow:hidden;">
  <div style="overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.9rem;" id="directory-table">
      <thead>
        <tr style="background:var(--primary-navy); color:#ffffff; font-weight:700; border-bottom:2px solid var(--border-color);">
          <th style="padding:1.25rem 1rem;">Consignment No</th>
          <th style="padding:1.25rem 1rem;">Booking Date</th>
          <th style="padding:1.25rem 1rem;">Shipper (Sender)</th>
          <th style="padding:1.25rem 1rem;">Receiver (Consignee)</th>
          <th style="padding:1.25rem 1rem;">Service Type</th>
          <th style="padding:1.25rem 1rem;">Account No</th>
          <th style="padding:1.25rem 1rem; text-align:right;">Charges</th>
          <th style="padding:1.25rem 1rem; text-align:center;">Status</th>
          <th style="padding:1.25rem 1rem; text-align:center;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($shipments)): ?>
          <?php foreach ($shipments as $s): ?>
            <?php
              // Status color pill logic
              $statusClass = '';
              $statusBg = '#EEF2F6';
              $statusColor = '#4B5563';
              switch ($s['current_status']) {
                  case 'booked':
                      $statusBg = '#E0F2FE';
                      $statusColor = '#0369A1';
                      break;
                  case 'cancelrequest':
                      $statusBg = '#FEE2E2';
                      $statusColor = '#991B1B';
                      break;
                  case 'underoperation':
                      $statusBg = '#FEF3C7';
                      $statusColor = '#D97706';
                      break;
                  case 'picked_up':
                      $statusBg = '#FEF3C7';
                      $statusColor = '#D97706';
                      break;
                  case 'in_transit':
                      $statusBg = '#E0E7FF';
                      $statusColor = '#4F46E5';
                      break;
                  case 'out_for_delivery':
                      $statusBg = '#F3E8FF';
                      $statusColor = '#9333EA';
                      break;
                  case 'delivered':
                      $statusBg = '#D1FAE5';
                      $statusColor = '#065F46';
                      break;
              }
            ?>
            <tr style="border-bottom:1px solid var(--border-color); cursor:pointer; transition:background 0.2s;" class="table-row-hoverable" onclick="window.location.href='<?= BOOKING_URL ?>/shipment?id=<?= urlencode($s['tracking_id']) ?>';">
              <td style="padding:1.1rem 1rem; font-weight:800; color:var(--primary-royal); text-transform:uppercase; font-size:0.95rem;">
                <?= htmlspecialchars($s['tracking_id']) ?>
              </td>
              <td style="padding:1.1rem 1rem; color:var(--text-muted); font-weight:600;">
                <?= date('d M Y, H:i', strtotime($s['created_at'])) ?>
              </td>
              <td style="padding:1.1rem 1rem; font-weight:700; color:var(--primary-navy);">
                <div style="font-size:0.95rem;"><?= htmlspecialchars($s['sender_name']) ?></div>
                <div style="font-size:0.75rem; color:var(--text-muted); margin-top:0.1rem;"><?= htmlspecialchars($s['sender_phone']) ?></div>
              </td>
              <td style="padding:1.1rem 1rem; font-weight:700; color:var(--primary-navy);">
                <div style="font-size:0.95rem;"><?= htmlspecialchars($s['receiver_name']) ?></div>
                <div style="font-size:0.75rem; color:var(--text-muted); margin-top:0.1rem;"><?= htmlspecialchars($s['receiver_phone']) ?></div>
              </td>
              <td style="padding:1.1rem 1rem; font-weight:600;">
                <span style="background:#EEF2F6; color:var(--primary-navy); padding:0.25rem 0.6rem; border-radius:30px; font-size:0.75rem; font-weight:800; text-transform:uppercase; border:1px solid var(--border-color);">
                  <?= htmlspecialchars($s['product_type']) ?> - <?= htmlspecialchars($s['product_subtype']) ?>
                </span>
              </td>
              <td style="padding:1.1rem 1rem; font-weight:700; color:var(--text-muted);">
                <span style="font-family:monospace;"><?= htmlspecialchars($s['account_no']) ?></span>
                <span style="font-size:0.7rem; display:block; color:#94A3B8; font-weight:800; text-transform:uppercase; margin-top:0.15rem;"><?= htmlspecialchars($s['customer_type']) ?></span>
              </td>
              <td style="padding:1.1rem 1rem; font-weight:800; color:var(--primary-royal); text-align:right; font-size:0.95rem;">
                <?php if ($s['product_type'] === 'International'): ?>
                  $ <?= number_format($s['total_cost'] / 280.0, 2) ?>
                <?php else: ?>
                  Rs. <?= number_format($s['total_cost']) ?>
                <?php endif; ?>
              </td>
              <td style="padding:1.1rem 1rem; text-align:center;">
                <span style="display:inline-block; background-color:<?= $statusBg ?>; color:<?= $statusColor ?>; padding:0.35rem 0.85rem; border-radius:30px; font-size:0.75rem; font-weight:800; text-transform:uppercase; letter-spacing:0.02em;">
                  <?= htmlspecialchars(str_replace('_', ' ', $s['current_status'])) ?>
                </span>
              </td>
              <td style="padding:1.1rem 1rem; text-align:center;" onclick="event.stopPropagation();">
                <?php 
                  $isEligibleForCancel = (in_array($s['current_status'], ['underoperation', 'picked_up']) && empty($s['manifest_no']) && empty($s['rider_manifest_no']));
                ?>
                <div style="display:flex; gap:0.4rem; justify-content:center; align-items:center;">
                  <a href="<?= BOOKING_URL ?>/shipment?id=<?= urlencode($s['tracking_id']) ?>" class="btn btn-outline" style="padding:0.4rem 0.6rem; display:inline-flex; align-items:center; justify-content:center; border-color:var(--primary-royal); color:var(--primary-royal);" title="Details / Tracking Log">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                  </a>
                  <button type="button" onclick="window.open('<?= BOOKING_URL ?>/pdf?id=<?= urlencode($s['tracking_id']) ?>', '_blank');" class="btn btn-outline" style="padding:0.4rem 0.6rem; display:inline-flex; align-items:center; justify-content:center; border-color:var(--primary-navy); color:var(--primary-navy);" title="Print Booking Slip">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 3H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                  </button>
                  <?php if (($s['product_type'] ?? '') === 'COD'): ?>
                    <button type="button" onclick="window.open('<?= BOOKING_URL ?>/label?id=<?= urlencode($s['tracking_id']) ?>', '_blank');" class="btn btn-outline" style="padding:0.4rem 0.6rem; display:inline-flex; align-items:center; justify-content:center; border-color:#059669; color:#059669;" title="Print Shipping Label">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M17.63 5.84C17.27 5.33 16.67 5 16 5L5 5.01C3.9 5.01 3 5.9 3 7v10c0 1.1.9 1.99 2 1.99L16 19c.67 0 1.27-.33 1.63-.84L22 12l-4.37-6.16zM6.5 13c-.83 0-1.5-.67-1.5-1.5S5.67 10 6.5 10 8 10.67 8 11.5 7.33 13 6.5 13z"/></svg>
                    </button>
                  <?php endif; ?>
                  <?php if ($s['product_type'] === 'International'): ?>
                    <a href="<?= BASE_URL ?>/public/assets/Invoices/<?= urlencode($s['tracking_id']) ?>_Invoice.xls" download class="btn btn-outline" style="padding:0.4rem 0.6rem; display:inline-flex; align-items:center; justify-content:center; border-color:#10B981; color:#10B981; text-decoration:none;" title="Download Excel Invoice">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                    </a>
                  <?php endif; ?>
                  <?php if ($isEligibleForCancel): ?>
                    <button type="button" onclick="cancelShipmentRequest('<?= htmlspecialchars($s['tracking_id']) ?>')" class="btn btn-outline" style="padding:0.4rem 0.6rem; display:inline-flex; align-items:center; justify-content:center; border-color:#EF4444; color:#EF4444; background:#FFF5F5;" title="Cancel Shipment">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 2C6.47 2 2 6.47 2 12s6.47 10 10 10 10-6.47 10-10S17.53 2 12 2zm5 13.59L15.59 17 12 13.41 8.41 17 7 15.59 10.59 12 7 8.41 8.41 7 12 10.59 15.59 7 17 8.41 13.41 12 17 15.59z"/></svg>
                    </button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" style="padding:3rem; text-align:center; color:var(--text-muted); font-weight:600; font-size:1.05rem;">
              No booked consignments found in database.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<style>
  .table-row-hoverable:hover {
    background-color: rgba(47, 128, 237, 0.04);
  }
  #directory-search-input:focus {
    border-color: var(--primary-royal) !important;
    box-shadow: 0 0 0 3px rgba(47, 128, 237, 0.15);
    background-color: #ffffff;
  }
</style>

<script>
  function filterDirectoryTable() {
    const input = document.getElementById('directory-search-input');
    const filter = input.value.toUpperCase();
    const table = document.getElementById('directory-table');
    const tr = table.getElementsByTagName('tr');
    let visibleCount = 0;

    for (let i = 1; i < tr.length; i++) {
      let rowMatch = false;
      const cells = tr[i].getElementsByTagName('td');
      
      // Don't filter the empty placeholder row
      if (cells.length < 5) continue;
      
      const trackingId = cells[0].textContent || cells[0].innerText;
      const senderText = cells[2].textContent || cells[2].innerText;
      const receiverText = cells[3].textContent || cells[3].innerText;
      const serviceText = cells[4].textContent || cells[4].innerText;
      const accText = cells[5].textContent || cells[5].innerText;

      if (
        trackingId.toUpperCase().indexOf(filter) > -1 ||
        senderText.toUpperCase().indexOf(filter) > -1 ||
        receiverText.toUpperCase().indexOf(filter) > -1 ||
        serviceText.toUpperCase().indexOf(filter) > -1 ||
        accText.toUpperCase().indexOf(filter) > -1
      ) {
        rowMatch = true;
      }

      if (rowMatch) {
        tr[i].style.display = "";
        visibleCount++;
      } else {
        tr[i].style.display = "none";
      }
    }
    
    document.getElementById('record-count-badge').textContent = visibleCount;
  }

  function cancelShipmentRequest(trackingId) {
    const reason = prompt("Please enter the reason for cancellation:");
    if (reason === null) return; // user cancelled prompt
    
    const trimmedReason = reason.trim();
    if (trimmedReason === "") {
      alert("Cancellation reason is required.");
      return;
    }
    
    if (confirm("Are you sure you want to request cancellation for consignment " + trackingId + "?")) {
      document.getElementById('cancel-tracking-id').value = trackingId;
      document.getElementById('cancel-reason').value = trimmedReason;
      document.getElementById('cancel-shipment-form').submit();
    }
  }
</script>

<form id="cancel-shipment-form" action="<?= BOOKING_URL ?>/cancel" method="POST" style="display:none;">
  <input type="hidden" name="tracking_id" id="cancel-tracking-id">
  <input type="hidden" name="reason" id="cancel-reason">
</form>
