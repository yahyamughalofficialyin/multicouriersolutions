<?php
/**
 * Booking Cash Deposit Sheet Manager View
 */
?>

<div style="margin-bottom:2.5rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">Cash Deposit Sheet Directory</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Generate cash handover sheets to deposit cash collections to finance and accounts departments.</p>
</div>

<div class="grid grid-2" style="grid-template-columns: 1fr 1.2fr; gap:2.5rem; align-items:flex-start;">
  
  <!-- Left Side: Cash sheet lists and action card -->
  <div style="display:flex; flex-direction:column; gap:2rem;">
    
    <!-- Cash action card -->
    <div class="card-glass" style="padding:1.75rem; border-left:4px solid #10B981;">
      <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">Pending Cash Deposit</h3>
      <p style="color:var(--text-muted); font-size:0.85rem; margin-bottom:0.25rem;">You have collected cash from <strong style="color:var(--primary-royal);"><?= number_format($pendingCount) ?></strong> bookings.</p>
      <h4 style="font-size:1.5rem; font-weight:800; color:#10B981; margin-bottom:1.5rem;">Total COD/Cash: Rs. <?= number_format($pendingCash) ?></h4>
      
      <?php if ($pendingCount > 0): ?>
        <form action="<?= BOOKING_URL ?>/cash_sheet/create" method="POST">
          <button type="submit" class="btn btn-primary" style="width:100%; background:#10B981; border-color:#10B981;">Generate Cash Sheet & Deposit</button>
        </form>
      <?php else: ?>
        <button type="button" class="btn btn-outline" style="width:100%; border-color:#CBD5E1; color:#94A3B8;" disabled>No cash collections pending deposit</button>
      <?php endif; ?>
    </div>

    <!-- History list -->
    <div class="card-glass" style="padding:1.75rem;">
      <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">History Cash Sheets</h3>
      
      <div class="table-wrapper" style="box-shadow:none; border-radius:0; margin-bottom:0;">
        <table>
          <thead>
            <tr>
              <th>Deposit Sheet ID</th>
              <th>Total Cash</th>
              <th>Date / Time</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($cashSheets)): ?>
              <?php foreach ($cashSheets as $cs): ?>
                <tr>
                  <td style="font-weight:800; color:var(--primary-royal);"><?= htmlspecialchars($cs['cash_sheet_no']) ?></td>
                  <td style="font-weight:700; color:#10B981;">Rs. <?= number_format($cs['total_cash']) ?></td>
                  <td style="font-size:0.85rem; color:var(--text-muted);"><?= date('d M, h:i A', strtotime($cs['created_at'])) ?></td>
                  <td>
                    <a href="<?= BOOKING_URL ?>/cash_sheets?no=<?= htmlspecialchars($cs['cash_sheet_no']) ?>" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.8rem;">View</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" style="text-align:center; color:var(--text-muted); padding:1.5rem 0;">No cash deposit sheets generated yet.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <!-- Right Side: Details View -->
  <div class="card-glass" style="padding:2rem;">
    <?php if ($selectedSheet): ?>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.75rem;">
        <div>
          <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy);"><?= htmlspecialchars($selectedSheet['cash_sheet_no']) ?></h3>
          <span style="font-size:0.8rem; color:var(--text-muted); font-weight:600;">Generated: <?= date('d M Y, h:i A', strtotime($selectedSheet['created_at'])) ?></span>
        </div>
        
        <button onclick="printCashSheetSection();" class="btn btn-outline" style="padding:0.5rem 1rem; border-color:#10B981; color:#059669; display:inline-flex; align-items:center; gap:0.25rem;">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
          Print Document
        </button>
      </div>

      <!-- Printable area wrapper -->
      <div id="cashsheet-print-area">
        <div style="text-align:center; margin-bottom:2rem; display:none;" class="print-header-cash">
          <h2>MULTI COURIER SOLUTIONS</h2>
          <h4>CASH DEPOSIT SHEET - <?= htmlspecialchars($selectedSheet['cash_sheet_no']) ?></h4>
          <p>Date Generated: <?= date('d M Y, h:i A', strtotime($selectedSheet['created_at'])) ?></p>
          <h3>Total Handover Cash: Rs. <?= number_format($selectedSheet['total_cash']) ?></h3>
        </div>

        <div class="table-wrapper" style="box-shadow:none; border-radius:0;">
          <table>
            <thead>
              <tr>
                <th>Consignment No</th>
                <th>Recipient Name</th>
                <th>Product Type</th>
                <th>Weight</th>
                <th>COD / Cash Amount</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($sheetShipments as $s): ?>
                <tr>
                  <td style="font-weight:700; color:var(--primary-navy);"><?= htmlspecialchars($s['tracking_id']) ?></td>
                  <td><?= htmlspecialchars($s['receiver_name']) ?></td>
                  <td><?= htmlspecialchars($s['product_type']) ?> (<?= htmlspecialchars($s['product_subtype']) ?>)</td>
                  <td><?= htmlspecialchars($s['weight']) ?> kg</td>
                  <td style="font-weight:700; color:#10B981;">Rs. <?= number_format($s['total_cost']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div style="display:flex; justify-content:space-between; margin-top:4rem;" class="print-signatures-row">
          <div style="text-align:center; width:200px; border-top:1px solid #000000; padding-top:0.5rem; font-weight:bold; font-size:0.9rem;">
            Prepared By (Booking Agent)
          </div>
          <div style="text-align:center; width:200px; border-top:1px solid #000000; padding-top:0.5rem; font-weight:bold; font-size:0.9rem;">
            Received By (Finance / Accounts)
          </div>
        </div>
      </div>

    <?php else: ?>
      <div style="text-align:center; padding:5rem 2rem; color:var(--text-muted);">
        <svg viewBox="0 0 24 24" width="48" height="48" fill="currentColor" style="opacity:0.3; margin-bottom:1rem;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.76 2.24-5 5-5s5 2.24 5 5c0 1.04-.42 1.99-1.07 2.75z"/></svg>
        <p style="font-size:1.05rem; font-weight:700;">No Cash Sheet Selected</p>
        <p style="font-size:0.85rem;">Click view on any history cash deposit sheet on the left to examine details or print handover layouts.</p>
      </div>
    <?php endif; ?>
  </div>

</div>

<script>
  function printCashSheetSection() {
    const printContents = document.getElementById('cashsheet-print-area').innerHTML;
    const originalContents = document.body.innerHTML;
    
    const style = `
      <style>
        body { font-family: sans-serif; padding: 2rem; }
        .table-wrapper { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        table { width: 100%; border: 1px solid #CBD5E1; }
        th, td { padding: 8px 12px; border: 1px solid #CBD5E1; text-align: left; }
        th { background: #F8FAFC; }
        .print-header-cash { display: block !important; }
        .print-signatures-row { display: flex !important; justify-content: space-between; margin-top: 5rem; }
      </style>
    `;
    
    const win = window.open('', '_blank');
    win.document.write(style + printContents);
    win.document.close();
    win.focus();
    setTimeout(() => {
      win.print();
      win.close();
    }, 500);
  }
</script>
