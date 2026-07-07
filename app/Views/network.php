<?php
/**
 * Coverage Network View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- PAGE HERO -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('network', 'hero', 'badge', 'Map Portal') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('network', 'hero', 'title', 'Interactive <span class="text-gradient">Logistics Network</span>') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('network', 'hero', 'desc', 'Hover or click on our distribution hubs below to trace active cargo corridors, express routes, and terminal operational states.') ?>
      </p>
    </div>
  </section>

  <!-- INTERACTIVE MAP LAYOUT GRID -->
  <section style="padding-top:0;">
    <div class="container grid grid-2" style="grid-template-columns: 1.1fr 1.9fr; gap:3rem; align-items: flex-start;">
      
      <!-- LEFT COLUMN: SIDEBAR LIST AND SEARCH -->
      <div style="display:flex; flex-direction:column; gap:2rem;">
        
        <div class="card-glass reveal" style="padding:1.75rem;">
          <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1rem;">Distribution Terminals</h3>
          
          <div style="display:flex; flex-direction:column; gap:0.5rem;">
            <button class="network-sidebar-item active" data-hub-id="khi">Karachi Mega Terminal</button>
            <button class="network-sidebar-item" data-hub-id="lhr">Lahore Hub Depot</button>
            <button class="network-sidebar-item" data-hub-id="isb">Islamabad Sorting Center</button>
            <button class="network-sidebar-item" data-hub-id="pew">Peshawar Express Center</button>
            <button class="network-sidebar-item" data-hub-id="qta">Quetta Transit Facility</button>
            <button class="network-sidebar-item" data-hub-id="mux">Multan Logistics Depot</button>
            <button class="network-sidebar-item" data-hub-id="lyp">Faisalabad Distribution Center</button>
            <button class="network-sidebar-item" data-hub-id="skt">Sialkot Air Gateway</button>
          </div>
        </div>

        <!-- Output Node Panel -->
        <div id="network-city-details">
          <!-- Populated via network-map.js -->
        </div>

      </div>

      <!-- RIGHT COLUMN: INTERACTIVE SVG MAP -->
      <div id="network-map-wrapper" class="reveal" style="min-height: 480px; display: flex; align-items: center; justify-content: center;">
        <!-- SVG Map injected dynamically via network-map.js -->
      </div>

    </div>
  </section>
</main>

<script>
  // Dynamically load the network-map.js script if not loaded
  document.addEventListener("DOMContentLoaded", () => {
    if (typeof initNetworkMap !== 'function') {
      const script = document.createElement('script');
      script.src = "<?= BASE_URL ?>/public/js/network-map.js";
      script.defer = true;
      document.body.appendChild(script);
    }
  });
</script>

<!-- Sidebar Button Styling overrides -->
<style>
  .network-sidebar-item {
    width: 100%;
    text-align: left;
    padding: 0.85rem 1.1rem;
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--text-dark);
    background-color: var(--bg-soft-white);
    border: 1px solid var(--border-color);
    cursor: pointer;
    transition: var(--transition-fast);
  }
  .network-sidebar-item:hover,
  .network-sidebar-item.active {
    color: #ffffff;
    background-color: var(--primary-royal);
    border-color: var(--primary-royal);
    transform: translateX(4px);
  }
</style>
