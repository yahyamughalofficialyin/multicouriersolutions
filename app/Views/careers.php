<?php
/**
 * Careers View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- PAGE HERO -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('careers', 'hero', 'badge', 'Careers Portal') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('careers', 'hero', 'title', 'Build the Future of <span class="text-gradient">Logistics Tech</span>') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('careers', 'hero', 'desc', 'We are recruiting engineers, operations directors, and cargo fleet supervisors to expand our global shipping portals.') ?>
      </p>
    </div>
  </section>

  <!-- JOB LISTINGS -->
  <section style="padding-top:0;" class="careers-listings-section">
    <div class="container">
      <div class="section-header reveal">
        <h2>Open Opportunities</h2>
        <p>Click apply on any job below to open our application modal and upload your resume.</p>
      </div>

      <div class="grid grid-3">
        <?php if (!empty($jobs)): ?>
          <?php foreach ($jobs as $job): ?>
            <?php 
              // Set background/color for badges based on department
              $badge_style = 'background-color:rgba(47, 128, 237, 0.1); color:var(--primary-royal);';
              $dept = strtolower($job['department'] ?? '');
              if (strpos($dept, 'op') !== false) {
                $badge_style = 'background-color:rgba(198, 90, 30, 0.1); color:var(--accent-orange);';
              } elseif (strpos($dept, 'last') !== false || strpos($dept, 'fleet') !== false) {
                $badge_style = 'background-color:rgba(244, 180, 0, 0.15); color:var(--accent-orange);';
              }
            ?>
            <div class="card-glass reveal" style="padding:2rem; display:flex; flex-direction:column; justify-content:space-between;">
              <div>
                <span class="badge badge-primary" style="margin-bottom:0.75rem; <?= $badge_style ?>"><?= htmlspecialchars($job['department'] ?? '') ?></span>
                <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;"><?= htmlspecialchars($job['title'] ?? '') ?></h3>
                <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:1rem;">Location: <strong><?= htmlspecialchars($job['location'] ?? '') ?></strong></p>
                <p style="font-size:0.9rem; color:var(--text-muted); line-height:1.6; margin-bottom:1.5rem;">
                  <?= nl2br(htmlspecialchars($job['description'] ?? '')) ?>
                </p>
              </div>
              <button class="btn btn-primary btn-apply-job btn-magnetic" data-id="<?= $job['id'] ?>" data-job="<?= htmlspecialchars($job['title'] ?? '') ?>" style="width:100%;">Apply Now</button>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
            <p style="color: var(--text-muted); font-size: 1.1rem;">No job openings are currently active. Please check back later!</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- JOB APPLICATION GLASS MODAL -->
  <div class="modal" id="apply-job-modal">
    <div class="modal-overlay"></div>
    <div class="modal-container card-glass">
      <span class="modal-close">&times;</span>
      <h3 style="font-size:1.35rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">Apply for Position</h3>
      <p style="font-size:0.95rem; color:var(--primary-royal); font-weight:700; margin-bottom:1.5rem;" id="modal-job-title">-</p>
      
      <form id="apply-job-form" style="display:flex; flex-direction:column; gap:1.25rem;">
        <input type="hidden" id="apply-career-id" name="career_id" value="">
        <div class="form-group">
          <label class="form-label" for="apply-name">Full Name</label>
          <input type="text" id="apply-name" name="name" class="form-control" required placeholder="Sara Malik">
        </div>
        <div class="form-group">
          <label class="form-label" for="apply-email">Email Address</label>
          <input type="email" id="apply-email" name="email" class="form-control" required placeholder="sara@example.com">
        </div>
        <div class="form-group">
          <label class="form-label" for="apply-cv">Upload Resume / CV (PDF)</label>
          <input type="file" id="apply-cv" name="cv" class="form-control" accept=".pdf" required>
        </div>
        <button type="submit" class="btn btn-primary btn-magnetic" style="width:100%;">Submit Application &rarr;</button>
      </form>
    </div>
  </div>
</main>
