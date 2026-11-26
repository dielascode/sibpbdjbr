import { redirectBrowserBackHome } from './components/redirect-browser-back-home.js';

(function () {
  'use strict';

  // Guard: only initialise when the public site wrapper is present
  var root = document.querySelector('.public-site');
  if (!root) return;

  redirectBrowserBackHome(document.body.dataset.backHomeUrl);

  /* ─────────────────────────────────────────────
     1. NAVBAR: transparent → solid on scroll
  ───────────────────────────────────────────── */
  (function initNavbar() {
    var navbar = root.querySelector('#ps-navbar');
    if (!navbar) return;

    function onScroll() {
      if (window.scrollY > 60) {
        navbar.classList.add('ps-scrolled');
      } else {
        navbar.classList.remove('ps-scrolled');
      }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // apply immediately on page load
  })();

  /* ─────────────────────────────────────────────
     2. MOBILE MENU TOGGLE
  ───────────────────────────────────────────── */
  (function initMobileMenu() {
    var toggle = root.querySelector('#ps-hamburger');
    var menu   = root.querySelector('#ps-mobile-menu');
    var iconOpen  = root.querySelector('#ps-icon-open');
    var iconClose = root.querySelector('#ps-icon-close');
    if (!toggle || !menu) return;

    toggle.addEventListener('click', function () {
      var isOpen = menu.classList.toggle('open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      menu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
      if (iconOpen)  iconOpen.style.display  = isOpen ? 'none'  : 'block';
      if (iconClose) iconClose.style.display = isOpen ? 'block' : 'none';
    });

    // Close on nav link click
    menu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        menu.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        menu.setAttribute('aria-hidden', 'true');
        if (iconOpen)  iconOpen.style.display  = 'block';
        if (iconClose) iconClose.style.display = 'none';
      });
    });
  })();

  /* ─────────────────────────────────────────────
     3. SMOOTH SCROLL for anchor links
  ───────────────────────────────────────────── */
  (function initSmoothScroll() {
    root.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
      anchor.addEventListener('click', function (e) {
        var id = this.getAttribute('href').slice(1);
        if (!id) return;
        var target = document.getElementById(id);
        if (!target) return;
        e.preventDefault();
        var navHeight = 72;
        var top = target.getBoundingClientRect().top + window.scrollY - navHeight;
        window.scrollTo({ top: top, behavior: 'smooth' });
      });
    });
  })();

  /* ─────────────────────────────────────────────
     4. SCROLL REVEAL (.ps-reveal → .ps-visible)
  ───────────────────────────────────────────── */
  (function initScrollReveal() {
    var items = root.querySelectorAll('.ps-reveal');
    if (!items.length) return;

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var el = entry.target;
          var delay = parseInt(el.getAttribute('data-delay') || '0', 10);
          setTimeout(function () {
            el.classList.add('ps-visible');
          }, delay);
          observer.unobserve(el);
        }
      });
    }, { threshold: 0.12 });

    items.forEach(function (el) {
      observer.observe(el);
    });
  })();

  /* ─────────────────────────────────────────────
     5. DISASTER PANELS (expanding flex panels)
  ───────────────────────────────────────────── */
  (function initDisasterPanels() {
    var panels = root.querySelectorAll('.ps-panel');
    if (!panels.length) return;

    function activatePanel(idx) {
      panels.forEach(function (p, i) {
        var isActive = i === idx;
        p.classList.toggle('active', isActive);
        p.setAttribute('aria-selected', isActive ? 'true' : 'false');
        p.setAttribute('aria-expanded', isActive ? 'true' : 'false');
        p.setAttribute('tabindex', isActive ? '0' : '-1');
      });

      root.querySelectorAll('.ps-disaster-mobile-card').forEach(function (card, i) {
        card.classList.toggle('active', i === idx);
      });

      root.querySelectorAll('.ps-disaster-dot').forEach(function (dot, i) {
        var isActive = i === idx;
        dot.classList.toggle('active', isActive);
        dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
      });
    }

    panels.forEach(function (panel, idx) {
      panel.addEventListener('click', function () {
        activatePanel(idx);
      });
      panel.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          activatePanel(idx);
        }
        if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
          e.preventDefault();
          activatePanel((idx + 1) % panels.length);
          panels[(idx + 1) % panels.length].focus();
        }
        if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
          e.preventDefault();
          var prev = (idx - 1 + panels.length) % panels.length;
          activatePanel(prev);
          panels[prev].focus();
        }
      });
    });

    // Mobile dot indicators
    var dots = root.querySelectorAll('.ps-disaster-dot');
    if (dots.length) {
      dots.forEach(function (dot, idx) {
        dot.addEventListener('click', function () {
          activatePanel(idx);
        });
      });
    }

    root.querySelectorAll('.ps-disaster-mobile-card').forEach(function (card, idx) {
      card.addEventListener('click', function () {
        activatePanel(idx);
      });
      card.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          activatePanel(idx);
        }
      });
    });

    activatePanel(Array.from(panels).findIndex(function (panel) {
      return panel.classList.contains('active');
    }));
  })();

  /* ─────────────────────────────────────────────
     6. FAQ ACCORDION
  ───────────────────────────────────────────── */
  (function initFaqAccordion() {
    var triggers = root.querySelectorAll('.ps-faq-trigger');
    if (!triggers.length) return;

    triggers.forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        var item  = trigger.closest('.ps-faq-item');
        var body  = item  ? item.querySelector('.ps-faq-body') : null;
        if (!item || !body) return;

        var isOpen = item.classList.toggle('open');
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        if (isOpen) {
          body.style.maxHeight = body.scrollHeight + 'px';
        } else {
          body.style.maxHeight = '0';
        }

        // Close siblings (single-open accordion)
        triggers.forEach(function (other) {
          if (other === trigger) return;
          var otherItem = other.closest('.ps-faq-item');
          var otherBody = otherItem ? otherItem.querySelector('.ps-faq-body') : null;
          if (otherItem && otherBody) {
            otherItem.classList.remove('open');
            other.setAttribute('aria-expanded', 'false');
            otherBody.style.maxHeight = '0';
          }
        });
      });
    });
  })();

  /* ─────────────────────────────────────────────
     7. STATISTICS COUNT-UP
  ───────────────────────────────────────────── */
  (function initCountUp() {
    var statEls = root.querySelectorAll('[data-target]');
    if (!statEls.length) return;

    var triggered = false;
    var section   = root.querySelector('#ps-stats-section');
    if (!section) return;

    var observer = new IntersectionObserver(function (entries) {
      if (triggered) return;
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        triggered = true;
        observer.disconnect();

        statEls.forEach(function (el) {
          var target   = parseInt(el.getAttribute('data-target') || '0', 10);
          var duration = 1800;
          var start    = null;

          function tick(ts) {
            if (!start) start = ts;
            var progress = Math.min((ts - start) / duration, 1);
            var eased    = 1 - Math.pow(1 - progress, 3); // cubic ease-out
            var current  = Math.floor(eased * target);
            el.textContent = current.toLocaleString('id-ID');
            if (progress < 1) {
              requestAnimationFrame(tick);
            } else {
              el.textContent = target.toLocaleString('id-ID');
            }
          }

          requestAnimationFrame(tick);
        });
      });
    }, { threshold: 0.3 });

    observer.observe(section);
  })();

