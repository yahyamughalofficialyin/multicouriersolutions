<?php
/**
 * 404 View
 * Multi Courier Solutions PHP MVC
 */
?>

<main style="display:flex; align-items:center; min-height: calc(100vh - 85px - 400px); padding: 5rem 0;">
  <div class="container" style="max-width: 550px; text-align: center;">
    <div class="card-glass reveal" style="padding:3rem; box-shadow:var(--shadow-lg);">
      
      <!-- Custom Broken Route SVG -->
      <svg viewBox="0 0 150 100" style="width:120px; height:80px; margin:0 auto 2rem auto; display:block;">
        <circle cx="20" cy="80" r="8" fill="var(--primary-navy)" />
        <circle cx="130" cy="20" r="8" fill="var(--accent-orange)" class="pulse-pin" style="transform-origin:130px 20px;" />
        <path d="M20,80 Q75,70 130,20" stroke="#CBD5E1" stroke-width="3" fill="none" class="broken-path" />
        <line x1="65" y1="40" x2="85" y2="60" stroke="var(--accent-orange)" stroke-width="4" stroke-linecap="round" />
        <line x1="85" y1="40" x2="65" y2="60" stroke="var(--accent-orange)" stroke-width="4" stroke-linecap="round" />
      </svg>

      <h1 style="font-size: 5rem; font-weight: 900; color: var(--primary-navy); line-height: 1; margin-bottom: 0.5rem; letter-spacing: -0.05em;">404</h1>
      <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--primary-navy); margin-bottom: 1rem;">Route Not Found</h2>
      <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 2rem; line-height: 1.6;">
        The page connection line you requested appears broken. Let's redirect your cargo back to home base.
      </p>

      <a href="<?= BASE_URL ?>/" class="btn btn-primary btn-magnetic" style="width: 100%;">Back to Homepage</a>
    </div>
  </div>
</main>
