'use strict';
/* Weiirdoo LMS – app.js */

// ── Dark Mode ─────────────────────────────────────────────────
const THEME_KEY = 'weiirdoo_theme';

function applyTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  localStorage.setItem(THEME_KEY, theme);
  const btn = document.getElementById('themeToggle');
  if (btn) btn.textContent = theme === 'dark' ? '☀️' : '🌙';
}

function toggleTheme() {
  const current = document.documentElement.getAttribute('data-theme') || 'light';
  applyTheme(current === 'dark' ? 'light' : 'dark');
}

// Apply saved theme immediately (also done inline in <head> to prevent flash)
(function () {
  const saved = localStorage.getItem(THEME_KEY);
  if (saved) applyTheme(saved);
})();

const themeBtn = document.getElementById('themeToggle');
if (themeBtn) themeBtn.addEventListener('click', toggleTheme);

// ── Sidebar Mobile Toggle ─────────────────────────────────────
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarOverlay');
const toggle  = document.getElementById('sidebarToggle');

function openSidebar() {
  if (!sidebar) return;
  sidebar.classList.add('open');
  if (overlay) overlay.classList.add('visible');
  document.body.style.overflow = 'hidden';
}

function closeSidebar() {
  if (!sidebar) return;
  sidebar.classList.remove('open');
  if (overlay) overlay.classList.remove('visible');
  document.body.style.overflow = '';
}

if (toggle)  toggle.addEventListener('click', () => sidebar.classList.contains('open') ? closeSidebar() : openSidebar());
if (overlay) overlay.addEventListener('click', closeSidebar);

// Close on ESC
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeSidebar(); });

// ── Animated Counter ──────────────────────────────────────────
function animateCounter(el) {
  const target = parseFloat(el.dataset.count || el.textContent.replace(/\D/g, '')) || 0;
  if (target === 0) return;
  const duration = 900;
  const start    = performance.now();
  const format   = (n) => target % 1 === 0 ? Math.round(n).toLocaleString('fr-FR') : n.toFixed(1);

  function step(now) {
    const elapsed  = now - start;
    const progress = Math.min(elapsed / duration, 1);
    const ease     = 1 - Math.pow(1 - progress, 3); // ease-out cubic
    el.textContent = format(target * ease);
    if (progress < 1) requestAnimationFrame(step);
    else el.textContent = format(target);
  }
  requestAnimationFrame(step);
}

// Trigger counters when in viewport
const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      animateCounter(entry.target);
      counterObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.3 });

document.querySelectorAll('.stat-value[data-count]').forEach(el => {
  counterObserver.observe(el);
});

// ── Progress Bar Animation ────────────────────────────────────
const progressObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const el  = entry.target;
      const pct = Math.min(100, Math.max(0, parseFloat(el.dataset.pct || 0)));
      el.style.width = '0';
      requestAnimationFrame(() => {
        el.style.transition = 'width .8s cubic-bezier(.4,0,.2,1)';
        el.style.width = pct + '%';
      });
      progressObserver.unobserve(el);
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.progress-fill[data-pct]').forEach(el => {
  el.style.width = '0';
  progressObserver.observe(el);
});

// ── SVG Progress Ring ─────────────────────────────────────────
document.querySelectorAll('.progress-ring[data-pct]').forEach(ring => {
  const pct    = Math.min(100, Math.max(0, parseFloat(ring.dataset.pct || 0)));
  const size   = parseFloat(ring.dataset.size || 80);
  const stroke = parseFloat(ring.dataset.stroke || 7);
  const r      = (size - stroke) / 2;
  const circ   = 2 * Math.PI * r;
  const color  = ring.dataset.color || 'var(--brand)';
  const textEl = ring.querySelector('.progress-ring-pct');

  ring.style.width  = size + 'px';
  ring.style.height = size + 'px';

  const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
  svg.setAttribute('width', size);
  svg.setAttribute('height', size);
  svg.setAttribute('viewBox', `0 0 ${size} ${size}`);

  const trackCircle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
  trackCircle.setAttribute('cx', size / 2);
  trackCircle.setAttribute('cy', size / 2);
  trackCircle.setAttribute('r', r);
  trackCircle.setAttribute('fill', 'none');
  trackCircle.setAttribute('stroke', 'var(--surface2)');
  trackCircle.setAttribute('stroke-width', stroke);

  const progCircle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
  progCircle.setAttribute('cx', size / 2);
  progCircle.setAttribute('cy', size / 2);
  progCircle.setAttribute('r', r);
  progCircle.setAttribute('fill', 'none');
  progCircle.setAttribute('stroke', color);
  progCircle.setAttribute('stroke-width', stroke);
  progCircle.setAttribute('stroke-linecap', 'round');
  progCircle.style.strokeDasharray  = circ;
  progCircle.style.strokeDashoffset = circ;
  progCircle.style.transition = 'stroke-dashoffset 1s cubic-bezier(.4,0,.2,1)';

  svg.appendChild(trackCircle);
  svg.appendChild(progCircle);
  ring.insertBefore(svg, ring.firstChild);

  // Animate
  requestAnimationFrame(() => {
    setTimeout(() => {
      progCircle.style.strokeDashoffset = circ * (1 - pct / 100);
      if (textEl) {
        let current = 0;
        const step  = () => {
          current = Math.min(current + 2, pct);
          textEl.textContent = Math.round(current) + '%';
          if (current < pct) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
      }
    }, 200);
  });
});

// ── Auto-dismiss Alerts ───────────────────────────────────────
document.querySelectorAll('.alert').forEach(el => {
  const closeBtn = el.querySelector('.alert-close');
  if (closeBtn) {
    closeBtn.addEventListener('click', () => el.remove());
  }
  setTimeout(() => {
    el.style.transition = 'opacity .4s, transform .4s';
    el.style.opacity    = '0';
    el.style.transform  = 'translateY(-4px)';
    setTimeout(() => el.remove(), 400);
  }, 5500);
});

// ── Confirm Delete ────────────────────────────────────────────
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', (e) => {
    if (!confirm(el.dataset.confirm || 'Confirmer cette action ?')) e.preventDefault();
  });
});

// ── Mark bottom-nav active ────────────────────────────────────
document.querySelectorAll('.bottom-nav-item').forEach(item => {
  if (item.href && window.location.pathname.startsWith(new URL(item.href).pathname)) {
    item.classList.add('active');
  }
});
