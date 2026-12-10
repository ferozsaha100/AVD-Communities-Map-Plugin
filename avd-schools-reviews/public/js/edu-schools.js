/* AVD Schools and Reviews — Educational Schools JS
   Handles BOTH layouts:
   - Luxury: pill tabs switch panels + Show More/Less
   - Classic: dropdown filter shows/hides rows by data-filter */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    // ══ LUXURY LAYOUT ══════════════════════════════════════════════
    document.querySelectorAll('.avdsr-edu-wrap').forEach(function (wrap) {
      var tabs   = wrap.querySelectorAll('.avdsr-sl-tab');
      var panels = wrap.querySelectorAll('.avdsr-sl-panel');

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

      // Show More / Less per panel
      panels.forEach(function (panel) {
        var btn = panel.querySelector('.avdsr-sl-showmore');
        if (!btn) return;
        var expanded = false;
        btn.addEventListener('click', function () {
          expanded = !expanded;
          if (expanded) {
            panel.querySelectorAll('.avdsr-sl-row--hidden').forEach(function (r) { r.style.display = 'grid'; });
            btn.textContent = 'SHOW LESS';
          } else {
            var def = parseInt(panel.getAttribute('data-default'), 10) || 8;
            panel.querySelectorAll('.avdsr-sl-row').forEach(function (r, i) {
              r.style.display = i >= def ? 'none' : '';
            });
            btn.textContent = 'SHOW MORE';
            panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          }
        });
      });
    });

    // ══ CLASSIC LAYOUT ═════════════════════════════════════════════
    document.querySelectorAll('.avdsr-edu-classic').forEach(function (wrap) {
      var btn      = wrap.querySelector('.avdsr-sch-filter-btn');
      var label    = wrap.querySelector('.avdsr-sch-filter-label');
      var dropdown = wrap.querySelector('.avdsr-sch-dropdown');
      var items    = wrap.querySelectorAll('.avdsr-sch-dropdown-item');
      var rows     = wrap.querySelectorAll('.avdsr-sch-row');

      if (btn && dropdown) {
        btn.addEventListener('click', function (e) {
          e.stopPropagation();
          dropdown.classList.toggle('avdsr-open');
        });
        document.addEventListener('click', function () {
          dropdown.classList.remove('avdsr-open');
        });
      }

      items.forEach(function (item) {
        item.addEventListener('click', function () {
          var filter = item.getAttribute('data-filter');
          if (label) label.textContent = item.textContent.replace(/\s*\(\d+\)\s*$/, '').toUpperCase();
          if (dropdown) dropdown.classList.remove('avdsr-open');

          rows.forEach(function (row) {
            if (filter === 'all') {
              row.hidden = false;
            } else {
              row.hidden = (row.getAttribute('data-filter') !== filter);
            }
          });
        });
      });
    });

  });
})();