/* ─────────────────────────────────────────────
     8. PROFIL PAGE (hanya aktif jika [data-ps-profile] ada)
  ───────────────────────────────────────────── */
  (function initProfilePage() {
    var page = root.querySelector('[data-ps-profile]');
    if (!page) return;

    var links = page.querySelectorAll('[data-ps-profile-link]');
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    var track = page.querySelector('.ps-profile-tabs-track');

    // Anchor + smooth scroll (offset ditangani CSS scroll-margin-top)
    links.forEach(function (link) {
      link.addEventListener('click', function (e) {
        var id = link.getAttribute('data-ps-profile-link');
        var target = document.getElementById(id);
        if (!target) return;
        e.preventDefault();
        target.scrollIntoView({ behavior: reduce.matches ? 'auto' : 'smooth', block: 'start' });
        if (history.replaceState) history.replaceState(null, '', '#' + id);
      });
    });

    // Indikator bagian aktif
    function setActive(id) {
      links.forEach(function (l) {
        var on = l.getAttribute('data-ps-profile-link') === id;
        l.classList.toggle('is-active', on);
        if (on) l.setAttribute('aria-current', 'true'); else l.removeAttribute('aria-current');
        if (on && track && track.contains(l)) {
          track.scrollTo({ left: l.offsetLeft - 16, behavior: reduce.matches ? 'auto' : 'smooth' });
        }
      });
    }
    var sections = [];
    links.forEach(function (l) {
      var el = document.getElementById(l.getAttribute('data-ps-profile-link'));
      if (el && sections.indexOf(el) === -1) sections.push(el);
    });
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) { if (en.isIntersecting) setActive(en.target.id); });
      }, { rootMargin: '-25% 0px -65% 0px' });
      sections.forEach(function (s) { io.observe(s); });
    }
    if (sections.length) setActive(sections[0].id);

    // Zoom bagan organisasi
    var chart = page.querySelector('[data-ps-orgchart]');
    if (chart) {
      var inner = chart.querySelector('[data-ps-orgchart-inner]');
      var label = chart.querySelector('[data-ps-zoom-value]');
      var zoom = 1;
      function applyZoom() {
        inner.style.zoom = zoom;
        label.textContent = Math.round(zoom * 100) + '%';
      }
      chart.querySelectorAll('[data-ps-zoom]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var a = btn.getAttribute('data-ps-zoom');
          if (a === 'in') zoom = Math.min(1.6, +(zoom + 0.15).toFixed(2));
          else if (a === 'out') zoom = Math.max(0.7, +(zoom - 0.15).toFixed(2));
          else zoom = 1;
          applyZoom();
        });
      });
    }
  })();

})();

