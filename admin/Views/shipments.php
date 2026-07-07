<?php
/**
 * Admin Shipments Listing View
 */
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2.5rem; flex-wrap:wrap; gap:1rem;">
  <div>
    <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Shipment Waybills</h1>
    <p style="color:var(--text-muted); font-size:0.95rem;">Review waybill registration records, print invoices, and update status checkpoint logs.</p>
  </div>
  
  <div style="position:relative; width: 300px;">
    <input type="text" id="shipment-search" placeholder="Search waybill or recipient..." style="width:100%; padding:0.65rem 1rem; border-radius:var(--radius-sm); border:1px solid var(--border-color); font-weight:600; font-size:0.9rem; outline:none; transition:var(--transition-fast);">
  </div>
</div>

<div class="card-glass" style="padding:1.75rem;">
  <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0;">
    <table>
      <thead>
        <tr>
          <th>Waybill ID</th>
          <th>Sender Name</th>
          <th>Receiver Name</th>
          <th>Destination Location</th>
          <th>Shipping Speed</th>
          <th>Total Cost</th>
          <th>Current Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="shipments-table-body">
        <?php if (!empty($shipments)): ?>
          <?php foreach ($shipments as $shipment): ?>
            <?php
              $status_label = ucwords(str_replace('_', ' ', $shipment['current_status']));
              $badge = 'badge-primary';
              if ($shipment['current_status'] === 'delivered') $badge = 'badge-primary" style="background:#DEF7EC; color:#03543F;';
              if ($shipment['current_status'] === 'underoperation') $badge = 'badge-primary" style="background:#FEF3C7; color:#D97706;';
              if ($shipment['current_status'] === 'out_for_delivery') $badge = 'badge-primary" style="background:#FEF3C7; color:#D97706;';
              if ($shipment['current_status'] === 'booked') $badge = 'badge-primary" style="background:#E0F2FE; color:#0369A1;';
            ?>
            <tr class="shipment-row">
              <td style="font-weight:700; color:var(--primary-navy);" class="search-tracking-id"><?= htmlspecialchars($shipment['tracking_id']) ?></td>
              <td class="search-sender-name"><?= htmlspecialchars($shipment['sender_name']) ?></td>
              <td class="search-receiver-name"><?= htmlspecialchars($shipment['receiver_name']) ?></td>
              <td><?= htmlspecialchars($shipment['current_location']) ?></td>
              <td style="text-transform:uppercase; font-size:0.85rem; font-weight:700; color:var(--text-muted);"><?= htmlspecialchars($shipment['speed']) ?></td>
              <td style="font-weight:800; color:var(--primary-royal);">Rs. <?= number_format($shipment['total_cost']) ?></td>
              <td><span class="badge <?= $badge ?>"><?= $status_label ?></span></td>
              <td>
                <div style="display:flex; gap:0.5rem;">
                  <a href="<?= ADMIN_URL ?>/shipment/edit?id=<?= $shipment['id'] ?>" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.8rem;">Manage</a>
                  <a href="<?= ADMIN_URL ?>/shipments?action=delete&id=<?= $shipment['id'] ?>" onclick="return confirm('Are you sure you want to delete this waybill shipment permanently?');" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.8rem; border-color:#FCA5A5; color:#EF4444;">Delete</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" style="text-align:center; color:var(--text-muted); padding:2.5rem 0;">No shipments generated yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('shipment-search');
    const rows = document.querySelectorAll('.shipment-row');
    
    if (search) {
      search.addEventListener('input', () => {
        const query = search.value.toLowerCase().trim();
        
        rows.forEach(row => {
          const trackId = row.querySelector('.search-tracking-id').textContent.toLowerCase();
          const sender = row.querySelector('.search-sender-name').textContent.toLowerCase();
          const receiver = row.querySelector('.search-receiver-name').textContent.toLowerCase();
          
          if (trackId.includes(query) || sender.includes(query) || receiver.includes(query)) {
            row.style.display = '';
          } else {
            row.style.display = 'none';
          }
        });
      });
    }
  });
</script>
