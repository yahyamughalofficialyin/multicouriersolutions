<?php
/**
 * Operations Manifests & Transit Route Manager
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Operation Outbound Manifests</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Track rider manifests and inter-city courier routes, update transit stops, and monitor live tracking updates.</p>
</div>

<div class="grid grid-2" style="grid-template-columns: 1fr 1fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- Left Column: Manifests Directory -->
  <div class="card-glass" style="padding:1.75rem;">
    <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Outbound Manifests</h3>
    <p style="color:var(--text-muted); font-size:0.85rem; margin-bottom:1.5rem;">List of outbound rider deliveries and courier routes generated in Operations.</p>

    <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0;">
      <table style="width:100%; font-size:0.85rem; border-collapse:collapse; text-align:left;">
        <thead>
          <tr style="border-bottom:1.5px solid var(--border-color); font-weight:700; color:var(--primary-navy);">
            <th style="padding:0.65rem 0.25rem;">Manifest ID</th>
            <th style="padding:0.65rem 0.25rem;">Type</th>
            <th style="padding:0.65rem 0.25rem;">Assigned To</th>
            <th style="padding:0.65rem 0.25rem; text-align:center;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($manifests)): ?>
            <?php foreach ($manifests as $man): ?>
              <?php 
                $badgeBg = ($man['type'] === 'rider') ? '#E0F2FE' : '#E0E7FF';
                $badgeColor = ($man['type'] === 'rider') ? '#0369A1' : '#4F46E5';
              ?>
              <tr style="border-bottom:1px solid var(--border-color);">
                <td style="font-weight:800; color:var(--primary-royal); padding:0.8rem 0.25rem;"><?= htmlspecialchars($man['manifest_no']) ?></td>
                <td style="padding:0.8rem 0.25rem;">
                  <span style="background-color:<?= $badgeBg ?>; color:<?= $badgeColor ?>; padding:0.25rem 0.6rem; border-radius:30px; font-size:0.7rem; font-weight:800; text-transform:uppercase;">
                    <?= htmlspecialchars($man['type']) ?>
                  </span>
                </td>
                <td style="padding:0.8rem 0.25rem; font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($man['assigned_to']) ?></td>
                <td style="padding:0.8rem 0.25rem; text-align:center;">
                  <a href="<?= OPERATION_URL ?>/operation_manifests?no=<?= htmlspecialchars($man['manifest_no']) ?>" class="btn btn-outline" style="padding:0.35rem 0.75rem; font-size:0.75rem; font-weight:700; border-radius:var(--radius-sm);">Manage</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" style="text-align:center; color:var(--text-muted); padding:2rem 0;">No outbound operation manifests found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right Column: Selected Manifest Details & Route Manager -->
  <div class="card-glass" style="padding:2rem;">
    <?php if ($selectedManifest): ?>
      
      <!-- Manifest Information -->
      <div style="border-bottom:1px solid var(--border-color); padding-bottom:1rem; margin-bottom:1.5rem;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.3rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;"><?= htmlspecialchars($selectedManifest['manifest_no']) ?></h3>
          <span style="background:#E2E8F0; color:#1E293B; padding:0.25rem 0.75rem; border-radius:30px; font-size:0.75rem; font-weight:800; text-transform:uppercase;">
            <?= htmlspecialchars($selectedManifest['status']) ?>
          </span>
        </div>
        <div style="font-size:0.88rem; color:var(--text-muted); font-weight:600; margin-top:0.25rem;">
          Assignment: <strong style="color:var(--primary-navy);"><?= htmlspecialchars($selectedManifest['assigned_to']) ?></strong> 
          (<?= htmlspecialchars(ucfirst($selectedManifest['type'])) ?> Delivery)
        </div>
      </div>

      <!-- Bookings List -->
      <div style="margin-bottom:2rem;">
        <h4 style="font-size:1rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem;">Included Bookings (<?= count($manifestShipments) ?>)</h4>
        
        <div class="table-wrapper" style="box-shadow:none; border-radius:0; max-height:220px; overflow-y:auto; border:1px solid var(--border-color);">
          <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.8rem;">
            <thead>
              <tr style="border-bottom:1.5px solid var(--border-color); font-weight:700; color:var(--primary-navy); background:#F8FAFC;">
                <th style="padding:0.4rem;">Waybill</th>
                <th style="padding:0.4rem;">Receiver Info</th>
                <th style="padding:0.4rem;">Weight</th>
                <th style="padding:0.4rem; text-align:center;">Tracking Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($manifestShipments as $s): ?>
                <tr style="border-bottom:1px solid var(--border-color);">
                  <td style="font-weight:800; color:var(--primary-navy); padding:0.5rem 0.4rem;"><?= htmlspecialchars($s['tracking_id']) ?></td>
                  <td style="padding:0.5rem 0.4rem;">
                    <div style="font-weight:700;"><?= htmlspecialchars($s['receiver_name']) ?></div>
                    <div style="font-size:0.7rem; color:var(--text-muted);">📍 <?= htmlspecialchars($s['destination']) ?></div>
                  </td>
                  <td style="padding:0.5rem 0.4rem; font-weight:700;"><?= number_format($s['weight'], 2) ?> KG</td>
                  <td style="padding:0.5rem 0.4rem; text-align:center; font-weight:800; color:var(--primary-royal);">
                    <?= htmlspecialchars(strwords(str_replace('_', ' ', $s['current_status']))) ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Route stop manager (Transit manifest type only) -->
      <?php if ($selectedManifest['type'] === 'transit'): ?>
        <div style="border-top:1px dashed var(--border-color); padding-top:1.5rem;">
          <h4 style="font-size:1rem; font-weight:800; color:var(--primary-navy); margin-bottom:1rem;">Transit Stops & Routes Manager</h4>
          
          <form action="<?= OPERATION_URL ?>/operation_manifests/save_routes" method="POST" style="margin-bottom:1.5rem;">
            <input type="hidden" name="manifest_no" value="<?= htmlspecialchars($selectedManifest['manifest_no']) ?>">
            
            <div style="display:flex; flex-direction:column; gap:0.85rem; margin-bottom:1.25rem;">
              <?php foreach ($transitRoutes as $index => $route): ?>
                <div style="display:flex; align-items:center; justify-content:space-between; background:#F8FAFC; padding:0.75rem 1rem; border-radius:var(--radius-sm); border:1px solid var(--border-color);">
                  <div style="display:flex; align-items:center; gap:0.75rem; flex:1;">
                    <span style="width:22px; height:22px; border-radius:50%; background:var(--primary-royal); color:#ffffff; display:inline-flex; align-items:center; justify-content:center; font-size:0.75rem; font-weight:800;">
                      <?= $index + 1 ?>
                    </span>
                    
                    <?php if ($route['status'] === 'reached'): ?>
                      <span style="font-weight:700; color:var(--primary-navy); font-size:0.88rem; text-transform:uppercase;">
                        <?= htmlspecialchars($route['city_name']) ?>
                      </span>
                    <?php else: ?>
                      <input type="text" name="rename_cities[<?= $route['id'] ?>]" value="<?= htmlspecialchars($route['city_name']) ?>" 
                             class="form-control" style="width:170px; height:32px; font-size:0.8rem; font-weight:700; text-transform:uppercase; padding:0.25rem 0.5rem;" required>
                    <?php endif; ?>
                  </div>
                  
                  <div style="display:flex; align-items:center; gap:0.5rem;">
                    <?php if ($route['status'] === 'reached'): ?>
                      <span style="font-size:0.78rem; color:#16A34A; font-weight:700; display:inline-flex; align-items:center; gap:0.25rem;">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        Reached
                      </span>
                    <?php else: ?>
                      <a href="<?= OPERATION_URL ?>/operation_manifests/reach?id=<?= $route['id'] ?>&no=<?= $selectedManifest['manifest_no'] ?>" 
                         class="btn btn-outline" style="color:white; background:#10B981; border-color:#10B981; padding:0.25rem 0.5rem; font-size:0.75rem; font-weight:700; text-decoration:none; border-radius:var(--radius-sm);">
                        Reach Stop
                      </a>
                      <label style="display:inline-flex; align-items:center; gap:0.25rem; font-size:0.78rem; color:#EF4444; font-weight:700; cursor:pointer; margin-left:0.5rem;">
                        <input type="checkbox" name="delete_ids[]" value="<?= $route['id'] ?>" style="accent-color:#EF4444; width:14px; height:14px; cursor:pointer;">
                        Remove
                      </label>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Add new stop row -->
            <div style="background:#EEF2F6; padding:1rem; border-radius:var(--radius-sm); border:1px solid #CBD5E1; margin-bottom:1.5rem;">
              <label class="form-label" style="font-weight:700; font-size:0.8rem; margin-bottom:0.4rem; display:block;">Add Outbound Route Stop</label>
              <div style="display:flex; gap:0.5rem;">
                <input type="text" name="new_city" class="form-control" placeholder="Transit City (e.g. MULTAN)" style="text-transform:uppercase; font-weight:700;">
              </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; font-weight:800; font-size:0.9rem; padding:0.7rem;">
              Save Route Modifications
            </button>
          </form>
        </div>
      <?php endif; ?>

    <?php else: ?>
      <div style="text-align:center; padding:5rem 2rem; color:var(--text-muted);">
        <svg viewBox="0 0 24 24" width="48" height="48" fill="currentColor" style="opacity:0.3; margin-bottom:1rem;"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
        <p style="font-size:1.05rem; font-weight:700;">No Manifest Selected</p>
        <p style="font-size:0.85rem;">Select any outbound manifest from the left directory to track route updates, manage stops, and verify bookings.</p>
      </div>
    <?php endif; ?>
  </div>

</div>

<?php
// Small helpers
function strwords($str) {
    return ucwords(str_replace('_', ' ', $str));
}
?>
