class AppHeader extends HTMLElement {
  connectedCallback() {
    this.render();
    this.setupActiveLinks();
    this.setupMobileMenu();
    this.setupScrollBehavior();
  }

  render() {
    this.innerHTML = `
      <header class="main-header-container">
        <div class="container header-nav-wrapper">
          <!-- Logo Brand Area (Using User logo.png) -->
          <a href="index.html" class="header-logo-brand">
            <img src="assets/logo.png" alt="Multi Courier Solutions Logo" class="brand-logo-img">
          </a>

          <!-- Desktop Navigation Menu -->
          <nav class="desktop-navbar">
            <ul class="nav-menu-list">
              <!-- 1. Services Dropdown -->
              <li class="dropdown-trigger">
                <a href="services.html" class="nav-link-item has-arrow">Services</a>
                <ul class="dropdown-menu-list">
                  <li><a href="services.html#domestic">Domestic Shipping</a></li>
                  <li><a href="services.html#international">International Cargo</a></li>
                  <li><a href="corporate.html">Corporate Solutions</a></li>
                </ul>
              </li>

              <!-- 2. Rate Calculator -->
              <li><a href="calculator.html" class="nav-link-item">Rate Calculator</a></li>
              
              <!-- 3. Coverage Network -->
              <li><a href="network.html" class="nav-link-item">Coverage Network</a></li>

              <!-- 4. Company Dropdown -->
              <li class="dropdown-trigger">
                <a href="about.html" class="nav-link-item has-arrow">Company</a>
                <ul class="dropdown-menu-list">
                  <li><a href="about.html">About Us</a></li>
                  <li><a href="partners.html">Courier Partners</a></li>
                  <li><a href="careers.html">Careers / Jobs</a></li>
                  <li><a href="blog.html">Company Blog</a></li>
                  <li><a href="pricing.html">Pricing Plans</a></li>
                  <li><a href="mobile-app.html">Mobile App</a></li>
                </ul>
              </li>

              <!-- 5. Support Dropdown -->
              <li class="dropdown-trigger">
                <a href="contact.html" class="nav-link-item has-arrow">Support</a>
                <ul class="dropdown-menu-list">
                  <li><a href="faq.html">FAQs / Help</a></li>
                  <li><a href="help.html">Knowledge Base</a></li>
                  <li><a href="contact.html">Contact Us</a></li>
                </ul>
              </li>
            </ul>
          </nav>

          <!-- Action Buttons / CTA Area -->
          <div class="header-actions-area">
            <a href="track.html" class="btn btn-accent header-btn-track">Track Shipment</a>
            <a href="book.html" class="btn btn-primary header-btn-book">Book Now</a>
            
            <!-- Mobile Menu Toggle Button -->
            <button class="mobile-hamburger-btn" aria-label="Toggle Mobile Menu">
              <span class="hamburger-bar"></span>
              <span class="hamburger-bar"></span>
              <span class="hamburger-bar"></span>
            </button>
          </div>
        </div>
      </header>

      <!-- Slide-out Mobile Menu Drawer -->
      <div class="mobile-menu-drawer">
        <div class="mobile-menu-overlay"></div>
        <div class="mobile-menu-content">
          <div class="mobile-menu-header">
            <img src="assets/logo.png" alt="Multi Courier Solutions" class="mobile-logo-img">
            <button class="mobile-close-btn">&times;</button>
          </div>
          <ul class="mobile-nav-list">
            <li><a href="index.html" class="mobile-nav-link">Home</a></li>
            <li><a href="services.html" class="mobile-nav-link">Services</a></li>
            <li><a href="calculator.html" class="mobile-nav-link">Rate Calculator</a></li>
            <li><a href="network.html" class="mobile-nav-link">Coverage Network</a></li>
            <li><a href="about.html" class="mobile-nav-link">About Us</a></li>
            <li><a href="partners.html" class="mobile-nav-link">Courier Partners</a></li>
            <li><a href="pricing.html" class="mobile-nav-link">Pricing Plans</a></li>
            <li><a href="careers.html" class="mobile-nav-link">Careers</a></li>
            <li><a href="faq.html" class="mobile-nav-link">FAQs</a></li>
            <li><a href="help.html" class="mobile-nav-link">Help Center</a></li>
            <li><a href="contact.html" class="mobile-nav-link">Contact Us</a></li>
          </ul>
          <div class="mobile-menu-actions">
            <a href="track.html" class="btn btn-accent mobile-action-btn">Track Shipment</a>
            <a href="book.html" class="btn btn-primary mobile-action-btn">Book Now</a>
          </div>
        </div>
      </div>
    `;

    // Add necessary styling styles specifically to inject header components layout directly
    const style = document.createElement('style');
    style.textContent = `
      .main-header-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 85px;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        z-index: 999;
        display: flex;
        align-items: center;
        box-shadow: var(--shadow-sm);
        transition: var(--transition-smooth);
      }

      .main-header-container.scrolled {
        height: 70px;
        background: rgba(255, 255, 255, 0.95);
        box-shadow: var(--shadow-md);
      }

      .header-nav-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
      }

      .header-logo-brand {
        display: flex;
        align-items: center;
        height: 58px;
        width: 160px;
        overflow: hidden;
      }

      .brand-logo-img {
        height: 100%;
        width: 100%;
        object-fit: contain;
      }

      .desktop-navbar .nav-menu-list {
        display: flex;
        list-style: none;
        gap: 1.75rem;
        align-items: center;
      }

      .nav-link-item {
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--primary-navy);
        padding: 0.5rem 0.2rem;
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
      }

      .nav-link-item::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0%;
        height: 2px;
        background-color: var(--primary-royal);
        transition: var(--transition-fast);
      }

      .nav-link-item:hover::after,
      .nav-link-item.active::after {
        width: 100%;
      }

      .nav-link-item.has-arrow::after {
        content: '';
        display: inline-block;
        width: 5px;
        height: 5px;
        border-right: 1.5px solid var(--primary-navy);
        border-bottom: 1.5px solid var(--primary-navy);
        transform: rotate(45deg);
        margin-left: 2px;
        margin-top: -3px;
        transition: var(--transition-fast);
      }

      .dropdown-trigger:hover .has-arrow::after {
        transform: rotate(-135deg) translateY(-2px);
      }

      /* Dropdowns */
      .dropdown-trigger {
        position: relative;
      }

      .dropdown-menu-list {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(10px);
        background-color: #ffffff;
        min-width: 200px;
        border-radius: var(--radius-sm);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-color);
        padding: 0.75rem 0;
        opacity: 0;
        pointer-events: none;
        transition: var(--transition-smooth);
        list-style: none;
        z-index: 1000;
      }

      .dropdown-trigger:hover .dropdown-menu-list {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
        pointer-events: auto;
      }

      .dropdown-menu-list a {
        display: block;
        padding: 0.6rem 1.25rem;
        font-weight: 500;
        font-size: 0.9rem;
        color: var(--text-muted);
        transition: var(--transition-fast);
        text-align: left;
      }

      .dropdown-menu-list a:hover {
        color: var(--primary-royal);
        background-color: var(--bg-light-gray);
        padding-left: 1.5rem;
      }

      /* Header actions area */
      .header-actions-area {
        display: flex;
        align-items: center;
        gap: 0.85rem;
      }

      .header-btn-track {
        padding: 0.65rem 1.2rem;
        font-size: 0.9rem;
        border-radius: var(--radius-sm);
      }

      .header-btn-book {
        padding: 0.65rem 1.2rem;
        font-size: 0.9rem;
        border-radius: var(--radius-sm);
      }

      /* Hamburger menu */
      .mobile-hamburger-btn {
        display: none;
        flex-direction: column;
        justify-content: space-between;
        width: 24px;
        height: 18px;
        cursor: pointer;
        z-index: 1001;
      }

      .hamburger-bar {
        width: 100%;
        height: 2px;
        background-color: var(--primary-navy);
        border-radius: 4px;
        transition: var(--transition-fast);
      }

      /* Mobile drawer */
      .mobile-menu-drawer {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 10000;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.4s ease;
      }

      .mobile-menu-drawer.active {
        opacity: 1;
        pointer-events: auto;
      }

      .mobile-menu-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(4px);
      }

      .mobile-menu-content {
        position: absolute;
        top: 0;
        right: -300px;
        width: 300px;
        height: 100%;
        background-color: #ffffff;
        box-shadow: -4px 0 25px rgba(0,0,0,0.1);
        padding: 2rem 1.5rem;
        display: flex;
        flex-direction: column;
        transition: right 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: 10001;
        overflow-y: auto;
      }

      .mobile-menu-drawer.active .mobile-menu-content {
        right: 0;
      }

      .mobile-menu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        height: 48px;
      }

      .mobile-logo-img {
        height: 100%;
        object-fit: contain;
      }

      .mobile-close-btn {
        font-size: 2.25rem;
        line-height: 1;
        cursor: pointer;
        color: var(--primary-navy);
      }

      .mobile-nav-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 1.1rem;
        margin-bottom: 2.5rem;
        text-align: left;
      }

      .mobile-nav-link {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--primary-navy);
        display: block;
      }

      .mobile-nav-link:hover {
        color: var(--primary-royal);
      }

      .mobile-menu-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-top: auto;
      }

      .mobile-action-btn {
        width: 100%;
        padding: 0.75rem;
      }

      /* Spacing fix for page content below headers */
      body {
        padding-top: 85px;
      }

      /* Media Queries */
      @media (max-width: 1024px) {
        .desktop-navbar, .header-btn-track, .header-btn-book {
          display: none;
        }

        .mobile-hamburger-btn {
          display: flex;
        }
      }
    `;
    this.appendChild(style);
  }

