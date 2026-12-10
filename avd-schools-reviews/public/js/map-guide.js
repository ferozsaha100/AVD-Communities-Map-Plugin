/* AVD Schools and Reviews — Map Guide JS
 * Dual-provider map (Google Maps + Mapbox GL JS).
 * Renders boundary polygon as a mask + toggleable POI categories.
 */
(function () {
  'use strict';

  // ── Helpers ──────────────────────────────────────────────────────────
  function makeMarkerSVG(color) {
    return '<svg viewBox="0 0 28 36" xmlns="http://www.w3.org/2000/svg">' +
      '<path d="M14 0C6.27 0 0 6.27 0 14c0 10.5 14 22 14 22s14-11.5 14-22C28 6.27 21.73 0 14 0z" fill="' + color + '"/>' +
      '<circle cx="14" cy="14" r="5" fill="white"/>' +
      '</svg>';
  }

  function makeMarkerDataURI(color) {
    return 'data:image/svg+xml;base64,' + btoa(makeMarkerSVG(color));
  }

  // Google Maps loader (shared queue across AVD plugins)
  // Tracks load failures and Google's auth-failure callback to surface clear errors.
  function loadGoogleMaps(apiKey, cb, errCb) {
    if (window.google && window.google.maps) { cb(); return; }

    // Track any callbacks waiting for either success or failure
    window.avdGoogleQueue   = window.avdGoogleQueue   || [];
    window.avdGoogleErrQueue= window.avdGoogleErrQueue|| [];
    window.avdGoogleQueue.push(cb);
    if (errCb) window.avdGoogleErrQueue.push(errCb);

    if (!window.avdGoogleMapsReady) {
      window.avdGoogleMapsReady = function () {
        (window.avdGoogleQueue || []).forEach(function (fn) { try { fn(); } catch (e) { console.error('[AVDSR Map Guide]', e); } });
        window.avdGoogleQueue = [];
      };
      // Google calls window.gm_authFailure() when the API key is invalid /
      // domain not allowed / billing not enabled. Hook it to surface errors.
      var origAuthFail = window.gm_authFailure;
      window.gm_authFailure = function () {
        console.error('[AVDSR Map Guide] Google Maps authentication failed. ' +
          'Common causes: (1) API key has HTTP referrer restrictions that block this domain, ' +
          '(2) Maps JavaScript API not enabled in Cloud Console, ' +
          '(3) Billing not enabled on Google Cloud project.');
        (window.avdGoogleErrQueue || []).forEach(function (fn) {
          try { fn('auth_failure'); } catch (e) {}
        });
        window.avdGoogleErrQueue = [];
        if (typeof origAuthFail === 'function') origAuthFail();
      };

      if (!document.querySelector('script[data-avd-gmaps]')) {
        var s = document.createElement('script');
        s.src = 'https://maps.googleapis.com/maps/api/js?key=' + encodeURIComponent(apiKey) +
                '&callback=avdGoogleMapsReady&loading=async&libraries=geometry';
        s.async = true;
        s.defer = true;
        s.setAttribute('data-avd-gmaps', '1');
        s.onerror = function () {
          console.error('[AVDSR Map Guide] Google Maps script failed to load. ' +
            'Network error, Content Security Policy blocking, or ad-blocker may be the cause.');
          (window.avdGoogleErrQueue || []).forEach(function (fn) {
            try { fn('script_error'); } catch (e) {}
          });
          window.avdGoogleErrQueue = [];
        };
        document.head.appendChild(s);
      }
    }
  }

  function loadMapboxGL(cb, errCb) {
    if (window.mapboxgl) { cb(); return; }
    // Load CSS
    if (!document.querySelector('link[data-avd-mapbox-css]')) {
      var l = document.createElement('link');
      l.rel = 'stylesheet';
      l.href = 'https://api.mapbox.com/mapbox-gl-js/v3.5.2/mapbox-gl.css';
      l.setAttribute('data-avd-mapbox-css', '1');
      document.head.appendChild(l);
    }
    // Load JS
    if (!document.querySelector('script[data-avd-mapbox]')) {
      var s = document.createElement('script');
      s.src = 'https://api.mapbox.com/mapbox-gl-js/v3.5.2/mapbox-gl.js';
      s.async = true;
      s.setAttribute('data-avd-mapbox', '1');
      s.onload = cb;
      s.onerror = function () {
        console.error('[AVDSR Map Guide] Mapbox GL JS script failed to load. CSP, network, or ad-blocker may be blocking it.');
        if (errCb) errCb('script_error');
      };
      document.head.appendChild(s);
    } else {
      var attempts = 0;
      var check = setInterval(function () {
        if (window.mapboxgl) { clearInterval(check); cb(); }
        else if (++attempts > 60) { // ~5 seconds
          clearInterval(check);
          if (errCb) errCb('script_timeout');
        }
      }, 80);
    }
  }

  // Build a "world rectangle with hole" geometry for the mask effect
  function buildMaskGeometry(boundary) {
    // Outer ring: counterclockwise covering world
    var worldRing = [[-180, -85], [180, -85], [180, 85], [-180, 85], [-180, -85]];

    // Inner rings: the boundary polygons (clockwise = holes)
    var holes = [];
    if (boundary && boundary.type === 'Polygon') {
      boundary.coordinates.forEach(function (ring) { holes.push(ring); });
    } else if (boundary && boundary.type === 'MultiPolygon') {
      boundary.coordinates.forEach(function (poly) {
        poly.forEach(function (ring) { holes.push(ring); });
      });
    }

    return {
      type: 'Polygon',
      coordinates: [worldRing].concat(holes)
    };
  }

  // ── Google Maps renderer ─────────────────────────────────────────────
  function renderGoogle(wrap, cfg) {
    var mapEl  = wrap.querySelector('.avdsr-mg-map');
    var center = cfg.center;

    var map = new google.maps.Map(mapEl, {
      center: { lat: center.lat, lng: center.lng },
      zoom: cfg.zoom ? parseInt(cfg.zoom, 10) : 11,
      mapTypeControl: false,
      streetViewControl: false,
      fullscreenControl: false,
      gestureHandling: 'greedy',
      styles: [
        { featureType: 'poi',     elementType: 'labels', stylers: [{ visibility: 'off' }] },
        { featureType: 'transit', elementType: 'labels', stylers: [{ visibility: 'off' }] }
      ]
    });

    // Fit to bounding box
    if (cfg.bbox) {
      var bounds = new google.maps.LatLngBounds(
        { lat: cfg.bbox.south, lng: cfg.bbox.west },
        { lat: cfg.bbox.north, lng: cfg.bbox.east }
      );
      map.fitBounds(bounds, { top: 60, bottom: 100, left: 40, right: 40 });
    }

    // ── Draw mask: outer rectangle with boundary as hole ──
    // Use a generous padded bbox (5x larger than the boundary) instead of the
    // full world — this avoids Google Maps polygon rendering edge cases
    // (antimeridian crossing, polar clipping) that can flip the fill region.
    if (cfg.boundary && cfg.bbox) {
      var bb = cfg.bbox;
      var latPad = Math.max(0.5, (bb.north - bb.south) * 4);
      var lngPad = Math.max(0.5, (bb.east  - bb.west)  * 4);
      var outerPath = [
        { lat: Math.min( 85, bb.north + latPad), lng: Math.max(-180, bb.west - lngPad) },
        { lat: Math.min( 85, bb.north + latPad), lng: Math.min( 180, bb.east + lngPad) },
        { lat: Math.max(-85, bb.south - latPad), lng: Math.min( 180, bb.east + lngPad) },
        { lat: Math.max(-85, bb.south - latPad), lng: Math.max(-180, bb.west - lngPad) }
      ];

      var innerPaths = [];
      var rings = [];
      if (cfg.boundary.type === 'Polygon') {
        rings = cfg.boundary.coordinates;
      } else if (cfg.boundary.type === 'MultiPolygon') {
        cfg.boundary.coordinates.forEach(function (poly) {
          poly.forEach(function (r) { rings.push(r); });
        });
      }
      rings.forEach(function (ring) {
        innerPaths.push(ring.map(function (pt) {
          return { lat: pt[1], lng: pt[0] };
        }));
      });

      // Mask polygon (with hole)
      new google.maps.Polygon({
        paths: [outerPath].concat(innerPaths),
        strokeWeight: 0,
        fillColor: cfg.maskColor,
        fillOpacity: cfg.maskOpacity,
        clickable: false,
        map: map
      });

      // Boundary outline
      innerPaths.forEach(function (path) {
        new google.maps.Polyline({
          path: path.concat([path[0]]),
          strokeColor: cfg.strokeColor,
          strokeWeight: cfg.strokeWidth,
          strokeOpacity: 0.9,
          clickable: false,
          map: map
        });
      });
    }

    // ── Build markers for each category (hidden initially) ──
    var markersByCategory = {};
    cfg.categories.forEach(function (cat) {
      var slug = cat.slug;
      var pois = (cfg.pois && cfg.pois[slug]) || [];
      var iconUrl = makeMarkerDataURI(cat.color);
      var arr = [];
      pois.forEach(function (p) {
        if (!p.lat || !p.lng) return;
        var marker = new google.maps.Marker({
          position: { lat: parseFloat(p.lat), lng: parseFloat(p.lng) },
          icon: {
            url: iconUrl,
            scaledSize: new google.maps.Size(28, 36),
            anchor: new google.maps.Point(14, 36)
          },
          title: p.name + (p.address ? '\n' + p.address : ''),
          map: null
        });
        arr.push(marker);
      });
      markersByCategory[slug] = arr;
    });

    return {
      provider: 'google',
      map: map,
      markersByCategory: markersByCategory,
      showMarkers: function (slug) {
        (markersByCategory[slug] || []).forEach(function (m) { m.setMap(map); });
      },
      hideMarkers: function (slug) {
        (markersByCategory[slug] || []).forEach(function (m) { m.setMap(null); });
      }
    };
  }

  // ── Mapbox renderer ──────────────────────────────────────────────────
  function renderMapbox(wrap, cfg) {
    var mapEl = wrap.querySelector('.avdsr-mg-map');
    mapboxgl.accessToken = cfg.mbKey;

    var map = new mapboxgl.Map({
      container: mapEl,
      style: 'mapbox://styles/mapbox/' + (cfg.mbStyle || 'streets-v12'),
      center: [cfg.center.lng, cfg.center.lat],
      zoom: cfg.zoom ? parseFloat(cfg.zoom) : 10
    });

    map.addControl(new mapboxgl.NavigationControl({ showCompass: false }), 'top-right');

    map.on('load', function () {
      // Fit to bounding box
      if (cfg.bbox) {
        map.fitBounds([
          [cfg.bbox.west, cfg.bbox.south],
          [cfg.bbox.east, cfg.bbox.north]
        ], { padding: { top: 60, bottom: 100, left: 40, right: 40 } });
      }

      // ── Mask layer (world with boundary hole) ──
      if (cfg.boundary) {
        var maskGeom = buildMaskGeometry(cfg.boundary);
        map.addSource('avdsr-mg-mask', {
          type: 'geojson',
          data: { type: 'Feature', geometry: maskGeom, properties: {} }
        });
        map.addLayer({
          id: 'avdsr-mg-mask-fill',
          type: 'fill',
          source: 'avdsr-mg-mask',
          paint: {
            'fill-color': cfg.maskColor,
            'fill-opacity': cfg.maskOpacity
          }
        });

        // Boundary outline
        map.addSource('avdsr-mg-boundary', {
          type: 'geojson',
          data: { type: 'Feature', geometry: cfg.boundary, properties: {} }
        });
        map.addLayer({
          id: 'avdsr-mg-boundary-line',
          type: 'line',
          source: 'avdsr-mg-boundary',
          paint: {
            'line-color': cfg.strokeColor,
            'line-width': cfg.strokeWidth,
            'line-opacity': 0.9
          }
        });
      }
    });

    // Build markers (kept off-DOM initially)
    var markersByCategory = {};
    cfg.categories.forEach(function (cat) {
      var slug = cat.slug;
      var pois = (cfg.pois && cfg.pois[slug]) || [];
      var arr = [];
      pois.forEach(function (p) {
        if (!p.lat || !p.lng) return;
        var el = document.createElement('div');
        el.className = 'avdsr-mg-marker';
        el.innerHTML = makeMarkerSVG(cat.color);
        var marker = new mapboxgl.Marker({ element: el, anchor: 'bottom' })
          .setLngLat([parseFloat(p.lng), parseFloat(p.lat)])
          .setPopup(new mapboxgl.Popup({ offset: 28, closeButton: false })
            .setHTML('<strong>' + p.name + '</strong>' + (p.address ? '<br><small>' + p.address + '</small>' : '')));
        arr.push({ marker: marker, attached: false });
      });
      markersByCategory[slug] = arr;
    });

    return {
      provider: 'mapbox',
      map: map,
      markersByCategory: markersByCategory,
      showMarkers: function (slug) {
        (markersByCategory[slug] || []).forEach(function (m) {
          if (!m.attached) { m.marker.addTo(map); m.attached = true; }
        });
      },
      hideMarkers: function (slug) {
        (markersByCategory[slug] || []).forEach(function (m) {
          if (m.attached) { m.marker.remove(); m.attached = false; }
        });
      }
    };
  }

  // ── Wire up tabs to a rendered map controller ───────────────────────
  function wireTabs(wrap, ctrl) {
    var welcomeEl = wrap.querySelector('[data-welcome]');
    var tabs = wrap.querySelectorAll('.avdsr-mg-tab');
    var activeCats = new Set();

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var slug = tab.getAttribute('data-cat');
        var isOn = tab.getAttribute('aria-pressed') === 'true';

        if (isOn) {
          tab.setAttribute('aria-pressed', 'false');
          activeCats.delete(slug);
          ctrl.hideMarkers(slug);
        } else {
          tab.setAttribute('aria-pressed', 'true');
          activeCats.add(slug);
          ctrl.showMarkers(slug);
        }

        // Welcome banner: show only when no categories are active
        if (welcomeEl) {
          if (activeCats.size === 0) {
            welcomeEl.classList.remove('avdsr-mg-welcome--hidden');
          } else {
            welcomeEl.classList.add('avdsr-mg-welcome--hidden');
          }
        }
      });
    });
  }

  function hideLoading(wrap) {
    var loading = wrap.querySelector('[data-loading]');
    if (loading) {
      loading.classList.add('avdsr-mg-loading--hidden');
      setTimeout(function () { loading.style.display = 'none'; }, 350);
    }
  }

  // Replace the map area with a visible error message — much better UX than
  // an empty grey div when something goes wrong.
  function showMapError(wrap, code) {
    hideLoading(wrap);
    var mapEl = wrap.querySelector('.avdsr-mg-map');
    if (!mapEl) return;

    // Avoid stacking errors if already shown
    if (mapEl.querySelector('.avdsr-mg-fail')) return;

    var msg = 'Map could not be loaded.';
    var hint = '';
    if (code === 'auth_failure') {
      msg = 'Map authentication failed';
      hint = 'Your Google Maps API key is rejecting this domain. Check that:<br>' +
             '1. <strong>HTTP referrer restrictions</strong> include this exact domain<br>' +
             '2. <strong>Maps JavaScript API</strong> is enabled in Google Cloud Console<br>' +
             '3. <strong>Billing</strong> is active on the Google Cloud project';
    } else if (code === 'script_error' || code === 'script_timeout') {
      msg = 'Map script failed to load';
      hint = 'The browser blocked or could not download the map library. Causes:<br>' +
             '1. <strong>Content Security Policy</strong> blocking external scripts<br>' +
             '2. <strong>Ad-blocker / privacy extension</strong> blocking maps.googleapis.com<br>' +
             '3. <strong>Network issue</strong> reaching Google or Mapbox CDN';
    } else if (code === 'no_boundary') {
      msg = 'Could not find geographic data';
      hint = 'OpenStreetMap returned no boundary for this location. Try a more specific search (e.g. add the state name).';
    } else if (code === 'no_config') {
      msg = 'Widget configuration missing';
      hint = 'The widget data was not generated properly. Please check the shortcode arguments.';
    } else {
      hint = 'Open the browser console (F12 → Console tab) for technical details.';
    }

    var html =
      '<div class="avdsr-mg-fail">' +
        '<div class="avdsr-mg-fail-icon">⚠</div>' +
        '<div class="avdsr-mg-fail-msg">' + msg + '</div>' +
        '<div class="avdsr-mg-fail-hint">' + hint + '</div>' +
        '<div class="avdsr-mg-fail-note">Visible only to logged-in admins. Visitors see an empty map area.</div>' +
      '</div>';

    // Only show the diagnostic text to admins (body class .logged-in)
    // For visitors, just leave the map area styled cleanly.
    if (document.body.classList.contains('logged-in') ||
        wrap.getAttribute('data-avdsr-debug') === '1') {
      mapEl.innerHTML = html;
    } else {
      mapEl.innerHTML = '<div class="avdsr-mg-fail avdsr-mg-fail--minimal">' +
                          '<div class="avdsr-mg-fail-msg">' + msg + '</div>' +
                        '</div>';
    }
  }

  // ── Init ─────────────────────────────────────────────────────────────
  function initWrap(wrap) {
    var raw = wrap.getAttribute('data-config');
    if (!raw) {
      showMapError(wrap, 'no_config');
      return;
    }
    var cfg;
    try { cfg = JSON.parse(raw); }
    catch (e) {
      console.error('[AVDSR Map Guide] Failed to parse widget config JSON:', e);
      showMapError(wrap, 'no_config');
      return;
    }
    if (!cfg.center) {
      console.error('[AVDSR Map Guide] No center coordinates in config — geocoding failed server-side.');
      showMapError(wrap, 'no_boundary');
      return;
    }

    console.log('[AVDSR Map Guide] Initialising', cfg.provider, 'map for', cfg.center);

    // Safety fallback: if neither map loads nor errors fire within 10 seconds,
    // surface an error message so the user sees what happened.
    var loaded = false;
    var safetyTimer = setTimeout(function () {
      if (!loaded) {
        console.error('[AVDSR Map Guide] Map initialisation timed out after 10 seconds.');
        showMapError(wrap, 'script_timeout');
      }
    }, 10000);

    function done() {
      loaded = true;
      clearTimeout(safetyTimer);
      hideLoading(wrap);
    }

    function failed(code) {
      clearTimeout(safetyTimer);
      showMapError(wrap, code || 'unknown');
    }

    try {
      if (cfg.provider === 'mapbox') {
        if (!cfg.mbKey) { failed('auth_failure'); return; }
        loadMapboxGL(function () {
          try {
            var ctrl = renderMapbox(wrap, cfg);
            wireTabs(wrap, ctrl);
            ctrl.map.once('load', done);
            ctrl.map.on('error', function (ev) {
              console.error('[AVDSR Map Guide] Mapbox error:', ev);
              if (!loaded) failed('auth_failure');
            });
          } catch (e) {
            console.error('[AVDSR Map Guide] Mapbox render exception:', e);
            failed('script_error');
          }
        }, failed);
      } else {
        if (!cfg.gKey) { failed('auth_failure'); return; }
        loadGoogleMaps(cfg.gKey, function () {
          try {
            var ctrl = renderGoogle(wrap, cfg);
            wireTabs(wrap, ctrl);
            google.maps.event.addListenerOnce(ctrl.map, 'idle', done);
            google.maps.event.addListenerOnce(ctrl.map, 'tilesloaded', done);
          } catch (e) {
            console.error('[AVDSR Map Guide] Google Maps render exception:', e);
            failed('script_error');
          }
        }, failed);
      }
    } catch (e) {
      console.error('[AVDSR Map Guide] Init exception:', e);
      failed('script_error');
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.avdsr-mg-wrap').forEach(initWrap);
  });

})();
