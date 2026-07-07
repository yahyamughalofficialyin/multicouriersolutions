<?php
/**
 * Help Center / Knowledge Base View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- PAGE HERO -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('help', 'hero', 'badge', 'Knowledge Base') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('help', 'hero', 'title', 'Help Center & <span class="text-gradient">Documentation</span>') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('help', 'hero', 'desc', 'Search guides, explore system requirements, and review shipping policies.') ?>
      </p>
    </div>
  </section>

  <!-- HELP CENTER CONTENT -->
  <section style="padding-top:0;">
    <div class="container" style="max-width: 900px;">
      
      <!-- Live Instant Search input -->
      <div class="card-glass reveal" style="padding: 0.75rem; border-radius: var(--radius-md); display: flex; gap: 0.5rem; align-items: center; margin-bottom: 3.5rem; box-shadow: var(--shadow-md);">
        <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: var(--text-muted); margin-left: 0.5rem; margin-right: 0.5rem;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
        <input type="text" id="help-search-input" placeholder="Type keywords to search documentation..." style="width: 100%; font-weight: 500; font-size: 1rem; border: none; outline: none;">
      </div>

      <div class="section-header reveal" style="margin-bottom:2.5rem;">
        <h2>Guides and Documentation Articles</h2>
      </div>

      <!-- Article List -->
      <div class="grid grid-2">
        <!-- Guide 1 -->
        <div class="card-glass reveal help-article-card" style="padding:1.75rem;">
          <span class="badge badge-primary" style="margin-bottom:0.5rem;">Shipping Basics</span>
          <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">How to Print Waybill Airway Labels</h3>
          <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6;">
            Learn how to download and print PDF shipping labels directly from your booking panel or automated email dispatch receipt.
          </p>
        </div>

        <!-- Guide 2 -->
        <div class="card-glass reveal help-article-card" style="padding:1.75rem;">
          <span class="badge badge-primary" style="margin-bottom:0.5rem;">API & Tech</span>
          <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">Setting up Tracking Status Webhooks</h3>
          <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6;">
            Configure webhook URL targets in your developer portal to receive automated POST updates when tracking checkpoints update.
          </p>
        </div>

        <!-- Guide 3 -->
        <div class="card-glass reveal help-article-card" style="padding:1.75rem;">
          <span class="badge badge-primary" style="margin-bottom:0.5rem;">Billing</span>
          <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">Understanding Cash Handling (COD) Fees</h3>
          <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6;">
            A review of COD service percentages, tax withholdings, and how courier partners settle collected cash twice a week.
          </p>
        </div>

        <!-- Guide 4 -->
        <div class="card-glass reveal help-article-card" style="padding:1.75rem;">
          <span class="badge badge-primary" style="margin-bottom:0.5rem;">Returns</span>
          <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">Filing damage or lost cargo claims</h3>
          <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6;">
            Instructions for documenting claims, submitting insurance declaration files, and tracing replacement shipments.
          </p>
        </div>
      </div>

    </div>
  </section>
</main>
