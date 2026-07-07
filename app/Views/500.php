<?php
/**
 * 500 Server Error View
 * Multi Courier Solutions PHP MVC
 */
?>

<main style="display:flex; align-items:center; min-height: calc(100vh - 85px - 400px); padding: 5rem 0;">
  <div class="container" style="max-width: 550px; text-align: center;">
    <div class="card-glass reveal" style="padding:3rem; box-shadow:var(--shadow-lg);">
      
      <!-- Custom Server Blown SVG -->
      <svg viewBox="0 0 150 100" style="width:120px; height:80px; margin:0 auto 2rem auto; display:block;">
        <!-- Server Box -->
        <rect x="25" y="10" width="100" height="80" rx="8" fill="var(--primary-navy)" />
        <line x1="25" y1="36" x2="125" y2="36" stroke="#ffffff" stroke-width="1.5" opacity="0.15" />
        <line x1="25" y1="63" x2="125" y2="63" stroke="#ffffff" stroke-width="1.5" opacity="0.15" />
        
        <!-- Blinking lights -->
        <circle cx="45" cy="23" r="4" fill="#EF4444" class="pulse-pin" style="transform-origin:45px 23px;" />
        <circle cx="45" cy="50" r="4" fill="#EF4444" />
        <circle cx="45" cy="77" r="4" fill="#F59E0B" />
        
        <rect x="65" y="21" width="45" height="4" rx="2" fill="rgba(255,255,255,0.2)" />
        <rect x="65" y="48" width="45" height="4" rx="2" fill="rgba(255,255,255,0.2)" />
        <rect x="65" y="75" width="45" height="4" rx="2" fill="rgba(255,255,255,0.2)" />
      </svg>

      <h1 style="font-size: 5rem; font-weight: 900; color: var(--primary-navy); line-height: 1; margin-bottom: 0.5rem; letter-spacing: -0.05em;">500</h1>
      <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--primary-navy); margin-bottom: 1rem;">Internal Server Error</h2>
      <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 2rem; line-height: 1.6;">
        Our logistics servers encountered a fuse failure or conveyor belt jam. Our technicians have been notified.
      </p>

      <a href="<?= BASE_URL ?>/" class="btn btn-primary btn-magnetic" style="width: 100%;">Back to Homepage</a>
    </div>
  </div>
</main>
