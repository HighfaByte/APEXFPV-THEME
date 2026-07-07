document.addEventListener('DOMContentLoaded', function () {

  // Mobile menu
  const toggle = document.querySelector('.menu-toggle');
  const nav    = document.querySelector('.primary-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      const open = nav.classList.toggle('open');
      toggle.classList.toggle('active');
      document.body.style.overflow = open ? 'hidden' : '';
    });
  }

  const s = document.createElement('style');
  s.textContent = `
    @media (max-width: 768px) {
      .primary-nav.open {
        display: flex !important;
        flex-direction: column;
        position: fixed;
        top: 64px; left: 0; right: 0; bottom: 0;
        background: var(--bg);
        padding: 40px 24px;
        gap: 24px;
        z-index: 999;
        border-top: 1px solid var(--line);
      }
      .primary-nav.open a {
        font-family: 'Bebas Neue', sans-serif !important;
        font-size: 36px !important;
        letter-spacing: 3px !important;
        color: var(--text) !important;
        font-weight: 400 !important;
        text-transform: uppercase !important;
      }
      .primary-nav.open a:hover { color: var(--y) !important; }
      .menu-toggle.active span:nth-child(1) { transform: rotate(45deg) translate(4px,4px); }
      .menu-toggle.active span:nth-child(2) { opacity: 0; }
      .menu-toggle.active span:nth-child(3) { transform: rotate(-45deg) translate(4px,-4px); }
    }
  `;
  document.head.appendChild(s);

  // Header on scroll
  const hdr = document.getElementById('masthead');
  if (hdr) {
    window.addEventListener('scroll', function() {
      hdr.style.background = window.scrollY > 60
        ? 'rgba(12,12,12,0.99)'
        : 'rgba(12,12,12,0.95)';
    }, {passive: true});
  }

  // Scroll reveal
  if ('IntersectionObserver' in window) {
    const els = document.querySelectorAll('.pcard, .cat-tile, .manifest-item, .sband-item, .feat-card');
    const obs = new IntersectionObserver(function(entries) {
      entries.forEach(function(e) {
        if (e.isIntersecting) {
          e.target.style.opacity = '1';
          e.target.style.transform = 'translateY(0)';
          obs.unobserve(e.target);
        }
      });
    }, { threshold: 0.08 });

    els.forEach(function(el, i) {
      el.style.opacity = '0';
      el.style.transform = 'translateY(20px)';
      el.style.transition = `opacity 0.4s ease ${i * 0.05}s, transform 0.4s ease ${i * 0.05}s`;
      obs.observe(el);
    });
  }

  // WC cart update
  document.body.addEventListener('added_to_cart', function() {
    if (typeof fpivot_ajax === 'undefined') return;
    fetch(fpivot_ajax.ajax_url + '?action=fpivot_cart_count')
      .then(r => r.text())
      .then(n => {
        const el = document.querySelector('.cart-n');
        const count = parseInt(n, 10);
        if (el) { el.textContent = count; el.style.display = count > 0 ? 'flex' : 'none'; }
      });
  });

});
