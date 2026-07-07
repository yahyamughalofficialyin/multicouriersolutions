<?php
/**
 * FAQs View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- PAGE HERO -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('faq', 'hero', 'badge', 'Customer Support') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('faq', 'hero', 'title', 'Frequently Asked <span class="text-gradient">Questions</span>') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('faq', 'hero', 'desc', 'Quickly search and locate answers regarding shipping rules, invoice calculations, and developer systems.') ?>
      </p>
    </div>
  </section>

  <!-- FAQ SYSTEM SECTION -->
  <section style="padding-top:0;" class="faq-wrapper">
    <div class="container" style="max-width: 800px;">
      
      <!-- Live Instant Search Bar -->
      <div class="card-glass reveal" style="padding: 0.75rem; border-radius: var(--radius-md); display: flex; gap: 0.5rem; align-items: center; margin-bottom: 2.5rem; box-shadow: var(--shadow-md);">
        <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: var(--text-muted); margin-left: 0.5rem; margin-right: 0.5rem;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
        <input type="text" id="faq-search-input" placeholder="Search FAQ questions..." style="width: 100%; font-weight: 500; font-size: 0.95rem; border: none; outline: none;">
      </div>

      <!-- Filter tabs -->
      <div class="tabs" style="justify-content:center; margin-bottom:2.5rem;">
        <button class="tab-btn faq-tab-btn active" data-filter="all">All Topics</button>
        <button class="tab-btn faq-tab-btn" data-filter="tracking">Tracking</button>
        <button class="tab-btn faq-tab-btn" data-filter="booking">Booking</button>
        <button class="tab-btn faq-tab-btn" data-filter="payments">Payments</button>
      </div>

      <!-- Accordions List -->
      <div class="reveal">
        <?php if (!empty($faqs)): ?>
          <?php foreach ($faqs as $faq): ?>
            <div class="accordion" data-category="<?= htmlspecialchars(strtolower($faq['category'] ?? 'all')) ?>">
              <div class="accordion-header">
                <span><?= htmlspecialchars($faq['question'] ?? '') ?></span>
                <svg class="accordion-icon" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
              </div>
              <div class="accordion-body">
                <?= nl2br(htmlspecialchars($faq['answer'] ?? '')) ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p style="text-align: center; color: var(--text-muted);">No FAQs available at this time.</p>
        <?php endif; ?>
      </div>

    </div>
  </section>
</main>

<!-- Live FAQ Text Filter override -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('faq-search-input');
    const accordions = document.querySelectorAll('.accordion');

    if (search) {
      search.addEventListener('input', () => {
        const query = search.value.toLowerCase().trim();

        accordions.forEach(acc => {
          const headerText = acc.querySelector('.accordion-header span').textContent.toLowerCase();
          const bodyText = acc.querySelector('.accordion-body').textContent.toLowerCase();

          if (headerText.includes(query) || bodyText.includes(query)) {
            acc.style.display = 'block';
          } else {
            acc.style.display = 'none';
          }
        });
      });
    }
  });
</script>
