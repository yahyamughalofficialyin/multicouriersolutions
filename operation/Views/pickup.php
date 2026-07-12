<?php
/**
 * Operations Needs to Pickup View
 */

// Group shipments by booking employee's location
$groupedShipments = [];
foreach ($shipments as $s) {
    $loc = $s['employee_location'] ?: 'Unassigned Location';
    $groupedShipments[$loc][] = $s;
}
// Sort locations alphabetically, keeping Unassigned Location at the end
ksort($groupedShipments);
if (isset($groupedShipments['Unassigned Location'])) {
    $unassigned = $groupedShipments['Unassigned Location'];
    unset($groupedShipments['Unassigned Location']);
    $groupedShipments['Unassigned Location'] = $unassigned;
}
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Needs to Pickup Directory</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Review shipments that require physical pickup from the shipper's location, assign them to riders, and print manifests.</p>
</div>

<div class="grid grid-2" style="grid-template-columns: 1.15fr 0.85fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- Left Column: Pending Checklists & History Manifests -->
  <div style="display:flex; flex-direction:column; gap:2rem;">
    
    <!-- 1. Pending Pickup Checklist (Grouped by Location) -->
    <div style="display:flex; flex-direction:column; gap:1.5rem;">
      <h2 style="font-size:1.35rem; font-weight:800; color:var(--primary-navy); margin:0;">Pending Rider Pickup Assignment</h2>
      
      <?php if (!empty($shipments)): ?>
        <form action="<?= OPERATION_URL ?>/pickup/create_manifest" method="POST" id="rm-pickup-form">
          
          <div style="display:flex; flex-direction:column; gap:1.5rem; margin-bottom:1.5rem;">
            <?php foreach ($groupedShipments as $location => $locShipments): ?>
              <?php 
                $cardId = 'loc-card-' . preg_replace('/[^a-zA-Z0-9]/', '-', $location);
                $pendingCount = count($locShipments);
              ?>
              <div class="card-glass" id="<?= $cardId ?>" style="padding:1.5rem; border-left:4px solid var(--accent-orange);">
                
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; flex-wrap:wrap; gap:0.5rem;">
                  <div>
                    <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin:0;"><?= htmlspecialchars($location) ?></h3>
                    <span style="font-size:0.8rem; color:var(--text-muted); font-weight:700;">Pending Pickups: <strong style="color:var(--accent-orange);"><?= $pendingCount ?></strong></span>
                  </div>
                  
                  <!-- Local search input -->
                  <div>
                    <input type="text" placeholder="Search in table..." class="form-control table-search-input" data-target-table="<?= $cardId ?>-table" style="width:180px; height:34px; font-size:0.8rem; padding:0.25rem 0.5rem; margin:0;">
                  </div>
                </div>

                <!-- Select All local shipments checkbox -->
                <div style="margin-bottom:0.5rem; display:flex; justify-content:space-between; align-items:center;">
                  <label style="font-weight:700; font-size:0.8rem; color:var(--primary-navy); display:inline-flex; align-items:center; gap:0.35rem; cursor:pointer; user-select:none;">
                    <input type="checkbox" class="select-all-location" data-target-table="<?= $cardId ?>-table" style="cursor:pointer; transform:scale(1.05);">
                    Select All in <?= htmlspecialchars($location) ?>
                  </label>
                </div>

                <!-- Bookings Table with scrollbar -->
                <div class="table-wrapper" style="overflow-x:auto; border:1px solid var(--border-color); border-radius:var(--radius-sm); box-shadow:none; margin-bottom:0.75rem; background:#ffffff;">
                  <table class="sortable-table" id="<?= $cardId ?>-table" style="width:100%; min-width:980px; font-size:0.8rem; border-collapse:collapse; text-align:left;">
                    <thead>
                      <tr style="background:#F8FAFC; border-bottom:1.5px solid var(--border-color); font-weight:800; color:var(--primary-navy);">
                        <th style="padding:0.6rem 0.5rem; width:40px; text-align:center;">Select</th>
                        <th class="sortable-th" style="padding:0.6rem 0.5rem; cursor:pointer; user-select:none;">Consignment No &#x21c5;</th>
                        <th class="sortable-th" style="padding:0.6rem 0.5rem; cursor:pointer; user-select:none;">Booking Date &#x21c5;</th>
                        <th class="sortable-th" style="padding:0.6rem 0.5rem; cursor:pointer; user-select:none;">Booking Employee &#x21c5;</th>
                        <th class="sortable-th" style="padding:0.6rem 0.5rem; cursor:pointer; user-select:none;">Employee Location &#x21c5;</th>
                        <th class="sortable-th" style="padding:0.6rem 0.5rem; cursor:pointer; user-select:none;">Shipper Name &#x21c5;</th>
                        <th class="sortable-th" style="padding:0.6rem 0.5rem; cursor:pointer; user-select:none;">Receiver Name &#x21c5;</th>
                        <th class="sortable-th" style="padding:0.6rem 0.5rem; cursor:pointer; user-select:none;">Destination &#x21c5;</th>
                        <th class="sortable-th" style="padding:0.6rem 0.5rem; cursor:pointer; user-select:none; text-align:right;">COD Amount &#x21c5;</th>
                        <th class="sortable-th" style="padding:0.6rem 0.5rem; cursor:pointer; user-select:none;">Service Type &#x21c5;</th>
                        <th class="sortable-th" style="padding:0.6rem 0.5rem; cursor:pointer; user-select:none; text-align:center;">Current Status &#x21c5;</th>
                        <th style="padding:0.6rem 0.5rem; text-align:center;">Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-rows-container">
                      <?php foreach ($locShipments as $s): ?>
                        <tr class="pickup-item-row" style="border-bottom:1px solid #F1F5F9; font-weight:600;">
                          <td style="padding:0.6rem 0.5rem; text-align:center;">
                            <input type="checkbox" name="shipment_ids[]" value="<?= $s['id'] ?>" class="pickup-checkbox" style="transform:scale(1.1); cursor:pointer;" onchange="updateSelectedCount();">
                          </td>
                          <td style="padding:0.6rem 0.5rem; font-weight:800; color:var(--primary-royal); text-transform:uppercase;" class="search-tracking-id"><?= htmlspecialchars($s['tracking_id']) ?></td>
                          <td style="padding:0.6rem 0.5rem; font-size:0.75rem; color:var(--text-muted);"><?= date('d-M-Y H:i', strtotime($s['created_at'])) ?></td>
                          <td style="padding:0.6rem 0.5rem; color:var(--primary-navy);"><?= htmlspecialchars($s['booked_by_employee_name'] ?: 'System') ?></td>
                          <td style="padding:0.6rem 0.5rem; color:var(--text-muted);"><?= htmlspecialchars($s['employee_location'] ?: 'Unassigned') ?></td>
                          <td style="padding:0.6rem 0.5rem; color:var(--primary-navy);"><?= htmlspecialchars($s['sender_name']) ?></td>
                          <td style="padding:0.6rem 0.5rem; color:var(--primary-navy);"><?= htmlspecialchars($s['receiver_name']) ?></td>
                          <td style="padding:0.6rem 0.5rem; color:var(--primary-navy);"><?= htmlspecialchars($s['destination'] ?: 'N/A') ?></td>
                          <td style="padding:0.6rem 0.5rem; text-align:right; font-weight:700; color:var(--primary-royal);">Rs. <?= number_format($s['cod_amount']) ?></td>
                          <td style="padding:0.6rem 0.5rem; text-transform:uppercase; font-size:0.75rem; color:var(--text-muted);"><?= htmlspecialchars($s['product_type']) ?></td>
                          <td style="padding:0.6rem 0.5rem; text-align:center;">
                            <span class="badge" style="background:#FEF3C7; color:#D97706; font-size:0.7rem; padding:0.15rem 0.4rem; margin:0; text-transform:uppercase;">
                              <?= htmlspecialchars(str_replace('_', ' ', $s['current_status'])) ?>
                            </span>
                          </td>
                          <td style="padding:0.6rem 0.5rem; text-align:center;">
                            <button type="button" onclick="window.open('<?= BOOKING_URL ?>/pdf?id=<?= urlencode($s['tracking_id']) ?>', '_blank');" class="btn btn-outline" style="padding:0.25rem 0.5rem; font-size:0.7rem; border-color:var(--primary-navy); color:var(--primary-navy); font-weight:700;">
                              Print Slip
                            </button>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>

                <!-- Local pagination footer -->
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.75rem; color:var(--text-muted); font-weight:700; margin-top:0.5rem;">
                  <span class="pagination-info">Showing all records</span>
                  <div style="display:flex; gap:0.25rem;" class="pagination-buttons">
                    <!-- Pagination buttons added dynamically in JS -->
                  </div>
                </div>

              </div>
            <?php endforeach; ?>
          </div>

          <!-- Assignment Form and Rider Selector -->
          <div class="card-glass" style="padding:1.75rem; border-left:4px solid var(--primary-royal); margin-bottom:1.5rem;">
            <h4 style="font-size:1.1rem; font-weight:800; color:var(--primary-navy); margin-bottom:1rem;">Rider Assignment Manifest Setup</h4>
            
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; font-size:0.9rem; font-weight:700; color:var(--primary-navy);">
              <span>Selected Shipments for Manifest:</span>
              <span style="font-size:1.05rem; color:var(--primary-royal); font-weight:800;"><span id="selected-count-pickup">0</span> Selected</span>
            </div>

            <div class="form-group" style="margin-bottom:1.25rem;">
              <label class="form-label" for="rider_id" style="font-weight:700; color:var(--primary-navy);">Assign To Rider (Operation: for pickup)</label>
              <select name="rider_id" id="rider_id" class="form-control" required style="font-weight:700; color:var(--primary-navy);">
                <option value="">-- Choose Active Rider --</option>
                <?php foreach ($riders as $rider): ?>
                  <option value="<?= $rider['id'] ?>"><?= htmlspecialchars($rider['name']) ?> (Phone: <?= htmlspecialchars($rider['phone']) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <button type="submit" class="btn btn-primary btn-magnetic" style="width:100%;">Generate Rider Manifest & Assign &rarr;</button>
          </div>

        </form>
      <?php else: ?>
        <div class="card-glass" style="padding:2rem; text-align:center;">
          <button type="button" class="btn btn-outline" style="width:100%; border-color:#CBD5E1; color:#94A3B8;" disabled>No bookings pending pickup</button>
        </div>
      <?php endif; ?>
    </div>

    <!-- 2. History pickup rider manifests -->
    <div class="card-glass" style="padding:1.75rem;">
      <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">History Pickup Rider Manifests</h3>
      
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
                    <a href="<?= OPERATION_URL ?>/pickup?rm_no=<?= htmlspecialchars($man['rider_manifest_no']) ?>" class="btn btn-outline" style="padding:0.3rem 0.6rem; font-size:0.75rem; border-radius:var(--radius-sm);">View</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" style="text-align:center; color:var(--text-muted); padding:1.5rem 0;">No rider pickup manifests generated yet.</td>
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
            <span style="background-color:#FFF3C7; color:#D97706; padding:0.2rem 0.6rem; border-radius:30px; font-size:0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:0.02em;">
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
          <h4>RIDER PICKUP HANDOVER MANIFEST - <?= htmlspecialchars($selectedManifest['rider_manifest_no']) ?></h4>
          <p>Assigned Rider: <?= htmlspecialchars($selectedManifest['rider_name']) ?> | Contact: <?= htmlspecialchars($selectedManifest['rider_phone']) ?></p>
          <p>Date Generated: <?= date('d M Y, h:i A', strtotime($selectedManifest['created_at'])) ?></p>
        </div>

        <div class="table-wrapper" style="box-shadow:none; border-radius:0;">
          <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.85rem;">
            <thead>
              <tr style="border-bottom:1.5px solid #000000;">
                <th style="padding:0.5rem;">Waybill No</th>
                <th style="padding:0.5rem;">Shipper Name & Phone</th>
                <th style="padding:0.5rem;">Collection Address</th>
                <th style="padding:0.5rem; text-align:center;">Signature</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($manifestShipments as $s): ?>
                <tr style="border-bottom:1px solid #CBD5E1;">
                  <td style="font-weight:800; color:var(--primary-navy); padding:0.5rem;"><?= htmlspecialchars($s['tracking_id']) ?></td>
                  <td style="padding:0.5rem; font-weight:700;">
                    <div><?= htmlspecialchars($s['sender_name']) ?></div>
                    <div style="font-size:0.75rem; color:var(--text-muted);"><?= htmlspecialchars($s['sender_phone']) ?></div>
                  </td>
                  <td style="padding:0.5rem; font-weight:600; font-size:0.8rem;"><?= htmlspecialchars($s['sender_address']) ?></td>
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
            Rider Signature (Ahmed)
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
    // Setup local tables logic
    const tables = document.querySelectorAll('.sortable-table');
    
    tables.forEach(table => {
      const tableId = table.id;
      const card = table.closest('.card-glass');
      const searchInput = card.querySelector('.table-search-input');
      const selectAllCheckbox = card.querySelector('.select-all-location');
      const rowsContainer = table.querySelector('.table-rows-container');
      const originalRows = Array.from(rowsContainer.querySelectorAll('.pickup-item-row'));
      
      let filteredRows = [...originalRows];
      let currentPage = 1;
      const rowsPerPage = 10;
      let sortDirection = {}; // column index -> 'asc' or 'desc'
      
      // Pagination function
      function renderTable() {
        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = startIndex + rowsPerPage;
        
        // Hide all original rows first
        originalRows.forEach(row => row.style.display = 'none');
        
        // Show filtered and paginated rows
        const pageRows = filteredRows.slice(startIndex, endIndex);
        pageRows.forEach(row => {
          row.style.display = '';
        });
        
        // Update pagination info
        const info = card.querySelector('.pagination-info');
        if (filteredRows.length === 0) {
          info.textContent = 'Showing 0 to 0 of 0 records';
        } else {
          const toIndex = Math.min(endIndex, filteredRows.length);
          info.textContent = `Showing ${startIndex + 1} to ${toIndex} of ${filteredRows.length} records`;
        }
        
        // Render pagination buttons
        const btnContainer = card.querySelector('.pagination-buttons');
        btnContainer.innerHTML = '';
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
        
        if (totalPages > 1) {
          // Prev button
          const prevBtn = document.createElement('button');
          prevBtn.type = 'button';
          prevBtn.className = 'btn btn-outline';
          prevBtn.style.padding = '0.2rem 0.5rem';
          prevBtn.style.fontSize = '0.7rem';
          prevBtn.textContent = 'Prev';
          prevBtn.disabled = currentPage === 1;
          prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
              currentPage--;
              renderTable();
            }
          });
          btnContainer.appendChild(prevBtn);
          
          // Page buttons
          for (let p = 1; p <= totalPages; p++) {
            const pBtn = document.createElement('button');
            pBtn.type = 'button';
            pBtn.className = p === currentPage ? 'btn btn-primary' : 'btn btn-outline';
            pBtn.style.padding = '0.2rem 0.5rem';
            pBtn.style.fontSize = '0.7rem';
            pBtn.textContent = p;
            pBtn.addEventListener('click', () => {
              currentPage = p;
              renderTable();
            });
            btnContainer.appendChild(pBtn);
          }
          
          // Next button
          const nextBtn = document.createElement('button');
          nextBtn.type = 'button';
          nextBtn.className = 'btn btn-outline';
          nextBtn.style.padding = '0.2rem 0.5rem';
          nextBtn.style.fontSize = '0.7rem';
          nextBtn.textContent = 'Next';
          nextBtn.disabled = currentPage === totalPages;
          nextBtn.addEventListener('click', () => {
            if (currentPage < totalPages) {
              currentPage++;
              renderTable();
            }
          });
          btnContainer.appendChild(nextBtn);
        }
      }
      
      // Search function
      if (searchInput) {
        searchInput.addEventListener('input', () => {
          const query = searchInput.value.toLowerCase().trim();
          filteredRows = originalRows.filter(row => {
            return row.textContent.toLowerCase().includes(query);
          });
          currentPage = 1;
          renderTable();
        });
      }
      
      // Select All local checkbox
      if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', (e) => {
          filteredRows.forEach(row => {
            const cb = row.querySelector('.pickup-checkbox');
            if (cb) {
              cb.checked = e.target.checked;
              row.style.background = e.target.checked ? 'rgba(47, 128, 237, 0.05)' : '';
            }
          });
          updateSelectedCount();
        });
      }
      
      // Sorting function
      const headers = table.querySelectorAll('.sortable-th');
      headers.forEach((th, colIdx) => {
        th.addEventListener('click', () => {
          const cellIndex = colIdx + 1; 
          const currentDir = sortDirection[cellIndex] || 'desc';
          const nextDir = currentDir === 'asc' ? 'desc' : 'asc';
          sortDirection[cellIndex] = nextDir;
          
          filteredRows.sort((a, b) => {
            const aText = a.cells[cellIndex].textContent.trim();
            const bText = b.cells[cellIndex].textContent.trim();
            
            // Numerical check for COD Amount (column 8 is index 8)
            if (cellIndex === 8) {
              const aNum = parseFloat(aText.replace(/[^0-9.-]+/g, "")) || 0;
              const bNum = parseFloat(bText.replace(/[^0-9.-]+/g, "")) || 0;
              return nextDir === 'asc' ? aNum - bNum : bNum - aNum;
            }
            
            return nextDir === 'asc' ? aText.localeCompare(bText) : bText.localeCompare(aText);
          });
          
          // Re-append sorted rows to DOM
          filteredRows.forEach(row => rowsContainer.appendChild(row));
          renderTable();
        });
      });
      
      // Init render
      renderTable();
    });
  });

  function toggleRowCheckbox(element) {
    const row = element.closest('.pickup-item-row');
    const checkbox = row.querySelector('.pickup-checkbox');
    if (checkbox) {
      checkbox.checked = !checkbox.checked;
      row.style.background = checkbox.checked ? 'rgba(47, 128, 237, 0.05)' : '';
      updateSelectedCount();
    }
  }

  function updateSelectedCount() {
    const checked = document.querySelectorAll('.pickup-checkbox:checked').length;
    const badges = document.querySelectorAll('#selected-count-pickup');
    badges.forEach(badge => {
      badge.textContent = checked;
    });
  }

  function printRiderManifest() {
    const printContent = document.getElementById('rm-print-area').innerHTML;
    const originalContent = document.body.innerHTML;
    
    // Set custom print title
    const originalTitle = document.title;
    const manifestNo = "<?= $selectedManifest ? $selectedManifest['rider_manifest_no'] : 'Manifest' ?>";
    document.title = manifestNo + "_Manifest";

    document.body.innerHTML = `
      <div style="padding: 20px; font-family: Arial, sans-serif;">
        ${printContent}
      </div>
    `;
    
    window.print();
    
    // Restore
    document.body.innerHTML = originalContent;
    document.title = originalTitle;
    window.location.reload();
  }
</script>
