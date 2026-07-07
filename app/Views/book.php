<?php
/**
 * Book View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- PAGE HEADER -->
  <section class="mesh-bg" style="padding: 5rem 0 3rem 0; text-align: center;">
    <div class="container">
      <span class="badge badge-primary">Dispatch Portal</span>
      <h1 style="font-size: 3rem; font-weight: 900; color: var(--primary-navy); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
        Schedule your <span class="text-gradient">Shipment</span>
      </h1>
      <p style="color: var(--text-muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
        Enter pick-up details, size parameters, and destination to get instant, unified rates and print airway bills.
      </p>
    </div>
  </section>

  <!-- BOOKING PAGE CONTENT GRID -->
  <section style="padding-top:0;">
    <div class="container">
      <form action="<?= BASE_URL ?>/book/submit" method="POST" id="booking-form" class="grid grid-2" style="grid-template-columns: 1.8fr 1.2fr; gap:3rem; align-items: flex-start;">
        
        <!-- LEFT: BOOKING FORMS -->
        <div style="display:flex; flex-direction:column; gap:2.5rem;">
          
          <!-- Step 1: Sender & Receiver Details -->
          <div class="card-glass reveal">
            <h2 style="font-size:1.35rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">
              1. Dispatch Details
            </h2>
            
            <div class="grid grid-2" style="gap:1.5rem; margin-bottom:1.5rem;">
              <!-- Sender -->
              <div>
                <h3 style="font-size:1.05rem; font-weight:700; color:var(--primary-royal); margin-bottom:1rem;">Sender Information</h3>
                <div class="form-group">
                  <label class="form-label" for="sender_name">Name</label>
                  <input type="text" name="sender_name" id="sender_name" class="form-control" placeholder="Sender Full Name" required>
                </div>
                <div class="form-group">
                  <label class="form-label" for="sender_phone">Phone Number</label>
                  <input type="tel" name="sender_phone" id="sender_phone" class="form-control" placeholder="e.g. +92 300 1234567" required>
                </div>
                <div class="form-group">
                  <label class="form-label" for="sender_address">Address</label>
                  <textarea name="sender_address" id="sender_address" class="form-control" rows="3" placeholder="Pickup location address details" required style="resize:none;"></textarea>
                </div>
              </div>

              <!-- Receiver -->
              <div>
                <h3 style="font-size:1.05rem; font-weight:700; color:var(--primary-royal); margin-bottom:1rem;">Receiver Information</h3>
                <div class="form-group">
                  <label class="form-label" for="receiver_name">Name</label>
                  <input type="text" name="receiver_name" id="receiver_name" class="form-control" placeholder="Receiver Full Name" required>
                </div>
                <div class="form-group">
                  <label class="form-label" for="receiver_phone">Phone Number</label>
                  <input type="tel" name="receiver_phone" id="receiver_phone" class="form-control" placeholder="e.g. +92 312 9876543" required>
                </div>
                <div class="form-group">
                  <label class="form-label" for="receiver_address">Address</label>
                  <textarea name="receiver_address" id="receiver_address" class="form-control" rows="3" placeholder="Receiver destination address details" required style="resize:none;"></textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- Step 2: Weight, Dimensions & Speed -->
          <div class="card-glass reveal">
            <h2 style="font-size:1.35rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">
              2. Weight & Packaging
            </h2>
            
            <div class="grid grid-3" style="gap:1.25rem; margin-bottom:1.5rem;">
              <div class="form-group">
                <label class="form-label" for="book-weight">Weight (kg)</label>
                <input type="number" name="weight" id="book-weight" class="form-control" min="0.1" step="0.1" value="1.0" required>
              </div>
              <div class="form-group">
                <label class="form-label" for="book-speed">Delivery Speed</label>
                <select name="speed" id="book-speed" class="form-control" required>
                  <option value="standard">Standard (2 - 3 Days)</option>
                  <option value="express">Express (Next Day)</option>
                  <option value="sameday">Same-Day Courier</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label" for="book-insurance">Insurance Status</label>
                <div style="height:48px; display:flex; align-items:center;">
                  <label class="toggle-switch">
                    <input type="checkbox" name="insurance" id="book-insurance" class="toggle-input">
                    <div class="toggle-label"></div>
                    <span style="font-size:0.9rem; font-weight:600; color:var(--text-muted);">Secure Parcel</span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Dimensions (Length, Width, Height) -->
            <h3 style="font-size:1.05rem; font-weight:700; color:var(--primary-navy); margin-bottom:1rem;">Dimensions (Optional)</h3>
            <div class="grid grid-3" style="gap:1.25rem;">
              <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="book-length">Length (cm)</label>
                <input type="number" name="length" id="book-length" class="form-control" placeholder="0">
              </div>
              <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="book-width">Width (cm)</label>
                <input type="number" name="width" id="book-width" class="form-control" placeholder="0">
              </div>
              <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="book-height">Height (cm)</label>
                <input type="number" name="height" id="book-height" class="form-control" placeholder="0">
              </div>
            </div>
          </div>

        </div>

        <!-- RIGHT: DYNAMIC SUMMARY RECEIPT -->
        <div class="card-glass reveal" style="position: sticky; top:105px; padding:2rem; box-shadow: var(--shadow-lg);">
          <h2 style="font-size:1.35rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">
            Invoice Summary
          </h2>
          
          <div style="display:flex; flex-direction:column; gap:1.1rem; margin-bottom:2rem;">
            <div style="display:flex; justify-content:space-between; font-size:0.95rem; color:var(--text-muted);">
              <span>Base Transit Cost:</span>
              <span id="receipt-base-cost" style="font-weight:700; color:var(--primary-navy);">Rs. 0</span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:0.95rem; color:var(--text-muted);">
              <span>Declared Cargo Insurance:</span>
              <span id="receipt-insurance" style="font-weight:700; color:var(--primary-navy);">Rs. 0</span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:0.95rem; color:var(--text-muted);">
              <span>Priority Surcharge:</span>
              <span id="receipt-speed-charge" style="font-weight:700; color:var(--primary-navy);">Rs. 0</span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:0.95rem; color:var(--text-muted);">
              <span>Sales Tax (16% GST):</span>
              <span id="receipt-tax" style="font-weight:700; color:var(--primary-navy);">Rs. 0</span>
            </div>
            <div style="border-top:1px dashed var(--border-color); padding-top:1rem; display:flex; justify-content:space-between; align-items:center;">
              <span style="font-size:1rem; font-weight:800; color:var(--primary-navy);">Estimated Total:</span>
              <span id="receipt-total" style="font-size:1.75rem; font-weight:800; color:var(--primary-royal);">Rs. 0</span>
            </div>
          </div>

          <!-- Booking buttons -->
          <button type="submit" class="btn btn-accent btn-magnetic" style="width:100%; padding:1rem; font-size:1rem; border-radius:var(--radius-sm); margin-bottom:1rem;">
            Confirm Booking &rarr;
          </button>
          <div style="text-align:center; font-size:0.8rem; color:var(--text-muted);">
            🛡️ Payment is collected at pickup. Cancellations are free before courier dispatch.
          </div>
        </div>

      </form>
    </div>
  </section>
</main>
