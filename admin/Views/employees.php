<?php
/**
 * Admin Employees Directory Manager View
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Employee Directory</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Manage company staff employees, assign booking, operations, and rider roles.</p>
</div>

<div class="grid grid-2" style="grid-template-columns: 1.3fr 0.7fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- Left Column: Employees List -->
  <div class="card-glass" style="padding:1.75rem;">
    <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Registered Staff List</h3>
    
    <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0;">
      <table>
        <thead>
          <tr>
            <th>Employee Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role Assignment</th>
            <th>Actions</th>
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
              <tr>
                <td style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($employee['name']) ?></td>
                <td><a href="mailto:<?= htmlspecialchars($employee['email']) ?>" style="color:var(--primary-royal); font-weight:600;"><?= htmlspecialchars($employee['email']) ?></a></td>
                <td><?= htmlspecialchars($employee['phone']) ?></td>
                <td><span class="badge badge-primary" style="margin:0; font-size: 0.75rem; <?= $badge_style ?>"><?= htmlspecialchars($employee['role']) ?></span></td>
                <td>
                  <a href="<?= ADMIN_URL ?>/employee/delete?id=<?= $employee['id'] ?>" onclick="return confirm('Remove this employee permanently?');" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.8rem; border-color:#FCA5A5; color:#EF4444;">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" style="text-align:center; color:var(--text-muted); padding:2rem 0;">No employees registered yet.</td>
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
        <input type="text" name="phone" id="phone" class="form-control" required placeholder="e.g. +92 300 9876543">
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
      
      <button type="submit" class="btn btn-primary btn-magnetic" style="width:100%;">Register Employee &rarr;</button>
    </form>
  </div>

</div>
