document.addEventListener('DOMContentLoaded', () => {
  initScrollReveal();
  initStatsCounters();
  initMagneticButtons();
  initPageTransitions();
  initSkeletonLoaders();
});

/* 1. Scroll reveal animation using IntersectionObserver */
function initScrollReveal() {
  const reveals = document.querySelectorAll('.reveal');
  
  const revealCallback = (entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('active');
        observer.unobserve(entry.target); // Reveal only once
      }
    });
  };

  const revealObserver = new IntersectionObserver(revealCallback, {
    root: null,
    threshold: 0.15,
    rootMargin: '0px 0px -50px 0px'
  });

  reveals.forEach(reveal => {
    revealObserver.observe(reveal);
  });
}

/* 2. Real-time statistics counters */
function initStatsCounters() {
  const counters = document.querySelectorAll('.counting-number');
  
  const countUp = (counter) => {
    const target = +counter.getAttribute('data-target');
    const suffix = counter.getAttribute('data-suffix') || '';
    const speed = 2000; // duration in ms
    const increment = target / (speed / 16); // ~60fps
    let current = 0;

    const updateCount = () => {
      current += increment;
      if (current < target) {
        counter.textContent = Math.floor(current) + suffix;
        requestAnimationFrame(updateCount);
      } else {
        counter.textContent = target + suffix;
      }
    };

    updateCount();
  };

  const counterObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        countUp(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(counter => {
    counterObserver.observe(counter);
  });
}

/* 3. Magnetic Hover Button Interaction */
function initMagneticButtons() {
  const magneticItems = document.querySelectorAll('.btn-magnetic');

  magneticItems.forEach(item => {
    item.addEventListener('mousemove', (e) => {
      const position = item.getBoundingClientRect();
      const x = e.clientX - position.left - position.width / 2;
      const y = e.clientY - position.top - position.height / 2;

      // translate button slightly (up to 12px max translation)
      item.style.transform = `translate(${x * 0.3}px, ${y * 0.3}px)`;
    });

    item.addEventListener('mouseout', () => {
      item.style.transform = 'translate(0px, 0px)';
    });
  });
}

/* 4. Simple Page Fade Transitions */
function initPageTransitions() {
  const body = document.querySelector('body');
  body.classList.add('page-fade-enter');
}

/* 5. Skeleton Loaders Dismissal */
function initSkeletonLoaders() {
  const skeletonOverlay = document.querySelector('.global-skeleton-overlay');
  if (skeletonOverlay) {
    window.addEventListener('load', () => {
      skeletonOverlay.style.opacity = '0';
      setTimeout(() => {
        skeletonOverlay.style.display = 'none';
      }, 500);
    });
  }
}
