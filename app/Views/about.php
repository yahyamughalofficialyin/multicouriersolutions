<?php
/**
 * About Us View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- HERO/HEADER -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('about', 'hero', 'badge', 'Our Story') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 1rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('about', 'hero', 'title', 'Connecting the World, <span class="text-gradient">One Package</span> at a Time.') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('about', 'hero', 'desc', 'Founded with a mission to bridge logistical bottlenecks by introducing smart integrations, robust dispatch APIs, and a premium delivery footprint.') ?>
      </p>
    </div>
  </section>

  <!-- VISION & VALUES -->
  <section>
    <div class="container grid grid-2" style="align-items: center; gap: 4rem;">
      <div class="reveal">
        <h2 style="font-size: 2rem; font-weight: 800; color: var(--primary-navy); margin-bottom: 1.25rem;">
          Empowering Modern Commerce with Dynamic Infrastructure
        </h2>
        <p style="color: var(--text-muted); font-size: 1.05rem; margin-bottom: 1.5rem; line-height: 1.7;">
          We believe that global shipping should be as frictionless as a single click. By combining state-of-the-art warehouses, automated sorting technologies, and deep integration with leading courier networks, we empower companies to fulfill orders with confidence and speed.
        </p>
        <div style="display:flex; gap:1.5rem; flex-wrap:wrap;">
          <div style="flex:1; min-width:200px;">
            <h4 style="font-weight:800; color:var(--primary-royal); font-size:1.15rem; margin-bottom:0.25rem;">Global Footprint</h4>
            <p style="font-size:0.9rem; color:var(--text-muted);">Expanding daily to cover remote villages and global metropolis ports alike.</p>
          </div>
          <div style="flex:1; min-width:200px;">
            <h4 style="font-weight:800; color:var(--primary-royal); font-size:1.15rem; margin-bottom:0.25rem;">Eco-friendly Deliveries</h4>
            <p style="font-size:0.9rem; color:var(--text-muted);">Integrating carbon offsets and routing optimization to reduce transport exhaust.</p>
          </div>
        </div>
      </div>
      <div class="reveal" style="display:flex; justify-content:center;">
        <!-- SVG illustration represents cargo container grid -->
        <svg viewBox="0 0 400 400" width="100%" height="100%" style="max-width:360px;">
          <circle cx="200" cy="200" r="150" fill="rgba(47, 128, 237, 0.04)"/>
          <polygon points="200,80 320,150 200,220 80,150" fill="var(--primary-navy)"/>
          <polygon points="200,220 320,150 320,270 200,340" fill="var(--primary-royal)"/>
          <polygon points="200,220 80,150 80,270 200,340" fill="var(--primary-sky)" opacity="0.8"/>
          
          <!-- Graphic markings -->
          <line x1="200" y1="220" x2="200" y2="340" stroke="#ffffff" stroke-width="1.5"/>
          <line x1="80" y1="270" x2="200" y2="340" stroke="#ffffff" stroke-width="1" opacity="0.3"/>
          <line x1="320" y1="270" x2="200" y2="340" stroke="#ffffff" stroke-width="1" opacity="0.3"/>
          
          <circle cx="200" cy="220" r="5" fill="var(--accent-yellow)"/>
        </svg>
      </div>
    </div>
  </section>

  <!-- HISTORICAL TIMELINE SECTION -->
  <section class="section-bg-gray">
    <div class="container">
      <div class="section-header reveal">
        <span class="badge badge-primary">Timeline Journey</span>
        <h2>Our Growth Milestone Path</h2>
        <p>Tracing the development steps of our network nodes, capabilities expansions, and software rollouts.</p>
      </div>

      <div style="position:relative; max-width: 800px; margin: 0 auto; padding-left: 2rem;">
        <!-- Central line -->
        <div style="position:absolute; top:0; left:9px; height:100%; width:2px; background-color:#CBD5E1;"></div>

        <!-- Event 1 -->
        <div class="reveal" style="position:relative; padding-bottom:3rem; padding-left:1.5rem;">
          <div style="position:absolute; left:-2.05rem; top:3px; width:18px; height:18px; border-radius:50%; background-color:var(--primary-royal); border:3px solid #ffffff; box-shadow:var(--shadow-sm);"></div>
          <span style="font-weight: 800; color: var(--primary-royal); font-size: 1rem; display:block; margin-bottom:0.25rem;">2022 — FOUNDING</span>
          <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">The Hub Origin</h3>
          <p style="color:var(--text-muted); font-size:0.95rem;">
            Multi Courier Solutions was launched in Karachi, Pakistan, with a fleet of 15 last-mile scooters and a core API prototype.
          </p>
        </div>

        <!-- Event 2 -->
        <div class="reveal" style="position:relative; padding-bottom:3rem; padding-left:1.5rem;">
          <div style="position:absolute; left:-2.05rem; top:3px; width:18px; height:18px; border-radius:50%; background-color:var(--primary-sky); border:3px solid #ffffff;"></div>
          <span style="font-weight: 800; color: var(--primary-royal); font-size: 1rem; display:block; margin-bottom:0.25rem;">2024 — NATIONWIDE</span>
          <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">Coverage Expansion</h3>
          <p style="color:var(--text-muted); font-size:0.95rem;">
            Expanded network nodes to include Lahore and Islamabad. Scaled active courier integration links to include top local brands.
          </p>
        </div>

        <!-- Event 3 -->
        <div class="reveal" style="position:relative; padding-left:1.5rem;">
          <div style="position:absolute; left:-2.05rem; top:3px; width:18px; height:18px; border-radius:50%; background-color:var(--accent-yellow); border:3px solid #ffffff;"></div>
          <span style="font-weight: 800; color: var(--accent-orange); font-size: 1rem; display:block; margin-bottom:0.25rem;">2026 — PRESENT</span>
          <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">SaaS Shipping Hub</h3>
          <p style="color:var(--text-muted); font-size:0.95rem;">
            Unveiled our unified dashboard platform, smart invoice calculators, and multi-carrier booking flows serving over 5,000 corporate clients.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- CORE LEADERSHIP TEAM -->
  <section>
    <div class="container">
      <div class="section-header reveal">
        <span class="badge badge-primary">Our Team</span>
        <h2>The Logistics Innovators</h2>
        <p>Meet the visionary leaders orchestrating operations and technology at Multi Courier Solutions.</p>
      </div>

      <div class="grid grid-3">
        <!-- Member 1 -->
        <div class="card-glass card-hover reveal" style="text-align:center;">
          <div style="width:100px; height:100px; border-radius:50%; background:#CBD5E1; margin:0 auto 1.5rem auto; display:flex; align-items:center; justify-content:center; font-size:2rem; font-weight:900; color:var(--primary-navy);">
            KK
          </div>
          <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Kamran Khan</h3>
          <span style="font-size:0.85rem; color:var(--primary-royal); font-weight:700; display:block; margin-bottom:1rem; text-transform:uppercase;">Co-Founder & CEO</span>
          <p style="font-size:0.9rem; color:var(--text-muted);">Former logistics manager at DHL Middle East with 15+ years experience.</p>
        </div>

        <!-- Member 2 -->
        <div class="card-glass card-hover reveal" style="text-align:center;">
          <div style="width:100px; height:100px; border-radius:50%; background:#CBD5E1; margin:0 auto 1.5rem auto; display:flex; align-items:center; justify-content:center; font-size:2rem; font-weight:900; color:var(--primary-navy);">
            AS
          </div>
          <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Ayesha Siddiqui</h3>
          <span style="font-size:0.85rem; color:var(--primary-royal); font-weight:700; display:block; margin-bottom:1rem; text-transform:uppercase;">Chief Technical Officer</span>
          <p style="font-size:0.9rem; color:var(--text-muted);">API architect specializing in high-throughput distribution microservices.</p>
        </div>

        <!-- Member 3 -->
        <div class="card-glass card-hover reveal" style="text-align:center;">
          <div style="width:100px; height:100px; border-radius:50%; background:#CBD5E1; margin:0 auto 1.5rem auto; display:flex; align-items:center; justify-content:center; font-size:2rem; font-weight:900; color:var(--primary-navy);">
            FR
          </div>
          <h3 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Faisal Riaz</h3>
          <span style="font-size:0.85rem; color:var(--primary-royal); font-weight:700; display:block; margin-bottom:1rem; text-transform:uppercase;">Director of Operations</span>
          <p style="font-size:0.9rem; color:var(--text-muted);">Oversees regional sorting centers, ground transport networks, and hubs fleet.</p>
        </div>
      </div>
    </div>
  </section>
</main>
