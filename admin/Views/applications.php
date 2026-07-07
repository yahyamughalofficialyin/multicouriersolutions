<?php
/**
 * Admin Careers Submitted CV Applications View
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Submitted Applications</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Review resumes submitted by applicants for active jobs.</p>
</div>

<div class="card-glass" style="padding:1.75rem;">
  <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0;">
    <table>
      <thead>
        <tr>
          <th>Applicant Name</th>
          <th>Email Address</th>
          <th>Position Applied</th>
          <th>Submission Date</th>
          <th>Resume CV File</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($applications)): ?>
          <?php foreach ($applications as $app): ?>
            <tr>
              <td style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($app['applicant_name']) ?></td>
              <td><a href="mailto:<?= htmlspecialchars($app['applicant_email']) ?>" style="color:var(--primary-royal); font-weight:600;"><?= htmlspecialchars($app['applicant_email']) ?></a></td>
              <td style="font-weight:700;"><?= htmlspecialchars($app['job_title'] ?? 'General Application') ?></td>
              <td><?= date('d M Y, h:i A', strtotime($app['created_at'])) ?></td>
              <td>
                <a href="<?= BASE_URL ?>/<?= htmlspecialchars($app['cv_path']) ?>" target="_blank" class="btn btn-primary" style="padding:0.4rem 0.8rem; font-size:0.8rem; display:inline-flex; align-items:center; gap:0.25rem;">
                  <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M19.35 10.04A7.49 7.49 0 0 0 12 4C9.11 4 6.6 5.64 5.35 8.04A5.994 5.994 0 0 0 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM17 13l-5 5-5-5h3V9h4v4h3z"/></svg>
                  Download CV (PDF)
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" style="text-align:center; color:var(--text-muted); padding:2.5rem 0;">No resume applications submitted yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
