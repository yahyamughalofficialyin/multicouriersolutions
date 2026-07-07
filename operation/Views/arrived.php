<?php
/**
 * Arrived in Origin Dashboard & Re-Manifesting Console
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Arrived in Origin Dashboard</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Review individual bookings scanned at the origin warehouse terminal and group them into outbound manifests.</p>
</div>

<form action="<?= OPERATION_URL ?>/arrived/remanifest" method="POST" id="remanifest-form">
  <div class="grid grid-2" style="grid-template-columns: 1.3fr 0.7fr; gap:2.5rem; align-items:flex-start;">
    
    <!-- Left Column: Individual Bookings Table -->
    <div class="card-glass" style="padding:1.75rem;">
      <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Arrived Shipments List</h3>
      <p style="color:var(--text-muted); font-size:0.85rem; margin-bottom:1.5rem;">Select shipments to manifest. You can group local deliveries together for Rider assignment, or inter-city shipments for Transit routing.</p>
      
      <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0; overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.85rem;" id="arrived-shipments-table">
          <thead>
            <tr style="border-bottom:1.5px solid var(--border-color); font-weight:700; color:var(--primary-navy);">
              <th style="padding:0.75rem 0.5rem; width:40px; text-align:center;">
                <input type="checkbox" id="select-all-shipments" style="width:16px; height:16px; accent-color:var(--primary-royal); cursor:pointer;">
              </th>
              <th style="padding:0.75rem 0.5rem;">Waybill</th>
              <th style="padding:0.75rem 0.5rem;">Shipper / Origin</th>
              <th style="padding:0.75rem 0.5rem;">Receiver / Destination</th>
              <th style="padding:0.75rem 0.5rem;">Weight</th>
              <th style="padding:0.75rem 0.5rem;">Handovers Manifest</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($shipments)): ?>
              <?php foreach ($shipments as $s): ?>
                <tr style="border-bottom:1px solid var(--border-color);" class="shipment-row">
                  <td style="padding:0.85rem 0.5rem; text-align:center;">
                    <input type="checkbox" name="shipment_ids[]" value="<?= $s['id'] ?>" 
                           data-origin="<?= htmlspecialchars(strtoupper(trim($s['origin'] ?? ''))) ?>" 
                           data-destination="<?= htmlspecialchars(strtoupper(trim($s['destination'] ?? ''))) ?>"
                           class="shipment-checkbox" style="width:16px; height:16px; accent-color:var(--primary-royal); cursor:pointer;">
                  </td>
                  <td style="font-weight:800; color:var(--primary-royal); padding:0.85rem 0.5rem; text-transform:uppercase;">
                    <?= htmlspecialchars($s['tracking_id']) ?>
                  </td>
                  <td style="padding:0.85rem 0.5rem;">
                    <div style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars(strtoupper($s['sender_name'])) ?></div>
                    <div style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">📍 <?= htmlspecialchars(strtoupper($s['origin'])) ?></div>
                  </td>
                  <td style="padding:0.85rem 0.5rem;">
                    <div style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars(strtoupper($s['receiver_name'])) ?></div>
                    <div style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">🏁 <?= htmlspecialchars(strtoupper($s['destination'])) ?></div>
                  </td>
                  <td style="padding:0.85rem 0.5rem; font-weight:700; color:var(--primary-navy);">
                    <?= number_format($s['weight'], 2) ?> KG
                  </td>
                  <td style="padding:0.85rem 0.5rem; font-weight:800; color:var(--text-muted); font-size:0.8rem; text-transform:uppercase;">
                    <?= htmlspecialchars($s['manifest_no'] ?? 'N/A') ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" style="text-align:center; color:var(--text-muted); padding:3rem 0;">
                  <svg viewBox="0 0 24 24" width="36" height="36" fill="currentColor" style="opacity:0.3; margin-bottom:0.75rem;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                  <div style="font-weight:700;">No arrived shipments found</div>
                  <div style="font-size:0.8rem; margin-top:0.25rem;">Shipments must be marked as 'Arrived at Origin' from Handovers Manifests first.</div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Right Column: Manifesting Assignment Console -->
    <div style="display:flex; flex-direction:column; gap:2rem;">
      
      <!-- Routing Console Panel -->
      <div class="card-glass" style="padding:1.75rem; border:1px solid rgba(47,128,237,0.25); background:#ffffff;">
        <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Outbound Assignment</h3>
        
        <!-- Validation Warning Alerts -->
        <div id="validation-warning" class="alert-flash-error" style="display:block; margin-bottom:1.5rem; padding:0.75rem; font-size:0.8rem;">
          <span>⚠️ Please select at least one booking to assign.</span>
        </div>
        
        <!-- Assignment Options Form Fields (Hidden by default until validated selection) -->
        <div id="assignment-controls" style="display:none; flex-direction:column; gap:1.25rem;">
          
          <input type="hidden" name="assignment_type" id="assignment_type_input" value="">

          <!-- 1. Direct Rider Selector (Same City Mode) -->
          <div id="rider-assignment-group" style="display:none;">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="rider_id" style="font-weight:700;">Select Rider for Local Delivery</label>
              <select name="rider_id" id="rider_id" class="form-control" style="font-weight:700;">
                <option value="">-- Choose Rider --</option>
                <?php foreach ($riders as $r): ?>
                  <option value="<?= $r['id'] ?>"><?= htmlspecialchars(strtoupper($r['name'])) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div style="font-size:0.8rem; color:#16A34A; font-weight:700; margin-top:0.5rem; display:flex; align-items:center; gap:0.25rem;">
              <span>✓ Same origin & destination detected. Direct Rider Assignment workflow active.</span>
            </div>
          </div>

          <!-- 2. Transit / Courier Selector (Inter-City Mode) -->
          <div id="transit-assignment-group" style="display:none; flex-direction:column; gap:1.25rem;">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="transit_courier" style="font-weight:700;">Transit Courier / Network Name</label>
              <input type="text" name="transit_courier" id="transit_courier" class="form-control" placeholder="e.g. TCS ROAD TRANSPORT, PIA CARGO" style="text-transform:uppercase; font-weight:700;">
            </div>
            
            <div style="font-size:0.8rem; color:var(--primary-royal); font-weight:700; display:flex; align-items:center; gap:0.25rem;">
              <span>ℹ Inter-city shipments detected. Courier & Transit Routing workflow active.</span>
            </div>

            <!-- Dynamic Transit Route planning block -->
            <div style="border-top:1px solid var(--border-color); padding-top:1rem;">
              <label class="form-label" style="font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem; display:block;">Transit Routing Path</label>
              
              <div id="route-stops-list" style="display:flex; flex-direction:column; gap:0.5rem; margin-bottom:0.75rem;">
                <!-- Dynamically populated route points inputs -->
              </div>
              
              <button type="button" id="btn-add-stop" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.78rem; font-weight:700; display:inline-flex; align-items:center; gap:0.25rem;">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                Add Transit Point
              </button>
            </div>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn btn-primary" id="btn-submit-remanifest" style="width:100%; font-weight:800; font-size:1rem; padding:0.8rem; margin-top:0.75rem;">
            Generate Outbound Manifest
          </button>

        </div>
      </div>
      
    </div>
  </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const selectAll = document.getElementById('select-all-shipments');
  const checkboxes = document.querySelectorAll('.shipment-checkbox');
  const warningDiv = document.getElementById('validation-warning');
  const controlsDiv = document.getElementById('assignment-controls');
  const typeInput = document.getElementById('assignment_type_input');
  
  const riderGroup = document.getElementById('rider-assignment-group');
  const transitGroup = document.getElementById('transit-assignment-group');
  
  const riderSelect = document.getElementById('rider_id');
  const courierInput = document.getElementById('transit_courier');
  
  const routeStopsList = document.getElementById('route-stops-list');
  const addStopBtn = document.getElementById('btn-add-stop');

  // Select all checkbox handler
  if (selectAll) {
    selectAll.addEventListener('change', function() {
      checkboxes.forEach(cb => cb.checked = selectAll.checked);
      validateSelection();
    });
  }

  checkboxes.forEach(cb => {
    cb.addEventListener('change', validateSelection);
  });

  // Dynamic route stops points addition
  if (addStopBtn) {
    addStopBtn.addEventListener('click', function() {
      addStopInput('');
    });
  }

  function addStopInput(val = '') {
    const div = document.createElement('div');
    div.style.display = 'flex';
    div.style.gap = '0.5rem';
    div.style.alignItems = 'center';
    
    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'route_cities[]';
    input.className = 'form-control';
    input.placeholder = 'Transit City Stop (e.g. LAHORE)';
    input.value = val.toUpperCase();
    input.required = true;
    input.style.textTransform = 'uppercase';
    input.style.fontWeight = '600';
    
    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn btn-outline';
    removeBtn.style.color = '#EF4444';
    removeBtn.style.borderColor = '#FCA5A5';
    removeBtn.style.padding = '0 0.5rem';
    removeBtn.style.fontSize = '1.1rem';
    removeBtn.innerHTML = '&times;';
    
    removeBtn.addEventListener('click', function() {
      div.remove();
    });
    
    div.appendChild(input);
    div.appendChild(removeBtn);
    routeStopsList.appendChild(div);
    input.focus();
  }

  function validateSelection() {
    const selected = Array.from(checkboxes).filter(cb => cb.checked);
    
    if (selected.length === 0) {
      warningDiv.style.display = 'block';
      warningDiv.className = 'alert-flash-error';
      warningDiv.innerHTML = '<span>⚠️ Please select at least one booking to assign.</span>';
      controlsDiv.style.display = 'none';
      return;
    }
    
    let mixedCities = false;
    let localBookings = true;
    
    const firstOrigin = selected[0].getAttribute('data-origin');
    const firstDest = selected[0].getAttribute('data-destination');
    
    // Evaluate if all selected items match city configurations
    for (let cb of selected) {
      const origin = cb.getAttribute('data-origin');
      const dest = cb.getAttribute('data-destination');
      
      const itemIsLocal = (origin === dest);
      
      if (itemIsLocal !== (firstOrigin === firstDest)) {
        mixedCities = true;
        break;
      }
      
      if (!itemIsLocal) {
        localBookings = false;
      }
    }
    
    if (mixedCities) {
      warningDiv.style.display = 'block';
      warningDiv.className = 'alert-flash-error';
      warningDiv.innerHTML = '<span>⚠️ Cannot mix local same-city and inter-city bookings in the same manifest. Select them separately.</span>';
      controlsDiv.style.display = 'none';
      return;
    }
    
    // If validation succeeds, setup form options
    warningDiv.style.display = 'none';
    controlsDiv.style.display = 'flex';
    
    if (localBookings) {
      typeInput.value = 'rider';
      riderGroup.style.display = 'block';
      riderSelect.required = true;
      
      transitGroup.style.display = 'none';
      courierInput.required = false;
      routeStopsList.innerHTML = '';
    } else {
      typeInput.value = 'transit';
      riderGroup.style.display = 'none';
      riderSelect.required = false;
      
      transitGroup.style.display = 'flex';
      courierInput.required = true;
      
      // Auto populate first transit stop with destination city if list is empty
      if (routeStopsList.children.length === 0) {
        const dests = selected.map(cb => cb.getAttribute('data-destination'));
        const uniqueDests = [...new Set(dests)];
        uniqueDests.forEach(city => addStopInput(city));
      }
    }
  }
});
</script>
