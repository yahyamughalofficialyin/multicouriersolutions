<?php
/**
 * Admin FAQs Manager View
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Frequently Asked Questions (FAQs)</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Manage accordion answers displayed on the support faq page.</p>
</div>

<div class="grid grid-2" style="grid-template-columns: 1.3fr 0.7fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- Left Column: FAQ List -->
  <div class="card-glass" style="padding:1.75rem;">
    <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Active Accordion Questions</h3>
    
    <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0;">
      <table>
        <thead>
          <tr>
            <th>Category</th>
            <th>Question</th>
            <th>Answer Extract</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($faqs)): ?>
            <?php foreach ($faqs as $faq): ?>
              <tr>
                <td><span class="badge badge-primary" style="margin:0; font-size: 0.75rem; text-transform:capitalize;"><?= htmlspecialchars($faq['category']) ?></span></td>
                <td style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($faq['question']) ?></td>
                <td style="font-size:0.85rem; color:var(--text-muted);"><?= htmlspecialchars(substr($faq['answer'], 0, 75)) ?>...</td>
                <td>
                  <a href="<?= ADMIN_URL ?>/faqs?action=delete&id=<?= $faq['id'] ?>" onclick="return confirm('Delete this FAQ accordion entry?');" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.8rem; border-color:#FCA5A5; color:#EF4444;">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" style="text-align:center; color:var(--text-muted); padding:2rem 0;">No FAQs created yet.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right Column: Add FAQ Form -->
  <div class="card-glass" style="padding:1.75rem;">
    <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Add New FAQ Entry</h3>
    
    <form action="<?= ADMIN_URL ?>/faq/create" method="POST" style="display:flex; flex-direction:column; gap:1.25rem;">
      <div class="form-group">
        <label class="form-label" for="category">Category</label>
        <select name="category" id="category" class="form-control" required>
          <option value="tracking">Tracking Statuses</option>
          <option value="booking">Bookings workflow</option>
          <option value="payments">COD Payments</option>
          <option value="general">General Support</option>
        </select>
      </div>
      
      <div class="form-group">
        <label class="form-label" for="question">FAQ Question Text</label>
        <input type="text" name="question" id="question" class="form-control" required placeholder="e.g. How long do settlements take?">
      </div>
      
      <div class="form-group">
        <label class="form-label" for="answer">FAQ Answer Body</label>
        <textarea name="answer" id="answer" class="form-control" rows="5" required placeholder="Explain clearly..." style="resize:none;"></textarea>
      </div>
      
      <button type="submit" class="btn btn-primary btn-magnetic" style="width:100%;">Create FAQ Accordion &rarr;</button>
    </form>
  </div>

</div>
