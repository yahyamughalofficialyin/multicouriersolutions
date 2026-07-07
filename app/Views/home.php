<?php
/**
 * Home View
 * Multi Courier Solutions PHP MVC
 */
?>

<!-- Dynamic Partners Injection for Front-end calculator -->
<script>
  window.DYNAMIC_PARTNERS = <?php
    $dbPartners = \App\Models\Partner::getAllActive();
    $formatted = [];
    foreach ($dbPartners as $p) {
        $logoClass = strtolower($p['code'] === 'MCS' ? 'primary' : ($p['code'] === 'TCS' ? 'yellow' : ($p['code'] === 'LEO' ? 'orange' : 'navy')));
        if ($p['code'] === 'TRAX') $logoClass = 'sky';
        $formatted[] = [
            'name' => $p['name'],
            'priceMultiplier' => floatval($p['base_multiplier']),
            'speed' => $p['speed_desc'],
            'logoClass' => $logoClass,
            'rating' => $p['rating'],
            'logo' => $p['code']
        ];
    }
    echo json_encode($formatted);
  ?>;
</script>

<main>
  <!-- HERO SECTION WITH LOGISTICS ANIMATIONS -->
  <section class="hero-section mesh-bg" style="padding: 7rem 0 5rem 0;">
    <div class="container grid grid-2" style="align-items: center;">
      <div class="hero-content reveal">
        <span class="badge badge-primary"><?= \App\Models\PageContent::get('home', 'hero', 'badge', 'Enterprise Shipping Platform') ?></span>
        <h1 style="font-size: 3.5rem; line-height: 1.15; font-weight: 900; color: var(--primary-navy); margin-bottom: 1.5rem; letter-spacing: -0.03em;">
          <?= \App\Models\PageContent::get('home', 'hero', 'title', 'Advanced Logistics.<br><span class="text-gradient">Simplified.</span>') ?>
        </h1>
        <p style="font-size: 1.15rem; color: var(--text-muted); margin-bottom: 2.5rem; max-width: 500px;">
          <?= \App\Models\PageContent::get('home', 'hero', 'desc', 'Compare live courier rates, generate dynamic booking receipts, and track all packages across our unified global shipping hub in one click.') ?>
        </p>
        
        <!-- Live Tracking Widget -->
        <form action="<?= BASE_URL ?>/track" method="GET" class="card-glass" style="padding: 0.65rem; border-radius: var(--radius-md); display: flex; gap: 0.5rem; align-items: center; max-width: 500px; margin-bottom: 1.5rem; box-shadow: var(--shadow-lg);">
          <div style="flex-grow: 1; display: flex; align-items: center; padding-left: 0.75rem;">
            <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: var(--text-muted); margin-right: 0.5rem;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
            <input type="text" name="id" placeholder="Enter Tracking ID (e.g. MCS-5829103-PK)" style="width: 100%; font-weight: 500; font-size: 0.95rem; border: none; outline: none;" required>
          </div>
          <button type="submit" class="btn btn-accent btn-magnetic" style="border-radius: var(--radius-sm); padding: 0.75rem 1.5rem;">Track Now</button>
        </form>
        
        <div style="display: flex; gap: 1.5rem; align-items: center;">
          <a href="<?= BASE_URL ?>/book" class="btn btn-primary btn-magnetic">Book Shipment Now</a>
          <a href="<?= BASE_URL ?>/calculator" style="font-weight: 700; color: var(--primary-royal); display: flex; align-items: center; gap: 0.35rem;">
            Calculate Rates &rarr;
          </a>
        </div>
      </div>

      <!-- Premium Container Image with Brand Logo -->
      <div class="hero-graphic reveal" style="display: flex; justify-content: center; position: relative; align-items: center;">
        <img src="<?= BASE_URL ?>/public/assets/shipping_container.png" alt="Multi Courier Solutions Cargo Container" class="float-cargo-1" style="width: 100%; max-width: 450px; border-radius: var(--radius-md); box-shadow: var(--shadow-lg); border: 1px solid rgba(255, 255, 255, 0.4);">
      </div>
    </div>
  </section>

  <!-- CORE SERVICES HIGHLIGHTS -->
  <section>
    <div class="container">
      <div class="section-header reveal">
        <span class="badge badge-primary"><?= \App\Models\PageContent::get('home', 'services', 'badge', 'Comprehensive Shipping') ?></span>
        <h2><?= \App\Models\PageContent::get('home', 'services', 'title', 'Our Core Logistics Solutions') ?></h2>
        <p><?= \App\Models\PageContent::get('home', 'services', 'desc', 'Reliable freight transportation, dynamic order fulfillment, and last-mile dispatch custom-built for scaling companies.') ?></p>
      </div>
      <div class="grid grid-3">
        <!-- Item 1: Domestic -->
        <div class="card-glass card-hover reveal">
          <div style="width: 50px; height: 50px; background-color: rgba(47, 128, 237, 0.1); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; fill: var(--primary-royal);">
            <svg viewBox="0 0 24 24" style="width:28px; height:28px;"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
          </div>
          <h3 style="font-size: 1.35rem; font-weight: 800; color: var(--primary-navy); margin-bottom: 0.75rem;">Domestic Delivery</h3>
          <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.25rem;">
            Reliable door-to-door courier services across the entire nation with instant tracking logs and COD reconciliation.
          </p>
          <a href="<?= BASE_URL ?>/services#domestic" style="font-weight: 700; color: var(--primary-royal); font-size: 0.9rem;">Learn More &rarr;</a>
        </div>

        <!-- Item 2: International -->
        <div class="card-glass card-hover reveal" style="border-color: rgba(47, 128, 237, 0.15);">
          <div style="width: 50px; height: 50px; background-color: rgba(74, 163, 217, 0.1); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; fill: var(--primary-sky);">
            <svg viewBox="0 0 24 24" style="width:28px; height:28px;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.53c-.26-.81-1-1.4-1.9-1.4h-1v-3c0-.55-.45-1-1-1h-6v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.4z"/></svg>
          </div>
          <h3 style="font-size: 1.35rem; font-weight: 800; color: var(--primary-navy); margin-bottom: 0.75rem;">International Air Cargo</h3>
          <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.25rem;">
            Global cargo delivery corridors, air logistics partnerships, customs clearance, and global air freight shipping.
          </p>
          <a href="<?= BASE_URL ?>/services#international" style="font-weight: 700; color: var(--primary-royal); font-size: 0.9rem;">Learn More &rarr;</a>
        </div>

        <!-- Item 3: Express Same Day -->
        <div class="card-glass card-hover reveal">
          <div style="width: 50px; height: 50px; background-color: rgba(244, 180, 0, 0.15); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; fill: var(--accent-orange);">
            <svg viewBox="0 0 24 24" style="width:28px; height:28px;"><path d="M20.38 8.57l-1.23 1.85a8 8 0 0 1-.22 7.58H5.07A8 8 0 0 1 12 6v2h2V4h-4v2a9.93 9.93 0 0 0-7.24 7.24l1.94.49A8.02 8.02 0 0 1 12 8v2h2V6h-4v2a9.93 9.93 0 0 0-7.24 7.24l1.94.49c.94-3.72 4.3-6.53 8.3-6.73zM12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm0 18c-4.4 0-8-3.6-8-8s3.6-8 8-8 8 3.6 8 8-3.6 8-8 8z"/></svg>
          </div>
          <h3 style="font-size: 1.35rem; font-weight: 800; color: var(--primary-navy); margin-bottom: 0.75rem;">Express Same-Day</h3>
          <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.25rem;">
            Speedy, urgent deliveries across key metropolitan hubs dispatched, and delivered within hours.
          </p>
          <a href="<?= BASE_URL ?>/services#express" style="font-weight: 700; color: var(--primary-royal); font-size: 0.9rem;">Learn More &rarr;</a>
        </div>
      </div>
    </div>
  </section>

  <!-- LIVE STATISTICS STATS SECTION -->
  <section class="section-bg-gray">
    <div class="container grid grid-4" style="text-align: center;">
      <div class="reveal" style="padding: 1rem;">
        <h3 class="counting-number text-gradient" data-target="5" data-suffix="M+" style="font-size: 3.5rem; font-weight: 900; margin-bottom: 0.5rem;">0M+</h3>
        <p style="color: var(--text-muted); font-weight: 600;">Shipments Dispatched</p>
      </div>
      <div class="reveal" style="padding: 1rem;">
        <h3 class="counting-number text-gradient" data-target="150" data-suffix="+" style="font-size: 3.5rem; font-weight: 900; margin-bottom: 0.5rem;">0+</h3>
        <p style="color: var(--text-muted); font-weight: 600;">Distribution Hubs</p>
      </div>
      <div class="reveal" style="padding: 1rem;">
        <h3 class="counting-number text-gradient" data-target="99" data-suffix=".9%" style="font-size: 3.5rem; font-weight: 900; margin-bottom: 0.5rem;">0%</h3>
        <p style="color: var(--text-muted); font-weight: 600;">Successful Deliveries</p>
      </div>
      <div class="reveal" style="padding: 1rem;">
        <h3 class="counting-number text-gradient" data-target="12" data-suffix="+" style="font-size: 3.5rem; font-weight: 900; margin-bottom: 0.5rem;">0+</h3>
        <p style="color: var(--text-muted); font-weight: 600;">Integrated Carriers</p>
      </div>
    </div>
  </section>

  <!-- QUICK PRICING COMPARISON PREVIEW -->
  <section>
    <div class="container">
      <div class="section-header reveal">
        <span class="badge badge-yellow">Rate Matcher</span>
        <h2>Instant Courier Price Match</h2>
        <p>Estimate base shipping rates across major courier channels dynamically before booking.</p>
      </div>
      
      <div class="card-glass reveal" style="max-width: 800px; margin: 0 auto; padding: 2.5rem;">
        <form id="calculator-form" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 2rem; align-items: flex-end;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="calc-origin">Origin City</label>
            <select id="calc-origin" class="form-control" required>
              <option value="karachi">Karachi</option>
              <option value="lahore">Lahore</option>
              <option value="islamabad">Islamabad</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="calc-destination">Destination City</label>
            <select id="calc-destination" class="form-control" required>
              <option value="lahore">Lahore</option>
              <option value="karachi">Karachi</option>
              <option value="islamabad">Islamabad</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="calc-weight">Weight (kg)</label>
            <input type="number" id="calc-weight" min="0.1" step="0.1" value="1.0" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary btn-magnetic" style="height: 48px;">Compare Rates</button>
        </form>

        <div id="calculator-results-section" style="display: none;">
          <h4 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom: 1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Partner Quotations</h4>
          <div id="calculator-results-grid" class="grid grid-2">
            <!-- Dynamically populated from pages.js -->
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS SLIDER -->
  <section class="section-bg-gray">
    <div class="container">
      <div class="section-header reveal">
        <span class="badge badge-primary">Client Reviews</span>
        <h2>Trusted by Thousands of Brands</h2>
        <p>See why scaling e-commerce merchants and enterprise operations choose Multi Courier Solutions.</p>
      </div>
      
      <div class="grid grid-3" style="margin-bottom: 2rem;">
        <div class="card-glass reveal" style="background:#ffffff;">
          <span style="color:var(--accent-yellow); font-size:1.5rem;">★★★★★</span>
          <p style="color:var(--text-muted); font-size:0.95rem; margin:1rem 0; line-height:1.7;">
            "Integrating MCS API allowed our online apparel store to automate dispatch. Delivery time decreased by 20%, and cash settlements are prompt!"
          </p>
          <div style="display:flex; align-items:center; gap:0.75rem;">
            <div style="width:40px; height:40px; border-radius:50%; background:#CBD5E1; display:flex; align-items:center; justify-content:center; font-weight:700; color:var(--primary-navy);">SM</div>
            <div>
              <h4 style="font-size:0.95rem; font-weight:700; color:var(--primary-navy);">Sara Malik</h4>
              <span style="font-size:0.8rem; color:var(--text-muted);">Operations Lead, Threadworks</span>
            </div>
          </div>
        </div>

        <div class="card-glass reveal" style="background:#ffffff; border-color: rgba(47, 128, 237, 0.15);">
          <span style="color:var(--accent-yellow); font-size:1.5rem;">★★★★★</span>
          <p style="color:var(--text-muted); font-size:0.95rem; margin:1rem 0; line-height:1.7;">
            "Same-day delivery service has been a total game-changer for our organic product line. Absolute lifesaver for last-mile logistics."
          </p>
          <div style="display:flex; align-items:center; gap:0.75rem;">
            <div style="width:40px; height:40px; border-radius:50%; background:#CBD5E1; display:flex; align-items:center; justify-content:center; font-weight:700; color:var(--primary-navy);">AH</div>
            <div>
              <h4 style="font-size:0.95rem; font-weight:700; color:var(--primary-navy);">Asim Habib</h4>
              <span style="font-size:0.8rem; color:var(--text-muted);">Founder, BioGarden Co.</span>
            </div>
          </div>
        </div>

        <div class="card-glass reveal" style="background:#ffffff;">
          <span style="color:var(--accent-yellow); font-size:1.5rem;">★★★★★</span>
          <p style="color:var(--text-muted); font-size:0.95rem; margin:1rem 0; line-height:1.7;">
            "We coordinate bulk container shipping through their corporate solutions team. Professional logistics support, automated cargo routing, and complete security."
          </p>
          <div style="display:flex; align-items:center; gap:0.75rem;">
            <div style="width:40px; height:40px; border-radius:50%; background:#CBD5E1; display:flex; align-items:center; justify-content:center; font-weight:700; color:var(--primary-navy);">ZN</div>
            <div>
              <h4 style="font-size:0.95rem; font-weight:700; color:var(--primary-navy);">Zain Naqvi</h4>
              <span style="font-size:0.8rem; color:var(--text-muted);">Supply Chain Manager, Apex Tech</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CALL TO ACTION SECTION -->
  <section style="background: linear-gradient(135deg, var(--primary-navy) 0%, #152842 100%); color: #ffffff; padding: 6rem 0;">
    <div class="container" style="text-align: center; max-width: 800px;">
      <span class="badge badge-yellow" style="color: #ffffff;">Ready to Dispatch?</span>
      <h2 style="font-size: 2.75rem; font-weight: 900; margin:1rem 0 1.5rem 0; line-height:1.2; letter-spacing:-0.02em;">
        Optimize Your Logistics Journey Today
      </h2>
      <p style="color: #94A3B8; font-size: 1.1rem; margin-bottom: 2.5rem; line-height:1.8;">
        Join thousands of successful businesses that rely on our custom shipping booking workflows, fast API syncs, and dedicated customer support networks.
      </p>
      <div style="display: flex; gap: 1.25rem; justify-content: center; align-items: center; flex-wrap: wrap;">
        <a href="<?= BASE_URL ?>/book" class="btn btn-accent btn-magnetic" style="padding: 0.9rem 2.2rem;">Book A Parcel</a>
        <a href="<?= BASE_URL ?>/contact" class="btn btn-outline btn-magnetic" style="border-color:#ffffff; color:#ffffff; padding: 0.9rem 2.2rem;">Speak to an Expert</a>
      </div>
    </div>
  </section>
</main>
