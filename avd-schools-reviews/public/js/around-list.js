/* AVD Schools and Reviews — Around The Area List JS */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.avdsr-al-wrap').forEach(function (wrap) {
      var tabs   = wrap.querySelectorAll('.avdsr-al-tab');
      var panels = wrap.querySelectorAll('.avdsr-al-panel');

      // ── Tab switching ──────────────────────────────────────────────
      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var cat = tab.getAttribute('data-cat');
          tabs.forEach(function (t) {
            t.classList.remove('avdsr-al-tab--active');
            t.setAttribute('aria-selected', 'false');
          });
          tab.classList.add('avdsr-al-tab--active');
          tab.setAttribute('aria-selected', 'true');
          panels.forEach(function (p) {
            p.classList.toggle('avdsr-al-panel--active', p.getAttribute('data-panel') === cat);
          });
        });
      });

      // ── Show More / Less ───────────────────────────────────────────
      panels.forEach(function (panel) {
        var btn = panel.querySelector('.avdsr-al-showmore');
        if ( ! btn ) return;
        var isExpanded = false;

        btn.addEventListener('click', function () {
          isExpanded = ! isExpanded;
          if ( isExpanded ) {
            panel.querySelectorAll('.avdsr-al-row--hidden').forEach(function (r) {
              r.style.display = 'grid';
            });
            btn.textContent = 'SHOW LESS';
          } else {
            var def  = parseInt( panel.getAttribute('data-default'), 10 ) || 8;
            panel.querySelectorAll('.avdsr-al-row').forEach(function (r, i) {
              r.style.display = i >= def ? 'none' : '';
            });
            btn.textContent = 'SHOW MORE';
            panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          }
        });
      });

    });
  });
})();
