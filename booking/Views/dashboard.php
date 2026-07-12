<?php
/**
 * Booking Slide Form View
 */
?>

<div style="margin-bottom:2rem;">
  <h1 style="font-size:2rem; font-weight:800; color:var(--primary-navy); margin-bottom:0.25rem;">New Booking Consignment</h1>
  <p style="color:var(--text-muted); font-size:0.95rem;">Enter shipper, receiver, product parameters, and calculate logistics values.</p>
</div>

<form action="<?= BOOKING_URL ?>/submit" method="POST" id="booking-slide-form">
  <div class="grid grid-2" style="grid-template-columns: 1.3fr 0.7fr; gap:2.5rem; align-items:flex-start;">
    
    <!-- LEFT PANEL: FORM FIELDS -->
    <div style="display:flex; flex-direction:column; gap:2rem;">
      
      <!-- 1. Metadata Booking Slide Info -->
      <div class="card-glass" style="padding:1.75rem;">
        <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Booking Information</h3>
        <div class="grid" style="grid-template-columns: repeat(3, 1fr); gap:1rem;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="consignment_no">Consignment No</label>
            <input type="text" name="consignment_no" id="consignment_no" class="form-control" value="<?= htmlspecialchars($consignmentNo) ?>" style="font-weight:700; color:var(--primary-royal); text-transform:uppercase;" placeholder="Scan or Type Consignment No" required>
          </div>
          
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="booking_date">Booking Date</label>
            <input type="text" name="booking_date" id="booking_date" class="form-control" value="<?= date('Y-m-d H:i:s') ?>" readonly style="background:#EEF2F6; font-weight:600;">
          </div>
          
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="customer_type">Customer Type</label>
            <select name="customer_type" id="customer_type" class="form-control" required>
              <option value="Walking">Walking Customer</option>
              <option value="Corporate">Corporate Client</option>
            </select>
          </div>
        </div>
        
        <div class="grid grid-3" style="gap:1rem; margin-top:1rem;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="account_no">Account No</label>
            <input type="text" name="account_no" id="account_no" class="form-control" value="0" readonly style="background:#EEF2F6; font-weight:700;">
          </div>
          
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="product_type">Product</label>
            <select name="product_type" id="product_type" class="form-control" required>
              <option value="Domestic">Domestic</option>
              <option value="COD">COD (Cash on Delivery)</option>
              <option value="International">International</option>
            </select>
          </div>
          
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="product_subtype">Sub Product Services</label>
            <select name="product_subtype" id="product_subtype" class="form-control" required>
              <!-- Dynamic populated -->
            </select>
          </div>
        </div>
      </div>

      <!-- 2. Shipper details -->
      <div class="card-glass" style="padding:1.75rem;">
        <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Shipper Details</h3>
        <div class="grid grid-3" style="gap:1rem;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="shipper_phone">Contact Number <span style="color:red;">*</span></label>
            <input type="text" name="shipper_phone" id="shipper_phone" class="form-control" required placeholder="e.g. +92 300 1234567">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="shipper_name">Full Name <span style="color:red;">*</span></label>
            <input type="text" name="shipper_name" id="shipper_name" class="form-control" required placeholder="e.g. Ali Ahmed">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="shipper_cnic">CNIC</label>
            <input type="text" name="shipper_cnic" id="shipper_cnic" class="form-control" placeholder="e.g. 42101-1234567-1">
            <div id="cnic-warning-msg" style="color: #EF4444; font-size: 0.75rem; margin-top: 0.25rem; display: none; font-weight: bold; text-transform: uppercase;">
              Booking staff must verify the original CNIC of the shipper themselves.
            </div>
          </div>
        </div>
        <div class="grid grid-3" style="gap:1rem; margin-top:1rem; grid-template-columns: 1.2fr 0.8fr 1fr;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="shipper_address">Address Details <span style="color:red;">*</span></label>
            <input type="text" name="shipper_address" id="shipper_address" class="form-control" required placeholder="e.g. DHA Phase 5, Karachi">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="origin">Origin <span style="color:red;">*</span></label>
            <input type="text" name="origin" id="origin" class="form-control" required placeholder="e.g. Karachi">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="shipper_email">Email Address</label>
            <input type="email" name="shipper_email" id="shipper_email" class="form-control" placeholder="e.g. ali@example.com">
          </div>
        </div>
      </div>

      <!-- 3. Receiver details -->
      <div class="card-glass" style="padding:1.75rem;">
        <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Receiver Details</h3>
        <div class="grid grid-3" style="gap:1rem;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="receiver_phone">Contact Number</label>
            <input type="text" name="receiver_phone" id="receiver_phone" class="form-control" required placeholder="e.g. +92 312 9876543">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="receiver_name">Full Name</label>
            <input type="text" name="receiver_name" id="receiver_name" class="form-control" required placeholder="e.g. Sara Khan">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="receiver_cnic">CNIC</label>
            <input type="text" name="receiver_cnic" id="receiver_cnic" class="form-control" placeholder="e.g. 37405-1234567-2">
          </div>
        </div>
        <div class="grid grid-3" style="gap:1rem; margin-top:1rem; grid-template-columns: 1.2fr 0.8fr 1fr;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="receiver_address">Address Details</label>
            <input type="text" name="receiver_address" id="receiver_address" class="form-control" required placeholder="e.g. F-8/1, Islamabad">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="destination">Destination <span style="color:red;">*</span></label>
            <input type="text" name="destination" id="destination" class="form-control" required placeholder="e.g. Islamabad">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="receiver_email">Email Address</label>
            <input type="email" name="receiver_email" id="receiver_email" class="form-control" placeholder="e.g. sara@example.com">
          </div>
        </div>
      </div>

      <!-- 4. Package parameters details -->
      <div class="card-glass" style="padding:1.75rem;">
        <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.25rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Package & Material Specification</h3>
        
        <div class="grid grid-4" style="gap:1rem;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="contents_items">Contents Category <span style="color:red;">*</span></label>
            <input type="text" name="contents_items" id="contents_items" class="form-control" required placeholder="e.g. Clothes, Electric items, Cosmetics...">
          </div>
          
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="contents_value" id="declared-value-label">Declared Value (Rs) <span style="color:red;">*</span></label>
            <input type="number" name="contents_value" id="contents_value" class="form-control" required placeholder="e.g. 5000" min="0" oninput="calculateBookingRates();" onchange="calculateBookingRates();">
          </div>
          
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="insurance_covered">Insurance Covered? <span style="color:red;">*</span></label>
            <select name="insurance_covered" id="insurance_covered" class="form-control" required>
              <option value="No">No</option>
              <option value="Yes">Yes</option>
            </select>
            <div id="insurance_risk_label" style="font-size:0.75rem; font-weight:700; color:#DC2626; margin-top:0.25rem;">
              On Shipper Risk
            </div>
            <div id="insurance_type_wrapper" style="margin-top:0.5rem; display:none;">
              <label class="form-label" for="insurance_type" style="font-size:0.75rem; font-weight:700; color:var(--primary-navy); margin-bottom:0.2rem;">Insurance Type</label>
              <select name="insurance_type" id="insurance_type" class="form-control" style="font-size:0.8rem; height:34px; padding:0.25rem 0.5rem;">
                <option value="Non Electronic (1%)" data-rate="0.01">Non Electronic (1%)</option>
                <option value="Electronic (2%)" data-rate="0.02">Electronic (2%)</option>
              </select>
            </div>
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="pieces">Total Pieces</label>
            <input type="number" name="pieces" id="pieces" class="form-control" value="1" min="1" required>
          </div>
        </div>

        <!-- Volumetric dimensions -->
        <div class="grid grid-5" style="gap:1rem; margin-top:1.25rem; grid-template-columns: repeat(5, 1fr);">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="weight">Net Weight (kg)</label>
            <input type="number" name="weight" id="weight" class="form-control" value="0.5" step="0.1" min="0.1" required>
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="length">Length (cm)</label>
            <input type="number" name="length" id="length" class="form-control" value="0" min="0" step="0.1">
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="width">Width (cm)</label>
            <input type="number" name="width" id="width" class="form-control" value="0" min="0" step="0.1">
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="height">Height (cm)</label>
            <input type="number" name="height" id="height" class="form-control" value="0" min="0" step="0.1">
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="dim_weight">Dim Weight (kg)</label>
            <input type="text" id="dim_weight" class="form-control" value="0.00" readonly style="background:#EEF2F6; font-weight:700; color:var(--primary-navy);">
          </div>
        </div>

        <div class="grid grid-2" style="gap:1rem; margin-top:1.25rem;">
          <div class="form-group" style="margin-bottom:0; display:none;" id="flyer_number_wrapper">
            <label class="form-label" style="font-weight:700; color:var(--primary-navy); margin-bottom:0.5rem;">Flyer Numbers <span style="color:red;">*</span></label>
            <div id="flyer_inputs_container" style="display:flex; flex-direction:column; gap:0.5rem;">
              <!-- Dynamic inputs will be inserted here -->
            </div>
          </div>

          <div class="form-group" style="margin-bottom:0;" id="cod_amount_wrapper">
            <label class="form-label" for="cod_amount">COD Amount (Rs) <span style="color:red;">*</span></label>
            <input type="number" name="cod_amount" id="cod_amount" class="form-control" value="0" min="0">
          </div>
        </div>

        <!-- Dynamic Multiple Packaging Builder -->
        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
            <h4 style="font-size:0.9rem; font-weight:800; color:var(--primary-navy); margin:0; text-transform:uppercase; letter-spacing:0.02em;">Multiple Packaging Materials Selection</h4>
            <button type="button" onclick="addPackagingRow();" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.8rem; border-color:var(--primary-royal); color:var(--primary-royal); display:inline-flex; align-items:center; gap:0.25rem;">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
              Add Material
            </button>
          </div>
          
          <div id="packaging-list-container" style="display:flex; flex-direction:column; gap:0.5rem; margin-bottom:1rem;">
            <!-- Rows added dynamically -->
          </div>
          
          <input type="hidden" name="packaging_materials" id="input-packaging-materials" value="[]">
        </div>

        <!-- Dynamic Custom Charges Builder -->
        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
            <h4 style="font-size:0.9rem; font-weight:800; color:var(--primary-navy); margin:0; text-transform:uppercase; letter-spacing:0.02em;">Other Custom Charges</h4>
            <button type="button" onclick="addCustomChargeRow();" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.8rem; border-color:var(--primary-royal); color:var(--primary-royal); display:inline-flex; align-items:center; gap:0.25rem;">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
              Add Charges
            </button>
          </div>
          
          <div id="custom-charges-container" style="display:flex; flex-direction:column; gap:0.5rem; margin-bottom:1rem;">
            <!-- Rows added dynamically -->
          </div>
          
          <input type="hidden" name="custom_charges" id="input-custom-charges" value="[]">
        </div>

        <!-- Invoice Type Dropdown (visible for International service) -->
        <div class="form-group" id="invoice_type_wrapper" style="margin-top: 1.5rem; display:none; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
          <label class="form-label" for="invoice_type">Invoice Type <span style="color:red;">*</span></label>
          <select name="invoice_type" id="invoice_type" class="form-control">
            <option value="Gift Invoice">Gift Invoice</option>
            <option value="Commercial Invoice">Commercial Invoice</option>
            <option value="Sample Invoice">Sample Invoice</option>
            <option value="Customer Invoice">Customer Invoice</option>
          </select>
        </div>

        <!-- International Item Details Section -->
        <div id="international_items_section" style="margin-top: 1.5rem; display:none; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
            <h4 style="font-size:0.9rem; font-weight:800; color:var(--primary-navy); margin:0; text-transform:uppercase; letter-spacing:0.02em;">International Item Details</h4>
            <button type="button" onclick="addInternationalItemRow();" id="btn-add-item" class="btn btn-outline" style="padding:0.4rem 0.8rem; font-size:0.8rem; border-color:var(--primary-royal); color:var(--primary-royal); display:inline-flex; align-items:center; gap:0.25rem;">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
              Add Another Item
            </button>
          </div>
          
          <div id="international-items-container" style="display:flex; flex-direction:column; gap:0.75rem;">
            <!-- Rows added dynamically -->
          </div>
        </div>

        <div class="form-group" style="margin-top:1rem; margin-bottom:0;">
          <label class="form-label" for="delivery_instructions">Special Delivery Instructions</label>
          <textarea name="delivery_instructions" id="delivery_instructions" class="form-control" rows="3" placeholder="e.g. Call before delivery, handle with care..." style="resize:none;"></textarea>
        </div>

        <!-- Booking Type Radio Buttons Group -->
        <div class="form-group" style="margin-top:1.5rem; margin-bottom:0;">
          <label class="form-label" style="font-weight:700; color:var(--primary-navy); margin-bottom:0.5rem; display:block;">Booking Type</label>
          <div style="display:flex; gap:2rem; align-items:center;">
            <label style="display:inline-flex; align-items:center; gap:0.5rem; font-weight:600; color:var(--text-color); cursor:pointer;">
              <input type="radio" name="booking_type" value="Normal" checked style="accent-color:var(--primary-royal); width:18px; height:18px;">
              <span>Booking Normal</span>
            </label>
            <label style="display:inline-flex; align-items:center; gap:0.5rem; font-weight:600; color:var(--text-color); cursor:pointer;">
              <input type="radio" name="booking_type" value="Cut of Time" style="accent-color:var(--primary-royal); width:18px; height:18px;">
              <span>Cut of Time</span>
            </label>
          </div>
          <div id="booking_type_note" style="margin-top:0.5rem; display:none; font-size:0.85rem; font-weight:700; color:var(--primary-royal);">
            Cut of Time Booking: Shipment Wil Dispatch on Next Working Day
          </div>
        </div>

        <!-- Delivery Partner & Partner Tracking Number Group -->
        <div class="grid grid-2" style="gap:1rem; margin-top:1.5rem;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="delivery_partner">Delivery Partner</label>
            <select name="delivery_partner" id="delivery_partner" class="form-control">
              <option value="">-- Select Partner (Optional) --</option>
              <option value="Leopard Courier Service">Leopard Courier Service</option>
              <option value="TCS">TCS</option>
              <option value="Trax">Trax</option>
            </select>
          </div>
          
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="partner_tracking_number">Tracking Number</label>
            <input type="text" name="partner_tracking_number" id="partner_tracking_number" class="form-control" placeholder="e.g. TRK123456789">
          </div>
        </div>
        
        <!-- Parcel Attached Checkbox -->
        <div class="form-group" style="margin-top:1.5rem; margin-bottom:0;">
          <label style="display:inline-flex; align-items:center; gap:0.5rem; font-weight:700; color:var(--primary-navy); cursor:pointer;">
            <input type="checkbox" name="booking_attached" id="booking_attached" value="Yes" checked style="accent-color:var(--primary-royal); width:18px; height:18px;">
            <span>Parcel Attached</span>
          </label>
        </div>
      </div>

    </div>

    <!-- RIGHT PANEL: CALCULATOR & BREAKDOWN -->
    <div style="display:flex; flex-direction:column; gap:2rem;">
      <div class="card-glass" style="padding:1.75rem; border:1px solid rgba(47,128,237,0.25); box-shadow:var(--shadow-lg); background:#ffffff;">
        <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">Service Charges Billing</h3>
        
        <!-- Recalculator display list -->
        <div style="display:flex; flex-direction:column; gap:0.85rem; font-weight:700; font-size:0.95rem;">
          <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
            <span>Service Charges:</span>
            <span id="label-service-charges">Rs. 0</span>
          </div>
          <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
            <span>Box wrapping:</span>
            <span id="label-box-charge">Rs. 0</span>
          </div>
          <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
            <span>Cellophane wrap:</span>
            <span id="label-cellophane-charge">Rs. 0</span>
          </div>
          <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
            <span>Flyer packing:</span>
            <span id="label-flyer-charge">Rs. 0</span>
          </div>
          <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
            <span>Insurance Cover:</span>
            <span id="label-insurance-charge">Rs. 0</span>
          </div>
          <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
            <span>Others:</span>
            <span id="label-others-charge">Rs. 0</span>
          </div>
          <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
            <span>Fuel Charges (<?= floatval($fuelPercentage ?? 0) ?>%):</span>
            <span id="label-fuel-charge">Rs. 0</span>
          </div>
          <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
            <span>Custom Charges:</span>
            <span id="label-custom-charges">Rs. 0</span>
          </div>
          
          <div style="border-top:1px solid var(--border-color); margin-top:0.5rem; padding-top:0.5rem; display:flex; justify-content:space-between; color:var(--primary-navy);">
            <span>GST Tax (16%):</span>
            <span id="label-gst-charge">Rs. 0</span>
          </div>
          
          <div style="border-top:2px solid var(--primary-royal); padding-top:0.75rem; font-size:1.4rem; color:var(--primary-royal); display:flex; justify-content:space-between;">
            <span>Grand Total:</span>
            <span id="label-total-cost">Rs. 0</span>
          </div>
        </div>

        <!-- Hidden input parameters to post -->
        <input type="hidden" name="service_charges" id="input-service-charges" value="0">
        <input type="hidden" name="box_charge" id="input-box-charge" value="0">
        <input type="hidden" name="cellophane_charge" id="input-cellophane-charge" value="0">
        <input type="hidden" name="insurance_charge" id="input-insurance-charge" value="0">
        <input type="hidden" name="flyer_charge" id="input-flyer-charge" value="0">
        <input type="hidden" name="fuel_charge" id="input-fuel-charge" value="0">
        <input type="hidden" name="gst_charge" id="input-gst-charge" value="0">
        <input type="hidden" name="total_cost" id="input-total-cost" value="0">
        
        <div style="display:flex; flex-direction:column; gap:0.75rem; margin-top:2rem;">
          <button type="button" id="btn-recalculate" class="btn btn-outline" style="width:100%;">Rates Validation Check</button>
          <button type="submit" class="btn btn-primary btn-magnetic" style="width:100%;">Booking Save</button>
        </div>
      </div>
      
      <!-- Quick Print Panel -->
      <div class="card-glass" style="padding:1.5rem; border-left:4px solid #10B981;">
        <h4 style="font-weight:800; color:var(--primary-navy); margin-bottom:0.5rem;">Airway Bill labels</h4>
        <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:1rem;">Print labels for package verification immediately after booking confirmation.</p>
        <button type="button" onclick="triggerPrintLabel();" class="btn btn-outline" style="width:100%; border-color:#10B981; color:#059669;">Print PDF airway bill</button>
      </div>
    </div>

  </div>
