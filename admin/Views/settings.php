<?php
/**
 * Admin Site Settings View
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Global Settings</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Configure global logistics properties, contact details, and dynamic fuel surcharge percentages.</p>
</div>

<?php if (isset($_SESSION['flash_msg'])): ?>
  <div class="alert alert-success" style="margin-bottom:1.5rem; background:#DEF7EC; color:#03543F; padding:0.75rem; border-radius:var(--radius-sm); font-weight:700;">
    <?= htmlspecialchars($_SESSION['flash_msg']) ?>
  </div>
  <?php unset($_SESSION['flash_msg']); ?>
<?php endif; ?>

<div class="card-glass" style="max-width: 600px; padding: 2rem;">
  <form action="<?= ADMIN_URL ?>/settings" method="POST">
    
    <div class="form-group" style="margin-bottom: 1.25rem;">
      <label class="form-label" style="font-weight: 700;">Company Name</label>
      <input type="text" name="setting[site_name]" class="form-control" value="<?= htmlspecialchars(\App\Models\Setting::get('site_name', 'Multi Courier Solutions')) ?>" required>
    </div>

    <div class="grid grid-2" style="gap: 1rem; margin-bottom: 1.25rem;">
      <div class="form-group">
        <label class="form-label" style="font-weight: 700;">Support Phone</label>
        <input type="text" name="setting[support_phone]" class="form-control" value="<?= htmlspecialchars(\App\Models\Setting::get('support_phone')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label" style="font-weight: 700;">API Phone</label>
        <input type="text" name="setting[api_phone]" class="form-control" value="<?= htmlspecialchars(\App\Models\Setting::get('api_phone')) ?>">
      </div>
    </div>

    <div class="grid grid-2" style="gap: 1rem; margin-bottom: 1.25rem;">
      <div class="form-group">
        <label class="form-label" style="font-weight: 700;">Support Email</label>
        <input type="email" name="setting[support_email]" class="form-control" value="<?= htmlspecialchars(\App\Models\Setting::get('support_email')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label" style="font-weight: 700;">Sales Email</label>
        <input type="email" name="setting[sales_email]" class="form-control" value="<?= htmlspecialchars(\App\Models\Setting::get('sales_email')) ?>">
      </div>
    </div>

    <div class="form-group" style="margin-bottom: 1.25rem;">
      <label class="form-label" style="font-weight: 700;">Office Address</label>
      <textarea name="setting[address]" class="form-control" rows="3" style="resize: vertical;"><?= htmlspecialchars(\App\Models\Setting::get('address')) ?></textarea>
    </div>

    <!-- Fuel Surcharge Percentage Setting -->
    <div class="form-group" style="margin-bottom: 2rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
      <label class="form-label" style="font-weight: 800; color: var(--primary-royal); display: flex; align-items: center; gap: 0.5rem;">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
        Fuel Surcharge Percentage (%)
      </label>
      <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; margin-top: 0.25rem;">This percentage is applied to the base service charges for all domestic and international shipments to calculate the Fuel Charges addon.</p>
      <input type="number" step="0.01" min="0" name="setting[fuel_percentage]" class="form-control" value="<?= htmlspecialchars(\App\Models\Setting::get('fuel_percentage', '0')) ?>" placeholder="e.g. 2 for 2%" required>
    </div>

    <button type="submit" class="btn btn-primary btn-magnetic" style="width: 100%; padding: 0.75rem; font-weight: 800; text-transform: uppercase; font-size: 0.9rem;">
      Save Settings
    </button>
  </form>
</div>
