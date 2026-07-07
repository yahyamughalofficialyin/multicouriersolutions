<?php
/**
 * Mobile Tracking App View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <section class="mesh-bg" style="padding: 6rem 0 4rem 0;">
    <div class="container grid grid-2" style="align-items: center; gap: 4rem;">
      
      <!-- LEFT: APP DETAIL -->
      <div class="reveal">
        <span class="badge badge-primary"><?= \App\Models\PageContent::get('mobile-app', 'hero', 'badge', 'Now Available') ?></span>
        <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 1.5rem; letter-spacing: -0.02em;">
          <?= \App\Models\PageContent::get('mobile-app', 'hero', 'title', 'Logistics in the <span class="text-gradient">Palm of Your Hand</span>') ?>
        </h1>
        <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 1.7; margin-bottom: 2rem; max-width: 500px;">
          <?= \App\Models\PageContent::get('mobile-app', 'hero', 'desc', 'Download our mobile client on iOS and Android. Scan parcels, trace delivery riders in real-time, generate instant waybills, and receive instant push updates.') ?>
        </p>

        <div style="display:flex; flex-direction:column; gap:1.25rem; margin-bottom:2.5rem;">
          <div style="display:flex; gap:1rem; align-items:flex-start;">
            <div style="width:24px; height:24px; border-radius:50%; background:rgba(47,128,237,0.1); display:flex; align-items:center; justify-content:center; color:var(--primary-royal); font-weight:bold; flex-shrink:0;">✓</div>
            <p style="font-size:0.95rem; color:var(--text-muted);"><strong>Live Rider Radar:</strong> Watch last-mile scooter riders move directly on your terminal map.</p>
          </div>
          <div style="display:flex; gap:1rem; align-items:flex-start;">
            <div style="width:24px; height:24px; border-radius:50%; background:rgba(47,128,237,0.1); display:flex; align-items:center; justify-content:center; color:var(--primary-royal); font-weight:bold; flex-shrink:0;">✓</div>
            <p style="font-size:0.95rem; color:var(--text-muted);"><strong>Fast Camera Scanner:</strong> Point your device camera at any barcode waybill label to trace or verify.</p>
          </div>
          <div style="display:flex; gap:1rem; align-items:flex-start;">
            <div style="width:24px; height:24px; border-radius:50%; background:rgba(47,128,237,0.1); display:flex; align-items:center; justify-content:center; color:var(--primary-royal); font-weight:bold; flex-shrink:0;">✓</div>
            <p style="font-size:0.95rem; color:var(--text-muted);"><strong>Instant Push Logs:</strong> Stay informed of delivery events, arrivals, and handovers instantly.</p>
          </div>
        </div>

        <!-- Download store buttons -->
        <div style="display:flex; gap:1rem; flex-wrap:wrap;">
          <!-- Mock App Store Button -->
          <a href="#" class="btn btn-secondary btn-magnetic" style="background:#000000; padding:0.6rem 1.5rem; display:flex; align-items:center; gap:0.5rem;">
            <span style="font-size:0.65rem; text-transform:uppercase; text-align:left; display:block;">Download on the<br><strong style="font-size:1.05rem;">App Store</strong></span>
          </a>
          <!-- Mock Play Store Button -->
          <a href="#" class="btn btn-secondary btn-magnetic" style="background:#000000; padding:0.6rem 1.5rem; display:flex; align-items:center; gap:0.5rem;">
            <span style="font-size:0.65rem; text-transform:uppercase; text-align:left; display:block;">Get it on<br><strong style="font-size:1.05rem;">Google Play</strong></span>
          </a>
        </div>
      </div>

      <!-- RIGHT: IPHONE MOCKUP -->
      <div class="reveal" style="display:flex; justify-content:center;">
        <!-- Custom HTML/CSS Mobile Phone Mockup Frame -->
        <div style="width:280px; height:560px; border:10px solid #1E293B; border-radius:36px; background:#ffffff; box-shadow:var(--shadow-lg); position:relative; overflow:hidden; padding:12px;">
          <!-- Speaker Ear-piece Notch -->
          <div style="width:110px; height:18px; background:#1E293B; border-radius:0 0 14px 14px; position:absolute; top:0; left:50%; transform:translateX(-50%); z-index:10;"></div>
          
          <!-- App UI Screen inside device -->
          <div style="height:100%; background:var(--bg-soft-white); border-radius:24px; display:flex; flex-direction:column; justify-content:space-between; padding:1.25rem 0.85rem; overflow:hidden;">
            <!-- Mini app header -->
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:0.75rem;">
              <span style="font-weight:900; font-size:0.75rem; color:var(--primary-navy);">MULTI COURIER</span>
              <span style="font-size:0.7rem; color:var(--text-muted); font-weight:700;">LIVE MAP</span>
            </div>
            
            <!-- Mini map block -->
            <div style="height:160px; border-radius:12px; background:#EEF2F7; border:1px solid var(--border-color); display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden;">
              <!-- Mock SVG route -->
              <svg viewBox="0 0 150 150" style="width:100%; height:100%;">
                <circle cx="75" cy="75" r="50" fill="rgba(47,128,237,0.05)"/>
                <path d="M20,130 Q75,75 130,20" stroke="var(--primary-royal)" stroke-width="2.5" fill="none" stroke-dasharray="4" class="route-path"/>
                <!-- GPS dots -->
                <circle cx="20" cy="130" r="5" fill="var(--primary-navy)"/>
                <circle cx="130" cy="20" r="6" fill="var(--accent-yellow)" class="pulse-yellow-pin" style="transform-origin: 130px 20px;"/>
              </svg>
              <div style="position:absolute; bottom:8px; left:8px; background:rgba(255,255,255,0.8); backdrop-filter:blur(4px); padding:2px 6px; font-size:0.6rem; border-radius:4px; font-weight:700; color:var(--primary-navy);">
                Rider: En Route
              </div>
            </div>

            <!-- Mini statistics card -->
            <div style="background:#ffffff; border-radius:12px; border:1px solid var(--border-color); padding:0.75rem; box-shadow:var(--shadow-sm);">
              <div style="display:flex; justify-content:space-between; margin-bottom:0.25rem; font-size:0.65rem; font-weight:700; color:var(--text-muted);">
                <span>WAYBILL ID</span>
                <span style="color:var(--primary-royal);">IN TRANSIT</span>
              </div>
              <h4 style="font-size:0.95rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">MCS-280918-PK</h4>
              <p style="font-size:0.7rem; color:var(--text-muted);">Est. Delivery: <strong>Today, 4:00 PM</strong></p>
            </div>

            <!-- Mini bottom navigation bar -->
            <div style="display:flex; justify-content:space-around; align-items:center; border-top:1px solid var(--border-color); padding-top:0.75rem;">
              <span style="font-size:0.75rem; font-weight:bold; color:var(--primary-royal);">Map</span>
              <span style="font-size:0.75rem; font-weight:bold; color:var(--text-muted);">History</span>
              <span style="font-size:0.75rem; font-weight:bold; color:var(--text-muted);">Wallet</span>
            </div>
          </div>

        </div>
      </div>

    </div>
  </section>
</main>
