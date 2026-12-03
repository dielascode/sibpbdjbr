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
    var menu = root.querySelector('#ps-mobile-menu');
    var iconOpen = root.querySelector('#ps-icon-open');
    var iconClose = root.querySelector('#ps-icon-close');
    if (!toggle || !menu) return;

    toggle.addEventListener('click', function () {
      var isOpen = menu.classList.toggle('open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      menu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
      if (iconOpen) iconOpen.style.display = isOpen ? 'none' : 'block';
      if (iconClose) iconClose.style.display = isOpen ? 'block' : 'none';
    });

    // Close on nav link click
    menu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        menu.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        menu.setAttribute('aria-hidden', 'true');
        if (iconOpen) iconOpen.style.display = 'block';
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
        var item = trigger.closest('.ps-faq-item');
        var body = item ? item.querySelector('.ps-faq-body') : null;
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
    var section = root.querySelector('#ps-stats-section');
    if (!section) return;

    var observer = new IntersectionObserver(function (entries) {
      if (triggered) return;
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        triggered = true;
        observer.disconnect();

        statEls.forEach(function (el) {
          var target = parseInt(el.getAttribute('data-target') || '0', 10);
          var duration = 1800;
          var start = null;

          function tick(ts) {
            if (!start) start = ts;
            var progress = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3); // cubic ease-out
            var current = Math.floor(eased * target);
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

/* Halaman Data — mengambil data BMKG melalui API Laravel. */
import { createWeatherScene, classifyWeather, iconSvg, isNightHour } from './weather-engine.js';

/* Preview cuaca Beranda — selalu menampilkan prakiraan Kelurahan Sumbersari. */
var weatherPreview = document.querySelector('[data-ps-wx]');
if (weatherPreview) {
  var weatherNow = weatherPreview.querySelector('[data-wx-now]');
  var weatherCanvas = weatherPreview.querySelector('[data-wx-canvas]');
  var weatherSlots = weatherPreview.querySelector('[data-wx-slots]');
  var weatherNote = weatherPreview.querySelector('[data-wx-note]');
  var weatherScene = null;
  var weatherDirections = {
    N: 'Utara', NNE: 'Utara Timur Laut', NE: 'Timur Laut', ENE: 'Timur Timur Laut',
    E: 'Timur', ESE: 'Timur Tenggara', SE: 'Tenggara', SSE: 'Selatan Tenggara',
    S: 'Selatan', SSW: 'Selatan Barat Daya', SW: 'Barat Daya', WSW: 'Barat Barat Daya',
    W: 'Barat', WNW: 'Barat Barat Laut', NW: 'Barat Laut', NNW: 'Utara Barat Laut'
  };

  function parseWeatherDate(value) {
    var match = String(value || '').match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/);
    if (!match) return null;
    var date = new Date(match[1] + '-' + match[2] + '-' + match[3] + 'T' + match[4] + ':' + match[5] + ':00+07:00');
    return isNaN(date.getTime()) ? null : date;
  }

  function formatWeatherDate(date, includeDate) {
    var options = includeDate
      ? { timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }
      : { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' };
    return new Intl.DateTimeFormat('id-ID', options).format(date);
  }

  function weatherNumber(value) {
    if (value === null || typeof value === 'undefined' || value === '') return null;
    var number = Number(value);
    return Number.isFinite(number) ? number : null;
  }

  function renderWeatherSlot(slot, date) {
    var condition = typeof slot.weather_desc === 'string' && slot.weather_desc.trim()
      ? slot.weather_desc.trim()
      : 'Kondisi cuaca tidak dicantumkan';
    var temperature = weatherNumber(slot.t);
    var conditionType = classifyWeather(condition, temperature);
    var isNight = Number.isFinite(date.getTime()) && isNightHour((date.getUTCHours() + 7) % 24);
    weatherNow.replaceChildren();

    var temperatureElement = document.createElement('div');
    temperatureElement.className = 'ps-wx__temp';
    temperatureElement.textContent = temperature !== null ? String(Math.round(temperature)) : '—';
    var temperatureUnit = document.createElement('sup');
    temperatureUnit.textContent = '°C';
    temperatureElement.appendChild(temperatureUnit);

    var conditionElement = document.createElement('div');
    conditionElement.className = 'ps-wx__cond';
    conditionElement.innerHTML = iconSvg(conditionType);
    var conditionText = document.createElement('span');
    conditionText.textContent = condition;
    conditionElement.appendChild(conditionText);

    weatherNow.append(temperatureElement, conditionElement);
    var humidity = weatherNumber(slot.hu);
    var windSpeed = weatherNumber(slot.ws);
    var cloudCover = weatherNumber(slot.tcc);
    weatherPreview.querySelector('[data-wx="hu"]').textContent = humidity !== null ? humidity + '%' : '—';
    weatherPreview.querySelector('[data-wx="ws"]').textContent = windSpeed !== null ? windSpeed + ' km/jam' : '—';
    weatherPreview.querySelector('[data-wx="wd"]').textContent = weatherDirections[slot.wd] || slot.wd || '—';
    weatherPreview.querySelector('[data-wx="tcc"]').textContent = cloudCover !== null ? cloudCover + '%' : '—';

    if (!weatherScene) {
      weatherCanvas.hidden = false;
      weatherScene = createWeatherScene(weatherCanvas, { lite: true });
    }
    weatherScene.set(conditionType, { night: isNight });
  }

  function renderWeatherSlots(slots, selectedIndex) {
    weatherSlots.replaceChildren();
    slots.forEach(function (slot, index) {
      var date = parseWeatherDate(slot.local_datetime);
      if (!date) return;

      var button = document.createElement('button');
      button.type = 'button';
      button.className = 'ps-wx__slot';
      button.dataset.wxSlot = String(index);
      button.setAttribute('aria-pressed', index === selectedIndex ? 'true' : 'false');
      button.setAttribute('aria-label', 'Prakiraan pukul ' + formatWeatherDate(date, false) + ' WIB');
      button.textContent = formatWeatherDate(date, false);
      weatherSlots.appendChild(button);
    });

    weatherSlots.onclick = function (event) {
      var button = event.target.closest('[data-wx-slot]');
      if (!button || !weatherSlots.contains(button)) return;
      var index = Number(button.dataset.wxSlot);
      if (!Number.isInteger(index) || !slots[index]) return;

      weatherSlots.querySelectorAll('[data-wx-slot]').forEach(function (item) {
        item.setAttribute('aria-pressed', item === button ? 'true' : 'false');
      });
      renderWeatherSlot(slots[index], parseWeatherDate(slots[index].local_datetime));
    };
  }

  function loadWeatherPreview() {
    fetch(weatherPreview.dataset.endpoint, { headers: { Accept: 'application/json' } })
      .then(function (response) {
        if (!response.ok || (response.headers.get('content-type') || '').indexOf('json') < 0) {
          throw new Error('Endpoint prakiraan cuaca tidak dapat diakses.');
        }
        return response.json();
      })
      .then(function (payload) {
        var days = Array.isArray(payload.cuaca) ? payload.cuaca : [];
        var now = Date.now();
        var latestPast = null;
        var earliestFuture = null;

        days.forEach(function (day, dayIndex) {
          if (!Array.isArray(day)) return;
          day.forEach(function (slot, slotIndex) {
            var date = parseWeatherDate(slot.local_datetime);
            if (!date) return;
            var candidate = { dayIndex: dayIndex, slotIndex: slotIndex, timestamp: date.getTime() };
            if (candidate.timestamp <= now && (!latestPast || candidate.timestamp > latestPast.timestamp)) {
              latestPast = candidate;
            }
            if (candidate.timestamp > now && (!earliestFuture || candidate.timestamp < earliestFuture.timestamp)) {
              earliestFuture = candidate;
            }
          });
        });

        var selected = latestPast || earliestFuture;
        if (payload.status !== 'success' || !selected || !Array.isArray(days[selected.dayIndex])) {
          throw new Error('BMKG belum menyediakan prakiraan untuk lokasi ini.');
        }

        var slots = days[selected.dayIndex].filter(function (slot) {
          return parseWeatherDate(slot.local_datetime) !== null;
        });
        var selectedSlot = days[selected.dayIndex][selected.slotIndex];
        var selectedIndex = slots.indexOf(selectedSlot);
        if (selectedIndex < 0) throw new Error('Jadwal prakiraan BMKG tidak valid.');

        renderWeatherSlot(selectedSlot, parseWeatherDate(selectedSlot.local_datetime));
        renderWeatherSlots(slots, selectedIndex);

        var analysisDate = parseWeatherDate(payload.analysis_date);
        weatherNote.textContent = 'Prakiraan BMKG untuk Kelurahan Sumbersari, Kecamatan Sumbersari.'
          + (analysisDate ? ' Analisis diperbarui ' + formatWeatherDate(analysisDate, true) + ' WIB.' : '');
      })
      .catch(function (error) {
        console.error('Gagal memuat prakiraan BMKG untuk Sumbersari.', error);
        if (weatherScene) {
          weatherScene.destroy();
          weatherScene = null;
        }
        weatherCanvas.hidden = true;
        weatherNow.textContent = 'Prakiraan cuaca belum dapat dimuat. Silakan coba kembali beberapa saat lagi.';
        weatherNote.textContent = 'Data prakiraan BMKG untuk Sumbersari, Kecamatan Sumbersari sedang tidak tersedia. Tidak ada data simulasi yang ditampilkan.';
      });
  }

  loadWeatherPreview();
}

var root = document.querySelector('[data-dt]');
if (root) {
  var cfg = JSON.parse(root.dataset.config || '{}');
  var q = function (s) { return root.querySelector(s); };
  var qa = function (s) { return [].slice.call(root.querySelectorAll(s)); };
  var state = { day: 0, slot: 0, fc: null, ql: null, al: null };
  var regions = cfg.regions || [];
  var scene = createWeatherScene(q('[data-dt-canvas]'));

  var HARI = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'], HARIF = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  var BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  var ARAH = { N: 'Utara', NE: 'Timur Laut', E: 'Timur', SE: 'Tenggara', S: 'Selatan', SW: 'Barat Daya', W: 'Barat', NW: 'Barat Laut' };
  var pad = function (n) { return String(n).padStart(2, '0'); };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  function parse(s) { var m = String(s).match(/(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/); return m ? new Date(+m[1], m[2] - 1, +m[3], +m[4], +m[5]) : new Date(NaN); }
  var hour = function (s) { return parse(s.local_datetime).getHours(); };
  var dayL = function (s) { var d = parse(s.local_datetime); return HARI[d.getDay()] + ', ' + d.getDate() + ' ' + BULAN[d.getMonth()]; };
  var dayF = function (s) { var d = parse(s.local_datetime); return HARIF[d.getDay()] + ', ' + d.getDate() + ' ' + BULAN[d.getMonth()] + ' ' + d.getFullYear(); };
  function stamp(s) {
    if (!s) return '—';
    var d = /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}$/.test(s) ? new Date(s + 'Z') : /T|Z$/.test(s) ? new Date(s) : parse(s);
    return isNaN(d) ? s : d.getDate() + ' ' + BULAN[d.getMonth()] + ' ' + d.getFullYear() + ', ' + pad(d.getHours()) + '.' + pad(d.getMinutes());
  }
  function getJson(url) {
    return fetch(url, { headers: { Accept: 'application/json' } }).then(function (r) {
      if (!r.ok || (r.headers.get('content-type') || '').indexOf('json') < 0) throw new Error('Endpoint belum tersedia (' + r.status + ')');
      return r.json();
    });
  }
  // Hasil: {status:'success'|'empty'|'error', data, message, fetchedAt}
  function load(apiFn, isEmpty) {
    return apiFn().then(function (d) { return { status: isEmpty(d) ? 'empty' : 'success', data: d, fetchedAt: new Date().toISOString() }; })
      .catch(function (e) { return { status: 'error', message: e.message, fetchedAt: new Date().toISOString() }; });
  }
  var skel = function (h) { return '<div class="dt-skel" style="height:' + h + 'px" aria-busy="true"></div>'; };
  var state$ = function (cls, title, text, extra) { return '<div class="dt-state ' + cls + '"' + (cls ? ' role="alert"' : '') + '>' + (title ? '<h3>' + title + '</h3>' : '') + '<p>' + text + '</p>' + (extra || '') + '</div>'; };

  /* ---------- Lokasi ---------- */
  var selK = q('[data-dt-kec]'), selD = q('[data-dt-desa]'), locNote = q('[data-dt-locnote]');
  function fillLocation() {
    selK.disabled = !regions.length;
    selK.innerHTML = '<option value="">Pilih kecamatan</option>' + regions.map(function (k) { return '<option>' + esc(k.name) + '</option>'; }).join('');
    selD.innerHTML = '<option value="">Pilih desa/kelurahan</option>'; selD.disabled = true;
    locNote.hidden = regions.length > 0;
  }
  selK.addEventListener('change', function () {
    var k = regions.filter(function (r) { return r.name === selK.value; })[0];
    selD.innerHTML = '<option value="">Pilih desa/kelurahan</option>' + (k ? k.desa : []).map(function (d) { return '<option>' + esc(d.name) + '</option>'; }).join('');
    selD.disabled = !k; loadForecast();
  });
  selD.addEventListener('change', loadForecast);
  function adm4() {
    var k = regions.filter(function (r) { return r.name === selK.value; })[0];
    var d = k && k.desa.filter(function (x) { return x.name === selD.value; })[0];
    return d ? d.adm4 : '';
  }

  /* ---------- Prakiraan + hero ---------- */
  var nowEl = q('[data-dt-now]'), fcEl = q('[data-dt-forecast]');
  function loadForecast() {
    state.fc = null; var code = adm4();
    if (!code) { renderForecast(); return; }
    renderForecast();
    load(function () { return getJson(cfg.api.forecast + '?adm4=' + encodeURIComponent(code)).then(function (j) { return { lokasi: j.lokasi || {}, analysis_date: j.analysis_date, cuaca: j.cuaca || [] }; }); },
      function (d) { return !d.cuaca || !d.cuaca.length; }).then(function (r) {
        state.fc = r;
        if (r.data) { var nowD = new Date(), best = [0, 0]; r.data.cuaca.forEach(function (day, di) { day.forEach(function (s, si) { if (parse(s.local_datetime) <= nowD) best = [di, si]; }); }); state.day = best[0]; state.slot = best[1]; }
        renderForecast(); renderSources();
      });
  }
  function cur() { var f = state.fc && state.fc.data; return f && f.cuaca[state.day] && f.cuaca[state.day][state.slot]; }

  function chart(slots, pick, field, unit, label, dayOffsets) {
    var W = 720, H = 170, l = 36, r = 12, t = 16, b = 26;
    var vals = slots.map(function (s) { return s[field]; });
    var min = Math.floor(Math.min.apply(null, vals) - 1), max = Math.ceil(Math.max.apply(null, vals) + 1);
    var x = function (i) { return l + (i / (slots.length - 1)) * (W - l - r); };
    var y = function (v) { return t + (1 - (v - min) / (max - min || 1)) * (H - t - b); };
    var d = vals.map(function (v, i) { return (i ? 'L' : 'M') + x(i).toFixed(1) + ' ' + y(v).toFixed(1); }).join(' ');
    var area = d + ' L' + x(vals.length - 1) + ' ' + (H - b) + ' L' + x(0) + ' ' + (H - b) + ' Z';
    var g = [min, Math.round((min + max) / 2), max].map(function (tk) { return '<g><line x1="' + l + '" x2="' + (W - r) + '" y1="' + y(tk) + '" y2="' + y(tk) + '" class="dt-grid"/><text x="' + (l - 8) + '" y="' + (y(tk) + 4) + '" text-anchor="end">' + tk + '</text></g>'; }).join('');
    var days = dayOffsets.map(function (index) {
      return '<g><line x1="' + x(index) + '" x2="' + x(index) + '" y1="' + t + '" y2="' + (H - b) + '" class="dt-daysep"/><text x="' + (x(index) + 6) + '" y="' + (H - 8) + '">' + dayL(slots[index]) + '</text></g>';
    }).join('');
    return '<figure class="dt-chart"><figcaption>' + label + ' <small>(' + unit + ')</small></figcaption><svg viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="Grafik ' + label + ' selama tiga hari">' + g + days +
      '<path d="' + area + '" class="dt-area"/><path d="' + d + '" class="dt-line" pathLength="1"/><circle cx="' + x(pick) + '" cy="' + y(vals[pick]) + '" r="5" class="dt-dot"/><text x="' + x(pick) + '" y="' + (y(vals[pick]) - 12) + '" text-anchor="middle" class="dt-val">' + vals[pick] + unit + '</text></svg></figure>';
  }

  function renderForecast() {
    var fc = state.fc, s = cur();
    if (!adm4()) {
      fcEl.innerHTML = state$('', 'Lokasi belum dipilih', 'Pilih kecamatan dan desa/kelurahan pada bagian atas halaman. Prakiraan BMKG memerlukan kode wilayah tingkat IV (adm4) yang resmi.');
      nowEl.innerHTML = '<p class="dt-now__cond">Pilih lokasi untuk melihat prakiraan</p>'; scene.set('partly', {}); return;
    }
    if (!fc) { fcEl.innerHTML = skel(300); nowEl.innerHTML = '<p class="dt-now__cond">Memuat prakiraan…</p>'; return; }
    if (fc.status === 'error') {
      fcEl.innerHTML = state$('dt-state--err', 'Data prakiraan belum dapat dimuat', esc(fc.message) + '. Prakiraan tidak ditampilkan agar tidak menyesatkan.');
      nowEl.innerHTML = '<p class="dt-now__cond">Data prakiraan belum dapat dimuat</p>'; return;
    }
    if (fc.status === 'empty') { fcEl.innerHTML = state$('', 'Belum ada data prakiraan', 'BMKG tidak mengembalikan data untuk lokasi ini.'); return; }

    var f = fc.data, days = f.cuaca, dayOffsets = [], flat = [];
    days.forEach(function (day) { dayOffsets.push(flat.length); flat = flat.concat(day); });
    var selectedIndex = dayOffsets[state.day] + state.slot;
    var cond = classifyWeather(s.weather_desc, s.t), night = isNightHour(hour(s));
    var label = cond === 'hot' ? esc(s.weather_desc) + ' · Suhu Panas' : esc(s.weather_desc);
    scene.set(cond, { night: night });
    nowEl.innerHTML = '<div class="dt-now__top"><span class="dt-now__icon">' + iconSvg(cond) + '</span><div class="dt-now__temp">' + Math.round(s.t) + '<sup>°C</sup></div></div>' +
      '<p class="dt-now__cond">' + label + '</p><p class="dt-now__meta">' + dayF(s) + ' · ' + pad(hour(s)) + '.00 WIB</p>' +
      '<dl class="dt-now__params"><div><dt>Kelembapan</dt><dd>' + s.hu + '%</dd></div><div><dt>Angin</dt><dd>' + s.ws + ' km/jam</dd></div><div><dt>Arah</dt><dd>' + (ARAH[s.wd] || s.wd) + '</dd></div><div><dt>Awan</dt><dd>' + s.tcc + '%</dd></div></dl>';

    var locName = selD.value + ', ' + selK.value;
    fcEl.innerHTML =
      '<div class="dt-days" role="tablist" aria-label="Hari prakiraan">' + days.map(function (d, i) { return '<button type="button" role="tab" data-day="' + i + '" aria-selected="' + (state.day === i) + '">' + dayL(d[0]) + '</button>'; }).join('') + '<span class="dt-days__loc">' + esc(locName) + '</span></div>' +
      '<div class="dt-strip" role="listbox" aria-label="Prakiraan per tiga jam">' + days[state.day].map(function (x, i) {
        return '<button type="button" role="option" class="dt-slot" data-slot="' + i + '" aria-selected="' + (state.slot === i) + '" title="' + esc(x.weather_desc) + '"><small>' + pad(hour(x)) + '.00</small><span class="dt-slot__icon">' + iconSvg(classifyWeather(x.weather_desc, x.t)) + '</span><strong>' + Math.round(x.t) + '°</strong><em>' + x.hu + '%</em></button>';
      }).join('') + '</div>' +
      '<div class="dt-detail"><div><p class="dt-detail__when">' + dayF(s) + ' · ' + pad(hour(s)) + '.00 WIB</p><p class="dt-detail__cond">' + esc(s.weather_desc) + '</p></div><dl class="dt-detail__grid">' +
      [['Suhu udara', s.t + '°C'], ['Kelembapan', s.hu + '%'], ['Kecepatan angin', s.ws + ' km/jam'], ['Arah angin', 'dari ' + (ARAH[s.wd] || s.wd)], ['Tutupan awan', s.tcc + '%'], ['Jarak pandang', esc(s.vs_text)]].map(function (p) { return '<div><dt>' + p[0] + '</dt><dd>' + p[1] + '</dd></div>'; }).join('') + '</dl></div>' +
      '<div class="dt-charts">' + chart(flat, selectedIndex, 't', '°C', 'Suhu udara', dayOffsets) + chart(flat, selectedIndex, 'hu', '%', 'Kelembapan', dayOffsets) + '</div>' +
      '<p class="dt-foot">Produksi prakiraan: ' + stamp(f.analysis_date) + ' WIB · Interval tiga jam · Sumber: BMKG</p>';
  }
  fcEl.addEventListener('click', function (e) {
    var d = e.target.closest('[data-day]'), s = e.target.closest('[data-slot]');
    if (d) {
      var dayIndex = +d.dataset.day, forecastDays = state.fc && state.fc.data && state.fc.data.cuaca;
      if (forecastDays && forecastDays[dayIndex]) {
        state.day = dayIndex; state.slot = Math.min(state.slot, forecastDays[dayIndex].length - 1); renderForecast();
      }
    }
    if (s) { state.slot = +s.dataset.slot; renderForecast(); }
  });

  /* ---------- Peringatan dini ---------- */
  var alEl = q('[data-dt-alerts]');
  function loadAlerts() {
    state.al = null; renderAlerts();
    load(function () { return getJson(cfg.api.alerts); }, function (d) { return !d.items || !d.items.length; })
      .then(function (r) { state.al = r; renderAlerts(); renderSources(); });
  }
  function renderAlerts() {
    var r = state.al;
    if (!r) { alEl.innerHTML = skel(220); return; }
    if (r.status === 'error') { alEl.innerHTML = state$('dt-state--err', 'Data peringatan dini belum dapat dimuat', 'Status wilayah belum dapat dipastikan. Ini bukan berarti tidak ada peringatan. Periksa langsung sumber resmi BMKG.', '<a class="dt-link" href="https://data.bmkg.go.id/peringatan-dini-cuaca/" target="_blank" rel="noreferrer">Buka sumber resmi BMKG</a>'); return; }
    if (r.status === 'empty') { alEl.innerHTML = state$('', 'Tidak ada peringatan aktif', 'Tidak ditemukan peringatan aktif pada feed BMKG yang berhasil diperiksa' + (r.data && r.data.updated_at ? ' (' + stamp(r.data.updated_at) + ')' : '') + '. Tetap pantau kanal resmi BMKG dan BPBD.'); return; }
    alEl.innerHTML = r.data.items.map(function (a) {
      return '<article class="dt-alert"><div class="dt-alert__side"><span class="dt-alert__sev">' + esc(a.severity) + '</span><h3>' + esc(a.event) + '</h3></div>' +
        '<div class="dt-alert__main"><dl><div><dt>Kecamatan terdampak</dt><dd>' + esc((a.areas || []).join(', ')) + '</dd></div><div><dt>Mulai</dt><dd>' + stamp(a.effective) + ' WIB</dd></div><div><dt>Berlaku hingga</dt><dd>' + stamp(a.expires) + ' WIB</dd></div></dl><p>' + esc(a.description) + '</p>' +
        (a.infographic ? '<a class="dt-link" href="' + esc(a.infographic) + '" target="_blank" rel="noreferrer">Lihat infografis resmi</a>' : '<span class="dt-muted">Infografis resmi belum tersedia.</span>') + '</div></article>';
    }).join('');
  }
  /* ---------- Gempabumi ---------- */
  function renderQuakeList(el, r, felt) {
    if (r.status === 'error') { el.innerHTML = state$('dt-state--err', '', 'Daftar gempabumi belum dapat dimuat.'); return; }
    if (r.status === 'empty') { el.innerHTML = state$('', '', 'Tidak ada data.'); return; }
    el.innerHTML = '<ol>' + r.data.items.slice(0, 15).map(function (x) {
      return '<li><span class="dt-qt__m">' + esc(x.Magnitude) + '</span><div><strong>' + esc(x.Wilayah) + '</strong><small>' + esc(x.Tanggal) + ' · ' + esc(x.Jam) + ' · ' + esc(x.Kedalaman) + '</small>' + (felt && x.Dirasakan ? '<em>' + esc(x.Dirasakan) + '</em>' : '') + '</div></li>';
    }).join('') + '</ol>';
  }
  function loadQuakes() {
    ['[data-dt-quake-latest]', '[data-dt-quake-m5]', '[data-dt-quake-felt]'].forEach(function (s) { q(s).innerHTML = skel(180); });
    load(function () { return getJson(cfg.api.quakeLatest); }, function (d) { return !d.item; }).then(function (r) {
      state.ql = r; var el = q('[data-dt-quake-latest]');
      if (r.status === 'error') el.innerHTML = state$('dt-state--err', '', 'Data gempabumi terbaru belum dapat dimuat.');
      else if (r.status === 'empty') el.innerHTML = state$('', '', 'Belum ada data gempabumi terbaru.');
      else {
        var x = r.data.item; el.innerHTML = '<div class="dt-latest__body"><div class="dt-mag"><b>' + esc(x.Magnitude) + '</b><small>Magnitudo</small></div><dl>' +
          '<div><dt>Waktu kejadian</dt><dd>' + esc(x.Tanggal) + ' · ' + esc(x.Jam) + '</dd></div><div><dt>Kedalaman</dt><dd>' + esc(x.Kedalaman) + '</dd></div><div><dt>Koordinat</dt><dd>' + esc(x.Lintang) + ', ' + esc(x.Bujur) + '</dd></div><div><dt>Wilayah terdekat</dt><dd>' + esc(x.Wilayah) + '</dd></div>' +
          (x.Potensi ? '<div><dt>Potensi tsunami</dt><dd>' + esc(x.Potensi) + '</dd></div>' : '') + '</dl>' + (x.Shakemap ? '<img class="dt-shake" src="https://static.bmkg.go.id/' + esc(x.Shakemap) + '" alt="Shakemap gempabumi terbaru dari BMKG" loading="lazy">' : '') + '</div>';
      }
      renderSources();
    });
    load(function () { return getJson(cfg.api.quakeM5); }, function (d) { return !d.items || !d.items.length; }).then(function (r) { renderQuakeList(q('[data-dt-quake-m5]'), r, false); });
    load(function () { return getJson(cfg.api.quakeFelt); }, function (d) { return !d.items || !d.items.length; }).then(function (r) { renderQuakeList(q('[data-dt-quake-felt]'), r, true); });
  }

  /* ---------- Sumber data ---------- */
  function renderSources() {
    var set = function (k, u, f) { q('[data-dt-src-updated="' + k + '"]').textContent = u; q('[data-dt-src-fetched="' + k + '"]').textContent = f; };
    var fc = state.fc, al = state.al, ql = state.ql;
    set('forecast', fc && fc.data && fc.data.analysis_date ? stamp(fc.data.analysis_date) + ' WIB' : '—', fc && fc.status === 'success' ? stamp(fc.fetchedAt) : '—');
    set('alerts', al && al.data && al.data.updated_at ? stamp(al.data.updated_at) + ' WIB' : al && al.status === 'empty' ? 'Tidak ada peringatan aktif' : '—', al && al.status !== 'error' ? stamp(al.fetchedAt) : '—');
    set('quake', ql && ql.data && ql.data.item ? ql.data.item.Tanggal + ', ' + ql.data.item.Jam : '—', ql && ql.status !== 'error' ? stamp(ql.fetchedAt) : '—');
    q('[data-dt-status]').textContent = 'Halaman ini mengambil data dari layanan BMKG melalui API Laravel.';
  }

  /* ---------- Navigasi section (scroll-spy + smooth scroll) ---------- */
  var links = qa('.dt-nav a');
  links.forEach(function (a) { a.addEventListener('click', function (e) { e.preventDefault(); var t = document.getElementById(a.getAttribute('href').slice(1)); if (t) { t.scrollIntoView({ behavior: 'smooth' }); history.replaceState(null, '', a.getAttribute('href')); } }); });
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) links.forEach(function (a) { a.setAttribute('aria-current', a.getAttribute('href') === '#' + e.target.id ? 'true' : 'false'); }); }); }, { rootMargin: '-35% 0px -55% 0px' });
    ['prakiraan-cuaca', 'peringatan-dini', 'gempabumi', 'sumber-data'].forEach(function (id) { var el = document.getElementById(id); if (el) io.observe(el); });
  }

  fillLocation(); loadForecast(); loadAlerts(); loadQuakes(); renderSources();
  // Hash dari halaman lain (mis. /data#prakiraan-cuaca): browser sudah scroll; pastikan setelah render pertama.
  if (location.hash) setTimeout(function () { var t = document.getElementById(location.hash.slice(1)); if (t) t.scrollIntoView({ behavior: 'smooth' }); }, 400);
}
