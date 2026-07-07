<?php
/**
 * Services View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- PAGE HERO -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('services', 'hero', 'badge', 'Enterprise Portfolio') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 1rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('services', 'hero', 'title', 'Flexible Logistics for <span class="text-gradient">Every Demand</span>') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('services', 'hero', 'desc', 'Whether you are sending a critical document across the city or importing containers from overseas, we have a custom route designed for you.') ?>
      </p>
    </div>
  </section>

  <!-- DETAILED SERVICE BLOCKS -->
  <section>
    <div class="container grid grid-3">
      <!-- Domestic Shipping -->
      <div id="domestic" class="card-glass card-hover reveal" style="padding: 2.5rem;">
        <div style="width:55px; height:55px; border-radius:12px; background:rgba(47, 128, 237, 0.1); display:flex; align-items:center; justify-content:center; fill:var(--primary-royal); margin-bottom:1.5rem;">
          <svg viewBox="0 0 24 24" style="width:30px; height:30px;"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-5 14H4v-4h11v4zm0-5H4V9h11v4zm5 5h-4V9h4v9z"/></svg>
        </div>
        <h2 style="font-size:1.4rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem;">Domestic Shipping</h2>
        <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.7; margin-bottom:1.5rem;">
          A complete overland transit system connecting cities and rural centers. Optimized routes ensure budget-friendly transport with digital verification codes.
        </p>
        <ul class="pricing-features" style="margin-bottom:1.5rem;">
          <li>Delivery timeline: 24 - 48 Hours</li>
          <li>Real-time SMS alerts on dispatch</li>
          <li>Door-to-door cargo security audits</li>
        </ul>
        <a href="<?= BASE_URL ?>/book" class="btn btn-primary" style="width:100%;">Book Parcel</a>
      </div>

      <!-- International Shipping -->
      <div id="international" class="card-glass card-hover reveal" style="padding: 2.5rem; border-color: rgba(47, 128, 237, 0.2);">
        <div style="width:55px; height:55px; border-radius:12px; background:rgba(74, 163, 217, 0.1); display:flex; align-items:center; justify-content:center; fill:var(--primary-sky); margin-bottom:1.5rem;">
          <svg viewBox="0 0 24 24" style="width:30px; height:30px;"><path d="M21.9 8.89l-1.05-1.4C20.3 6.67 19.17 6 17.9 6H6.1c-1.27 0-2.4.67-2.95 1.49l-1.05 1.4C1.3 9.8 1 10.9 1 12v6c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2v-6c0-1.1-.3-2.2-.9-3.11zM18 18H6v-2h12v2zm3.1-6.89c-.04.09-.1.17-.2.24A1.05 1.05 0 0 1 20 11.5H4c-.38 0-.74-.21-.9-.55l1.05-1.4C4.37 9.22 4.7 9 5.1 9h13.8c.4 0 .73.22.95.55l1.25 1.56z"/></svg>
        </div>
        <h2 style="font-size:1.4rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem;">International Shipping</h2>
        <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.7; margin-bottom:1.5rem;">
          Seamless global import and export solutions. We handle customs declarations, container logistics clearance, tracking audits, and air transit protocols.
        </p>
        <ul class="pricing-features" style="margin-bottom:1.5rem;">
          <li>Delivery timeline: 3 - 6 Days</li>
          <li>Customs duty calculation engine</li>
          <li>Global airway bill registration</li>
        </ul>
        <a href="<?= BASE_URL ?>/book" class="btn btn-primary" style="width:100%;">Get Air Quote</a>
      </div>

      <!-- Express delivery -->
      <div id="express" class="card-glass card-hover reveal" style="padding: 2.5rem;">
        <div style="width:55px; height:55px; border-radius:12px; background:rgba(244, 180, 0, 0.15); display:flex; align-items:center; justify-content:center; fill:var(--accent-orange); margin-bottom:1.5rem;">
          <svg viewBox="0 0 24 24" style="width:30px; height:30px;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
        </div>
        <h2 style="font-size:1.4rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem;">Express Delivery</h2>
        <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.7; margin-bottom:1.5rem;">
          Fast priority corridor mapping for critical files, passports, and medicines. Includes hand-to-hand transit oversight and real-time alerts.
        </p>
        <ul class="pricing-features" style="margin-bottom:1.5rem;">
          <li>Delivery timeline: Next-day morning</li>
          <li>Real-time live rider map sharing</li>
          <li>Dedicated priority sorting queues</li>
        </ul>
        <a href="<?= BASE_URL ?>/book" class="btn btn-primary" style="width:100%;">Book Express</a>
      </div>

      <!-- Same-day delivery -->
      <div id="sameday" class="card-glass card-hover reveal" style="padding: 2.5rem;">
        <div style="width:55px; height:55px; border-radius:12px; background:rgba(198, 90, 30, 0.15); display:flex; align-items:center; justify-content:center; fill:var(--accent-orange); margin-bottom:1.5rem;">
          <svg viewBox="0 0 24 24" style="width:30px; height:30px;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H7c0-2.76 2.24-5 5-5s5 2.24 5 5c0 1.04-.42 1.99-1.07 2.75z"/></svg>
        </div>
        <h2 style="font-size:1.4rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem;">Same-Day Courier</h2>
        <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.7; margin-bottom:1.5rem;">
          Metro-specific riders coordinate direct home and office dropoffs. Complete tracking keeps you updated at every checkpoint.
        </p>
        <ul class="pricing-features" style="margin-bottom:1.5rem;">
          <li>Delivery timeline: Within 6 Hours</li>
          <li>Available in major metro hubs</li>
          <li>Signature receipt scanning</li>
        </ul>
        <a href="<?= BASE_URL ?>/book" class="btn btn-primary" style="width:100%;">Book Rider</a>
      </div>

      <!-- E-commerce fulfillment -->
      <div id="fulfillment" class="card-glass card-hover reveal" style="padding: 2.5rem;">
        <div style="width:55px; height:55px; border-radius:12px; background:rgba(30, 58, 95, 0.1); display:flex; align-items:center; justify-content:center; fill:var(--primary-navy); margin-bottom:1.5rem;">
          <svg viewBox="0 0 24 24" style="width:30px; height:30px;"><path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z"/></svg>
        </div>
        <h2 style="font-size:1.4rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem;">Fulfillment & Warehousing</h2>
        <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.7; margin-bottom:1.5rem;">
          We handle storage, stock picking, professional sorting, labeling, packaging, and shipping automation directly from our distribution centers.
        </p>
        <ul class="pricing-features" style="margin-bottom:1.5rem;">
          <li>API integration for Shopify/WooCommerce</li>
          <li>Dynamic real-time stock counting</li>
          <li>Return parcel consolidation</li>
        </ul>
        <a href="<?= BASE_URL ?>/corporate" class="btn btn-primary" style="width:100%;">Explore Fulfillment</a>
      </div>

      <!-- Bulk logistics -->
      <div id="bulk" class="card-glass card-hover reveal" style="padding: 2.5rem;">
        <div style="width:55px; height:55px; border-radius:12px; background:rgba(47, 128, 237, 0.15); display:flex; align-items:center; justify-content:center; fill:var(--primary-royal); margin-bottom:1.5rem;">
          <svg viewBox="0 0 24 24" style="width:30px; height:30px;"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm12 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm2-7.5l2.25 3H17v-3h3z"/></svg>
        </div>
        <h2 style="font-size:1.4rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.75rem;">Bulk Logistics & Freight</h2>
        <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.7; margin-bottom:1.5rem;">
          Full truckload (FTL) and less-than-truckload (LTL) solutions. We manage heavy machinery transport, supply line scheduling, and warehouse-to-store logistics.
        </p>
        <ul class="pricing-features" style="margin-bottom:1.5rem;">
          <li>Dedicated fleet and container allocation</li>
          <li>Weight-tolerant logistics scaling</li>
          <li>Operational transport supervisors</li>
        </ul>
        <a href="<?= BASE_URL ?>/corporate" class="btn btn-primary" style="width:100%;">Request Quote</a>
      </div>
    </div>
  </section>
</main>
