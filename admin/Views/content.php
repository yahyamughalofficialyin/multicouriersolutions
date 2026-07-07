<?php
/**
 * Admin CMS Content Editor View
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">CMS Page Copy Editor</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Modify headers, descriptions, badges, and textual copy across front-facing sections dynamically.</p>
</div>

<div class="grid grid-3" style="align-items:flex-start; gap:2rem;">
  <?php if (!empty($contents)): ?>
    <?php foreach ($contents as $item): ?>
      <div class="card-glass" style="padding:1.5rem; display:flex; flex-direction:column; justify-content:space-between; min-height: 280px;">
        
        <!-- Metadata description labels -->
        <div>
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">
            <span class="badge badge-primary" style="margin:0; font-size: 0.75rem; text-transform:uppercase;"><?= htmlspecialchars($item['page_key']) ?></span>
            <span style="font-size:0.75rem; font-weight:700; color:var(--text-muted); text-transform:uppercase;"><?= htmlspecialchars($item['section_key']) ?> : <?= htmlspecialchars($item['content_key']) ?></span>
          </div>
          
          <form action="<?= ADMIN_URL ?>/content/update" method="POST" id="form-cms-<?= $item['id'] ?>">
            <input type="hidden" name="page_key" value="<?= htmlspecialchars($item['page_key']) ?>">
            <input type="hidden" name="section_key" value="<?= htmlspecialchars($item['section_key']) ?>">
            <input type="hidden" name="content_key" value="<?= htmlspecialchars($item['content_key']) ?>">
            
            <div class="form-group" style="margin-bottom:1rem;">
              <label class="form-label" style="font-size:0.75rem;">Text Content Value</label>
              <?php if (strlen($item['content_value']) > 80 || strpos($item['content_value'], '<span') !== false): ?>
                <textarea name="content_value" class="form-control" rows="4" style="resize:vertical; font-size:0.85rem; font-weight:600;" required><?= htmlspecialchars($item['content_value']) ?></textarea>
              <?php else: ?>
                <input type="text" name="content_value" class="form-control" value="<?= htmlspecialchars($item['content_value']) ?>" style="font-size:0.85rem; font-weight:600;" required>
              <?php endif; ?>
            </div>
          </form>
        </div>

        <button type="submit" form="form-cms-<?= $item['id'] ?>" class="btn btn-primary btn-magnetic" style="width:100%; padding:0.6rem; font-size:0.85rem;">Save Changes</button>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div style="grid-column:1 / -1; text-align:center; padding:3rem;" class="card-glass">
      <p style="color:var(--text-muted);">No page content keys loaded in database schema.</p>
    </div>
  <?php endif; ?>
</div>
