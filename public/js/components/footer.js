class AppFooter extends HTMLElement {
  connectedCallback() {
    this.render();
    this.setupNewsletter();
  }

  render() {
    this.innerHTML = `
      <footer class="main-footer-container">
        <div class="container footer-grid-layout">
          <!-- Col 1: Brand Info -->
          <div class="footer-col-brand">
            <img src="assets/logo.png" alt="Multi Courier Solutions Logo" class="footer-logo-img">
            <p class="footer-desc">
              Your global partner in advanced express shipping and optimized logistics. Connecting businesses and customers worldwide with seamless delivery systems.
            </p>
            <div class="footer-social-wrap">
              <a href="#" class="social-icon-circle" aria-label="Facebook">
                <svg viewBox="0 0 24 24"><path d="M9 8H7v3h2v9h4v-9h3.6l.4-3h-4V6c0-.5.5-1 1-1H17V2h-3c-3.3 0-5 1.7-5 5v1z"/></svg>
              </a>
              <a href="#" class="social-icon-circle" aria-label="Twitter">
                <svg viewBox="0 0 24 24"><path d="M24 4.6c-.9.4-1.8.6-2.8.7 1-.6 1.8-1.6 2.2-2.7-1 .6-2 1-3.1 1.2-.9-1-2.2-1.6-3.6-1.6-2.7 0-5 2.2-5 5 0 .4 0 .8.1 1.1C7.7 8.1 4.1 6.1 1.7 3.1c-.4.8-.7 1.7-.7 2.7 0 1.7.9 3.2 2.2 4.1-.8 0-1.6-.2-2.2-.6v.1c0 2.4 1.7 4.4 3.9 4.9-.4.1-.9.2-1.4.2-.3 0-.7 0-1-.1.6 2 2.5 3.5 4.7 3.5-1.7 1.4-3.9 2.2-6.3 2.2-.4 0-.8 0-1.2-.1 2.2 1.4 4.9 2.2 7.7 2.2 9.3 0 14.3-7.7 14.3-14.3v-.7c1-.7 1.8-1.6 2.5-2.5z"/></svg>
              </a>
              <a href="#" class="social-icon-circle" aria-label="LinkedIn">
                <svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
              </a>
            </div>
          </div>

          <!-- Col 2: Services Quick links -->
          <div class="footer-col-links">
            <h4 class="footer-heading">Our Services</h4>
            <ul class="footer-links-list">
              <li><a href="services.html#domestic">Domestic Shipping</a></li>
              <li><a href="services.html#international">International Cargo</a></li>
              <li><a href="services.html#express">Express Delivery</a></li>
              <li><a href="services.html#sameday">Same-Day Courier</a></li>
              <li><a href="services.html#fulfillment">E-commerce Logistics</a></li>
              <li><a href="services.html#bulk">Bulk Freight Cargo</a></li>
            </ul>
          </div>

          <!-- Col 3: Company Resources -->
          <div class="footer-col-links">
            <h4 class="footer-heading">Resources</h4>
            <ul class="footer-links-list">
              <li><a href="calculator.html">Rate Calculator</a></li>
              <li><a href="track.html">Track Shipment</a></li>
              <li><a href="network.html">Coverage Network</a></li>
              <li><a href="partners.html">Courier Partners</a></li>
              <li><a href="pricing.html">Pricing Tables</a></li>
              <li><a href="help.html">Help Center / Docs</a></li>
            </ul>
          </div>

          <!-- Col 4: Newsletter -->
          <div class="footer-col-newsletter">
            <h4 class="footer-heading">Newsletter</h4>
            <p class="newsletter-sub">Get direct delivery updates, logistics news, and industry reports.</p>
            <form class="newsletter-form-container">
              <input type="email" placeholder="Enter your email" class="form-control newsletter-input" required aria-label="Email Address">
              <button type="submit" class="btn btn-primary newsletter-submit-btn">Subscribe</button>
            </form>
            <p class="newsletter-success-toast"></p>
          </div>
        </div>

        <!-- Bottom Copyright Area -->
        <div class="footer-bottom-wrap">
          <div class="container footer-bottom-inner">
            <p class="copyright-text">&copy; 2026 Multi Courier Solutions. All rights reserved.</p>
            <div class="footer-bottom-links">
              <a href="about.html">About Us</a>
              <a href="careers.html">Careers</a>
              <a href="contact.html">Contact Us</a>
              <a href="faq.html">FAQs</a>
            </div>
          </div>
        </div>
      </footer>
    `;

    // Add necessary styling styles specifically to inject footer components layout directly
    const style = document.createElement('style');
    style.textContent = `
      .main-footer-container {
        background-color: var(--primary-navy);
        color: #E2E8F0;
        padding: 5rem 0 0 0;
        border-top: 5px solid var(--primary-royal);
        margin-top: auto;
      }

      .footer-grid-layout {
        display: grid;
        grid-template-columns: 2.2fr 1.2fr 1.2fr 2fr;
        gap: 3.5rem;
        padding-bottom: 4rem;
      }

      .footer-col-brand {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
      }

      .footer-logo-img {
        height: 52px;
        width: 150px;
        object-fit: contain;
        filter: brightness(0) invert(1);
      }

      .footer-desc {
        font-size: 0.95rem;
        color: #94A3B8;
        line-height: 1.7;
      }

      .footer-social-wrap {
        display: flex;
        gap: 0.75rem;
      }

      .social-icon-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background-color: rgba(255,255,255,0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition-smooth);
        fill: #E2E8F0;
      }

      .social-icon-circle svg {
        width: 18px;
        height: 18px;
      }

      .social-icon-circle:hover {
        background-color: var(--primary-royal);
        transform: translateY(-3px);
        box-shadow: var(--shadow-glow);
        fill: #ffffff;
      }

      .footer-heading {
        font-size: 1.1rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 1.5rem;
        position: relative;
      }

      .footer-heading::after {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 0;
        width: 30px;
        height: 2px;
        background-color: var(--accent-yellow);
      }

      .footer-links-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
      }

      .footer-links-list a {
        font-size: 0.95rem;
        color: #94A3B8;
        transition: var(--transition-fast);
      }

      .footer-links-list a:hover {
        color: #ffffff;
        padding-left: 0.35rem;
      }

      .footer-col-newsletter {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
      }

      .newsletter-sub {
        font-size: 0.95rem;
        color: #94A3B8;
        line-height: 1.6;
      }

      .newsletter-form-container {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
      }

      .newsletter-input {
        background-color: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #ffffff;
      }

      .newsletter-input::placeholder {
        color: #64748B;
      }

      .newsletter-input:focus {
        background-color: rgba(255, 255, 255, 0.12);
        border-color: var(--primary-royal);
      }

      .newsletter-submit-btn {
        width: 100%;
        padding: 0.8rem;
      }

      .newsletter-success-toast {
        font-size: 0.85rem;
        color: var(--accent-yellow);
        font-weight: 600;
        min-height: 20px;
        margin-top: 0.25rem;
      }

      .footer-bottom-wrap {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding: 1.75rem 0;
      }

      .footer-bottom-inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
      }

      .copyright-text {
        font-size: 0.9rem;
        color: #64748B;
      }

      .footer-bottom-links {
        display: flex;
        gap: 1.5rem;
        font-size: 0.9rem;
      }

      .footer-bottom-links a {
        color: #94A3B8;
      }

      .footer-bottom-links a:hover {
        color: #ffffff;
      }

      /* Media Queries */
      @media (max-width: 992px) {
        .footer-grid-layout {
          grid-template-columns: repeat(2, 1fr);
          gap: 3rem;
        }
      }

      @media (max-width: 576px) {
        .footer-grid-layout {
          grid-template-columns: 1fr;
          gap: 2.5rem;
        }
        
        .footer-bottom-inner {
          flex-direction: column;
          text-align: center;
        }
      }
    `;
    this.appendChild(style);
  }

  setupNewsletter() {
    const form = this.querySelector('.newsletter-form-container');
    const input = this.querySelector('.newsletter-input');
    const toast = this.querySelector('.newsletter-success-toast');

    if (form) {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const email = input.value.trim();
        if (email) {
          toast.textContent = "✓ Thank you! You've been subscribed successfully.";
          form.reset();
          setTimeout(() => {
            toast.textContent = "";
          }, 5000);
        }
      });
    }
  }
}

customElements.define('app-footer', AppFooter);
