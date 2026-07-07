<?php
/**
 * Blog Detail View
 * Multi Courier Solutions PHP MVC
 */
?>

<main>
  <!-- EDITORIAL POST CONTAINER -->
  <section class="mesh-bg" style="padding: 5rem 0 3.5rem 0;">
    <div class="container" style="max-width:800px; text-align:center;">
      <span class="badge badge-primary">E-Commerce</span>
      <h1 style="font-size: 2.75rem; font-weight: 900; color: var(--primary-navy); margin-top: 0.5rem; margin-bottom: 1.25rem; line-height: 1.2; letter-spacing: -0.02em;">
        How to Reduce Cart Abandonment with Quick Deliveries
      </h1>
      <div style="display:flex; justify-content:center; align-items:center; gap:1.5rem; font-size:0.95rem; color:var(--text-muted); font-weight:600;">
        <div style="display:flex; align-items:center; gap:0.5rem;">
          <div style="width:32px; height:32px; border-radius:50%; background:#CBD5E1; display:flex; align-items:center; justify-content:center; font-size:0.85rem; font-weight:bold; color:var(--primary-navy);">SM</div>
          <span style="color:var(--text-dark);">Sara Malik</span>
        </div>
        <span>•</span>
        <span>Published June 10, 2026</span>
        <span>•</span>
        <span>5 min read</span>
      </div>
    </div>
  </section>

  <!-- ARTICLE BODY -->
  <section style="padding-top:0;">
    <div class="container" style="max-width:800px;">
      <article class="card-glass reveal" style="padding:3rem; margin-bottom:3rem; line-height:1.8; font-size:1.05rem; color:var(--text-dark);">
        <p style="margin-bottom:1.5rem;">
          For e-commerce merchants, the checkout stage is the ultimate conversion bottleneck. According to retail data indices, the average online cart abandonment rate hover at <strong>69.8%</strong>. While cost is a primary blocker, delivery velocity and scheduling transparency represent critical factors that dictate final transaction results.
        </p>

        <h2 style="font-size:1.6rem; font-weight:800; color:var(--primary-navy); margin:2rem 0 1rem 0;">The Velocity Expectation</h2>
        <p style="margin-bottom:1.5rem;">
          Modern customers expect delivery speed profiles modeled after global platforms. Offering a single standard 4-to-5 day shipping channel is no longer competitive. When clients encounter long transit paths, they search alternative marketplaces for fast dispatch.
        </p>

        <!-- Blockquote callout -->
        <blockquote style="border-left:4px solid var(--primary-royal); padding:1rem 1.5rem; background:var(--bg-light-gray); border-radius:0 var(--radius-sm) var(--radius-sm) 0; font-style:italic; margin:2rem 0; color:var(--primary-navy); font-weight:600;">
          "More than 41% of consumers state they abandon transactions at checkout if they perceive local logistics channels are slow or lack transparent timelines."
        </blockquote>

        <h2 style="font-size:1.6rem; font-weight:800; color:var(--primary-navy); margin:2rem 0 1rem 0;">Strategies to Optimize Last-Mile Checkout</h2>
        <ul class="pricing-features" style="list-style:none; padding:0; margin-bottom:2rem; text-align:left;">
          <li style="border:none;"><strong>Provide dynamic speed options:</strong> Give shoppers a choice between Standard, Express (Next-Day), and Same-day courier routes.</li>
          <li style="border:none;"><strong>Show rates clearly:</strong> Integrate pricing calculation widgets directly at checkout.</li>
          <li style="border:none;"><strong>Integrate SMS tracking alerts:</strong> Reassure customers by dispatching waybill links immediately.</li>
        </ul>

        <p>
          By leveraging the **Multi Courier Solutions API**, storefronts can dynamically present price quotes from top carriers like TCS, Leopards, and TRAX, allowing buyers to select the absolute fastest or most economical path, decreasing abandonment and building trust.
        </p>
      </article>

      <!-- COMMENT MOCK SECTION -->
      <div class="card-glass reveal" style="padding:2.5rem;">
        <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:0.5rem;">
          Join the Conversation
        </h3>
        
        <form id="blog-comment-form" style="display:flex; flex-direction:column; gap:1.25rem; margin-bottom:2rem;">
          <div class="grid grid-2" style="gap:1rem;">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="comment-name">Name</label>
              <input type="text" id="comment-name" class="form-control" required placeholder="Name">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="comment-email">Email</label>
              <input type="email" id="comment-email" class="form-control" required placeholder="Email">
            </div>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="comment-message">Comment</label>
            <textarea id="comment-message" class="form-control" rows="4" required placeholder="Write your thoughts..." style="resize:none;"></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-magnetic" style="align-self:flex-start;">Submit Comment</button>
        </form>

        <p id="comment-success-notice" style="color:#10B981; font-weight:700; font-size:0.9rem; display:none;"></p>
      </div>

    </div>
  </section>
</main>

<!-- Mock Comment script -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('blog-comment-form');
    const notice = document.getElementById('comment-success-notice');
    if (form) {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        notice.textContent = "✓ Thank you! Your comment is awaiting moderation.";
        notice.style.display = 'block';
        form.reset();
        setTimeout(() => {
          notice.style.display = 'none';
        }, 5000);
      });
    }
  });
</script>