  setupActiveLinks() {
    const currentPath = window.location.pathname.split('/').pop() || 'index.html';
    const navLinks = this.querySelectorAll('.nav-link-item, .dropdown-menu-list a');
    navLinks.forEach(link => {
      const href = link.getAttribute('href');
      if (href === currentPath) {
        link.classList.add('active');
        // If it's a dropdown link, add active to trigger parent
        const parentTrigger = link.closest('.dropdown-trigger');
        if (parentTrigger) {
          parentTrigger.querySelector('.nav-link-item').classList.add('active');
        }
      }
    });
  }

  setupMobileMenu() {
    const hamburgerBtn = this.querySelector('.mobile-hamburger-btn');
    const closeBtn = this.querySelector('.mobile-close-btn');
    const drawer = this.querySelector('.mobile-menu-drawer');
    const overlay = this.querySelector('.mobile-menu-overlay');

    const toggleDrawer = () => {
      drawer.classList.toggle('active');
    };

    if (hamburgerBtn) hamburgerBtn.addEventListener('click', toggleDrawer);
    if (closeBtn) closeBtn.addEventListener('click', toggleDrawer);
    if (overlay) overlay.addEventListener('click', toggleDrawer);

    // Close on link click
    const mobileLinks = this.querySelectorAll('.mobile-nav-link, .mobile-action-btn');
    mobileLinks.forEach(link => {
      link.addEventListener('click', () => {
        drawer.classList.remove('active');
      });
    });
  }

  setupScrollBehavior() {
    const header = this.querySelector('.main-header-container');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 30) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });
  }
}

customElements.define('app-header', AppHeader);
