<?php
/**
 * Admin Shipment Edit / Update View
 */
?>

<div style="margin-bottom:2.5rem;">
  <a href="<?= ADMIN_URL ?>/shipments" style="font-weight:700; color:var(--primary-royal); font-size:0.9rem; display:inline-flex; align-items:center; gap:0.25rem; margin-bottom:0.75rem;">&larr; Back to Shipments</a>
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Manage Waybill</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Waybill: <strong style="color:var(--primary-royal);"><?= htmlspecialchars($shipment['tracking_id']) ?></strong> | Registered on: <?= date('d M Y, h:i A', strtotime($shipment['created_at'])) ?></p>
</div>

<div class="grid grid-2" style="grid-template-columns: 1.2fr 0.8fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- Left Side Control Forms -->
  <div style="display:flex; flex-direction:column; gap:2.5rem;">
    
    <!-- 1. Append Tracking Milestone Event -->
    <div class="card-glass" style="padding:2rem; border-left: 4px solid var(--accent-orange);">
      <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Update Shipment Status Milestone</h3>
      
      <form action="" method="POST" style="display:flex; flex-direction:column; gap:1.25rem;">
        <input type="hidden" name="update_status" value="1">
        
        <div class="grid grid-2" style="gap:1rem;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="status">Log Status State</label>
            <select name="status" id="status" class="form-control" required>
              <option value="booked" <?= ($shipment['current_status'] === 'booked') ? 'selected' : '' ?>>Booked / Registered</option>
              <option value="underoperation" <?= ($shipment['current_status'] === 'underoperation') ? 'selected' : '' ?>>Under Operation</option>
              <option value="picked_up" <?= ($shipment['current_status'] === 'picked_up') ? 'selected' : '' ?>>Picked Up by Rider</option>
              <option value="in_transit" <?= ($shipment['current_status'] === 'in_transit') ? 'selected' : '' ?>>In Transit (Sorted)</option>
              <option value="out_for_delivery" <?= ($shipment['current_status'] === 'out_for_delivery') ? 'selected' : '' ?>>Out For Delivery</option>
              <option value="delivered" <?= ($shipment['current_status'] === 'delivered') ? 'selected' : '' ?>>Delivered successfully</option>
            </select>
          </div>
          
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="location">Current Scan Location</label>
            <input type="text" name="location" id="location" class="form-control" value="<?= htmlspecialchars($shipment['current_location']) ?>" required placeholder="e.g. Islamabad Mega Hub">
          </div>
        </div>
        
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" for="description">Scan Event Description</label>
          <input type="text" name="description" id="description" class="form-control" required placeholder="e.g. Package arrived at distribution hub center." value="">
        </div>
        
        <button type="submit" class="btn btn-primary btn-magnetic" style="align-self:flex-start; padding:0.75rem 2rem;">Add Milestone Log &rarr;</button>
      </form>
    </div>

    <!-- 2. Edit Contact Details -->
    <div class="card-glass" style="padding:2rem;">
      <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Edit Waybill Consignee Addresses</h3>
      
      <form action="" method="POST" style="display:flex; flex-direction:column; gap:1.5rem;">
        <input type="hidden" name="edit_details" value="1">
        
        <!-- Sender info -->
        <div>
          <h4 style="font-weight:800; color:var(--primary-royal); font-size:0.95rem; margin-bottom:0.75rem; text-transform:uppercase; letter-spacing:0.02em;">Sender Details</h4>
          <div class="grid grid-2" style="gap:1rem; margin-bottom:1rem;">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="sender_name">Sender Full Name</label>
              <input type="text" name="sender_name" id="sender_name" class="form-control" value="<?= htmlspecialchars($shipment['sender_name']) ?>" required>
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="sender_phone">Sender Telephone</label>
              <input type="text" name="sender_phone" id="sender_phone" class="form-control" value="<?= htmlspecialchars($shipment['sender_phone']) ?>" required>
            </div>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="sender_address">Sender Address Details</label>
            <input type="text" name="sender_address" id="sender_address" class="form-control" value="<?= htmlspecialchars($shipment['sender_address']) ?>" required>
          </div>
        </div>

        <!-- Receiver info -->
        <div>
          <h4 style="font-weight:800; color:var(--primary-royal); font-size:0.95rem; margin-bottom:0.75rem; text-transform:uppercase; letter-spacing:0.02em;">Receiver Details</h4>
          <div class="grid grid-2" style="gap:1rem; margin-bottom:1rem;">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="receiver_name">Receiver Full Name</label>
              <input type="text" name="receiver_name" id="receiver_name" class="form-control" value="<?= htmlspecialchars($shipment['receiver_name']) ?>" required>
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="receiver_phone">Receiver Telephone</label>
              <input type="text" name="receiver_phone" id="receiver_phone" class="form-control" value="<?= htmlspecialchars($shipment['receiver_phone']) ?>" required>
            </div>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="receiver_address">Receiver Address Details</label>
            <input type="text" name="receiver_address" id="receiver_address" class="form-control" value="<?= htmlspecialchars($shipment['receiver_address']) ?>" required>
          </div>
        </div>
        
        <button type="submit" class="btn btn-outline btn-magnetic" style="align-self:flex-start; padding:0.75rem 2rem;">Save Contact Addresses</button>
      </form>
    </div>

  </div>

  <!-- Right Side Chronology Timeline logs -->
  <div class="card-glass" style="padding:2rem;">
    <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Tracking Checkpoints Log</h3>
    
    <div style="position:relative; padding-left:1.5rem;">
      <!-- vertical line -->
      <div style="position:absolute; top:8px; left:5px; height:calc(100% - 16px); width:2px; background:#CBD5E1;"></div>
      
      <?php if (!empty($logs)): ?>
        <?php foreach ($logs as $log): ?>
          <?php
            // Highlight circle
            $circleColor = 'var(--primary-sky)';
            if ($log['status'] === 'delivered') $circleColor = '#10B981';
            if ($log['status'] === 'booked') $circleColor = 'var(--primary-navy)';
          ?>
          <div style="position:relative; margin-bottom:1.5rem;">
            <!-- Circle Dot -->
            <div style="position:absolute; left:-1.85rem; top:4px; width:12px; height:12px; border-radius:50%; background-color:<?= $circleColor ?>; border:2px solid #ffffff;"></div>
            
            <!-- Event Data -->
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:700; display:block;"><?= date('d M Y, h:i A', strtotime($log['log_time'])) ?></span>
            <span style="font-weight:800; font-size:0.95rem; color:var(--primary-navy); display:block; margin-bottom:0.15rem;"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $log['status']))) ?> — <?= htmlspecialchars($log['location']) ?></span>
            <p style="font-size:0.85rem; color:var(--text-muted); line-height:1.5;"><?= htmlspecialchars($log['description']) ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="color:var(--text-muted); font-size:0.9rem;">No checkpoints scanned yet.</p>
      <?php endif; ?>
    </div>
  </div>

</div>
