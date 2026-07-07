<?php
/**
 * Admin Careers Job Postings Manager View
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Careers & Jobs Postings</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Manage active vacancies advertised on the careers portal.</p>
</div>

<div class="grid grid-2" style="grid-template-columns: 1.3fr 0.7fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- Left Column: Openings List -->
  <div class="card-glass" style="padding:1.75rem;">
    <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Job Openings List</h3>
    
    <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0;">
      <table>
        <thead>
          <tr>
            <th>Job Title</th>
            <th>Department</th>
            <th>Location</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($jobs)): ?>
            <?php foreach ($jobs as $job): ?>
              <tr>
                <td style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($job['title']) ?></td>
                <td><?= htmlspecialchars($job['department']) ?></td>
                <td><?= htmlspecialchars($job['location']) ?></td>
                <td>
                  <?php if ($job['is_active']): ?>
                    <span class="badge badge-primary" style="margin:0; font-size:0.75rem; background:#DEF7EC; color:#03543F;">Active</span>
                  <?php else: ?>
                    <span class="badge badge-outline" style="margin:0; font-size:0.75rem; border-color:#CBD5E1; color:#64748B;">Inactive</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="<?= ADMIN_URL ?>/careers?action=delete&id=<?= $job['id'] ?>" onclick="return confirm('Delete this job post permanently?');" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.8rem; border-color:#FCA5A5; color:#EF4444;">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" style="text-align:center; color:var(--text-muted); padding:2rem 0;">No job posts generated yet.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right Column: Add Opening Form -->
  <div class="card-glass" style="padding:1.75rem;">
    <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Post New Job Opening</h3>
    
    <form action="<?= ADMIN_URL ?>/career/create" method="POST" style="display:flex; flex-direction:column; gap:1.25rem;">
      <div class="form-group">
        <label class="form-label" for="title">Job Title</label>
        <input type="text" name="title" id="title" class="form-control" required placeholder="e.g. Senior PHP Developer">
      </div>

      <div class="form-group">
        <label class="form-label" for="department">Department</label>
        <input type="text" name="department" id="department" class="form-control" required placeholder="e.g. Technology, Operations, HR">
      </div>

      <div class="form-group">
        <label class="form-label" for="location">Location</label>
        <input type="text" name="location" id="location" class="form-control" required placeholder="e.g. Karachi (Hybrid), Lahore (On-site)">
      </div>
      
      <div class="form-group">
        <label class="form-label" for="description">Job Description</label>
        <textarea name="description" id="description" class="form-control" rows="5" required placeholder="Outline job responsibilities..." style="resize:none;"></textarea>
      </div>
      
      <div class="form-group" style="display:flex; align-items:center; gap:0.5rem;">
        <input type="checkbox" name="is_active" id="is_active" checked style="width:16px; height:16px; cursor:pointer;">
        <label for="is_active" style="font-weight:600; font-size:0.85rem; color:var(--text-dark); cursor:pointer;">Make this job listing active immediately</label>
      </div>
      
      <button type="submit" class="btn btn-primary btn-magnetic" style="width:100%;">Create Job Post &rarr;</button>
    </form>
  </div>

</div>
