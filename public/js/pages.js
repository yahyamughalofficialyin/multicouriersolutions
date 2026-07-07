/* Dynamic Page-Specific Interactions */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Shipment Tracking Page Interactivity
  if (document.getElementById('track-form')) {
    initShipmentTracker();
  }

  // 2. Rate Calculator Page Interactivity
  if (document.getElementById('calculator-form')) {
    initRateCalculator();
  }

  // 3. Book Shipment Page Interactivity
  if (document.getElementById('booking-form')) {
    initBookingForm();
  }

  // 4. FAQ Accordion & Category Filtering
  if (document.querySelector('.faq-wrapper')) {
    initFaqSystem();
  }

  // 5. Careers Listings & Job Apply Modal
  if (document.querySelector('.careers-listings-section')) {
    initCareersPortal();
  }

  // 6. Help Center Article Filtering
  if (document.getElementById('help-search-input')) {
    initHelpCenterSearch();
  }

  // 7. Contact Form Toast Submissions
  if (document.getElementById('contact-form')) {
    initContactForm();
  }

  // 8. Success Page Tracking ID Display
  if (document.getElementById('success-tracking-id')) {
    initSuccessDetails();
  }
});

/* ==========================================================================
   1. TRACK SHIPMENT LOGIC
   ========================================================================== */
function initShipmentTracker() {
  const form = document.getElementById('track-form');
  const input = document.getElementById('tracking-id-input');
  const resultsContainer = document.getElementById('tracking-results-panel');
  const progressFill = document.querySelector('.track-progress-fill');
  const progressSteps = document.querySelectorAll('.track-progress-step');
  
  // Try to pre-fill from URL query
  const urlParams = new URLSearchParams(window.location.search);
  const prefilledId = urlParams.get('id');
  if (prefilledId) {
    input.value = prefilledId;
    triggerTracking(prefilledId);
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const trackingCode = input.value.trim().toUpperCase();
    if (trackingCode) {
      triggerTracking(trackingCode);
    }
  });

  function triggerTracking(code) {
    resultsContainer.style.opacity = '0.3';
    
    // Simulate loading transition
    setTimeout(() => {
      resultsContainer.style.display = 'block';
      resultsContainer.style.opacity = '1';
      resultsContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });

      // Determine mock status based on the tracking code length or content
      // Let's create 3 mock states: In Transit (default), Delivered (if code ends in 'D' or has 'DELIVERED'), Booked
      let statusStep = 3; // Default: In Transit (Step 3: Index 2)
      let widthPercent = 50;

      if (code.includes('DELIV') || code.endsWith('D') || code.endsWith('9')) {
        statusStep = 5; // Delivered
        widthPercent = 100;
      } else if (code.includes('BOOK') || code.endsWith('B') || code.endsWith('1')) {
        statusStep = 1; // Booked
        widthPercent = 0;
      } else if (code.includes('OUT') || code.endsWith('O') || code.endsWith('7')) {
        statusStep = 4; // Out for Delivery
        widthPercent = 75;
      }

      // Update Horizontal Progress Fill
      progressFill.style.width = `${widthPercent}%`;

      // Update Progress steps active highlights
      progressSteps.forEach((step, index) => {
        step.classList.remove('active', 'completed');
        if (index < statusStep - 1) {
          step.classList.add('completed');
        } else if (index === statusStep - 1) {
          step.classList.add('active');
        }
      });

      // Update vertical timeline nodes height
      const timelineLine = document.querySelector('.timeline-progress-line');
      const totalSteps = document.querySelectorAll('.timeline-step').length;
      let fillHeightPercent = ((statusStep - 1) / (totalSteps - 1)) * 100;
      if (timelineLine) {
        timelineLine.style.height = `${fillHeightPercent}%`;
      }

      // Update vertical timeline items states
      const verticalSteps = document.querySelectorAll('.timeline-step');
      verticalSteps.forEach((step, index) => {
        step.classList.remove('active', 'completed', 'current');
        if (index < statusStep - 1) {
          step.classList.add('completed');
        } else if (index === statusStep - 1) {
          step.classList.add('current');
        }
      });

      // Show proof of delivery container if delivered
      const podSection = document.getElementById('pod-container');
      if (podSection) {
        if (statusStep === 5) {
          podSection.style.display = 'block';
        } else {
          podSection.style.display = 'none';
        }
      }

      // Set tracking Code in details
      const idDisplays = document.querySelectorAll('.tracking-id-display-slot');
      idDisplays.forEach(el => el.textContent = code);

    }, 600);
  }
}

/* ==========================================================================
   2. RATE CALCULATOR LOGIC
   ========================================================================== */
