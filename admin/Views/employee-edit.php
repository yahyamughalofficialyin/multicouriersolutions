<?php
/**
 * Admin Employee Edit Profile and Details View
 */
?>

<div style="margin-bottom:2.5rem;">
  <a href="<?= ADMIN_URL ?>/employees" style="font-weight:700; color:var(--primary-royal); font-size:0.9rem; display:inline-flex; align-items:center; gap:0.25rem; margin-bottom:0.75rem;">&larr; Back to Employees Directory</a>
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Manage Employee</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Review employee profile details and update their credentials or system role assignment.</p>
</div>

<div class="grid grid-2" style="grid-template-columns: 0.9fr 1.1fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- Left Column: Employee Profile Details Card -->
  <div class="card-glass" style="padding:2rem;">
    <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Employee Profile Details</h3>
    
    <div style="display:flex; flex-direction:column; gap:1.25rem; font-size:0.95rem;">
      <div style="border-bottom:1px solid #F1F5F9; padding-bottom:0.75rem;">
        <span style="display:block; font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; margin-bottom:0.25rem;">Employee ID</span>
        <strong style="color:var(--primary-navy); font-size:1.1rem;">#<?= htmlspecialchars($employee['id']) ?></strong>
      </div>
      
      <div style="border-bottom:1px solid #F1F5F9; padding-bottom:0.75rem;">
        <span style="display:block; font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; margin-bottom:0.25rem;">Full Name</span>
        <strong style="color:var(--primary-navy);"><?= htmlspecialchars($employee['name']) ?></strong>
      </div>

      <div style="border-bottom:1px solid #F1F5F9; padding-bottom:0.75rem;">
        <span style="display:block; font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; margin-bottom:0.25rem;">Email Address</span>
        <strong style="color:var(--primary-navy);"><a href="mailto:<?= htmlspecialchars($employee['email']) ?>" style="color:var(--primary-royal);"><?= htmlspecialchars($employee['email']) ?></a></strong>
      </div>

      <div style="border-bottom:1px solid #F1F5F9; padding-bottom:0.75rem;">
        <span style="display:block; font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; margin-bottom:0.25rem;">Phone Number</span>
        <strong style="color:var(--primary-navy);"><?= htmlspecialchars($employee['phone']) ?></strong>
      </div>

      <div style="border-bottom:1px solid #F1F5F9; padding-bottom:0.75rem;">
        <span style="display:block; font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; margin-bottom:0.25rem;">Terminal Location</span>
        <strong style="color:var(--primary-royal);"><?= htmlspecialchars($employee['location'] ?: 'Not Assigned') ?></strong>
      </div>

      <div>
        <span style="display:block; font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; margin-bottom:0.25rem;">System Role</span>
        <?php
          $badge_style = 'background-color:rgba(47, 128, 237, 0.1); color:var(--primary-royal);';
          if ($employee['role'] === 'Operation') {
            $badge_style = 'background-color:rgba(198, 90, 30, 0.1); color:var(--accent-orange);';
          } elseif ($employee['role'] === 'Rider') {
            $badge_style = 'background-color:rgba(244, 180, 0, 0.15); color:var(--accent-orange);';
          }
        ?>
        <span class="badge" style="font-size:0.8rem; margin:0; display:inline-block; <?= $badge_style ?>"><?= htmlspecialchars($employee['role']) ?></span>
      </div>
    </div>
  </div>

  <!-- Right Column: Edit Employee Form -->
  <div class="card-glass" style="padding:2rem;">
    <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Edit Profile Information</h3>
    
    <form action="<?= ADMIN_URL ?>/employee/update" method="POST" style="display:flex; flex-direction:column; gap:1.25rem;">
      <input type="hidden" name="id" value="<?= htmlspecialchars($employee['id']) ?>">
      
      <div class="form-group">
        <label class="form-label" for="name">Full Name</label>
        <input type="text" name="name" id="name" class="form-control" required value="<?= htmlspecialchars($employee['name']) ?>" placeholder="e.g. Hammad Khan">
      </div>
      
      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input type="email" name="email" id="email" class="form-control" required value="<?= htmlspecialchars($employee['email']) ?>" placeholder="e.g. hammad@multicourier.com">
      </div>

      <div class="form-group">
        <label class="form-label" for="phone">Phone Number</label>
        <input type="text" name="phone" id="phone" class="form-control" required value="<?= htmlspecialchars($employee['phone']) ?>" placeholder="e.g. +92 300 9876543">
      </div>

      <div class="form-group">
        <label class="form-label" for="role">Assign Role</label>
        <select name="role" id="role" class="form-control" required>
          <option value="Booking" <?= ($employee['role'] === 'Booking') ? 'selected' : '' ?>>Booking Personnel</option>
          <option value="Operation" <?= ($employee['role'] === 'Operation') ? 'selected' : '' ?>>Operations Desk</option>
          <option value="Rider" <?= ($employee['role'] === 'Rider') ? 'selected' : '' ?>>Rider / Dispatch Courier</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label" for="location">Location</label>
        <input type="text" name="location" id="location" class="form-control" required value="<?= htmlspecialchars($employee['location']) ?>" placeholder="e.g. Karachi East">
      </div>

      <div class="form-group" style="border-top:1px solid var(--border-color); padding-top:1.25rem;">
        <label class="form-label" for="password">Change Password (Leave blank to keep current)</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••">
      </div>
      
      <button type="submit" class="btn btn-primary btn-magnetic" style="width:100%;">Save Changes &rarr;</button>
    </form>
  </div>

</div>
