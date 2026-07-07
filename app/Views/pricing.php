<?php
/**
 * Pricing Plans View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- PAGE HERO -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('pricing', 'hero', 'badge', 'SaaS Plans') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('pricing', 'hero', 'title', 'Simple, Transparent <span class="text-gradient">Pricing</span>') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('pricing', 'hero', 'desc', 'Choose the shipping allocation that fits your monthly dispatch volume. Cancel or scale tiers anytime.') ?>
      </p>
    </div>
  </section>

  <!-- CARDS TIERS -->
  <section style="padding-top:0;">
    <div class="container">
      
      <!-- Monthly/Annual Toggle -->
      <div style="display:flex; justify-content:center; align-items:center; gap:1rem; margin-bottom:4rem;">
        <span style="font-weight:700; color:var(--text-muted);">Monthly Billing</span>
        <label class="toggle-switch">
          <input type="checkbox" id="pricing-period-toggle" class="toggle-input">
          <div class="toggle-label"></div>
          <span style="font-weight:700; color:var(--primary-navy);">Annual Savings (Save 20%)</span>
        </label>
      </div>

      <div class="grid grid-3" style="align-items:stretch;">
        <!-- Starter -->
        <div class="card-glass pricing-card reveal">
          <div class="pricing-header">
            <h3 class="pricing-title">Starter Account</h3>
            <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:1.5rem;">For individuals & new sellers</p>
            <div class="pricing-price" id="price-starter">Rs. 2,500<span>/mo</span></div>
          </div>
          <ul class="pricing-features">
            <li>Up to 100 Shipments / Month</li>
            <li>TCS & Leopards Integrations</li>
            <li>Basic SMS Alerts</li>
            <li class="disabled">Developer REST API access</li>
            <li class="disabled">Dedicated Accounts Manager</li>
          </ul>
          <a href="<?= BASE_URL ?>/book" class="btn btn-outline" style="width:100%; margin-top:2rem;">Activate Plan</a>
        </div>

        <!-- Professional -->
        <div class="card-glass pricing-card premium reveal">
          <div class="pricing-header">
            <h3 class="pricing-title">Professional SaaS</h3>
            <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:1.5rem;">For scaling Shopify / WooCommerce brands</p>
            <div class="pricing-price" id="price-pro">Rs. 8,000<span>/mo</span></div>
          </div>
          <ul class="pricing-features">
            <li>Up to 1,500 Shipments / Month</li>
            <li>All 5 Integrated Courier Partners</li>
            <li>Branded Tracking Pages</li>
            <li>Developer REST API access</li>
            <li class="disabled">Dedicated Accounts Manager</li>
          </ul>
          <a href="<?= BASE_URL ?>/book" class="btn btn-primary" style="width:100%; margin-top:2rem;">Start Free Trial</a>
        </div>

        <!-- Enterprise -->
        <div class="card-glass pricing-card reveal">
          <div class="pricing-header">
            <h3 class="pricing-title">Enterprise Cargo</h3>
            <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:1.5rem;">For large operations & warehouses</p>
            <div class="pricing-price" id="price-enterprise">Rs. 25,000<span>/mo</span></div>
          </div>
          <ul class="pricing-features">
            <li>Unlimited Monthly Shipments</li>
            <li>Direct Warehousing Fulfillment</li>
            <li>Custom Webhook integrations</li>
            <li>Developer REST API access</li>
            <li>Dedicated Accounts Manager</li>
          </ul>
          <a href="<?= BASE_URL ?>/contact" class="btn btn-outline" style="width:100%; margin-top:2rem;">Contact Sales</a>
        </div>
      </div>

    </div>
  </section>

  <!-- DETAILED FEATURES TABLE -->
  <section class="section-bg-gray">
    <div class="container">
      <div class="section-header reveal">
        <h2>Detailed Feature Matrix</h2>
        <p>Examine and compare specific system permissions across our standard plans.</p>
      </div>

      <div class="table-wrapper reveal">
        <table>
          <thead>
            <tr>
              <th>Feature Capability</th>
              <th>Starter</th>
              <th>Professional</th>
              <th>Enterprise</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="font-weight:700; color:var(--primary-navy);">Monthly Parcel Volume</td>
              <td>100 shipments</td>
              <td>1,500 shipments</td>
              <td>Unlimited</td>
            </tr>
            <tr>
              <td style="font-weight:700; color:var(--primary-navy);">Partner Network</td>
              <td>TCS / Leopards</td>
              <td>All Partners</td>
              <td>All Partners + Cargo</td>
            </tr>
            <tr>
              <td style="font-weight:700; color:var(--primary-navy);">SMS Tracking Alerts</td>
              <td>Standard</td>
              <td>Branded Shop Header</td>
              <td>Custom Sender ID</td>
            </tr>
            <tr>
              <td style="font-weight:700; color:var(--primary-navy);">API Sandbox / Keys</td>
              <td>✕</td>
              <td>✓</td>
              <td>✓</td>
            </tr>
            <tr>
              <td style="font-weight:700; color:var(--primary-navy);">Support Channel</td>
              <td>Email only</td>
              <td>Chat & Phone (9-5)</td>
              <td>24/7 Priority Manager</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</main>

<!-- Interactive pricing toggle calculations script -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('pricing-period-toggle');
    const starterText = document.getElementById('price-starter');
    const proText = document.getElementById('price-pro');
    const enterpriseText = document.getElementById('price-enterprise');

    if (toggle) {
      toggle.addEventListener('change', () => {
        if (toggle.checked) {
          // Annual rates (20% off)
          starterText.innerHTML = 'Rs. 2,000<span>/mo</span>';
          proText.innerHTML = 'Rs. 6,400<span>/mo</span>';
          enterpriseText.innerHTML = 'Rs. 20,000<span>/mo</span>';
        } else {
          // Monthly rates
          starterText.innerHTML = 'Rs. 2,500<span>/mo</span>';
          proText.innerHTML = 'Rs. 8,000<span>/mo</span>';
          enterpriseText.innerHTML = 'Rs. 25,000<span>/mo</span>';
        }
      });
    }
  });
</script>
