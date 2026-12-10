/**
 * AVD Map Guide — Around The Area JS
 * Supports both Google Places and Yelp as data source.
 * Pure vanilla JS, no jQuery.
 */
(function () {
  'use strict';

  try { if (window.self !== window.top) return; } catch(e) { return; }

  var cfg = window.avdsrAroundConfig || {};

  function visibleCards() {
    var w = window.innerWidth;
    if (w > 1100) return 5;
    if (w > 860)  return 4;
    if (w > 600)  return 3;
    return 2;
  }

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function () {
    document.querySelectorAll('.avdsr-around').forEach(initSection);
  });

  function initSection(section) {
    var track   = section.querySelector('.avdsr-around-track');
    var btnPrev = section.querySelector('.avdsr-around-nav--prev');
    var btnNext = section.querySelector('.avdsr-around-nav--next');
    var tabs    = section.querySelectorAll('.avdsr-around-tab');
    var state   = { offset: 0, total: track ? track.children.length : 0 };

    if (!track) return;

    // Tab clicks
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        if (tab.classList.contains('avdsr-active')) return;
        tabs.forEach(function (t) {
          t.classList.remove('avdsr-active');
          t.setAttribute('aria-selected', 'false');
        });
        tab.classList.add('avdsr-active');
        tab.setAttribute('aria-selected', 'true');
        fetchCategory(section, track, state, tab.getAttribute('data-category'), btnPrev, btnNext);
      });
    });

    // Arrow clicks
    if (btnPrev) btnPrev.addEventListener('click', function () { slide(track, state, -1, btnPrev, btnNext); });
    if (btnNext) btnNext.addEventListener('click', function () { slide(track, state,  1, btnPrev, btnNext); });
    updateArrows(state, btnPrev, btnNext);

    // Touch swipe
    var touchX = 0;
    track.addEventListener('touchstart', function (e) { touchX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', function (e) {
      var diff = touchX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 40) slide(track, state, diff > 0 ? 1 : -1, btnPrev, btnNext);
    }, { passive: true });
  }

  // ── FETCH CATEGORY ──────────────────────────────
  function fetchCategory(section, track, state, category, btnPrev, btnNext) {
    // Skeleton placeholders
    var html = '';
    for (var i = 0; i < visibleCards(); i++) html += '<div class="avdsr-around-skeleton"></div>';
    track.innerHTML = html;
    state.offset = 0;
    state.total  = 0;
    track.style.transform = 'translateX(0)';

    var fd = new FormData();
    fd.append('action',   'avdsr_around_fetch');
    fd.append('nonce',    cfg.nonce    || '');
    fd.append('location', cfg.location || '');
    fd.append('category', category);
    fd.append('limit',    cfg.limit    || 10);
    fd.append('source',   cfg.source   || 'auto');

    fetch(cfg.ajax_url || '/wp-admin/admin-ajax.php', { method: 'POST', body: fd })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res && res.success && res.data && res.data.businesses && res.data.businesses.length) {
          renderCards(track, res.data.businesses, res.data.source);
          state.total  = res.data.businesses.length;
          state.offset = 0;
          updateArrows(state, btnPrev, btnNext);
        } else {
          track.innerHTML = '<div class="avdsr-around-empty">No results found for this category.</div>';
          updateArrows(state, btnPrev, btnNext);
        }
      })
      .catch(function () {
        track.innerHTML = '<div class="avdsr-around-empty">Could not load results. Please try again.</div>';
      });
  }

  // ── RENDER CARDS ────────────────────────────────
  function renderCards(track, businesses, source) {
    track.innerHTML = businesses.map(function (biz) {
      var stars  = buildStars(biz.rating || 0);
      var imgBg  = biz.image ? ' style="background-image:url(\'' + esc(biz.image) + '\')"' : '';
      var imgCls = biz.image ? '' : ' avdsr-around-card-img--empty';
      var link   = biz.url
        ? '<a class="avdsr-around-card-link" href="' + esc(biz.url) + '" target="_blank" rel="noopener"></a>'
        : '';

      // Source badge — Yelp logo or Google G
      var badge = (source === 'yelp' || biz.source === 'yelp')
        ? '<span class="avdsr-around-yelp-logo">yelp<span>*</span></span>'
        : '<span class="avdsr-around-google-logo">G</span>';

      return '<div class="avdsr-around-card">'
        + '<div class="avdsr-around-card-img' + imgCls + '"' + imgBg + '></div>'
        + '<div class="avdsr-around-card-save">♥ SAVE</div>'
        + '<div class="avdsr-around-card-body">'
        +   '<div class="avdsr-around-card-name">' + esc((biz.name || '').toUpperCase()) + '</div>'
        +   '<div class="avdsr-around-card-meta">'
        +     stars
        +     '<span class="avdsr-around-card-reviews">' + formatNum(biz.review_count) + ' Reviews</span>'
        +   '</div>'
        +   '<div class="avdsr-around-card-badge">' + badge + '</div>'
        + '</div>'
        + link
        + '</div>';
    }).join('');
  }

  // ── SLIDE ────────────────────────────────────────
  function slide(track, state, dir, btnPrev, btnNext) {
    var visible   = visibleCards();
    var maxOffset = Math.max(0, state.total - visible);
    var newOffset = Math.max(0, Math.min(state.offset + dir, maxOffset));
    if (newOffset === state.offset) return;
    state.offset = newOffset;

    var trackW  = track.parentElement.offsetWidth;
    var cardW   = (trackW - (visible - 1) * 12) / visible;
    track.style.transform = 'translateX(' + (-(state.offset * (cardW + 12))) + 'px)';
    updateArrows(state, btnPrev, btnNext);
  }

  function updateArrows(state, btnPrev, btnNext) {
    var visible = visibleCards();
    if (btnPrev) btnPrev.disabled = state.offset <= 0;
    if (btnNext) btnNext.disabled = state.offset >= Math.max(0, state.total - visible);
  }

  // ── HELPERS ──────────────────────────────────────
  function buildStars(r) {
    var full = Math.floor(r), half = (r - full) >= 0.3 ? 1 : 0, empty = 5 - full - half;
    var h = '<span class="avdsr-around-stars">';
    for (var i = 0; i < full;  i++) h += '<span class="avdsr-around-star full">★</span>';
    if (half)                        h += '<span class="avdsr-around-star half">★</span>';
    for (var j = 0; j < empty; j++) h += '<span class="avdsr-around-star">★</span>';
    return h + '</span>';
  }
  function formatNum(n) { return (n || 0).toLocaleString(); }
  function esc(s) {
    return s == null ? '' : String(s)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

})();
