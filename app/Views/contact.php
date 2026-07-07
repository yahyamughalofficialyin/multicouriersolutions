<?php
/**
 * Contact Us View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- PAGE HERO -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('contact', 'hero', 'badge', 'Get In Touch') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('contact', 'hero', 'title', 'Contact Our <span class="text-gradient">Logistics Experts</span>') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('contact', 'hero', 'desc', 'Inquire about business rates, report tracking inconsistencies, or connect directly with our api assistance desks.') ?>
      </p>
    </div>
  </section>

  <!-- CONTACT CORE GRID -->
  <section style="padding-top:0;">
    <div class="container grid grid-2" style="grid-template-columns: 1.1fr 1.9fr; gap:3rem; align-items: flex-start;">
      
      <!-- LEFT: ADDRESSES & COMMUNICATIONS -->
      <div style="display:flex; flex-direction:column; gap:2rem;" class="reveal">
        <!-- Office Address -->
        <div class="card-glass" style="padding:1.5rem;">
          <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem;">Corporate Headquarters</h3>
          <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.6;">
            <?= nl2br(htmlspecialchars($office_address)) ?>
          </p>
        </div>

        <!-- Direct Phone -->
        <div class="card-glass" style="padding:1.5rem;">
          <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem;">Direct Helplines</h3>
          <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.6; margin-bottom:0.5rem;">
            General Queries: <strong><?= htmlspecialchars($support_phone) ?></strong>
          </p>
          <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.6;">
            API Integrations: <strong><?= htmlspecialchars($api_phone) ?></strong>
          </p>
        </div>

        <!-- Email channels -->
        <div class="card-glass" style="padding:1.5rem;">
          <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem;">Email Channels</h3>
          <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.6; margin-bottom:0.5rem;">
            Support Desk: <a href="mailto:<?= htmlspecialchars($support_email) ?>" style="color:var(--primary-royal); font-weight:600;"><?= htmlspecialchars($support_email) ?></a>
          </p>
          <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.6;">
            Business Desk: <a href="mailto:<?= htmlspecialchars($sales_email) ?>" style="color:var(--primary-royal); font-weight:600;"><?= htmlspecialchars($sales_email) ?></a>
          </p>
        </div>
      </div>

      <!-- RIGHT: GLASS CONTACT FORM -->
      <div class="card-glass reveal" style="padding:2.5rem; box-shadow:var(--shadow-lg);">
        <h3 style="font-size:1.35rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">
          Submit an Inquiry
        </h3>
        
        <form id="contact-form" style="display:flex; flex-direction:column; gap:1.25rem;">
          <div class="grid grid-2" style="gap:1rem;">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="contact-name">Full Name</label>
              <input type="text" id="contact-name" name="name" class="form-control" placeholder="Name" required>
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="contact-email">Email Address</label>
              <input type="email" id="contact-email" name="email" class="form-control" placeholder="Email" required>
            </div>
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="contact-subject">Inquiry Subject</label>
            <select id="contact-subject" name="subject" class="form-control" required>
              <option value="General Support / Status check">General Support / Status check</option>
              <option value="Corporate account rates request">Corporate account rates request</option>
              <option value="Developer API assistance">Developer API assistance</option>
            </select>
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="contact-message">Inquiry Details</label>
            <textarea id="contact-message" name="message" class="form-control" rows="4" placeholder="Detail your queries here..." required style="resize:none;"></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-magnetic" style="align-self:flex-start; padding: 0.8rem 2.5rem;">Send Message &rarr;</button>
        </form>
      </div>

    </div>
  </section>
</main>
