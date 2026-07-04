/* main.js - consolidated frontend behavior for the site */

document.addEventListener('DOMContentLoaded', () => {
  'use strict';

  // Smooth scroll only for in-page links whose target exists
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      // Accessibility: focus the target
      try {
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
      } catch (err) {
        // ignore
      }
    });
  });

  // Intersection observer for animate-on-scroll (one-time reveal)
  const animateEls = document.querySelectorAll('.animate-on-scroll');
  if (animateEls.length > 0 && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.3 });
    animateEls.forEach(el => observer.observe(el));
  } else {
    // fallback: reveal immediately
    animateEls.forEach(el => el.classList.add('show'));
  }

  // Dashboard user dropdown (guarded)
  const avatar = document.querySelector('.user-avatar');
  const dropdown = document.querySelector('.user-dropdown');
  if (avatar && dropdown) {
    avatar.addEventListener('click', () => dropdown.classList.toggle('active'));
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.user-menu-container')) dropdown.classList.remove('active');
    });
  }

  // CMU page: select all checkboxes
  const selectAll = document.getElementById('selectAll');
  if (selectAll) {
    selectAll.addEventListener('click', function () {
      const checks = document.querySelectorAll('.check');
      checks.forEach(c => c.checked = this.checked);
    });
  }

  // Chart.js initializers (only if Chart is loaded and canvases exist)
  if (window.Chart) {
    const pyramidEl = document.getElementById('pyramidChart');
    if (pyramidEl) {
      const ctx = pyramidEl.getContext('2d');
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: ['Form', 'Prosedur', 'Pedoman', 'Kebijakan'],
          datasets: [{
            data: [95, 65, 50, 20],
            backgroundColor: ['#0b3c75', '#1a5fb4', '#4a8de0', '#8cbaf8']
          }]
        },
        options: {
          indexAxis: 'y',
          plugins: { legend: { display: false } },
          scales: { x: { display: false }, y: { ticks: { color: '#fff' } } }
        }
      });
    }

    const pieEl = document.getElementById('pieChart');
    if (pieEl) {
      const ctx = pieEl.getContext('2d');
      new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: ['Aircraft Service (44%)', 'Aerostructure (33%)', 'Aircraft Fix/Rotary (12%)', 'Others (12%)'],
          datasets: [{ data: [44,33,12,12], backgroundColor: ['#4285f4','#34a853','#ea4335','#fbbc05'] }]
        },
        options: { plugins: { legend: { position: 'bottom', labels: { color: '#fff' } } }, cutout: '65%' }
      });
    }
  }

  // helper used by Sistem Manajemen page
  window.confirmBack = function (targetUrl) {
    if (confirm("Apakah anda yakin ingin kembali ke halaman utama?")) {
      if (targetUrl) window.location.href = targetUrl;
      else window.history.back();
    }
  };

});

// Livewire hooks (if Livewire is loaded)
document.addEventListener('livewire:load', function () {
  if (window.Livewire) {
    Livewire.hook('message.processed', (message, component) => {
      // re-run any initializers that require DOM to be present
      try {
        // re-init charts if present
        if (typeof Chart !== 'undefined') {
          // if canvases exist and charts weren't initialized, main.js init will handle them on DOMContentLoaded
          // but for safety we could call init functions here if exported
        }
      } catch (e) {
        // ignore
      }
    });
  }
});
