/* AVD Schools and Reviews — Luxury Schools JS */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.avdsr-sl-wrap').forEach(function (wrap) {
      var tabs   = wrap.querySelectorAll('.avdsr-sl-tab');
      var panels = wrap.querySelectorAll('.avdsr-sl-panel');

      // ── Tab switching ──────────────────────────────────────────────
      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var cat = tab.getAttribute('data-cat');
          tabs.forEach(function (t) {
            t.classList.remove('avdsr-sl-tab--active');
            t.setAttribute('aria-selected', 'false');
          });
          tab.classList.add('avdsr-sl-tab--active');
          tab.setAttribute('aria-selected', 'true');
          panels.forEach(function (p) {
            p.classList.toggle('avdsr-sl-panel--active', p.getAttribute('data-panel') === cat);
          });
        });
      });

      // ── Show More / Less ───────────────────────────────────────────
      panels.forEach(function (panel) {
        var btn = panel.querySelector('.avdsr-sl-showmore');
        if ( ! btn ) return;

        var isExpanded = false;

        btn.addEventListener('click', function () {
          isExpanded = ! isExpanded;
          var hidden = panel.querySelectorAll('.avdsr-sl-row--hidden');

          if ( isExpanded ) {
            hidden.forEach(function (r) { r.style.display = 'grid'; });
            btn.textContent = 'SHOW LESS';
          } else {
            // Re-hide rows beyond the default count
            var def  = parseInt( panel.getAttribute('data-default'), 10 ) || 8;
            var rows = panel.querySelectorAll('.avdsr-sl-row');
            rows.forEach(function (r, i) {
              r.style.display = ( i >= def ) ? 'none' : '';
            });
            btn.textContent = 'SHOW MORE';
            // Scroll back to top of panel
            panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          }
        });
      });

    });
  });
})();
