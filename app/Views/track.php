<?php
/**
 * Track View
 * Multi Courier Solutions PHP MVC
 */

$statusStep = 1;
$widthPercent = 0;

if (isset($shipment) && $shipment) {
    $status = $shipment['current_status'];
    if ($status === 'booked' || $status === 'underoperation' || $status === 'arrived_at_origin') { $statusStep = 1; $widthPercent = 0; }
    elseif ($status === 'picked_up') { $statusStep = 2; $widthPercent = 25; }
    elseif ($status === 'in_transit') { $statusStep = 3; $widthPercent = 50; }
    elseif ($status === 'out_for_delivery') { $statusStep = 4; $widthPercent = 75; }
    elseif ($status === 'delivered') { $statusStep = 5; $widthPercent = 100; }
}
?>

<main>
  <section class="mesh-bg" style="padding: 6rem 0 4rem 0;">
    <div class="container" style="max-width: 750px; text-align: center;">
      <span class="badge badge-yellow">Live Tracking</span>
      <h1 style="font-size: 2.75rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 1rem; letter-spacing: -0.02em;">
        Where is your <span class="text-gradient">Shipment?</span>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 2.5rem;">
        Enter your unique Multi Courier Solutions tracking key below to view detailed regional scan events and status metrics.
      </p>

      <!-- Centered glass tracking card -->
      <div class="card-glass" style="padding: 2rem; box-shadow: var(--shadow-lg); text-align: left;">
        <form action="<?= BASE_URL ?>/track" method="GET" style="display:flex; flex-direction:column; gap:1.25rem;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="tracking-id-input">Tracking ID / Waybill Number</label>
            <div style="display:flex; gap:0.5rem;">
              <input type="text" name="id" id="tracking-id-input" class="form-control" placeholder="e.g. MCS-5829103-PK" value="<?= isset($tracking_id) ? htmlspecialchars($tracking_id) : '' ?>" required style="text-transform:uppercase;">
              <button type="submit" class="btn btn-primary btn-magnetic" style="padding:0 2rem;">Track</button>
            </div>
          </div>
          <div style="font-size:0.85rem; color:var(--text-muted);">
            💡 Tip: Enter <code style="font-weight:700; color:var(--primary-royal);">MCS-5829103-PK</code> to view the seeded active database tracking history example.
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- TRACKING RESULTS CONTAINER -->
  <?php if (isset($tracking_id) && $tracking_id !== ''): ?>
    <section id="tracking-results-panel" style="padding-top: 0;">
      <div class="container" style="max-width: 750px;">
        <div class="card-glass" style="padding: 2.5rem;">
          
          <?php if ($shipment): ?>
            <!-- Header stats -->
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border-color); padding-bottom:1.25rem; flex-wrap:wrap; gap:1rem;">
              <div>
                <span style="font-size:0.85rem; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Tracking Status</span>
                <h3 style="font-size:1.35rem; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($shipment['tracking_id']) ?></h3>
              </div>
              <span class="badge badge-primary" style="margin-bottom:0; padding: 0.5rem 1rem;">Live Sync Active</span>
            </div>

            <!-- Horizontal checkpoint bar -->
            <div class="track-progress-bar">
              <div class="track-progress-fill" style="width: <?= $widthPercent ?>%;"></div>
              
              <div class="track-progress-step <?= ($statusStep >= 1) ? (($statusStep == 1) ? 'active' : 'completed') : '' ?>">
                <div class="track-node">1</div>
                <div class="track-label">Pending</div>
              </div>
              <div class="track-progress-step <?= ($statusStep >= 2) ? (($statusStep == 2) ? 'active' : 'completed') : '' ?>">
                <div class="track-node">2</div>
                <div class="track-label">Picked Up</div>
              </div>
              <div class="track-progress-step <?= ($statusStep >= 3) ? (($statusStep == 3) ? 'active' : 'completed') : '' ?>">
                <div class="track-node">3</div>
                <div class="track-label">In Transit</div>
              </div>
              <div class="track-progress-step <?= ($statusStep >= 4) ? (($statusStep == 4) ? 'active' : 'completed') : '' ?>">
                <div class="track-node">4</div>
                <div class="track-label">Out for Delivery</div>
              </div>
              <div class="track-progress-step <?= ($statusStep >= 5) ? (($statusStep == 5) ? 'active' : 'completed') : '' ?>">
                <div class="track-node">5</div>
                <div class="track-label">Delivered</div>
              </div>
            </div>

            <!-- Vertical event progress list -->
            <h4 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem;">Scan Chronology</h4>
            
            <div class="tracking-timeline">
              <!-- Set timeline line height based on progress -->
              <div class="timeline-progress-line" style="height: <?= (($statusStep - 1) / 4) * 100 ?>%;"></div>

              <?php foreach ($logs as $index => $log): ?>
                <?php 
                  $class = ($index === 0) ? 'current' : 'completed'; 
                  $log_time = strtotime($log['log_time']);
                  $formatted_time = date('h:i A', $log_time);
                  $formatted_date = date('M d, Y', $log_time);
                ?>
                <div class="timeline-step <?= $class ?>">
                  <div class="timeline-node"></div>
                  <div class="timeline-content">
                    <div class="timeline-meta">
                      <span><?= htmlspecialchars($log['location']) ?></span>
                      <span><?= $formatted_date ?> at <?= $formatted_time ?></span>
                    </div>
                    <h5 class="timeline-title">
                      <?php 
                        $statusText = $log['status'];
                        if ($statusText === 'booked') echo 'Shipment Booked';
                        elseif ($statusText === 'underoperation') echo 'Pending';
                        elseif ($statusText === 'arrived_at_origin') echo 'Arrived in Origin';
                        elseif ($statusText === 'picked_up') echo 'Picked Up';
                        elseif ($statusText === 'in_transit') echo 'In Transit';
                        elseif ($statusText === 'out_for_delivery') echo 'Out for Delivery';
                        elseif ($statusText === 'delivered') echo 'Delivered';
                        else echo htmlspecialchars(ucwords(str_replace('_', ' ', $statusText)));
                      ?>
                    </h5>
                    <p class="timeline-desc"><?= htmlspecialchars($log['description']) ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- PROOF OF DELIVERY PANEL -->
            <?php if ($shipment['current_status'] === 'delivered'): ?>
              <div id="pod-container" style="border-top:1px dashed var(--border-color); margin-top:2.5rem; padding-top:2rem;">
                <h4 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem;">Proof of Delivery (POD)</h4>
                <div class="grid grid-2" style="background:var(--bg-light-gray); padding:1.5rem; border-radius:var(--radius-sm); gap:1.5rem;">
                  <div>
                    <p style="font-size:0.9rem; color:var(--text-muted); margin-bottom:0.25rem;">Received By:</p>
                    <p style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($shipment['receiver_name']) ?></p>
                    <p style="font-size:0.9rem; color:var(--text-muted); margin-top:1rem; margin-bottom:0.25rem;">Delivery Address:</p>
                    <p style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($shipment['receiver_address']) ?></p>
                  </div>
                  <div style="display:flex; flex-direction:column; justify-content:center;">
                    <p style="font-size:0.9rem; color:var(--text-muted); margin-bottom:0.5rem;">Digital Signature Status:</p>
                    <!-- Digital Mock Signature -->
                    <div style="border:1px solid #CBD5E1; background:#ffffff; border-radius:var(--radius-sm); padding:1rem; height:80px; display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden;">
                      <span style="font-family:'Courier New', monospace; font-size:1.5rem; font-style:italic; font-weight:bold; color:var(--primary-navy); opacity:0.65;"><?= htmlspecialchars($shipment['receiver_name']) ?></span>
                      <div style="position:absolute; top:2px; right:5px; font-size:0.7rem; color:#10B981; font-weight:bold;">VERIFIED</div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endif; ?>

          <?php else: ?>
            <!-- Error panel if tracking code not found in database -->
            <div style="text-align: center; padding: 2rem;">
              <div style="width: 60px; height: 60px; border-radius: 50%; background: #FEE2E2; color: #EF4444; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto; font-size: 1.5rem; font-weight: bold;">✕</div>
              <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--primary-navy); margin-bottom: 0.5rem;">Waybill Not Found</h3>
              <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; max-width: 450px; margin: 0 auto;">
                We could not locate tracking waybill <strong><?= htmlspecialchars($tracking_id) ?></strong> in our system database logs. Please verify correct spelling.
              </p>
            </div>
          <?php endif; ?>

        </div>
      </div>
    </section>
  <?php endif; ?>
</main>
