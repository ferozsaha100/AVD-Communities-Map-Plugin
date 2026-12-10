/* AVD Schools and Reviews — Demographics JS */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    // ── Tab switching ──────────────────────────────────────────────────
    document.querySelectorAll('.avdsr-dem-wrap').forEach(function (wrap) {
      var tabs   = wrap.querySelectorAll('.avdsr-dem-tab');
      var panels = wrap.querySelectorAll('.avdsr-dem-panel');

      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var target = tab.getAttribute('data-tab');

          tabs.forEach(function (t) { t.classList.remove('avdsr-dem-tab--active'); });
          panels.forEach(function (p) { p.classList.remove('avdsr-dem-panel--active'); });

          tab.classList.add('avdsr-dem-tab--active');
          var panel = wrap.querySelector('[data-panel="' + target + '"]');
          if ( panel ) {
            panel.classList.add('avdsr-dem-panel--active');
            // Re-trigger bar animations when switching tabs
            panel.querySelectorAll('.avdsr-dem-bar-fill').forEach(function (bar) {
              var pct = bar.getAttribute('data-pct');
              bar.style.width = '0';
              requestAnimationFrame(function () {
                bar.style.width = pct + '%';
              });
            });
          }
        });
      });

      // ── Animate bars on load with IntersectionObserver ───────────────
      var bars = wrap.querySelectorAll('.avdsr-dem-bar-fill');
      if ( 'IntersectionObserver' in window ) {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if ( entry.isIntersecting ) {
              var bar = entry.target;
              bar.style.width = bar.getAttribute('data-pct') + '%';
              io.unobserve(bar);
            }
          });
        }, { threshold: 0.1 });
        bars.forEach(function (b) { io.observe(b); });
      } else {
        bars.forEach(function (b) { b.style.width = b.getAttribute('data-pct') + '%'; });
      }
    });

  });
})();
