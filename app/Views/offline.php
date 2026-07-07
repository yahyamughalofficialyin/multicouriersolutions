<?php
/**
 * Offline Mode View
 * Multi Courier Solutions PHP MVC
 */
?>

<main style="display:flex; align-items:center; min-height: calc(100vh - 85px - 400px); padding: 5rem 0;">
  <div class="container" style="max-width: 550px; text-align: center;">
    <div class="card-glass reveal" style="padding:3rem; box-shadow:var(--shadow-lg);">
      
      <!-- Custom Offline Wifi SVG -->
      <svg viewBox="0 0 150 100" style="width:120px; height:80px; margin:0 auto 2rem auto; display:block;">
        <!-- wifi arcs -->
        <path d="M25,80 A65,65 0 0,1 125,80" fill="none" stroke="#CBD5E1" stroke-width="6" stroke-linecap="round" />
        <path d="M45,80 A40,40 0 0,1 105,80" fill="none" stroke="#CBD5E1" stroke-width="6" stroke-linecap="round" />
        <circle cx="75" cy="80" r="8" fill="var(--primary-navy)" />
        
        <!-- crossed slash -->
        <line x1="25" y1="20" x2="125" y2="90" stroke="var(--accent-orange)" stroke-width="6" stroke-linecap="round" />
      </svg>

      <h1 style="font-size: 2.25rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 1rem; letter-spacing: -0.02em;">Connection Lost</h1>
      <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 2rem; line-height: 1.6;">
        Your device lost contact with our database portal. Please review your internet connection and reload the screen.
      </p>

      <!-- Offline checklist -->
      <div style="background:var(--bg-light-gray); border:1px solid var(--border-color); border-radius:var(--radius-sm); padding:1rem 1.5rem; text-align:left; margin-bottom:2rem; font-size:0.9rem; color:var(--text-dark);">
        <h4 style="font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">While you are offline:</h4>
        <ul style="padding-left:1.25rem; display:flex; flex-direction:column; gap:0.4rem;">
          <li>Call our support lines at <strong><?= htmlspecialchars($support_phone) ?></strong></li>
          <li>Verify printed paper airway bills manually</li>
          <li>Courier riders will still execute pre-scheduled pickups</li>
        </ul>
      </div>

      <button onclick="window.location.reload();" class="btn btn-primary btn-magnetic" style="width: 100%;">Retry Connection</button>
    </div>
  </div>
</main>
