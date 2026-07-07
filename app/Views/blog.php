<?php
/**
 * Company Blog View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- PAGE HERO -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('blog', 'hero', 'badge', 'Industry News') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('blog', 'hero', 'title', 'The Logistics <span class="text-gradient">Dispatch Blog</span>') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('blog', 'hero', 'desc', 'Tips, news, and technical analysis on e-commerce fulfillment, API design, and cargo transport trends.') ?>
      </p>
    </div>
  </section>

  <!-- BLOG FILTER AND LISTING GRID -->
  <section style="padding-top:0;">
    <div class="container">
      
      <!-- Category Filters -->
      <div class="tabs" style="justify-content:center; margin-bottom:3.5rem;">
        <button class="tab-btn active" onclick="filterBlog('all')">All Articles</button>
        <button class="tab-btn" onclick="filterBlog('ecommerce')">E-Commerce</button>
        <button class="tab-btn" onclick="filterBlog('logistics')">Logistics</button>
        <button class="tab-btn" onclick="filterBlog('tech')">Technology</button>
      </div>

      <div class="grid grid-3" id="blog-grid">
        <!-- Article 1 -->
        <div class="card-glass card-hover reveal blog-card" data-category="ecommerce">
          <span class="badge badge-primary" style="margin-bottom:1rem;">E-Commerce</span>
          <span style="font-size:0.8rem; color:var(--text-muted); float:right; font-weight:600;">5 min read</span>
          <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem; line-height:1.4;">
            <a href="<?= BASE_URL ?>/blog-detail">How to Reduce Cart Abandonment with Quick Deliveries</a>
          </h3>
          <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6; margin-bottom:1.5rem;">
            Discover how implementing express next-day delivery options directly decreases customer abandonment margins at checkout.
          </p>
          <div style="display:flex; align-items:center; gap:0.5rem;">
            <div style="width:28px; height:28px; border-radius:50%; background:#CBD5E1; display:flex; align-items:center; justify-content:center; font-size:0.75rem; font-weight:bold; color:var(--primary-navy);">SM</div>
            <span style="font-size:0.8rem; font-weight:600; color:var(--text-dark);">Sara Malik</span>
          </div>
        </div>

        <!-- Article 2 -->
        <div class="card-glass card-hover reveal blog-card" data-category="logistics">
          <span class="badge badge-primary" style="margin-bottom:1rem; background-color:rgba(198, 90, 30, 0.1); color:var(--accent-orange);">Logistics</span>
          <span style="font-size:0.8rem; color:var(--text-muted); float:right; font-weight:600;">8 min read</span>
          <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem; line-height:1.4;">
            <a href="<?= BASE_URL ?>/blog-detail">Optimizing Ground Routes for Last-Mile Courier Efficiency</a>
          </h3>
          <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6; margin-bottom:1.5rem;">
            An examination of topological path algorithms and how routing frameworks trim fuel surcharges in urban sorting nodes.
          </p>
          <div style="display:flex; align-items:center; gap:0.5rem;">
            <div style="width:28px; height:28px; border-radius:50%; background:#CBD5E1; display:flex; align-items:center; justify-content:center; font-size:0.75rem; font-weight:bold; color:var(--primary-navy);">FR</div>
            <span style="font-size:0.8rem; font-weight:600; color:var(--text-dark);">Faisal Riaz</span>
          </div>
        </div>

        <!-- Article 3 -->
        <div class="card-glass card-hover reveal blog-card" data-category="tech">
          <span class="badge badge-primary" style="margin-bottom:1rem; background-color:rgba(244, 180, 0, 0.15); color:var(--accent-orange);">Technology</span>
          <span style="font-size:0.8rem; color:var(--text-muted); float:right; font-weight:600;">6 min read</span>
          <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem; line-height:1.4;">
            <a href="<?= BASE_URL ?>/blog-detail">REST APIs in Supply Chain Warehouse Automation</a>
          </h3>
          <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6; margin-bottom:1.5rem;">
            How webhooks and low-latency JSON integrations trigger automated sorting conveyors as soon as orders confirm.
          </p>
          <div style="display:flex; align-items:center; gap:0.5rem;">
            <div style="width:28px; height:28px; border-radius:50%; background:#CBD5E1; display:flex; align-items:center; justify-content:center; font-size:0.75rem; font-weight:bold; color:var(--primary-navy);">AS</div>
            <span style="font-size:0.8rem; font-weight:600; color:var(--text-dark);">Ayesha Siddiqui</span>
          </div>
        </div>
      </div>

    </div>
  </section>
</main>

<!-- Dynamic filtering script -->
<script>
  function filterBlog(category) {
    // Toggle Tab Styles
    const tabs = document.querySelectorAll('.tab-btn');
    tabs.forEach(t => t.classList.remove('active'));
    const activeTab = Array.from(tabs).find(t => t.textContent.toLowerCase().includes(category === 'all' ? 'all' : category));
    if (activeTab) activeTab.classList.add('active');

    const cards = document.querySelectorAll('.blog-card');
    cards.forEach(card => {
      const cat = card.getAttribute('data-category');
      if (category === 'all' || cat === category) {
        card.style.display = 'block';
      } else {
        card.style.display = 'none';
      }
    });
  }
</script>