</form>

<script>
  const fuelPercentage = <?= floatval($fuelPercentage ?? 0) ?>;
  
  // Sub product configurations mapping
  const subProducts = {
    'Domestic': [
      { value: 'Express Service', label: 'Express Service' },
      { value: 'Detain Service', label: 'Detain Service' },
      { value: 'Economy Service', label: 'Economy Service' },
      { value: 'Flyer Service', label: 'Flyer Service' }
    ],
    'COD': [
      { value: 'COD Express Service', label: 'COD Express Service' },
      { value: 'COD Detain Service', label: 'COD Detain Service' },
      { value: 'COD Economy Service', label: 'COD Economy Service' }
    ],
    'International': [
      { value: 'DHL', label: 'DHL Standard' },
      { value: 'FEDEX', label: 'FEDEX International' },
      { value: 'UPS', label: 'UPS Worldwide' },
      { value: 'ARAMEX', label: 'Aramex' },
      { value: 'SKYNET', label: 'Skynet Cargo' },
      { value: 'DXB-DHL', label: 'Dubai (DXB) - DHL' },
      { value: 'DXB-UPS', label: 'Dubai (DXB) - UPS' },
      { value: 'DXB FEDEX', label: 'Dubai (DXB) - FEDEX' },
      { value: 'DXB ARAMEX', label: 'Dubai (DXB) - Aramex' },
      { value: 'UK-UPS', label: 'United Kingdom - UPS' },
      { value: 'UK-DHL', label: 'United Kingdom - DHL' },
      { value: 'UK-DPD EXPRESS', label: 'UK DPD Express' },
      { value: 'UK-DPD CARGO', label: 'UK DPD Cargo' },
      { value: 'EUROPE-DPD', label: 'Europe DPD Delivery' },
      { value: 'AUSTRALIA DTDC/COURIERPLEASE', label: 'Australia DTDC/CourierPlease' },
      { value: 'CANADA DUTYPAID', label: 'Canada DutyPaid' }
    ]
  };

  const corporateAccNo = "<?= $corpAcc ?>";

  // Packaging materials rates structure
  const packagingRates = {
    'box': [
      { value: '2kg', label: '2kg Box (100 Rs)', rate: 100 },
      { value: '5kg', label: '5kg Box (150 Rs)', rate: 150 },
      { value: '10kg', label: '10kg Box (200 Rs)', rate: 200 },
      { value: '15kg', label: '15kg Box (250 Rs)', rate: 250 },
      { value: '20kg', label: '20kg Box (300 Rs)', rate: 300 },
      { value: '25kg', label: '25kg Box (350 Rs)', rate: 350 }
    ],
    'cellophane': [
      { value: 'small', label: 'Small Upto 10kg (100 Rs)', rate: 100 },
      { value: 'large', label: 'Large Upto 25kg (200 Rs)', rate: 200 }
    ],
    'flyer': [
      { value: 'small', label: 'Small Flyer (15 Rs)', rate: 15 },
      { value: 'medium', label: 'Medium Flyer (20 Rs)', rate: 20 },
      { value: 'large', label: 'Large Flyer (25 Rs)', rate: 25 },
      { value: 'xlarge', label: 'Extra Large Flyer (30 Rs)', rate: 30 }
    ]
  };

  // Packaging row tracker
  let packagingCount = 0;
  window.pkgBoxTotal = 0;
  window.pkgCellophaneTotal = 0;
  window.pkgFlyerTotal = 0;

  function addPackagingRow(category = 'box', size = '', qty = 1) {
    packagingCount++;
    const container = document.getElementById('packaging-list-container');
    const rowId = `pkg-row-${packagingCount}`;
    
    const div = document.createElement('div');
    div.id = rowId;
    div.style.display = 'flex';
    div.style.alignItems = 'center';
    div.style.gap = '1rem';
    div.style.padding = '0.65rem';
    div.style.background = '#F8FAFC';
    div.style.border = '1px solid #E2E8F0';
    div.style.borderRadius = 'var(--radius-sm)';
    div.style.marginBottom = '0.35rem';
    
    div.innerHTML = `
      <div style="flex: 1;">
        <select class="form-control pkg-category" onchange="updatePkgTypeSelect('${rowId}');" style="font-weight:700; color:var(--primary-navy); height:38px; padding:0.4rem 0.6rem; border:1px solid #CBD5E1; border-radius:var(--radius-sm); background:#ffffff; box-sizing:border-box; width:100%; display:block;">
          <option value="box" ${category === 'box' ? 'selected' : ''}>Packaging Box</option>
          <option value="cellophane" ${category === 'cellophane' ? 'selected' : ''}>Cellophane Wrap</option>
          <option value="flyer" ${category === 'flyer' ? 'selected' : ''}>Material Flyer</option>
        </select>
      </div>
      <div style="flex: 1.5;">
        <select class="form-control pkg-type" onchange="updatePkgRowSubtotal('${rowId}');" style="font-weight:700; color:var(--primary-navy); height:38px; padding:0.4rem 0.6rem; border:1px solid #CBD5E1; border-radius:var(--radius-sm); background:#ffffff; box-sizing:border-box; width:100%; display:block;">
        </select>
      </div>
      <div style="width: 80px;">
        <input type="number" class="form-control pkg-qty" value="${qty}" min="1" onchange="updatePkgRowSubtotal('${rowId}');" oninput="updatePkgRowSubtotal('${rowId}');" style="text-align:center; font-weight:700; height:38px; padding:0.4rem 0.6rem; border:1px solid #CBD5E1; border-radius:var(--radius-sm); background:#ffffff; box-sizing:border-box; width:100%; display:block;">
      </div>
      <div style="width: 100px; text-align:right; font-weight:800; color:var(--primary-royal); font-size:0.9rem;" class="pkg-subtotal">
        Rs. 0
      </div>
      <div>
        <button type="button" onclick="removePackagingRow('${rowId}');" class="btn btn-outline" style="border-color:#EF4444; color:#EF4444; padding:0.4rem; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; min-width:0; box-sizing:border-box;">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
        </button>
      </div>
    `;
    
    container.appendChild(div);
    updatePkgTypeSelect(rowId, size);
  }

  function updatePkgTypeSelect(rowId, selectedSize = '') {
    const row = document.getElementById(rowId);
    const category = row.querySelector('.pkg-category').value;
    const typeSelect = row.querySelector('.pkg-type');
    
    const options = packagingRates[category] || [];
    typeSelect.innerHTML = '';
    
    const isIntl = (document.getElementById('product_type').value === 'International');
    
    options.forEach(opt => {
      const el = document.createElement('option');
      el.value = opt.value;
      if (isIntl) {
        const labelWithoutRs = opt.label.replace(/\(\d+\s+Rs\)/i, '').replace(/\(\d+Rs\)/i, '');
        el.textContent = `${labelWithoutRs} ($ ${(opt.rate / 280.0).toFixed(2)})`;
      } else {
        el.textContent = opt.label;
      }
      el.setAttribute('data-rate', opt.rate);
      if (opt.value === selectedSize) {
        el.selected = true;
      }
      typeSelect.appendChild(el);
    });
    
    updatePkgRowSubtotal(rowId);
  }

  function updatePkgRowSubtotal(rowId) {
    const row = document.getElementById(rowId);
    const typeSelect = row.querySelector('.pkg-type');
    const qtyInput = row.querySelector('.pkg-qty');
    const subtotalLabel = row.querySelector('.pkg-subtotal');
    
    const qty = parseInt(qtyInput.value) || 1;
    let rate = 0;
    if (typeSelect.selectedIndex >= 0) {
      rate = parseInt(typeSelect.options[typeSelect.selectedIndex].getAttribute('data-rate')) || 0;
    }
    
    const subtotal = rate * qty;
    const isIntl = (document.getElementById('product_type').value === 'International');
    if (isIntl) {
      subtotalLabel.textContent = `$ ${(subtotal / 280.0).toFixed(2)}`;
    } else {
      subtotalLabel.textContent = `Rs. ${subtotal}`;
    }
    
    serializePackaging();
    calculateBookingRates();
  }

  function removePackagingRow(rowId) {
    const row = document.getElementById(rowId);
    if (row) {
      row.remove();
    }
    serializePackaging();
    calculateBookingRates();
  }

  function serializePackaging() {
    const container = document.getElementById('packaging-list-container');
    const rows = container.children;
    const list = [];
    
    let boxTotal = 0;
    let cellophaneTotal = 0;
    let flyerTotal = 0;
    let hasFlyer = false;
    let flyerQtyTotal = 0;
    
    for (let i = 0; i < rows.length; i++) {
      const row = rows[i];
      const category = row.querySelector('.pkg-category').value;
      const typeSelect = row.querySelector('.pkg-type');
      const qtyInput = row.querySelector('.pkg-qty');
      
      const size = typeSelect.value;
      const qty = parseInt(qtyInput.value) || 1;
      let rate = 0;
      let name = '';
      if (typeSelect.selectedIndex >= 0) {
        rate = parseInt(typeSelect.options[typeSelect.selectedIndex].getAttribute('data-rate')) || 0;
        name = typeSelect.options[typeSelect.selectedIndex].textContent;
      }
      
      const total = rate * qty;
      if (category === 'box') boxTotal += total;
      else if (category === 'cellophane') cellophaneTotal += total;
      else if (category === 'flyer') {
        flyerTotal += total;
        hasFlyer = true;
        flyerQtyTotal += qty;
      }
      
      list.push({
        type: category,
        size: size,
        name: name,
        qty: qty,
        rate: rate,
        total: total
      });
    }
    
    document.getElementById('input-packaging-materials').value = JSON.stringify(list);
    window.pkgBoxTotal = boxTotal;
    window.pkgCellophaneTotal = cellophaneTotal;
    window.pkgFlyerTotal = flyerTotal;

    const flyerWrapper = document.getElementById('flyer_number_wrapper');
    const flyerInputsContainer = document.getElementById('flyer_inputs_container');
    if (flyerWrapper && flyerInputsContainer) {
      if (flyerQtyTotal > 0) {
        flyerWrapper.style.display = 'block';
        
        // Preserve any previously typed values
        const currentFields = flyerInputsContainer.querySelectorAll('.flyer-num-field');
        const typedValues = Array.from(currentFields).map(input => input.value);
        
        flyerInputsContainer.innerHTML = '';
        for (let j = 1; j <= flyerQtyTotal; j++) {
          const val = typedValues[j - 1] || '';
          const div = document.createElement('div');
          div.style.display = 'flex';
          div.style.alignItems = 'center';
          div.style.gap = '0.5rem';
          div.innerHTML = `
            <span style="font-size:0.8rem; font-weight:700; color:var(--text-muted); width: 60px;">Flyer #${j}:</span>
            <input type="text" name="flyer_number[]" class="form-control flyer-num-field" required value="${val}" placeholder="e.g. FL-123456" style="flex:1; height:38px; padding:0.4rem 0.6rem; border:1px solid #CBD5E1; border-radius:var(--radius-sm); font-weight:600; box-sizing:border-box;">
          `;
          flyerInputsContainer.appendChild(div);
        }
      } else {
        flyerWrapper.style.display = 'none';
        flyerInputsContainer.innerHTML = '';
      }
    }
  }

  let customChargesCount = 0;
  window.customChargesTotal = 0;

  function addCustomChargeRow(name = '', amount = '') {
    customChargesCount++;
    const container = document.getElementById('custom-charges-container');
    const rowId = `custom-charge-row-${customChargesCount}`;
    
    const div = document.createElement('div');
    div.id = rowId;
    div.className = 'custom-charge-row';
    div.style.display = 'flex';
    div.style.alignItems = 'center';
    div.style.gap = '1rem';
    div.style.padding = '0.65rem';
    div.style.background = '#F8FAFC';
    div.style.border = '1px solid #E2E8F0';
    div.style.borderRadius = 'var(--radius-sm)';
    
    div.innerHTML = `
      <div style="flex: 2;">
        <input type="text" class="form-control cc-name" placeholder="Charge Name (e.g. Fragile Handling)" value="${name}" onchange="serializeCustomCharges();" required style="height:38px; padding:0.4rem 0.6rem; border:1px solid #CBD5E1; border-radius:var(--radius-sm); background:#ffffff; box-sizing:border-box; width:100%; display:block; font-weight:600;">
      </div>
      <div style="flex: 1;">
        <input type="number" class="form-control cc-amount" placeholder="Amount" value="${amount}" min="0" onchange="serializeCustomCharges();" oninput="serializeCustomCharges();" required style="height:38px; padding:0.4rem 0.6rem; border:1px solid #CBD5E1; border-radius:var(--radius-sm); background:#ffffff; box-sizing:border-box; width:100%; display:block; font-weight:700;">
      </div>
      <div style="width: 32px; display:flex; justify-content:center;">
        <button type="button" onclick="removeCustomChargeRow('${rowId}');" class="btn btn-outline" style="border-color:#EF4444; color:#EF4444; padding:0.4rem; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; min-width:0; box-sizing:border-box;">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
        </button>
      </div>
    `;
    
    container.appendChild(div);
    serializeCustomCharges();
  }

  function removeCustomChargeRow(rowId) {
    const row = document.getElementById(rowId);
    if (row) {
      row.remove();
    }
    serializeCustomCharges();
  }

  function serializeCustomCharges() {
    const container = document.getElementById('custom-charges-container');
    const rows = container.getElementsByClassName('custom-charge-row');
    const list = [];
    let customChargesTotal = 0;
    
    for (let i = 0; i < rows.length; i++) {
      const name = rows[i].querySelector('.cc-name').value.trim();
      const amount = parseInt(rows[i].querySelector('.cc-amount').value) || 0;
      if (name !== '' || amount > 0) {
        list.push({ name, amount });
      }
      customChargesTotal += amount;
    }
    
    document.getElementById('input-custom-charges').value = JSON.stringify(list);
    window.customChargesTotal = customChargesTotal;
    calculateBookingRates();
  }

  document.addEventListener('DOMContentLoaded', () => {
    // Toggle Booking Type Note
    const bookingTypeRadios = document.querySelectorAll('input[name="booking_type"]');
    const bookingTypeNote = document.getElementById('booking_type_note');
    
    bookingTypeRadios.forEach(radio => {
      radio.addEventListener('change', () => {
        if (radio.checked && radio.value === 'Cut of Time') {
          bookingTypeNote.style.display = 'block';
        } else {
          bookingTypeNote.style.display = 'none';
        }
      });
    });

    // Toggle Partner Tracking Number Required attribute
    const deliveryPartnerSelect = document.getElementById('delivery_partner');
    const partnerTrackingInput = document.getElementById('partner_tracking_number');
    if (deliveryPartnerSelect && partnerTrackingInput) {
      deliveryPartnerSelect.addEventListener('change', () => {
        if (deliveryPartnerSelect.value !== '') {
          partnerTrackingInput.required = true;
          partnerTrackingInput.placeholder = 'Tracking Number *';
        } else {
          partnerTrackingInput.required = false;
          partnerTrackingInput.placeholder = 'e.g. TRK123456789';
        }
      });
    }

    const customerType = document.getElementById('customer_type');
    const accountNo = document.getElementById('account_no');
    const productType = document.getElementById('product_type');
    const productSubtype = document.getElementById('product_subtype');
    const weight = document.getElementById('weight');
    
    const lengthInput = document.getElementById('length');
    const widthInput = document.getElementById('width');
    const heightInput = document.getElementById('height');
    const dimWeightInput = document.getElementById('dim_weight');
    
    const contentsValue = document.getElementById('contents_value');
    const insuranceCovered = document.getElementById('insurance_covered');
    const insuranceType = document.getElementById('insurance_type');
    const insuranceTypeWrapper = document.getElementById('insurance_type_wrapper');
    const insuranceRiskLabel = document.getElementById('insurance_risk_label');
    
    const codAmountWrapper = document.getElementById('cod_amount_wrapper');
    const codAmountInput = document.getElementById('cod_amount');
    
    const recalculateBtn = document.getElementById('btn-recalculate');
    const shipperPhoneInput = document.getElementById('shipper_phone');
    
    let lastAutofilled = null;
    
    // Toggle Customer Account Number Logic
    customerType.addEventListener('change', () => {
      const type = customerType.value;
      if (type === 'Walking') {
        accountNo.value = '0';
        accountNo.readOnly = true;
        accountNo.style.background = '#EEF2F6';
      } else {
        accountNo.value = corporateAccNo;
        accountNo.readOnly = false;
        accountNo.style.background = '#ffffff';
        accountNo.focus();
        fetchShipperInfoByAccount();
      }
    });

    // Auto-fetch corporate shipper details by account number
    accountNo.addEventListener('change', fetchShipperInfoByAccount);
    accountNo.addEventListener('blur', fetchShipperInfoByAccount);

    function fetchShipperInfoByAccount() {
      const type = customerType.value;
      if (type !== 'Corporate') return;
      
      const accNo = accountNo.value.trim();
      if (accNo === '' || accNo === '0') return;
      
      fetch(`<?= BOOKING_URL ?>/shipper_info_by_account?account_no=${encodeURIComponent(accNo)}`)
        .then(res => res.json())
        .then(data => {
          if (data.exists) {
            document.getElementById('shipper_name').value = data.shipper_name || '';
            document.getElementById('shipper_phone').value = data.shipper_phone || '';
            document.getElementById('shipper_cnic').value = data.shipper_cnic || '';
            document.getElementById('shipper_address').value = data.shipper_address || '';
            document.getElementById('shipper_email').value = data.shipper_email || '';
            if (typeof updateCnicValidation === 'function') updateCnicValidation();
            
            // Visual confirmation
            accountNo.style.border = '2px solid #10B981';
            setTimeout(() => accountNo.style.border = '', 1500);
          }
        })
        .catch(err => console.error("Error fetching shipper by account:", err));
    }

    // Auto-fetch shipper details by contact phone
    function fetchShipperInfo() {
      const phone = shipperPhoneInput.value.trim();
      const type = customerType.value;
      if (type === 'Corporate') return; // For corporate, fetch is by Account Number only.
      
      fetch(`<?= BOOKING_URL ?>/shipper_info?phone=${encodeURIComponent(phone)}&type=${encodeURIComponent(type)}`)
        .then(res => res.json())
        .then(data => {
          const nameInput = document.getElementById('shipper_name');
          const cnicInput = document.getElementById('shipper_cnic');
          const addrInput = document.getElementById('shipper_address');
          const emailInput = document.getElementById('shipper_email');

          if (data.exists) {
            nameInput.value = data.shipper_name || '';
            cnicInput.value = data.shipper_cnic || '';
            addrInput.value = data.shipper_address || '';
            emailInput.value = data.shipper_email || '';
            if (typeof updateCnicValidation === 'function') updateCnicValidation();
            
            lastAutofilled = {
              phone: phone,
              name: data.shipper_name || '',
              cnic: data.shipper_cnic || '',
              address: data.shipper_address || '',
              email: data.shipper_email || ''
            };
          } else {
            if (lastAutofilled && lastAutofilled.phone !== phone) {
              if (nameInput.value === lastAutofilled.name) nameInput.value = '';
              if (cnicInput.value === lastAutofilled.cnic) cnicInput.value = '';
              if (addrInput.value === lastAutofilled.address) addrInput.value = '';
              if (emailInput.value === lastAutofilled.email) emailInput.value = '';
              lastAutofilled = null;
            }
          }
        })
        .catch(err => console.error("Error fetching shipper info:", err));
    }

    shipperPhoneInput.addEventListener('change', fetchShipperInfo);
    shipperPhoneInput.addEventListener('input', () => {
      const len = shipperPhoneInput.value.trim().length;
      if (len === 0 || len >= 7) {
        fetchShipperInfo();
      }
    });

    // Auto-fetch receiver details by contact phone
    const receiverPhoneInput = document.getElementById('receiver_phone');
    
    function fetchReceiverInfo() {
      const phone = receiverPhoneInput.value.trim();
      if (phone === '') return;
      
      fetch(`<?= BOOKING_URL ?>/receiver_info?phone=${encodeURIComponent(phone)}`)
        .then(res => res.json())
        .then(data => {
          const nameInput = document.getElementById('receiver_name');
          const cnicInput = document.getElementById('receiver_cnic');
          const addrInput = document.getElementById('receiver_address');
          const emailInput = document.getElementById('receiver_email');
          const destInput = document.getElementById('destination');

          if (data.exists) {
            if (nameInput) nameInput.value = data.receiver_name || '';
            if (cnicInput) cnicInput.value = data.receiver_cnic || '';
            if (addrInput) addrInput.value = data.receiver_address || '';
            if (emailInput) emailInput.value = data.receiver_email || '';
            if (destInput) destInput.value = data.destination || '';
            
            // Visual confirmation
            receiverPhoneInput.style.border = '2px solid #10B981';
            setTimeout(() => receiverPhoneInput.style.border = '', 1500);
          }
        })
        .catch(err => console.error("Error fetching receiver:", err));
    }

    receiverPhoneInput.addEventListener('change', fetchReceiverInfo);
    receiverPhoneInput.addEventListener('input', () => {
      const len = receiverPhoneInput.value.trim().length;
      if (len === 0 || len >= 7) {
        fetchReceiverInfo();
      }
    });

    // Populate subproduct service options dynamically
    productType.addEventListener('change', () => {
      populateSubtypes();
      toggleCodAndInsuranceFields();
      toggleInternationalFields();
      updateDeliveryPartners();
      calculateBookingRates();
    });

    function populateSubtypes() {
      const type = productType.value;
      const options = subProducts[type] || [];
      productSubtype.innerHTML = '';
      options.forEach(opt => {
        const el = document.createElement('option');
        el.value = opt.value;
        el.textContent = opt.label;
        productSubtype.appendChild(el);
      });
    }

    // Toggle COD Amount and Insurance Field visibilities
    function toggleCodAndInsuranceFields() {
      const type = productType.value;
      if (type === 'COD') {
        codAmountWrapper.style.display = 'block';
        codAmountInput.required = true;
      } else {
        codAmountWrapper.style.display = 'none';
        codAmountInput.required = false;
        codAmountInput.value = '0';
      }
    }

    // Toggle Insurance dropdowns
    insuranceCovered.addEventListener('change', () => {
      const cov = insuranceCovered.value;
      if (cov === 'Yes') {
        insuranceTypeWrapper.style.display = 'block';
        insuranceRiskLabel.style.display = 'none';
      } else {
        insuranceTypeWrapper.style.display = 'none';
        insuranceRiskLabel.style.display = 'block';
      }
      calculateBookingRates();
    });

    // Volumetric Weight auto calculation formula
    function updateVolumetricWeight() {
      const l = parseFloat(lengthInput.value) || 0;
      const w = parseFloat(widthInput.value) || 0;
      const h = parseFloat(heightInput.value) || 0;
      const vol = (l * w * h) / 5000;
      dimWeightInput.value = vol.toFixed(2);
      calculateBookingRates();
    }

    [lengthInput, widthInput, heightInput].forEach(el => {
      el.addEventListener('change', updateVolumetricWeight);
      el.addEventListener('input', updateVolumetricWeight);
    });

    // Live calculation listeners
    [weight, contentsValue, insuranceType, productSubtype].forEach(el => {
      el.addEventListener('change', calculateBookingRates);
      el.addEventListener('input', calculateBookingRates);
    });

    recalculateBtn.addEventListener('click', (e) => {
      e.preventDefault();
      calculateBookingRates();
      alert("Rates validated and broken down successfully.");
    });

    function calculateBookingRates() {
      const pType = productType.value;
      const subType = productSubtype.value;
      
      const netWt = parseFloat(weight.value) || 0.5;
      const dimWt = parseFloat(dimWeightInput.value) || 0;
      const wt = Math.max(netWt, dimWt); // Choose the higher weight value for pricing calculations
      
      const val = parseInt(contentsValue.value) || 0;
      const ins = insuranceCovered.value;
      
      // Calculate Base Service Charges
      let base = 0;
      if (pType === 'Domestic') {
        if (subType === 'Express Service') base = 200 + Math.max(0, wt - 1) * 100;
        else if (subType === 'Detain Service') base = 150 + Math.max(0, wt - 1) * 80;
        else if (subType === 'Economy Service') base = 120 + Math.max(0, wt - 1) * 60;
        else if (subType === 'Flyer Service') base = 180 + Math.max(0, wt - 1) * 90;
        else base = 150;
      } else if (pType === 'COD') {
        if (subType === 'COD Express Service') base = 250 + Math.max(0, wt - 1) * 120;
        else if (subType === 'COD Detain Service') base = 200 + Math.max(0, wt - 1) * 100;
        else if (subType === 'COD Economy Service') base = 160 + Math.max(0, wt - 1) * 80;
        else base = 200;
      } else { // International
        if (subType.includes('DHL')) base = 3000 + wt * 1000;
        else if (subType.includes('FEDEX')) base = 2800 + wt * 900;
        else if (subType.includes('UPS')) base = 2900 + wt * 950;
        else base = 2200 + wt * 700;
      }
      base = Math.round(base);

      // Package material add-on rates from Dynamic Multiple selection
      const boxCharge = window.pkgBoxTotal || 0;
      const cellophaneCharge = window.pkgCellophaneTotal || 0;
      const flyerCharge = window.pkgFlyerTotal || 0;

      // Nested dynamic insurance check (Non-Electronic: 1%, Electronic: 2%)
      let insuranceCharge = 0;
      if (ins === 'Yes') {
        const selectedOpt = insuranceType.options[insuranceType.selectedIndex];
        const rate = parseFloat(selectedOpt.getAttribute('data-rate')) || 0.01;
        insuranceCharge = Math.round(val * rate);
      }
      
      const othersCharge = 0;
      const fuelCharges = Math.round(base * (fuelPercentage / 100));
      const customCharges = window.customChargesTotal || 0;

      // GST (16%)
      const subtotal = base + boxCharge + cellophaneCharge + flyerCharge + insuranceCharge + othersCharge + fuelCharges + customCharges;
      const gst = Math.round(subtotal * 0.16);
      const total = subtotal + gst;

      // Update Labels
      const isIntl = (pType === 'International');
      const currencySymbol = isIntl ? '$' : 'Rs.';
      const divisor = isIntl ? 280.0 : 1.0;
      
      const formatVal = (val) => {
        if (isIntl) {
          return `${currencySymbol} ${(val / divisor).toFixed(2)}`;
        } else {
          return `${currencySymbol} ${val}`;
        }
      };

      document.getElementById('label-service-charges').textContent = formatVal(base);
      document.getElementById('label-box-charge').textContent = formatVal(boxCharge);
      document.getElementById('label-cellophane-charge').textContent = formatVal(cellophaneCharge);
      document.getElementById('label-flyer-charge').textContent = formatVal(flyerCharge);
      document.getElementById('label-insurance-charge').textContent = formatVal(insuranceCharge);
      document.getElementById('label-others-charge').textContent = formatVal(othersCharge);
      document.getElementById('label-fuel-charge').textContent = formatVal(fuelCharges);
      document.getElementById('label-custom-charges').textContent = formatVal(customCharges);
      document.getElementById('label-gst-charge').textContent = formatVal(gst);
      document.getElementById('label-total-cost').textContent = formatVal(total);

      // Dynamically update Declared Value input label
      const declaredLabel = document.getElementById('declared-value-label');
      if (declaredLabel) {
        declaredLabel.textContent = isIntl ? 'Declared Value ($)' : 'Declared Value (Rs)';
      }

      // Update hidden inputs
      document.getElementById('input-service-charges').value = base;
      document.getElementById('input-box-charge').value = boxCharge;
      document.getElementById('input-cellophane-charge').value = cellophaneCharge;
      document.getElementById('input-insurance-charge').value = insuranceCharge;
      document.getElementById('input-flyer-charge').value = flyerCharge;
      document.getElementById('input-fuel-charge').value = fuelCharges;
      document.getElementById('input-gst-charge').value = gst;
      document.getElementById('input-total-cost').value = total;
    }

    // Form Submit Phone Validation
    const slideForm = document.getElementById('booking-slide-form');
    if (slideForm) {
      slideForm.addEventListener('submit', function(e) {
        const shipperPhoneVal = document.getElementById('shipper_phone').value.trim();
        const receiverPhoneVal = document.getElementById('receiver_phone').value.trim();
        
        const validatePhoneNumber = (val, name) => {
          if (val === '') {
            return `${name} cannot be empty.`;
          }
          if (!/^[0-9]+$/.test(val)) {
            return `${name} must contain only numbers (0-9).`;
          }
          if (/^0+$/.test(val)) {
            return `${name} cannot consist only of zeros.`;
          }
          return null;
        };
        
        const shipperErr = validatePhoneNumber(shipperPhoneVal, 'Shipper Phone Number');
        const receiverErr = validatePhoneNumber(receiverPhoneVal, 'Receiver Phone Number');
        
        if (shipperErr) {
          e.preventDefault();
          alert(shipperErr);
          document.getElementById('shipper_phone').focus();
          return false;
        }
        if (receiverErr) {
          e.preventDefault();
          alert(receiverErr);
          document.getElementById('receiver_phone').focus();
          return false;
        }
      });
    }

    // Initialize dropdowns
    window.triggerRatesRecalculation = calculateBookingRates;
    populateSubtypes();
    toggleCodAndInsuranceFields();
    toggleInternationalFields();
    calculateBookingRates();

    // CNIC Warning & Mandatory Check
    document.getElementById('shipper_cnic').addEventListener('input', updateCnicValidation);
    document.getElementById('shipper_cnic').addEventListener('change', updateCnicValidation);
    productType.addEventListener('change', updateCnicValidation);
    
    function updateCnicValidation() {
      const pType = productType.value;
      const cnicInput = document.getElementById('shipper_cnic');
      const warningMsg = document.getElementById('cnic-warning-msg');
      const cnicLabel = cnicInput.previousElementSibling;
      
      if (pType === 'International') {
        cnicInput.required = true;
        if (!cnicLabel.querySelector('.cnic-star')) {
          cnicLabel.innerHTML = 'CNIC <span class="cnic-star" style="color:red;">*</span>';
        }
        if (cnicInput.value.trim() !== '') {
          warningMsg.style.display = 'block';
        } else {
          warningMsg.style.display = 'none';
        }
      } else {
        cnicInput.required = false;
        const star = cnicLabel.querySelector('.cnic-star');
        if (star) star.remove();
        warningMsg.style.display = 'none';
      }
    }
    updateCnicValidation();

    function updateDeliveryPartners() {
      const type = productType.value;
      const deliveryPartnerSelect = document.getElementById('delivery_partner');
      if (!deliveryPartnerSelect) return;
      
      const currentVal = deliveryPartnerSelect.value;
      deliveryPartnerSelect.innerHTML = '';
      
      if (type === 'International') {
        const optDefault = document.createElement('option');
        optDefault.value = '';
        optDefault.textContent = '-- Select Partner (Optional) --';
        deliveryPartnerSelect.appendChild(optDefault);
        
        const options = subProducts['International'] || [];
        options.forEach(opt => {
          const el = document.createElement('option');
          el.value = opt.value;
          el.textContent = opt.label;
          deliveryPartnerSelect.appendChild(el);
        });
      } else {
        const partners = [
          { value: '', label: '-- Select Partner (Optional) --' },
          { value: 'Leopard Courier Service', label: 'Leopard Courier Service' },
          { value: 'TCS', label: 'TCS' },
          { value: 'Trax', label: 'Trax' }
        ];
        partners.forEach(opt => {
          const el = document.createElement('option');
          el.value = opt.value;
          el.textContent = opt.label;
          deliveryPartnerSelect.appendChild(el);
        });
      }
      deliveryPartnerSelect.value = currentVal;
      deliveryPartnerSelect.dispatchEvent(new Event('change'));
    }
    updateDeliveryPartners();

    // Enter Key Focus Navigation
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        const active = document.activeElement;
        if (active && (active.tagName === 'INPUT' || active.tagName === 'SELECT' || active.tagName === 'TEXTAREA')) {
          if (active.type === 'submit' || active.tagName === 'BUTTON') return;
          
          e.preventDefault();
          const form = active.closest('form') || document.getElementById('booking-slide-form');
          if (!form) return;
          
          const elements = Array.from(form.querySelectorAll('input, select, textarea, button'));
          const focusable = elements.filter(el => {
            if (el.disabled || el.readOnly || el.type === 'hidden') return false;
            const style = window.getComputedStyle(el);
            if (style.display === 'none' || style.visibility === 'hidden') return false;
            
            if (el.closest('#invoice_type_wrapper') && el.closest('#invoice_type_wrapper').style.display === 'none') return false;
            if (el.closest('#international_items_section') && el.closest('#international_items_section').style.display === 'none') return false;
            if (el.closest('#cod-amount-wrapper') && el.closest('#cod-amount-wrapper').style.display === 'none') return false;
            if (el.closest('#insurance-options-wrapper') && el.closest('#insurance-options-wrapper').style.display === 'none') return false;
            
            if (el.tagName === 'BUTTON' && el.type !== 'submit') return false;
            return true;
          });
          
          const index = focusable.indexOf(active);
          if (index > -1 && index < focusable.length - 1) {
            focusable[index + 1].focus();
          } else if (index === focusable.length - 1) {
            focusable[index].click(); // submit form
          }
        }
      }
    });
    
    function toggleInternationalFields() {
      const type = productType.value;
      const invoiceTypeWrapper = document.getElementById('invoice_type_wrapper');
      const intlSection = document.getElementById('international_items_section');
      const invoiceTypeSelect = document.getElementById('invoice_type');
      
      // Refresh packaging rows to update labels/currency
      const pkgContainer = document.getElementById('packaging-list-container');
      if (pkgContainer) {
        const rows = pkgContainer.children;
        for (let i = 0; i < rows.length; i++) {
          updatePkgTypeSelect(rows[i].id);
        }
      }
      
      if (type === 'International') {
        invoiceTypeWrapper.style.display = 'block';
        intlSection.style.display = 'block';
        invoiceTypeSelect.required = true;
        
        contentsValue.readOnly = true;
        contentsValue.style.backgroundColor = '#EEF2F6';
        
        const container = document.getElementById('international-items-container');
        if (container.children.length === 0) {
          addInternationalItemRow();
        }
        
        updateOverallDeclaredValue();
      } else {
        invoiceTypeWrapper.style.display = 'none';
        intlSection.style.display = 'none';
        invoiceTypeSelect.required = false;
        invoiceTypeSelect.value = 'Gift Invoice';
        
        contentsValue.readOnly = false;
        contentsValue.style.backgroundColor = '';
        
        const container = document.getElementById('international-items-container');
        container.innerHTML = '';
        contentsValue.value = '0';
        
        calculateBookingRates();
      }
    }
  });

  function triggerPrintLabel() {
    const consignmentNo = document.getElementById('consignment_no').value;
    if (consignmentNo) {
      window.open(`<?= BOOKING_URL ?>/pdf?id=${consignmentNo}`, '_blank');
    }
  }

  let intlItemCount = 0;
  
  function addInternationalItemRow(qty = 1, hs = '', desc = '', unitVal = '') {
    intlItemCount++;
    const container = document.getElementById('international-items-container');
    const rowId = `intl-item-row-${intlItemCount}`;
    
    const div = document.createElement('div');
    div.id = rowId;
    div.className = 'grid intl-item-row';
    div.style.display = 'grid';
    div.style.gridTemplateColumns = '0.8fr 1.2fr 2fr 1fr 1fr auto';
    div.style.gap = '0.75rem';
    div.style.alignItems = 'center';
    div.style.marginBottom = '0.35rem';
    
    div.innerHTML = `
      <div class="form-group" style="margin-bottom:0;">
        <input type="number" name="item_qty[]" class="form-control item-qty" placeholder="Qty" min="1" required value="${qty}" oninput="calculateItemRowTotal(this);" onchange="calculateItemRowTotal(this);">
      </div>
      <div class="form-group" style="margin-bottom:0;">
        <input type="text" name="item_hs_code[]" class="form-control item-hs-code" placeholder="HS Code" required value="${hs}">
      </div>
      <div class="form-group" style="margin-bottom:0;">
        <input type="text" name="item_desc[]" class="form-control item-desc" placeholder="Commodity Description" required value="${desc}">
      </div>
      <div class="form-group" style="margin-bottom:0;">
        <input type="number" name="item_unit_val[]" class="form-control item-unit-val" placeholder="Unit Val ($)" min="0" required value="${unitVal}" oninput="calculateItemRowTotal(this);" onchange="calculateItemRowTotal(this);">
      </div>
      <div class="form-group" style="margin-bottom:0;">
        <input type="number" name="item_total_val[]" class="form-control item-total-val" placeholder="Total Val" readonly style="background:#EEF2F6; font-weight:700;">
      </div>
      <div>
        <button type="button" onclick="removeInternationalItemRow('${rowId}');" class="btn btn-outline" style="border-color:#EF4444; color:#EF4444; padding:0.4rem; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; min-width:0; box-sizing:border-box;">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
        </button>
      </div>
    `;
    
    container.appendChild(div);
    const qtyInput = div.querySelector('.item-qty');
    calculateItemRowTotal(qtyInput);
  }

  function calculateItemRowTotal(element) {
    const row = element.closest('.intl-item-row');
    const qtyInput = row.querySelector('.item-qty');
    const unitInput = row.querySelector('.item-unit-val');
    const totalInput = row.querySelector('.item-total-val');
    
    const qty = parseInt(qtyInput.value) || 0;
    const unit = parseFloat(unitInput.value) || 0;
    const total = qty * unit;
    
    totalInput.value = total;
    updateOverallDeclaredValue();
  }

  function removeInternationalItemRow(rowId) {
    const row = document.getElementById(rowId);
    if (row) {
      row.remove();
    }
    
    // Maintain at least one row for validation if product is International
    const container = document.getElementById('international-items-container');
    const productType = document.getElementById('product_type');
    if (productType.value === 'International' && container.children.length === 0) {
      addInternationalItemRow();
    }
    
    updateOverallDeclaredValue();
  }

  function updateOverallDeclaredValue() {
    const container = document.getElementById('international-items-container');
    const rows = container.getElementsByClassName('intl-item-row');
    let grandTotal = 0;
    
    for (let i = 0; i < rows.length; i++) {
      const totalInput = rows[i].querySelector('.item-total-val');
      const val = parseFloat(totalInput.value) || 0;
      grandTotal += val;
    }
    
    const contentsValue = document.getElementById('contents_value');
    if (contentsValue) {
      contentsValue.value = grandTotal;
      if (window.triggerRatesRecalculation) {
        window.triggerRatesRecalculation();
      }
    }
  }