/* Interaksi halaman Informasi: tab tahapan, drawer mobile, lightbox poster. Vanilla JS. */
(function () {
  var root = document.querySelector('[data-inf]');
  if (!root) return;

  // Tabs
  root.querySelectorAll('[data-inf-tabs]').forEach(function (wrap) {
    var tabs = [].slice.call(wrap.querySelectorAll('[role="tab"]'));
    var panels = [].slice.call(wrap.querySelectorAll('[role="tabpanel"]'));
    function select(n, focus) {
      tabs.forEach(function (t, i) { t.setAttribute('aria-selected', i === n ? 'true' : 'false'); t.tabIndex = i === n ? 0 : -1; });
      panels.forEach(function (p, i) { p.hidden = i !== n; });
      if (focus) tabs[n].focus();
    }
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { select(i); });
      t.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight') select((i + 1) % tabs.length, true);
        if (e.key === 'ArrowLeft') select((i - 1 + tabs.length) % tabs.length, true);
      });
    });
  });

  // Drawer
  var drawer = document.getElementById('inf-drawer');
  function setDrawer(open) {
    drawer.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    document.body.style.overflow = open ? 'hidden' : '';
  }
  root.querySelectorAll('[data-inf-open]').forEach(function (b) { b.addEventListener('click', function () { setDrawer(true); }); });
  root.querySelectorAll('[data-inf-close]').forEach(function (b) { b.addEventListener('click', function () { setDrawer(false); }); });

  // Lightbox
  var lb = document.getElementById('inf-lb');
  var img = lb.querySelector('[data-lb-img]');
  function openLb(src, title) {
    img.src = src; img.alt = title;
    lb.querySelector('[data-lb-title]').textContent = title;
    var dl = lb.querySelector('[data-lb-dl]'); dl.href = src; dl.setAttribute('download', src.split('/').pop());
    lb.hidden = false; document.body.style.overflow = 'hidden';
    lb.querySelector('button').focus();
  }
  function closeLb() { lb.hidden = true; document.body.style.overflow = ''; }
  root.querySelectorAll('[data-lb-src]').forEach(function (el) {
    el.addEventListener('click', function (e) { e.preventDefault(); openLb(el.dataset.lbSrc, el.dataset.lbTitle); });
  });
  lb.querySelectorAll('[data-lb-close]').forEach(function (el) {
    el.addEventListener('click', function (e) { if (e.target === el) closeLb(); });
  });
  img.addEventListener('click', function (e) { e.stopPropagation(); });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if (!lb.hidden) closeLb(); else setDrawer(false);
  });

  // Dari Beranda: langsung ke konten jenis bencana terpilih
  if (location.pathname.replace(/\/+$/, '') !== '/informasi') {
    var main = document.getElementById('inf-main');
    if (main) window.scrollTo({ top: main.getBoundingClientRect().top + window.scrollY - 70, behavior: 'smooth' });
  }
  var cta = root.querySelector('.inf-cta');
  if (cta) cta.addEventListener('click', function (e) { e.preventDefault(); document.getElementById('inf-main').scrollIntoView({ behavior: 'smooth' }); });
})();
