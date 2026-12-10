/**
 * AVD Map Guide — Schools JS
 * - Pure vanilla JS, zero jQuery
 * - Overlay/popup injected into document.body directly (not inside page content)
 * - Skips entirely inside Elementor editor to prevent editor lockup
 */
(function () {
  'use strict';

  // ── Skip in Elementor editor ──────────────────
  if (
    window.elementorFrontend === undefined &&
    document.body.classList.contains('elementor-editor-active')
  ) { return; }
  // Also skip if we're inside an iframe (Elementor preview)
  try {
    if (window.self !== window.top) { return; }
  } catch(e) { return; }

  var cfg = window.avdsrSchoolsConfig || {};

  // ── Inject overlay + popup into <body> once ───
  function injectPopupHTML() {
    if (document.getElementById('avdsr-sch-overlay')) return; // already done

    var overlay = document.createElement('div');
    overlay.id        = 'avdsr-sch-overlay';
    overlay.className = 'avdsr-sch-overlay';
    document.body.appendChild(overlay);

    var popup = document.createElement('div');
    popup.id        = 'avdsr-sch-popup';
    popup.className = 'avdsr-sch-popup';
    popup.innerHTML =
      '<div class="avdsr-sch-close-btn"><button id="avdsr-sch-close">✕&nbsp; close</button></div>'
    + '<div class="avdsr-sch-popup-map" id="avdsr-sch-map"></div>'
    + '<div class="avdsr-sch-popup-body" id="avdsr-sch-body">'
    +   '<div class="avdsr-sch-loading"><div class="avdsr-sch-spinner"></div><span>Loading…</span></div>'
    + '</div>';
    document.body.appendChild(popup);
  }

  // ── Run after DOM ready ───────────────────────
  function ready(fn) {
    if (document.readyState !== 'loading') { fn(); }
    else { document.addEventListener('DOMContentLoaded', fn); }
  }

  ready(function () {
    injectPopupHTML();
    bindAll();
  });

  // ── Expose for shared Google Maps queue ───────
  // Called by avdGoogleMapsReady dispatcher (shared with AVD Communities Map).
  // Schools popup maps load on-demand via loadMap(), no global init needed.
  window.avdsrSchoolsReady = function () {};

  // Self-init guard: google.maps already available (Elementor or other plugin)
  ready(function () {
    if ( window.google && window.google.maps ) {
      window.avdsrSchoolsReady && window.avdsrSchoolsReady();
    }
  });

  // ── Bind all events ───────────────────────────
  function bindAll() {

    // ── FILTER BUTTON — direct listener on each wrap ──────────
    document.querySelectorAll('.avdsr-sch-wrap').forEach(function (wrap) {
      var btn  = wrap.querySelector('.avdsr-sch-filter-btn');
      var drop = wrap.querySelector('.avdsr-sch-dropdown');
      if (!btn || !drop) return;

      // Toggle dropdown open/close
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var isOpen = drop.classList.contains('avdsr-open');
        closeAllDropdowns();
        if (!isOpen) { drop.classList.add('avdsr-open'); }
      });

      // Direct listener on every dropdown item — no delegation, no ambiguity
      drop.querySelectorAll('.avdsr-sch-dropdown-item').forEach(function (item) {
        item.addEventListener('click', function (e) {
          e.stopPropagation();
          var filter = item.getAttribute('data-filter') || 'all';
          var label  = item.textContent.trim();
          var lbl    = wrap.querySelector('.avdsr-sch-filter-label');
          if (lbl) lbl.textContent = filter === 'all' ? 'TOP RATED' : label.toUpperCase();
          closeAllDropdowns();
          filterRows(wrap, filter, label);
        });
      });
    });

    // Click outside any open dropdown → close it
    document.addEventListener('click', function (e) {
      if (!e.target.closest('.avdsr-sch-filter')) { closeAllDropdowns(); }

      // Click on school row → open popup
      var row = e.target.closest('.avdsr-sch-row');
      if (row) { openPopup(row); return; }

      // Close popup overlay / close button
      if (e.target.id === 'avdsr-sch-overlay') { closePopup(); return; }
      if (e.target.id === 'avdsr-sch-close' || e.target.closest('#avdsr-sch-close')) {
        closePopup(); return;
      }
    });

    // ESC closes everything
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { closeAllDropdowns(); closePopup(); }
    });
  }

  // ── FILTER ROWS ───────────────────────────────
  function filterRows(section, filter, label) {
    if (!section) return;
    var rows  = section.querySelectorAll('.avdsr-sch-row');
    var shown = 0;
    rows.forEach(function (row) {
      var cat   = row.getAttribute('data-filter') || 'all';
      var show  = (filter === 'all' || cat === filter);
      row.classList.toggle('avdsr-hidden', !show);
      if (show) shown++;
    });
    var existing = section.querySelector('.avdsr-sch-empty');
    if (existing) existing.remove();
    if (shown === 0) {
      var msg = document.createElement('p');
      msg.className   = 'avdsr-sch-empty';
      msg.textContent = 'No ' + label + ' schools found for this area.';
      var list = section.querySelector('.avdsr-sch-list');
      if (list) list.appendChild(msg);
    }
  }

  function closeAllDropdowns() {
    document.querySelectorAll('.avdsr-sch-dropdown.avdsr-open').forEach(function (d) {
      d.classList.remove('avdsr-open');
    });
  }

  // ── OPEN POPUP ────────────────────────────────
  function openPopup(row) {
    var overlay = document.getElementById('avdsr-sch-overlay');
    var popup   = document.getElementById('avdsr-sch-popup');
    var body    = document.getElementById('avdsr-sch-body');
    var mapEl   = document.getElementById('avdsr-sch-map');

    if (!overlay || !popup) return;

    body.innerHTML =
      '<div class="avdsr-sch-loading">'
    + '<div class="avdsr-sch-spinner"></div>'
    + '<span>Loading school details…</span>'
    + '</div>';
    mapEl.innerHTML = '';

    overlay.classList.add('avdsr-open');
    popup.classList.add('avdsr-open');
    document.body.style.overflow = 'hidden';

    var placeId = row.getAttribute('data-place-id');
    var fd = new FormData();
    fd.append('action',   'avdsr_school_detail');
    fd.append('nonce',    cfg.nonce    || '');
    fd.append('place_id', placeId     || '');

    fetch(cfg.ajax_url || '/wp-admin/admin-ajax.php', { method: 'POST', body: fd })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res && res.success && res.data) {
          renderDetail(res.data);
          // ── Fire NCES async AFTER popup is open and showing Google data ──
          fetchNces(res.data.name, res.data.address);
        } else {
          renderFallback(row);
        }
      })
      .catch(function () { renderFallback(row); });
  }

  // ── ASYNC NCES FETCH ───────────────────────────
  // Called after popup renders — fills col 2 & 3 without blocking popup open.
  function fetchNces(name, address) {
    var fd = new FormData();
    fd.append('action',  'avdsr_school_nces');
    fd.append('nonce',   cfg.nonce || '');
    fd.append('name',    name    || '');
    fd.append('address', address || '');

    fetch(cfg.ajax_url || '/wp-admin/admin-ajax.php', { method: 'POST', body: fd })
      .then(function(r) { return r.json(); })
      .then(function(res) {
        if (res && res.success && res.data) {
          applyNces(res.data);
        } else {
          clearNcesSkeletons();
        }
      })
      .catch(function() { clearNcesSkeletons(); });
  }

  // Fill NCES data into already-rendered popup cols 2 & 3
  function applyNces(n) {
    var col2 = document.getElementById('avdsr-nces-col2');
    var col3 = document.getElementById('avdsr-nces-col3');

    // Update district in col 1
    var distEl = document.querySelector('.avdsr-nces-district');
    if (distEl) distEl.textContent = n.district || '—';

    // Rebuild col 2 with real data
    if (col2) {
      col2.innerHTML =
        gr('No. of students',   n.students || '—')
      + gr('No. of teachers',   n.teachers || '—')
      + gr('Student / teacher', n.st_ratio || '—')
      + gr('Lunch program',     n.lunch    || '—');
      col2.classList.add('avdsr-nces-loaded');
    }

    // Rebuild col 3 features with filled/empty circles
    if (col3) {
      var features = [
        { label: 'Advanced placement', val: n.has_ap     },
        { label: 'Charter school',     val: n.is_charter },
        { label: 'Library',            val: n.has_library},
        { label: 'Magnet school',      val: n.is_magnet  },
        { label: 'Title-I school',     val: n.is_title1  },
      ];
      var html = '';
      features.forEach(function(f) {
        var isYes   = f.val === 'Yes';
        var isOther = f.val && !isYes && f.val !== 'No';
        var dotCls  = isYes   ? 'avdsr-sch-feat-dot avdsr-sch-feat-dot--yes'
                    : isOther ? 'avdsr-sch-feat-dot avdsr-sch-feat-dot--other'
                    :           'avdsr-sch-feat-dot';
        var title = (f.val && f.val !== 'Yes' && f.val !== 'No')
                    ? ' title="' + x(f.val) + '"' : '';
        html += '<div class="avdsr-sch-feat-row">'
              + '<span>' + x(f.label) + '</span>'
              + '<span class="' + dotCls + '"' + title + '></span>'
              + '</div>';
      });
      col3.innerHTML = html;
      col3.classList.add('avdsr-nces-loaded');
    }
  }

  // If NCES fails — replace skeletons with dashes and empty circles
  function clearNcesSkeletons() {
    var col2 = document.getElementById('avdsr-nces-col2');
    var col3 = document.getElementById('avdsr-nces-col3');
    var distEl = document.querySelector('.avdsr-nces-district');
    if (distEl) distEl.textContent = '—';
    if (col2) {
      col2.innerHTML =
        gr('No. of students',   '—')
      + gr('No. of teachers',   '—')
      + gr('Student / teacher', '—')
      + gr('Lunch program',     '—');
    }
    if (col3) {
      var html = '';
      ['Advanced placement','Charter school','Library','Magnet school','Title-I school']
        .forEach(function(f) {
          html += '<div class="avdsr-sch-feat-row">'
                + '<span>' + x(f) + '</span>'
                + '<span class="avdsr-sch-feat-dot"></span>'
                + '</div>';
        });
      col3.innerHTML = html;
    }
  }

  // ── CLOSE POPUP ───────────────────────────────
  function closePopup() {
    var overlay = document.getElementById('avdsr-sch-overlay');
    var popup   = document.getElementById('avdsr-sch-popup');
    if (overlay) overlay.classList.remove('avdsr-open');
    if (popup)   popup.classList.remove('avdsr-open');
    document.body.style.overflow = '';
  }

  // ── RENDER DETAIL ─────────────────────────────
  function renderDetail(d) {
    var body  = document.getElementById('avdsr-sch-body');
    var mapEl = document.getElementById('avdsr-sch-map');
    var grade = guessGrade(d.name, d.types || []);
    var type  = guessType(d.types  || []);
    var stars = buildStars(d.rating || 0);
    var html  = '';

    html += '<h2 class="avdsr-sch-popup-name">' + x(d.name) + '</h2>';
    html += '<p class="avdsr-sch-popup-addr">'  + x(d.address) + '</p>';

    if (d.rating) {
      html += '<div class="avdsr-sch-popup-rating">' + stars
            + '<span class="avdsr-sch-rating-count">'
            + d.rating + '/5'
            + (d.total_ratings ? ' (' + d.total_ratings + ' reviews)' : '')
            + '</span></div>';
    }

    html += '<div class="avdsr-sch-grid">';

    // Col 1 — Google data (instant)
    html += '<div class="avdsr-sch-grid-col">';
    html += gr('District',  '<span class="avdsr-nces-district">—</span>', true);
    html += gr('Type',      type);
    html += gr('Grades',    grade);
    html += gr('Principal', '—');
    html += gr('Website', d.website
      ? '<a href="' + x(d.website) + '" target="_blank" rel="noopener">Visit website</a>'
      : '—', true);
    html += gr('Phone', d.phone || '—');
    html += '</div>';

    // Col 2 — NCES stats (async, skeleton until loaded)
    html += '<div class="avdsr-sch-grid-col" id="avdsr-nces-col2">';
    html += gr('No. of students',   '<span class="avdsr-nces-skeleton"></span>', true);
    html += gr('No. of teachers',   '<span class="avdsr-nces-skeleton"></span>', true);
    html += gr('Student / teacher', '<span class="avdsr-nces-skeleton"></span>', true);
    html += gr('Lunch program',     '<span class="avdsr-nces-skeleton"></span>', true);
    html += '</div>';

    // Col 3 — NCES features (async, skeleton dots until loaded)
    html += '<div class="avdsr-sch-grid-col" id="avdsr-nces-col3">';
    ['Advanced placement','Charter school','Library','Magnet school','Title-I school']
      .forEach(function (f) {
        html += '<div class="avdsr-sch-feat-row">'
              + '<span>' + x(f) + '</span>'
              + '<span class="avdsr-sch-feat-dot avdsr-sch-feat-dot--loading"></span>'
              + '</div>';
      });
    html += '</div>';
    html += '</div>';

    if (d.maps_url) {
      html += '<a class="avdsr-sch-maps-link" href="' + x(d.maps_url)
            + '" target="_blank" rel="noopener">📍 View on Google Maps</a>';
    }

    body.innerHTML = html;
    loadMap(d.lat, d.lng, d.name, mapEl);
  }

  function renderFallback(row) {
    renderDetail({
      name:    row.getAttribute('data-name')    || '',
      address: row.getAttribute('data-address') || '',
      rating:  parseFloat(row.getAttribute('data-rating')) || 0,
      lat:     parseFloat(row.getAttribute('data-lat'))    || 0,
      lng:     parseFloat(row.getAttribute('data-lng'))    || 0,
      phone: '', website: '', maps_url: '', types: []
    });
  }

  function gr(label, value, raw) {
    return '<div class="avdsr-sch-grid-row">'
         + '<span class="avdsr-sch-grid-lbl">' + x(label) + '</span>'
         + '<span class="avdsr-sch-grid-val">'  + (raw ? value : x(value)) + '</span>'
         + '</div>';
  }

  // ── MAP ───────────────────────────────────────
  function loadMap(lat, lng, name, el) {
    if (!el || !lat || !lng) return;
    if (typeof google !== 'undefined' && google.maps) {
      var c = { lat: +lat, lng: +lng };
      var m = new google.maps.Map(el, {
        center: c, zoom: 15,
        mapTypeControl: false, streetViewControl: false, fullscreenControl: false
      });
      new google.maps.Marker({ position: c, map: m, title: name,
        animation: google.maps.Animation.DROP });
    } else {
      // Retry — google.maps not ready yet (loaded by another plugin)
      var attempts = 0;
      var retry = setInterval(function () {
        attempts++;
        if (typeof google !== 'undefined' && google.maps) {
          clearInterval(retry);
          loadMap(lat, lng, name, el);
        } else if (attempts >= 25) {
          clearInterval(retry);
          el.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;'
            + 'height:100%;background:#f5f5f5;color:#888;font-size:.85rem;">Map unavailable</div>';
        }
      }, 200);
    }
  }

  // ── HELPERS ───────────────────────────────────
  function buildStars(r) {
    var full = Math.floor(r), half = (r - full) >= 0.5 ? 1 : 0, empty = 5 - full - half;
    var h = '<span class="avdsr-sch-stars">';
    for (var i = 0; i < full;  i++) h += '<span class="avdsr-sch-star full">★</span>';
    if (half)                        h += '<span class="avdsr-sch-star half">★</span>';
    for (var j = 0; j < empty; j++) h += '<span class="avdsr-sch-star">★</span>';
    return h + '</span>';
  }
  function guessType(t) {
    return t.indexOf('university') > -1 ? 'University' : 'Public';
  }
  function guessGrade(n, t) {
    n = (n || '').toLowerCase();
    if (/preschool|pre-school|nursery|head start|kindercare|child care/.test(n)) return 'Pre-K';
    if (/middle|junior high/.test(n))    return '6-8';
    if (/high school|senior/.test(n))    return '9-12';
    if (/elementary|primary|montessori/.test(n)) return 'KG-6';
    if (t.indexOf('secondary_school') > -1) return '9-12';
    if (t.indexOf('primary_school')   > -1) return 'KG-6';
    return 'KG-12';
  }
  function x(s) {
    return s == null ? '' : String(s)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

})();
