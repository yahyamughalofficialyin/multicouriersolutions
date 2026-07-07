<?php
/**
 * Partners View
 * Multi Courier Solutions PHP MVC
 */
$partners = \App\Models\Partner::getAllActive();
?>

<main>
  <!-- HERO HEADER -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary"><?= \App\Models\PageContent::get('partners', 'hero', 'badge', 'Logistics Network') ?></span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        <?= \App\Models\PageContent::get('partners', 'hero', 'title', 'Our Courier <span class="text-gradient">Partners</span>') ?>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        <?= \App\Models\PageContent::get('partners', 'hero', 'desc', 'We integrate directly with leading courier services to fetch live rates, automate waybill booking, and compile shipment statuses.') ?>
      </p>
    </div>
  </section>

  <!-- COMPARISON MATRIX TABLE -->
  <section style="padding-top:0;">
    <div class="container">
      <div class="section-header reveal">
        <h2>Partner Comparison Matrix</h2>
        <p>Quick breakdown of shipping speeds, cash collection timelines, and overall reliability metrics.</p>
      </div>

      <div class="table-wrapper reveal">
        <table>
          <thead>
            <tr>
              <th>Partner Name</th>
              <th>Avg. Shipping Speed</th>
              <th>COD Settlement Time</th>
              <th>Reliability Rating</th>
              <th>Specialties</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($partners)): ?>
              <?php foreach ($partners as $partner): ?>
                <?php 
                  $settlement = '48 Hours';
                  if ($partner['code'] === 'MCS') {
                    $settlement = '24 Hours';
                  } elseif (in_array($partner['code'], ['LEO', 'M&P'])) {
                    $settlement = '72 Hours';
                  }
                ?>
                <tr>
                  <td style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($partner['name'] ?? '') ?></td>
                  <td><?= htmlspecialchars($partner['speed_desc'] ?? '') ?></td>
                  <td><?= $settlement ?></td>
                  <td style="color:#D97706; font-weight:700;">★ <?= htmlspecialchars(number_format($partner['rating'] ?? 4.5, 1)) ?></td>
                  <td><?= htmlspecialchars($partner['specialties'] ?? '') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" style="text-align:center; color:var(--text-muted);">No partners configured.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- CARDS SHOWCASE -->
  <section>
    <div class="container grid grid-3">
      <?php if (!empty($partners)): ?>
        <?php foreach ($partners as $partner): ?>
          <?php 
            // Styling variations for badges
            $badge_class = 'badge-primary';
            if ($partner['code'] === 'LEO') {
              $badge_class = 'badge-primary';
              $extra_badge_style = 'background-color:rgba(198, 90, 30, 0.15); color:var(--accent-orange);';
            } elseif ($partner['code'] === 'TRAX') {
              $badge_class = 'badge-primary';
              $extra_badge_style = 'background-color:rgba(244, 180, 0, 0.15); color:var(--accent-orange);';
            } else {
              $extra_badge_style = '';
            }
          ?>
          <div class="card-glass card-hover reveal" style="padding: 2rem;">
            <span class="badge <?= $badge_class ?>" style="margin-bottom:1rem; <?= $extra_badge_style ?>"><?= htmlspecialchars($partner['code'] ?? '') ?></span>
            <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;"><?= htmlspecialchars($partner['name'] ?? '') ?></h3>
            <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6; margin-bottom:1.25rem;">
              Direct integration enables live pricing checks, one-click waybill synchronization, and automated status logging.
            </p>
            <div style="font-size:0.85rem; font-weight:700; color:var(--primary-royal);">
              Specialty: <?= htmlspecialchars($partner['specialties'] ?? '') ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>
</main>
