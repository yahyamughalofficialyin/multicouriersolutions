<?php
/**
 * Calculator View
 * Multi Courier Solutions PHP MVC
 */
?>

<!-- Dynamic Partners Injection from CalculatorController -->
<script>
  window.DYNAMIC_PARTNERS = <?php
    $formatted = [];
    foreach ($partners as $p) {
        $logoClass = strtolower($p['code'] === 'MCS' ? 'primary' : ($p['code'] === 'TCS' ? 'yellow' : ($p['code'] === 'LEO' ? 'orange' : 'navy')));
        if ($p['code'] === 'TRAX') $logoClass = 'sky';
        $formatted[] = [
            'name' => $p['name'],
            'priceMultiplier' => floatval($p['base_multiplier']),
            'speed' => $p['speed_desc'],
            'logoClass' => $logoClass,
            'rating' => $p['rating'],
            'logo' => $p['code']
        ];
    }
    echo json_encode($formatted);
  ?>;
</script>

<main>
  <!-- PAGE HERO -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary">Price Matching</span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        Calculate & <span class="text-gradient">Compare Rates</span>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">
        Instantly retrieve and compare live delivery costs from top courier brands. Eliminate hidden fees and find the fastest routes.
      </p>
    </div>
  </section>

  <!-- CALCULATOR INPUT FORM -->
  <section style="padding-top:0;">
    <div class="container" style="max-width: 900px;">
      <div class="card-glass reveal" style="padding:2.5rem; box-shadow: var(--shadow-lg); margin-bottom: 3.5rem;">
        <h2 style="font-size:1.35rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">
          Parcel Parameters
        </h2>
        
        <form id="calculator-form" class="grid grid-3" style="gap:1.5rem; align-items: flex-end;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="calc-origin">Origin City</label>
            <select id="calc-origin" class="form-control" required>
              <option value="karachi">Karachi</option>
              <option value="lahore">Lahore</option>
              <option value="islamabad">Islamabad</option>
              <option value="peshawar">Peshawar</option>
              <option value="quetta">Quetta</option>
            </select>
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="calc-destination">Destination City</label>
            <select id="calc-destination" class="form-control" required>
              <option value="lahore">Lahore</option>
              <option value="karachi">Karachi</option>
              <option value="islamabad">Islamabad</option>
              <option value="peshawar">Peshawar</option>
              <option value="quetta">Quetta</option>
            </select>
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="calc-weight">Weight (kg)</label>
            <input type="number" id="calc-weight" class="form-control" min="0.1" step="0.1" value="1.0" required>
          </div>

          <!-- Dimensions parameters -->
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="calc-length">Length (cm)</label>
            <input type="number" id="calc-length" class="form-control" placeholder="0">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="calc-width">Width (cm)</label>
            <input type="number" id="calc-width" class="form-control" placeholder="0">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="calc-height">Height (cm)</label>
            <input type="number" id="calc-height" class="form-control" placeholder="0">
          </div>

          <div style="grid-column: span 3; text-align: center; margin-top: 1rem;">
            <button type="submit" class="btn btn-primary btn-magnetic" style="padding: 0.9rem 3rem;">Compare Partner Rates</button>
          </div>
        </form>
      </div>

      <!-- DYNAMIC RESULTS SECTION -->
      <div id="calculator-results-section" style="display: none;" class="reveal">
        <h2 style="font-size:1.6rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; text-align:center;">
          Compare Quotations
        </h2>
        <div id="calculator-results-grid" class="grid grid-3">
          <!-- Rate cards render dynamically here via JS -->
        </div>
      </div>
    </div>
  </section>
</main>