</script>

<?php if (isset($_SESSION['download_invoice']) || isset($_SESSION['print_slip'])): ?>
<script>
  window.addEventListener('load', function() {
    <?php if (isset($_SESSION['download_invoice'])): ?>
    // Download Invoice
    const link1 = document.createElement('a');
    link1.href = '<?= $_SESSION['download_invoice'] ?>';
    link1.download = '<?= basename($_SESSION['download_invoice']) ?>';
    document.body.appendChild(link1);
    link1.click();
    document.body.removeChild(link1);
    <?php endif; ?>
    
    <?php if (isset($_SESSION['download_undertaking'])): ?>
    // Download Undertaking after 500ms
    setTimeout(function() {
      const link2 = document.createElement('a');
      link2.href = '<?= $_SESSION['download_undertaking'] ?>';
      link2.download = '<?= basename($_SESSION['download_undertaking']) ?>';
      document.body.appendChild(link2);
      link2.click();
      document.body.removeChild(link2);
    }, 500);
    <?php endif; ?>

    <?php if (isset($_SESSION['print_slip'])): ?>
    // Auto-print slip using a hidden iframe to prevent popup blocker blocking
    setTimeout(function() {
      const iframe = document.createElement('iframe');
      iframe.style.display = 'none';
      iframe.src = '<?= BOOKING_URL ?>/pdf?id=<?= $_SESSION['print_slip'] ?>';
      document.body.appendChild(iframe);
      iframe.onload = function() {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
      };
    }, <?= isset($_SESSION['download_invoice']) ? 1000 : 0 ?>);
    <?php endif; ?>

    <?php if (isset($_SESSION['print_label'])): ?>
    // Auto-print label using a hidden iframe to prevent popup blocker blocking
    setTimeout(function() {
      const iframe2 = document.createElement('iframe');
      iframe2.style.display = 'none';
      iframe2.src = '<?= BOOKING_URL ?>/label?id=<?= $_SESSION['print_label'] ?>';
      document.body.appendChild(iframe2);
      iframe2.onload = function() {
        iframe2.contentWindow.focus();
        iframe2.contentWindow.print();
      };
    }, <?= (isset($_SESSION['download_invoice']) ? 1000 : 0) + 1200 ?>);
    <?php endif; ?>
  });
</script>
<?php 
  unset($_SESSION['download_invoice']); 
  if (isset($_SESSION['download_undertaking'])) {
    unset($_SESSION['download_undertaking']); 
  }
  if (isset($_SESSION['print_slip'])) {
    unset($_SESSION['print_slip']);
  }
  if (isset($_SESSION['print_label'])) {
    unset($_SESSION['print_label']);
  }
?>
<?php endif; ?>
