<?php
/**
 * Corporate Solutions View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- PAGE HERO -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('corporate', 'hero', 'badge', 'Enterprise SaaS') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('corporate', 'hero', 'title', 'Enterprise <span class="text-gradient">Logistics Engine</span>') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('corporate', 'hero', 'desc', 'Automate bulk bookings, manage inventory syncs, sync tracking waybills, and consolidate payments in a single database.') ?>
      </p>
    </div>
  </section>

  <!-- DASHBOARD PREVIEW STYLE UI -->
  <section style="padding-top:0;">
    <div class="container">
      <div class="section-header reveal">
        <h2>Unified Corporate Dashboard</h2>
        <p>Consolidated data overview displaying delivery margins, pending orders, and logistics statuses.</p>
      </div>

      <div class="card-glass reveal" style="padding:1.5rem; border:1px solid rgba(47,128,237,0.15); box-shadow:var(--shadow-lg); background-color:#ffffff; overflow:hidden;">
        <!-- Mock Navbar -->
        <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:1.25rem; border-bottom:1px solid var(--border-color); margin-bottom:1.5rem;">
          <div style="display:flex; align-items:center; gap:0.5rem;">
            <span style="width:10px; height:10px; border-radius:50%; background-color:#10B981; display:inline-block;"></span>
            <span style="font-weight:800; font-size:0.9rem; color:var(--primary-navy);">LIVE MERCHANT CORE</span>
          </div>
          <div style="font-size:0.85rem; color:var(--text-muted);">Welcome, <strong>Apex Outfitters</strong></div>
        </div>

        <!-- Mock metrics grid -->
        <div class="grid grid-4" style="gap:1rem; margin-bottom:1.5rem;">
          <div style="background:var(--bg-light-gray); padding:1rem; border-radius:var(--radius-sm); border:1px solid var(--border-color);">
            <span style="font-size:0.8rem; color:var(--text-muted); font-weight:600;">COD PENDING SETTLEMENT</span>
            <h4 style="font-size:1.5rem; font-weight:800; color:var(--primary-navy); margin-top:0.25rem;">Rs. 248,300</h4>
          </div>
          <div style="background:var(--bg-light-gray); padding:1rem; border-radius:var(--radius-sm); border:1px solid var(--border-color);">
            <span style="font-size:0.8rem; color:var(--text-muted); font-weight:600;">ACTIVE SHIPMENTS</span>
            <h4 style="font-size:1.5rem; font-weight:800; color:var(--primary-royal); margin-top:0.25rem;">142 Parcels</h4>
          </div>
          <div style="background:var(--bg-light-gray); padding:1rem; border-radius:var(--radius-sm); border:1px solid var(--border-color);">
            <span style="font-size:0.8rem; color:var(--text-muted); font-weight:600;">DELIVERED THIS WEEK</span>
            <h4 style="font-size:1.5rem; font-weight:800; color:#10B981; margin-top:0.25rem;">1,289 Items</h4>
          </div>
          <div style="background:var(--bg-light-gray); padding:1rem; border-radius:var(--radius-sm); border:1px solid var(--border-color);">
            <span style="font-size:0.8rem; color:var(--text-muted); font-weight:600;">DELIVERY RATIO</span>
            <h4 style="font-size:1.5rem; font-weight:800; color:var(--accent-orange); margin-top:0.25rem;">98.4%</h4>
          </div>
        </div>

        <!-- Mock table of parcels -->
        <div class="table-wrapper" style="margin-bottom:0; box-shadow:none; border-radius:var(--radius-sm);">
          <table>
            <thead>
              <tr>
                <th>Waybill ID</th>
                <th>Receiver</th>
                <th>Destination</th>
                <th>Status</th>
                <th>Settlement</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td style="font-weight:700; color:var(--primary-royal);">MCS-7829-PK</td>
                <td>Zahid Ali</td>
                <td>Lahore</td>
                <td><span class="badge badge-primary" style="margin:0; font-size:0.75rem;">In Transit</span></td>
                <td>Pending</td>
              </tr>
              <tr>
                <td style="font-weight:700; color:var(--primary-royal);">MCS-5921-PK</td>
                <td>Mariam Begum</td>
                <td>Islamabad</td>
                <td><span class="badge badge-yellow" style="margin:0; font-size:0.75rem; background-color:rgba(16, 185, 129, 0.15); color:#10B981;">Delivered</span></td>
                <td style="color:#10B981; font-weight:700;">Cleared</td>
              </tr>
              <tr>
                <td style="font-weight:700; color:var(--primary-royal);">MCS-4819-PK</td>
                <td>Bilal Lodhi</td>
                <td>Peshawar</td>
                <td><span class="badge badge-primary" style="margin:0; font-size:0.75rem; background-color:rgba(198, 90, 30, 0.1); color:var(--accent-orange);">Out For Delivery</span></td>
                <td>Pending</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <!-- API INTEGRATION SHOWCASE -->
  <section>
    <div class="container grid grid-2" style="align-items: center; gap: 4rem;">
      <div class="reveal">
        <span class="badge badge-primary">Developer Portal</span>
        <h2 style="font-size: 2rem; font-weight: 800; color: var(--primary-navy); margin-bottom: 1.25rem;">
          Automate Orders with our Developer API
        </h2>
        <p style="color: var(--text-muted); font-size: 1.05rem; line-height: 1.7; margin-bottom: 1.5rem;">
          Connect your ERP, shop backend, or warehouse management database directly to our shipment generator. Retrieve live courier rates, print barcode labels, and register pickups automatically.
        </p>
        <ul class="pricing-features" style="margin-bottom:2rem;">
          <li>RESTful APIs with complete SDK logs</li>
          <li>99.99% Server uptime guarantees</li>
          <li>Webhook responses on milestone updates</li>
        </ul>
      </div>

      <!-- Dynamic code snippet box -->
      <div class="reveal">
        <div class="card-glass" style="padding:0; background:#0F172A; border-color:rgba(255,255,255,0.1); box-shadow:var(--shadow-lg); overflow:hidden;">
          <!-- Selector Tabs -->
          <div style="display:flex; background:#1E293B; border-bottom:1px solid rgba(255,255,255,0.08);">
            <button class="api-tab active" onclick="switchApiTab('curl')">cURL</button>
            <button class="api-tab" onclick="switchApiTab('node')">Node.js</button>
            <button class="api-tab" onclick="switchApiTab('python')">Python</button>
          </div>
          
          <!-- Code Panels -->
          <div style="padding:1.5rem; font-family:'Courier New', monospace; font-size:0.85rem; color:#38BDF8; overflow-x:auto; min-height:180px;">
            <!-- cURL -->
            <pre id="api-code-curl" class="api-code-block" style="margin:0; white-space:pre-wrap;">
<span style="color:#64748B;"># Trigger new booking waybill registration</span>
curl -X POST "https://api.multicourier.com/v1/shipments" \
  -H "Authorization: Bearer SECRET_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "weight": 1.5,
    "destination": "Lahore",
    "cod_amount": 1200
  }'</pre>

            <!-- Node.js -->
            <pre id="api-code-node" class="api-code-block" style="display:none; margin:0; white-space:pre-wrap;">
<span style="color:#64748B;">// Node.js dispatch automation request</span>
const axios = require('axios');

axios.post('https://api.multicourier.com/v1/shipments', {
  weight: 1.5,
  destination: 'Lahore',
  cod_amount: 1200
}, {
  headers: { 'Authorization': 'Bearer SECRET_TOKEN' }
})
.then(res => console.log(res.data.tracking_id));</pre>

            <!-- Python -->
            <pre id="api-code-python" class="api-code-block" style="display:none; margin:0; white-space:pre-wrap;">
<span style="color:#64748B;"># Python requests client implementation</span>
import requests

headers = { "Authorization": "Bearer SECRET_TOKEN" }
payload = {
    "weight": 1.5,
    "destination": "Lahore",
    "cod_amount": 1200
}

response = requests.post(
    "https://api.multicourier.com/v1/shipments",
    json=payload,
    headers=headers
)
print(response.json()["tracking_id"])</pre>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
  function switchApiTab(lang) {
    // Deactivate other tabs
    const tabs = document.querySelectorAll('.api-tab');
    tabs.forEach(tab => tab.classList.remove('active'));

    // Highlight active tab
    const clickedTab = Array.from(tabs).find(t => t.textContent.toLowerCase().includes(lang === 'node' ? 'node' : lang));
    if (clickedTab) clickedTab.classList.add('active');

    // Hide all panels
    const codes = document.querySelectorAll('.api-code-block');
    codes.forEach(c => c.style.display = 'none');

    // Show selected panel
    document.getElementById(`api-code-${lang}`).style.display = 'block';
  }
</script>

<!-- Custom internal styles -->
<style>
  .api-tab {
    flex: 1;
    padding: 0.75rem;
    color: #94A3B8;
    font-weight: 700;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    cursor: pointer;
    text-align: center;
    transition: var(--transition-fast);
    background: none;
    border: none;
  }
  .api-tab:hover {
    color: #ffffff;
    background-color: rgba(255,255,255,0.02);
  }
  .api-tab.active {
    color: var(--primary-sky);
    background-color: rgba(255,255,255,0.05);
    border-bottom: 2px solid var(--primary-sky);
  }
</style>
