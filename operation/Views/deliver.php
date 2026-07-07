<?php
/**
 * Operations Needs to Deliver View
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Needs to Deliver Directory</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Review shipments that are currently picked up/attached, assign them to riders for last-mile delivery, and print dispatch sheets.</p>
</div>

<div class="grid grid-2" style="grid-template-columns: 1.15fr 0.85fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- Left Column: Pending Checklists & History Manifests -->
  <div style="display:flex; flex-direction:column; gap:2rem;">
    
    <!-- 1. Pending Deliver checklist -->
    <div class="card-glass" style="padding:1.75rem; border-left:4px solid var(--primary-royal);">
      <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">Pending Rider Delivery Assignment</h3>
      <p style="color:var(--text-muted); font-size:0.85rem; margin-bottom:1.5rem;">You have <strong style="color:var(--primary-royal);"><?= count($shipments) ?></strong> bookings waiting to be dispatched for delivery to receivers.</p>
      
      <?php if (!empty($shipments)): ?>
        <form action="<?= OPERATION_URL ?>/deliver/create_manifest" method="POST" id="rm-deliver-form">
          <div style="margin-bottom: 0.75rem; display:flex; justify-content: space-between; align-items:center;">
            <label style="font-weight: 700; font-size: 0.85rem; color: var(--primary-navy); display: flex; align-items:center; gap: 0.4rem; cursor:pointer; user-select:none;">
              <input type="checkbox" id="select-all-deliver" style="transform: scale(1.1); cursor:pointer;"> Select All
            </label>
            <span style="font-size:0.8rem; color:var(--text-muted); font-weight:700;"><span id="selected-count-deliver" style="color:var(--primary-royal);">0</span> Selected</span>
          </div>
          
          <div style="max-height: 280px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 0.5rem; margin-bottom: 1.5rem; background: #ffffff; display:flex; flex-direction:column; gap:0.35rem;">
            <?php foreach ($shipments as $s): ?>
              <div style="display:flex; align-items:center; gap: 0.75rem; padding: 0.65rem 0.5rem; border-bottom: 1px solid #F1F5F9; font-size: 0.85rem; transition: background 0.15s;" class="deliver-item-row">
                <input type="checkbox" name="shipment_ids[]" value="<?= $s['id'] ?>" class="deliver-checkbox" style="transform: scale(1.15); cursor:pointer;" onchange="updateSelectedCount();">
                <div style="flex:1; cursor:pointer;" onclick="toggleRowCheckbox(this);">
                  <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-weight: 800; color: var(--primary-royal); text-transform: uppercase;"><?= htmlspecialchars($s['tracking_id']) ?></span>
                    <span style="background:#E0F2FE; color:#0369A1; padding:0.15rem 0.4rem; border-radius:5px; font-size:0.7rem; font-weight:700;">Account: <?= htmlspecialchars($s['account_no']) ?></span>
                  </div>
                  <div style="font-weight:700; color:var(--primary-navy); margin-top:0.25rem;">
                    Receiver: <?= htmlspecialchars($s['receiver_name']) ?> (<?= htmlspecialchars($s['receiver_phone']) ?>)
                  </div>
                  <div style="color:var(--text-muted); font-size:0.75rem; margin-top:0.15rem; font-weight:600; line-height:1.4;">
                    Delivery Address: <?= htmlspecialchars($s['receiver_address']) ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          
          <!-- Assignment Selector -->
          <div class="form-group" style="margin-bottom:1.25rem;">
            <label class="form-label" for="rider_id" style="font-weight:700; color:var(--primary-navy);">Assign To Rider (Operation: for deliver)</label>
            <select name="rider_id" id="rider_id" class="form-control" required style="font-weight:700; color:var(--primary-navy);">
              <option value="">-- Choose Active Rider --</option>
              <?php foreach ($riders as $rider): ?>
                <option value="<?= $rider['id'] ?>"><?= htmlspecialchars($rider['name']) ?> (Phone: <?= htmlspecialchars($rider['phone']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <button type="submit" class="btn btn-primary" style="width:100%;">Generate Rider Manifest & Assign</button>
        </form>
      <?php else: ?>
        <button type="button" class="btn btn-outline" style="width:100%; border-color:#CBD5E1; color:#94A3B8;" disabled>No bookings pending delivery</button>
      <?php endif; ?>
    </div>

    <!-- 2. History deliver rider manifests -->
    <div class="card-glass" style="padding:1.75rem;">
      <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">History Delivery Rider Manifests</h3>
      
      <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0;">
        <table style="width:100%; font-size:0.85rem; border-collapse:collapse; text-align:left;">
          <thead>
            <tr style="border-bottom:1.5px solid var(--border-color); font-weight:700; color:var(--primary-navy);">
              <th style="padding:0.5rem 0.25rem;">Manifest ID</th>
              <th style="padding:0.5rem 0.25rem;">Assigned Rider</th>
              <th style="padding:0.5rem 0.25rem; text-align:center;">Parcels</th>
              <th style="padding:0.5rem 0.25rem;">Date / Time</th>
              <th style="padding:0.5rem 0.25rem; text-align:center;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($manifests)): ?>
              <?php foreach ($manifests as $man): ?>
                <tr style="border-bottom:1px solid var(--border-color);">
                  <td style="font-weight:800; color:var(--primary-royal); padding:0.65rem 0.25rem;"><?= htmlspecialchars($man['rider_manifest_no']) ?></td>
                  <td style="padding:0.65rem 0.25rem; font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($man['rider_name']) ?></td>
                  <td style="padding:0.65rem 0.25rem; text-align:center; font-weight:700; color:var(--primary-royal);"><?= htmlspecialchars($man['parcel_count']) ?></td>
                  <td style="font-size:0.8rem; color:var(--text-muted); padding:0.65rem 0.25rem; font-weight:600;"><?= date('d M, h:i A', strtotime($man['created_at'])) ?></td>
                  <td style="padding:0.65rem 0.25rem; text-align:center;">
                    <a href="<?= OPERATION_URL ?>/deliver?rm_no=<?= htmlspecialchars($man['rider_manifest_no']) ?>" class="btn btn-outline" style="padding:0.3rem 0.6rem; font-size:0.75rem; border-radius:var(--radius-sm);">View</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" style="text-align:center; color:var(--text-muted); padding:1.5rem 0;">No rider delivery manifests generated yet.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <!-- Right Column: Details View -->
  <div class="card-glass" style="padding:2rem;">
    <?php if ($selectedManifest): ?>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.75rem;">
        <div>
          <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.25rem;">
            <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:0;"><?= htmlspecialchars($selectedManifest['rider_manifest_no']) ?></h3>
            <span style="background-color:#E0F2FE; color:#0369A1; padding:0.2rem 0.6rem; border-radius:30px; font-size:0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:0.02em;">
              <?= htmlspecialchars($selectedManifest['operation_type']) ?> manifest
            </span>
          </div>
          <span style="font-size:0.8rem; color:var(--text-muted); font-weight:600;">Assigned on: <?= date('d M Y, h:i A', strtotime($selectedManifest['created_at'])) ?></span>
        </div>
        
        <button onclick="printRiderManifest();" class="btn btn-outline" style="padding:0.5rem 1rem; border-color:#2F80ED; color:var(--primary-royal); display:inline-flex; align-items:center; gap:0.25rem;">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
          Print Sheet
        </button>
      </div>

      <div style="margin-bottom:1.5rem; padding:1rem; background:#F8FAFC; border-radius:var(--radius-sm); border:1px solid var(--border-color); font-size:0.85rem;">
        <div style="margin-bottom:0.4rem; color:var(--text-muted); font-weight:600;">Assigned Rider Name: <strong style="color:var(--primary-navy);"><?= htmlspecialchars($selectedManifest['rider_name']) ?></strong></div>
        <div style="color:var(--text-muted); font-weight:600;">Rider Contact Phone: <strong style="color:var(--primary-navy);"><?= htmlspecialchars($selectedManifest['rider_phone']) ?></strong></div>
      </div>

      <!-- Printable area wrapper -->
      <div id="rm-print-area">
        <div style="text-align:center; margin-bottom:2rem; display:none;" class="print-header-rm">
          <h2>MULTI COURIER SOLUTIONS</h2>
          <h4>RIDER DELIVERY HANDOVER MANIFEST - <?= htmlspecialchars($selectedManifest['rider_manifest_no']) ?></h4>
          <p>Assigned Rider: <?= htmlspecialchars($selectedManifest['rider_name']) ?> | Contact: <?= htmlspecialchars($selectedManifest['rider_phone']) ?></p>
          <p>Date Generated: <?= date('d M Y, h:i A', strtotime($selectedManifest['created_at'])) ?></p>
        </div>

        <div class="table-wrapper" style="box-shadow:none; border-radius:0;">
          <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.85rem;">
            <thead>
              <tr style="border-bottom:1.5px solid #000000;">
                <th style="padding:0.5rem;">Waybill No</th>
                <th style="padding:0.5rem;">Receiver Name & Phone</th>
                <th style="padding:0.5rem;">Delivery Address</th>
                <th style="padding:0.5rem; text-align:center;">Signature</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($manifestShipments as $s): ?>
                <tr style="border-bottom:1px solid #CBD5E1;">
                  <td style="font-weight:800; color:var(--primary-navy); padding:0.5rem;"><?= htmlspecialchars($s['tracking_id']) ?></td>
                  <td style="padding:0.5rem; font-weight:700;">
                    <div><?= htmlspecialchars($s['receiver_name']) ?></div>
                    <div style="font-size:0.75rem; color:var(--text-muted);"><?= htmlspecialchars($s['receiver_phone']) ?></div>
                  </td>
                  <td style="padding:0.5rem; font-weight:600; font-size:0.8rem;"><?= htmlspecialchars($s['receiver_address']) ?></td>
                  <td style="padding:0.5rem; text-align:center; color:#94A3B8;">_________________</td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div style="display:flex; justify-content:space-between; margin-top:4rem;" class="print-signatures-row">
          <div style="text-align:center; width:200px; border-top:1px solid #000000; padding-top:0.5rem; font-weight:bold; font-size:0.9rem;">
            Dispatched By (Operations)
          </div>
          <div style="text-align:center; width:200px; border-top:1px solid #000000; padding-top:0.5rem; font-weight:bold; font-size:0.9rem;">
            Rider Signature (<?= htmlspecialchars($selectedManifest['rider_name']) ?>)
          </div>
        </div>
      </div>

    <?php else: ?>
      <div style="text-align:center; padding:5rem 2rem; color:var(--text-muted);">
        <svg viewBox="0 0 24 24" width="48" height="48" fill="currentColor" style="opacity:0.3; margin-bottom:1rem;"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
        <p style="font-size:1.05rem; font-weight:700;">No Manifest Selected</p>
        <p style="font-size:0.85rem;">Click view on any history manifest item on the left to examine details or print handover layouts.</p>
      </div>
    <?php endif; ?>
  </div>

</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const selectAllCheckbox = document.getElementById('select-all-deliver');
    if (selectAllCheckbox) {
      selectAllCheckbox.addEventListener('change', (e) => {
        const checkboxes = document.querySelectorAll('.deliver-checkbox');
        checkboxes.forEach(cb => {
          cb.checked = e.target.checked;
          cb.closest('.deliver-item-row').style.background = e.target.checked ? 'rgba(47, 128, 237, 0.05)' : '';
        });
        updateSelectedCount();
      });
    }
  });

  function toggleRowCheckbox(el) {
    const row = el.closest('.deliver-item-row');
    const checkbox = row.querySelector('.deliver-checkbox');
    checkbox.checked = !checkbox.checked;
    row.style.background = checkbox.checked ? 'rgba(47, 128, 237, 0.05)' : '';
    
    // Sync select-all state
    const all = document.querySelectorAll('.deliver-checkbox');
    const checked = document.querySelectorAll('.deliver-checkbox:checked');
    const selectAll = document.getElementById('select-all-deliver');
    if (selectAll) {
      selectAll.checked = (all.length === checked.length);
    }
    
    updateSelectedCount();
  }

  function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.deliver-checkbox');
    const checkedCount = document.querySelectorAll('.deliver-checkbox:checked').length;
    const badge = document.getElementById('selected-count-deliver');
    if (badge) badge.textContent = checkedCount;
    
    checkboxes.forEach(cb => {
      cb.closest('.deliver-item-row').style.background = cb.checked ? 'rgba(47, 128, 237, 0.05)' : '';
    });
  }

  function printRiderManifest() {
    const printContents = document.getElementById('rm-print-area').innerHTML;
    
    const style = `
      <style>
        body { font-family: sans-serif; padding: 2rem; }
        .table-wrapper { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        table { width: 100%; border: 1px solid #CBD5E1; border-collapse: collapse; }
        th, td { padding: 10px 14px; border: 1px solid #CBD5E1; text-align: left; }
        th { background: #F8FAFC; font-weight: bold; }
        .print-header-rm { display: block !important; }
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