function initRateCalculator() {
  const form = document.getElementById('calculator-form');
  const resultsGrid = document.getElementById('calculator-results-grid');
  const resultsSection = document.getElementById('calculator-results-section');

  form.addEventListener('submit', (e) => {
    e.preventDefault();

    const weight = parseFloat(document.getElementById('calc-weight').value) || 0.5;
    const origin = document.getElementById('calc-origin').value;
    const dest = document.getElementById('calc-destination').value;

    resultsSection.style.display = 'block';
    resultsGrid.innerHTML = `
      <div class="skeleton card-glass" style="height: 200px;"></div>
      <div class="skeleton card-glass" style="height: 200px;"></div>
      <div class="skeleton card-glass" style="height: 200px;"></div>
    `;
    resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });

    setTimeout(() => {
      // Mock pricing calculation logic
      const distanceFactor = Math.abs(origin.length - dest.length) * 100 || 200; // mock variance
      const partners = window.DYNAMIC_PARTNERS || [
        { name: 'Multi Express', priceMultiplier: 1.0, speed: 'Same Day / Next Day', logoClass: 'primary', rating: '5.0', logo: 'MCS' },
        { name: 'TCS Logistics', priceMultiplier: 1.25, speed: '1 - 2 Business Days', logoClass: 'yellow', rating: '4.8', logo: 'TCS' },
        { name: 'Leopards Courier', priceMultiplier: 1.15, speed: '2 - 3 Business Days', logoClass: 'orange', rating: '4.7', logo: 'LEO' },
        { name: 'M&P Express', priceMultiplier: 1.1, speed: '2 - 3 Business Days', logoClass: 'navy', rating: '4.5', logo: 'M&P' },
        { name: 'TRAX Logistics', priceMultiplier: 0.95, speed: '3 - 4 Business Days', logoClass: 'sky', rating: '4.2', logo: 'TRAX' }
      ];

      resultsGrid.innerHTML = '';
      partners.forEach(partner => {
        const baseCost = 250;
        const weightCost = weight * 120;
        const totalCost = Math.round((baseCost + weightCost + distanceFactor) * partner.priceMultiplier);

        const card = document.createElement('div');
        card.className = 'card-glass card-hover reveal active';
        card.innerHTML = `
          <div class="partner-card-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
            <div style="display:flex; align-items:center; gap:0.75rem;">
              <span class="badge badge-${partner.logoClass}" style="margin-bottom:0; font-size: 0.9rem;">${partner.logo}</span>
              <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy);">${partner.name}</h3>
            </div>
            <span style="font-weight:700; color:#D97706; display:flex; align-items:center; gap:0.25rem;">
              ★ ${partner.rating}
            </span>
          </div>
          <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:1rem;">Est. Speed: <strong>${partner.speed}</strong></p>
          <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-color); padding-top:1rem;">
            <span style="font-size:0.9rem; color:var(--text-muted);">Total Cost:</span>
            <span style="font-size:1.5rem; font-weight:800; color:var(--primary-royal);">Rs. ${totalCost}</span>
          </div>
        `;
        resultsGrid.appendChild(card);
      });
    }, 800);
  });
}

/* ==========================================================================
   3. BOOK SHIPMENT LOGIC
   ========================================================================== */
function initBookingForm() {
  const form = document.getElementById('booking-form');
  const weightInput = document.getElementById('book-weight');
  const insuranceToggle = document.getElementById('book-insurance');
  const speedSelect = document.getElementById('book-speed');
  
  // Receipt nodes
  const receiptBase = document.getElementById('receipt-base-cost');
  const receiptInsurance = document.getElementById('receipt-insurance');
  const receiptSpeed = document.getElementById('receipt-speed-charge');
  const receiptTax = document.getElementById('receipt-tax');
  const receiptTotal = document.getElementById('receipt-total');

  // Add listeners to recalculate prices
  [weightInput, insuranceToggle, speedSelect].forEach(element => {
    if (element) element.addEventListener('input', updateReceiptPrices);
  });

  function updateReceiptPrices() {
    const weight = parseFloat(weightInput.value) || 0.5;
    const insuranceOn = insuranceToggle.checked;
    const speed = speedSelect.value;

    const baseCost = Math.round(150 + (weight * 90));
    const insuranceVal = insuranceOn ? Math.round(baseCost * 0.05) : 0;
    
    let speedCharge = 0;
    if (speed === 'express') speedCharge = 150;
    if (speed === 'sameday') speedCharge = 350;

    const subtotal = baseCost + insuranceVal + speedCharge;
    const taxVal = Math.round(subtotal * 0.16); // 16% GST
    const totalVal = subtotal + taxVal;

    receiptBase.textContent = `Rs. ${baseCost}`;
    receiptInsurance.textContent = `Rs. ${insuranceVal}`;
    receiptSpeed.textContent = `Rs. ${speedCharge}`;
    receiptTax.textContent = `Rs. ${taxVal}`;
    receiptTotal.textContent = `Rs. ${totalVal}`;
  }

  // Handle Form Submit Redirect
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const randomTrackId = 'MCS-' + Math.floor(1000000 + Math.random() * 9000000) + '-PK';
    window.location.href = `success.html?trackId=${randomTrackId}`;
  });

  // Run initial calculation once
  updateReceiptPrices();
}

