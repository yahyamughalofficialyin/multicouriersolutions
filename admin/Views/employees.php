<?php
/**
 * Admin Employees Directory Manager View
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Employee Directory</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Manage company staff employees, assign booking, operations, and rider roles.</p>
</div>

<!-- Adjusted grid layout columns: 8fr for list table, 4fr for creation form (matching col-sm-8 and col-sm-4) -->
<div class="grid grid-2" style="grid-template-columns: 8fr 4fr; gap:2rem; align-items:flex-start;">
  
  <!-- Left Column: Employees List -->
  <div class="card-glass" style="padding:1.75rem;">
    <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Registered Staff List</h3>
    
    <!-- Search & Filters Container -->
    <div style="display:flex; flex-direction:column; gap:0.6rem; margin-bottom:1.5rem; background:#F8FAFC; padding:1rem; border-radius:var(--radius-sm); border:1px solid var(--border-color);">
      <div class="form-group" style="margin-bottom:0;">
        <label class="form-label" for="staff-search-input" style="font-size:0.8rem; font-weight:700; margin-bottom:0.25rem;">Search Staff</label>
        <input type="text" id="staff-search-input" class="form-control" placeholder="Search by name, email, phone..." style="height:36px; font-size:0.85rem; padding:0.4rem 0.75rem;">
      </div>
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:0.75rem;">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" for="staff-role-filter" style="font-size:0.8rem; font-weight:700; margin-bottom:0.25rem;">Filter by Role</label>
          <select id="staff-role-filter" class="form-control" style="height:36px; font-size:0.85rem; padding:0.25rem 0.5rem;">
            <option value="">All Roles</option>
            <option value="Booking">Booking Personnel</option>
            <option value="Operation">Operations Desk</option>
            <option value="Rider">Rider</option>
          </select>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" for="staff-location-filter" style="font-size:0.8rem; font-weight:700; margin-bottom:0.25rem;">Filter by Location</label>
          <input type="text" id="staff-location-filter" class="form-control" placeholder="Search location..." style="height:36px; font-size:0.85rem; padding:0.4rem 0.75rem;">
        </div>
      </div>
    </div>

    <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0; overflow-x:auto;">
      <table style="width:100%; font-size:0.85rem; border-collapse:collapse;">
        <thead>
          <tr style="border-bottom:1.5px solid var(--border-color);">
            <th style="padding:0.6rem 0.4rem; font-weight:800;">Name</th>
            <th style="padding:0.6rem 0.4rem; font-weight:800;">Email</th>
            <th style="padding:0.6rem 0.4rem; font-weight:800;">Phone</th>
            <th style="padding:0.6rem 0.4rem; font-weight:800;">Location</th>
            <th style="padding:0.6rem 0.4rem; font-weight:800;">Role</th>
            <th style="padding:0.6rem 0.4rem; font-weight:800; text-align:center;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($employees)): ?>
            <?php foreach ($employees as $employee): ?>
              <?php
                // Assign distinct color badge for roles
                $badge_style = 'background-color:rgba(47, 128, 237, 0.1); color:var(--primary-royal);';
                if ($employee['role'] === 'Operation') {
                  $badge_style = 'background-color:rgba(198, 90, 30, 0.1); color:var(--accent-orange);';
                } elseif ($employee['role'] === 'Rider') {
                  $badge_style = 'background-color:rgba(244, 180, 0, 0.15); color:var(--accent-orange);';
                }
              ?>
              <tr class="staff-row" style="border-bottom:1px solid #F1F5F9;">
                <td class="search-name" style="font-weight:700; color:var(--primary-navy); padding:0.6rem 0.4rem;"><?= htmlspecialchars($employee['name']) ?></td>
                <td class="search-email" style="word-break:break-all; padding:0.6rem 0.4rem;"><a href="mailto:<?= htmlspecialchars($employee['email']) ?>" style="color:var(--primary-royal); font-weight:600;"><?= htmlspecialchars($employee['email']) ?></a></td>
                <td class="search-phone" style="padding:0.6rem 0.4rem;"><?= htmlspecialchars($employee['phone']) ?></td>
                <td class="search-location" style="font-weight:700; color:var(--text-muted); padding:0.6rem 0.4rem;"><?= htmlspecialchars($employee['location'] ?: 'N/A') ?></td>
                <td class="search-role" style="padding:0.6rem 0.4rem;"><span class="badge badge-primary" style="margin:0; font-size: 0.75rem; <?= $badge_style ?>"><?= htmlspecialchars($employee['role']) ?></span></td>
                <td style="padding:0.6rem 0.4rem; text-align:center;">
                  <div style="display:flex; gap:0.4rem; justify-content:center;">
                    <a href="<?= ADMIN_URL ?>/employee/edit?id=<?= $employee['id'] ?>" class="btn btn-outline" style="padding:0.4rem 0.6rem; display:inline-flex; align-items:center; justify-content:center; border-color:var(--primary-royal); color:var(--primary-royal);" title="Manage Employee">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                    </a>
                    <a href="<?= ADMIN_URL ?>/employee/delete?id=<?= $employee['id'] ?>" onclick="return confirm('Remove this employee permanently?');" class="btn btn-outline" style="padding:0.4rem 0.6rem; display:inline-flex; align-items:center; justify-content:center; border-color:#FCA5A5; color:#EF4444;" title="Delete Employee">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" style="text-align:center; color:var(--text-muted); padding:2rem 0;">No employees registered yet.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right Column: Add Employee Form -->
  <div class="card-glass" style="padding:1.75rem;">
    <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Add New Employee</h3>
    
    <form action="<?= ADMIN_URL ?>/employee/create" method="POST" style="display:flex; flex-direction:column; gap:1.25rem;">
      <div class="form-group">
        <label class="form-label" for="name">Full Name</label>
        <input type="text" name="name" id="name" class="form-control" required placeholder="e.g. Hammad Khan">
      </div>
      
      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input type="email" name="email" id="email" class="form-control" required placeholder="e.g. hammad@multicourier.com">
      </div>

      <div class="form-group">
        <label class="form-label" for="phone">Phone Number</label>
        <input type="text" name="phone" id="phone" class="form-control" required placeholder="e.g. 03009876543">
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••">
      </div>

      <div class="form-group">
        <label class="form-label" for="role">Assign Role</label>
        <select name="role" id="role" class="form-control" required>
          <option value="Booking">Booking Personnel</option>
          <option value="Operation">Operations Desk</option>
          <option value="Rider">Rider / Dispatch Courier</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label" for="location">Location</label>
        <input type="text" name="location" id="location" class="form-control" required placeholder="e.g. Karachi East">
      </div>
      
      <button type="submit" class="btn btn-primary btn-magnetic" style="width:100%;">Register Employee &rarr;</button>
    </form>
  </div>

</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('staff-search-input');
    const roleFilter = document.getElementById('staff-role-filter');
    const locationFilter = document.getElementById('staff-location-filter');
    const rows = document.querySelectorAll('.staff-row');
    
    function filterStaff() {
      const searchQuery = searchInput.value.toLowerCase().trim();
      const selectedRole = roleFilter.value.toLowerCase();
      const locationQuery = locationFilter.value.toLowerCase().trim();
      
      rows.forEach(row => {
        const name = row.querySelector('.search-name').textContent.toLowerCase();
        const email = row.querySelector('.search-email').textContent.toLowerCase();
        const phone = row.querySelector('.search-phone').textContent.toLowerCase();
        const location = row.querySelector('.search-location').textContent.toLowerCase();
        const role = row.querySelector('.search-role').textContent.toLowerCase();
        
        // Search by Name, Email, Phone
        const matchesSearch = searchQuery === '' || name.includes(searchQuery) || email.includes(searchQuery) || phone.includes(searchQuery);
        // Filter by Role
        const matchesRole = selectedRole === '' || role.includes(selectedRole);
        // Filter by Location
        const matchesLocation = locationQuery === '' || location.includes(locationQuery);
        
        if (matchesSearch && matchesRole && matchesLocation) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }
    
    if (searchInput) searchInput.addEventListener('input', filterStaff);
    if (roleFilter) roleFilter.addEventListener('change', filterStaff);
    if (locationFilter) locationFilter.addEventListener('input', filterStaff);
  });
</script>
