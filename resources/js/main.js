/* main.js - consolidated frontend behavior for the site (migrated to Vite/Alpine setup) */

document.addEventListener('DOMContentLoaded', () => {
  'use strict';

  // Smooth scroll only for in-page links whose target exists
  // Header-aware scroll handling: compute header height dynamically and apply as needed
  const SCROLL_TARGETS = ['#login', '#visi', '#latar', '#summary', '#kontak'];

  // get the header element (try `.navbar` then `.dashboard-header` as fallback)
  function getHeaderEl() { return document.querySelector('.navbar') || document.querySelector('.dashboard-header') || null; }

  // compute header height (including margins that can affect layout)
  function computeHeaderOffset() {
    const header = getHeaderEl();
    if (!header) return 0;
    // use offsetHeight so we include padding and border
    return header.offsetHeight || 0;
  }

  // apply scroll-margin-top to known targets based on header height
  function applyScrollMargin(offset) {
    SCROLL_TARGETS.forEach(sel => {
      const el = document.querySelector(sel);
      if (el) el.style.scrollMarginTop = (offset + 8) + 'px'; // little extra breathing room
    });
  }

  // initial setup
  let HEADER_OFFSET = computeHeaderOffset();
  // write header offset into CSS custom property so sections can size against it
  document.documentElement.style.setProperty('--header-offset', HEADER_OFFSET + 'px');
  applyScrollMargin(HEADER_OFFSET);

  // debounce helper
  function debounce(fn, wait) { let t; return function () { clearTimeout(t); t = setTimeout(() => fn.apply(this, arguments), wait); }; }

  // update header offset on resize (debounced)
  window.addEventListener('resize', debounce(() => { HEADER_OFFSET = computeHeaderOffset(); applyScrollMargin(HEADER_OFFSET); }, 120));

  // ensure CSS var updates on resize as well
  window.addEventListener('resize', debounce(() => { HEADER_OFFSET = computeHeaderOffset(); document.documentElement.style.setProperty('--header-offset', HEADER_OFFSET + 'px'); }, 160));

  // attach click handlers for in-page anchors and use computed header offset as fallback
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      // prefer native scrollIntoView which will use scroll-margin-top when supported
      try {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      } catch (err) {
        // fallback using computed header offset
        const rect = target.getBoundingClientRect();
        const absoluteTop = rect.top + window.pageYOffset - HEADER_OFFSET - 8;
        window.scrollTo({ top: absoluteTop, behavior: 'smooth' });
      }
      try { target.setAttribute('tabindex', '-1'); target.focus({ preventScroll: true }); } catch (err) { }
    });
  });

  // Intersection observer for animate-on-scroll (one-time reveal)
  const animateEls = document.querySelectorAll('.animate-on-scroll');
  if (animateEls.length > 0 && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) { entry.target.classList.add('show'); obs.unobserve(entry.target); }
      });
    }, { threshold: 0.3 });
    animateEls.forEach(el => observer.observe(el));
  } else { animateEls.forEach(el => el.classList.add('show')); }

  // Dashboard user dropdown - now handled by Alpine.js (x-data dropdown component)
  // No JavaScript needed anymore!

  // CMU page: select all checkboxes
  const selectAll = document.getElementById('selectAll');
  if (selectAll) {
    selectAll.addEventListener('click', function () { const checks = document.querySelectorAll('.check'); checks.forEach(c => c.checked = this.checked); });
  }

  // Chart.js initializers (only if Chart is loaded and canvases exist)
  if (window.Chart) {
    const pyramidEl = document.getElementById('pyramidChart');
    if (pyramidEl) {
      const ctx = pyramidEl.getContext('2d');
      new Chart(ctx, {
        type: 'bar',
        data: { labels: ['Form', 'Prosedur', 'Pedoman', 'Kebijakan'], datasets: [{ data: [95, 65, 50, 20], backgroundColor: ['#0b3c75', '#1a5fb4', '#4a8de0', '#8cbaf8'] }] },
        options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { ticks: { color: '#fff' } } } }
      });
    }

    const pieEl = document.getElementById('pieChart');
    if (pieEl) {
      const ctx = pieEl.getContext('2d');
      new Chart(ctx, { type: 'doughnut', data: { labels: ['Aircraft Service (44%)', 'Aerostructure (33%)', 'Aircraft Fix/Rotary (12%)', 'Others (12%)'], datasets: [{ data: [44,33,12,12], backgroundColor: ['#4285f4','#34a853','#ea4335','#fbbc05'] }] }, options: { plugins: { legend: { position: 'bottom', labels: { color: '#fff' } } }, cutout: '65%' } });
    }
  }

  // helper used by Sistem Manajemen page
  window.confirmBack = function (targetUrl) { if (confirm("Apakah anda yakin ingin kembali ke halaman utama?")) { if (targetUrl) window.location.href = targetUrl; else window.history.back(); } };

});

// Livewire hooks (if Livewire is loaded)
document.addEventListener('livewire:load', function () {
  if (window.Livewire) {
    Livewire.hook('message.processed', (message, component) => {
      // If you need to re-initialize DOM-dependent widgets after Livewire updates, do it here.
    });
  }
});