/* ==========================================================================
   4. FAQ ACCORDIONS & CATEGORY FILTERING
   ========================================================================== */
function initFaqSystem() {
  const faqTabs = document.querySelectorAll('.faq-tab-btn');
  const accordions = document.querySelectorAll('.accordion');

  // Accordion Expand/Collapse
  accordions.forEach(acc => {
    const header = acc.querySelector('.accordion-header');
    header.addEventListener('click', () => {
      const isActive = acc.classList.contains('active');
      
      // Close other accordions
      accordions.forEach(other => other.classList.remove('active'));

      if (!isActive) {
        acc.classList.add('active');
      }
    });
  });

  // FAQ Tab Filter
  faqTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      faqTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      const filter = tab.getAttribute('data-filter');

      accordions.forEach(acc => {
        const category = acc.getAttribute('data-category');
        if (filter === 'all' || category === filter) {
          acc.style.display = 'block';
        } else {
          acc.style.display = 'none';
        }
      });
    });
  });
}

/* ==========================================================================
   5. CAREERS PORTAL APPLY MODAL
   ========================================================================== */
function initCareersPortal() {
  const applyButtons = document.querySelectorAll('.btn-apply-job');
  const modal = document.getElementById('apply-job-modal');
  const closeBtn = document.querySelector('.modal-close');
  const jobTitleSlot = document.getElementById('modal-job-title');
  const applyForm = document.getElementById('apply-job-form');

  applyButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const jobTitle = btn.getAttribute('data-job');
      jobTitleSlot.textContent = jobTitle;
      modal.classList.add('active');
    });
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', () => {
      modal.classList.remove('active');
    });
  }

  // Dismiss modal if clicking outside container
  window.addEventListener('click', (e) => {
    if (e.target === modal.querySelector('.modal-overlay')) {
      modal.classList.remove('active');
    }
  });

  // Mock Form Submit
  if (applyForm) {
    applyForm.addEventListener('submit', (e) => {
      e.preventDefault();
      alert("✓ Application submitted successfully! Our HR team will reach out shortly.");
      modal.classList.remove('active');
      applyForm.reset();
    });
  }
}

/* ==========================================================================
   6. HELP CENTER SEARCH
   ========================================================================== */
function initHelpCenterSearch() {
  const searchInput = document.getElementById('help-search-input');
  const articleCards = document.querySelectorAll('.help-article-card');

  searchInput.addEventListener('input', () => {
    const query = searchInput.value.toLowerCase().trim();

    articleCards.forEach(card => {
      const title = card.querySelector('h3').textContent.toLowerCase();
      const content = card.querySelector('p').textContent.toLowerCase();

      if (title.includes(query) || content.includes(query)) {
        card.style.display = 'block';
      } else {
        card.style.display = 'none';
      }
    });
  });
}

/* ==========================================================================
   7. CONTACT FORM SUBMISSION
   ========================================================================== */
function initContactForm() {
  const form = document.getElementById('contact-form');
  const feedbackToast = document.createElement('div');
  
  feedbackToast.className = 'contact-toast-banner';
  feedbackToast.style.cssText = `
    position: fixed;
    bottom: 25px;
    right: 25px;
    background-color: var(--primary-royal);
    color: #ffffff;
    padding: 1rem 1.75rem;
    border-radius: var(--radius-sm);
    box-shadow: var(--shadow-lg);
    font-weight: 600;
    transform: translateY(100px);
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    z-index: 10000;
  `;
  document.body.appendChild(feedbackToast);

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    
    feedbackToast.innerHTML = '✓ Your message has been sent successfully!';
    feedbackToast.style.opacity = '1';
    feedbackToast.style.transform = 'translateY(0)';
    form.reset();

    setTimeout(() => {
      feedbackToast.style.opacity = '0';
      feedbackToast.style.transform = 'translateY(100px)';
    }, 4000);
  });
}

/* ==========================================================================
   8. SUCCESS DETAILS LOADER
   ========================================================================== */
function initSuccessDetails() {
  const targetIdSlot = document.getElementById('success-tracking-id');
  const urlParams = new URLSearchParams(window.location.search);
  const trackId = urlParams.get('trackId') || 'MCS-5829103-PK';
  
  if (targetIdSlot) {
    targetIdSlot.textContent = trackId;
  }

  // Setup dynamic Track link
  const trackBtn = document.getElementById('success-track-btn');
  if (trackBtn) {
    trackBtn.setAttribute('href', `track.html?id=${trackId}`);
  }
}
