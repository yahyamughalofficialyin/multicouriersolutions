<?php
/**
 * Booking Success Page View
 * Multi Courier Solutions PHP MVC
 */
?>

<main style="display:flex; align-items:center; min-height: calc(100vh - 85px - 400px); padding: 5rem 0;">
  <div class="container" style="max-width: 550px; text-align: center;">
    <div class="card-glass reveal" style="padding: 3rem; box-shadow: var(--shadow-lg);">
      
      <!-- Animated Checkmark SVG -->
      <div style="width:80px; height:80px; border-radius:50%; background-color:#DEF7EC; display:flex; align-items:center; justify-content:center; margin:0 auto 2rem auto;" class="success-icon-animation">
        <svg viewBox="0 0 24 24" style="width:40px; height:40px; fill:#03543F;"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
      </div>

      <h1 style="font-size:2.25rem; font-weight:900; color:var(--primary-navy); margin-bottom:0.75rem; letter-spacing:-0.02em;">Booking Confirmed!</h1>
      <p style="color:var(--text-muted); font-size:1rem; margin-bottom:2rem; line-height:1.6;">
        Your parcel dispatch request has been registered. The airway bill PDF is ready, and a dispatch rider is scheduled for pickup.
      </p>

      <!-- Tracking code box -->
      <div style="background:var(--bg-light-gray); border:1px solid var(--border-color); border-radius:var(--radius-sm); padding:1.25rem; margin-bottom:2rem;">
        <span style="font-size:0.8rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; display:block; margin-bottom:0.25rem;">WAYBILL TRACKING KEY</span>
        <span id="success-tracking-id" style="font-size:1.5rem; font-weight:900; color:var(--primary-royal); letter-spacing:1px;"><?= htmlspecialchars($trackId) ?></span>
      </div>

      <div style="display:flex; flex-direction:column; gap:0.75rem;">
        <a href="<?= BASE_URL ?>/track?id=<?= urlencode($trackId) ?>" id="success-track-btn" class="btn btn-primary btn-magnetic" style="width:100%;">Track Live Shipment &rarr;</a>
        <a href="<?= BASE_URL ?>/" class="btn btn-outline btn-magnetic" style="width:100%;">Return to Homepage</a>
      </div>

    </div>
  </div>
</main>
