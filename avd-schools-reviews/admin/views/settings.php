<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/* ── Helpers ── */
if ( ! function_exists('avdsr_color') ) :
function avdsr_color( $key, $label, $s, $help = '' ) {
    $val = isset( $s[$key] ) ? $s[$key] : '#000000';
    echo '<div class="avdsr-field avdsr-field--inline">';
    echo '<label>' . esc_html($label) . '</label>';
    echo '<input type="text" name="' . esc_attr($key) . '" value="' . esc_attr($val) . '" class="avdsr-color-picker">';
    if ($help) echo '<p class="avdsr-help">' . esc_html($help) . '</p>';
    echo '</div>';
}
endif;

if ( ! function_exists('avdsr_fonts') ) :
function avdsr_fonts() {
    return array(
        'Cormorant Garamond' => 'Cormorant Garamond',
        'Bricolage Grotesque' => 'Bricolage Grotesque',
        'IBM Plex Sans'       => 'IBM Plex Sans',
        'Inter'               => 'Inter',
        'Poppins'             => 'Poppins',
        'Raleway'             => 'Raleway',
        'Montserrat'          => 'Montserrat',
        'Playfair Display'    => 'Playfair Display',
        'Lato'                => 'Lato',
        'Nunito'              => 'Nunito',
        'Open Sans'           => 'Open Sans',
    );
}
endif;
?>
<div class="wrap avdsr-wrap">

  <div class="avdsr-header">
    <div class="avdsr-header__logo">🏫</div>
    <div>
      <h1>AVD Schools and Reviews — Settings</h1>
      <p>Configure your API keys and style the Around The Area business slider.</p>
    </div>
  </div>

  <?php if ( $saved ) : ?>
    <div class="avdsr-notice avdsr-notice--success">✓ Settings saved.</div>
  <?php endif; ?>
  <?php if ( isset( $_GET['nonce_error'] ) ) : ?>
    <div class="avdsr-notice avdsr-notice--error">⚠ Your session expired. Please try saving again.</div>
  <?php endif; ?>
  <?php if ( isset( $_GET['avdsr_msg'] ) && $_GET['avdsr_msg'] === 'cache_purged' ) : ?>
    <div class="avdsr-notice avdsr-notice--success">🧹 Plugin cache purged successfully. All transients deleted and external caching plugins notified.</div>
  <?php endif; ?>
  <?php if ( isset( $_GET['avdsr_msg'] ) && $_GET['avdsr_msg'] === 'expired' ) : ?>
    <div class="avdsr-notice avdsr-notice--error">⚠ Session expired. Try again.</div>
  <?php endif; ?>

  <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
    <input type="hidden" name="action" value="avdsr_save_settings">
    <?php wp_nonce_field('avdsr_save_settings'); ?>

    <!-- ════ TABS ════════════════════════════════════ -->
    <div class="avdsr-tabs">
      <button type="button" class="avdsr-tab avdsr-tab--active" data-tab="api">🔑 API Keys</button>
      <button type="button" class="avdsr-tab" data-tab="around">🍴 Around Style</button>
    </div>

    <!-- ════ TAB 1 — API KEYS ════════════════════════ -->
    <div class="avdsr-tab-panel" id="tab-api">
      <div class="avdsr-card avdsr-card--full">
        <div class="avdsr-card__head"><span class="avdsr-card__icon">🔑</span><h2>Google Maps API Key</h2></div>
        <div class="avdsr-card__body">
          <div class="avdsr-field">
            <label>Google Maps API Key</label>
            <input type="text" name="api_key" value="<?php echo esc_attr($s['api_key']); ?>" placeholder="AIzaSy…" class="avdsr-input avdsr-input--wide">
            <p class="avdsr-help">Required for <strong>Schools In The Area</strong> and <strong>Around The Area</strong> (Google source). Enable <strong>Maps JavaScript API</strong>, <strong>Places API</strong>, and <strong>Geocoding API</strong> at <a href="https://console.cloud.google.com/" target="_blank">console.cloud.google.com</a>.</p>
          </div>
          <?php if ( $s['api_key'] ) : ?>
            <div class="avdsr-api-status avdsr-api-status--ok">✓ Google API key is set</div>
          <?php else : ?>
            <div class="avdsr-api-status avdsr-api-status--warn">⚠ No Google API key — schools and Google reviews will not load</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="avdsr-card avdsr-card--full" style="margin-top:16px;">
        <div class="avdsr-card__head"><span class="avdsr-card__icon">⭐</span><h2>Yelp Fusion API Key</h2></div>
        <div class="avdsr-card__body">
          <div class="avdsr-field">
            <label>Yelp Fusion API Key</label>
            <input type="text" name="yelp_api_key" value="<?php echo esc_attr($s['yelp_api_key'] ?? ''); ?>" placeholder="Your Yelp Fusion API key…" class="avdsr-input avdsr-input--wide">
            <p class="avdsr-help">Used by the Around The Area slider when <code>source="yelp"</code> or as fallback when no Google key is set. Get a free key at <a href="https://www.yelp.com/developers/v3/manage_app" target="_blank">yelp.com/developers</a>.</p>
          </div>
          <?php if ( ! empty($s['yelp_api_key']) ) : ?>
            <div class="avdsr-api-status avdsr-api-status--ok">✓ Yelp API key is set</div>
          <?php else : ?>
            <div class="avdsr-api-status avdsr-api-status--warn">⚠ No Yelp key — Yelp source will not work</div>
          <?php endif; ?>

          <?php $has_google = !empty($s['api_key']); $has_yelp = !empty($s['yelp_api_key']); ?>
          <?php if ( $has_google || $has_yelp ) : ?>
          <div style="margin-top:.75rem;padding:.75rem 1rem;background:#f0fff4;border:1px solid #a8e6c1;border-radius:8px;font-size:.82rem;color:#1a5c35;">
            <strong>Active source for [avdsr_around]:</strong>
            <?php if ( $has_google ) : ?>
              ✅ <strong>Google Places</strong> (default — Google takes priority when both keys set)
            <?php elseif ( $has_yelp ) : ?>
              ✅ <strong>Yelp Fusion</strong> (only Yelp key set)
            <?php endif; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Walk Score API Key -->
      <div class="avdsr-card avdsr-card--full" style="margin-top:16px;">
        <div class="avdsr-card__head"><span class="avdsr-card__icon">🚶</span><h2>Walk Score API Key</h2></div>
        <div class="avdsr-card__body">
          <div class="avdsr-field">
            <label>Walk Score API Key</label>
            <input type="text" name="walk_score_api_key" value="<?php echo esc_attr($s['walk_score_api_key'] ?? ''); ?>" placeholder="Your Walk Score API key…" class="avdsr-input avdsr-input--wide">
            <p class="avdsr-help">Required for the <strong>[avdsr_walkscore]</strong> shortcode and Walk Score Elementor widget. Get a free key at <a href="https://www.walkscore.com/professional/api.php" target="_blank">walkscore.com/professional/api.php</a>.</p>
          </div>
          <?php if ( ! empty($s['walk_score_api_key']) ) : ?>
            <div class="avdsr-api-status avdsr-api-status--ok">✓ Walk Score API key is set</div>
          <?php else : ?>
            <div class="avdsr-api-status avdsr-api-status--warn">⚠ No Walk Score key — Walk Score widget will not load</div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Census API Key -->
      <div class="avdsr-card avdsr-card--full" style="margin-top:16px;">
        <div class="avdsr-card__head"><span class="avdsr-card__icon">📊</span><h2>Census API Key <span style="font-size:.75rem;font-weight:400;color:#aaa;">(Optional)</span></h2></div>
        <div class="avdsr-card__body">
          <div class="avdsr-field">
            <label>US Census Bureau API Key</label>
            <input type="text" name="census_api_key" value="<?php echo esc_attr($s['census_api_key'] ?? ''); ?>" placeholder="Your Census API key (optional)…" class="avdsr-input avdsr-input--wide">
            <p class="avdsr-help">Used by the <strong>[avdsr_demographics]</strong> shortcode. Leave blank to use the free demo key (30 req/hr limit). Get a free unlimited key at <a href="https://api.census.gov/data/key_signup.html" target="_blank">api.census.gov/data/key_signup.html</a>. US locations only.</p>
          </div>
          <?php if ( ! empty($s['census_api_key']) ) : ?>
            <div class="avdsr-api-status avdsr-api-status--ok">✓ Census API key is set</div>
          <?php else : ?>
            <div class="avdsr-api-status" style="background:#f0f8ff;border:1px solid #bcd;color:#356;padding:.5rem 1rem;border-radius:6px;font-size:.82rem;">ℹ Using free demo key (limited rate). Add a key above for production use.</div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Mapbox API Key (optional, for Map Guide widget) -->
      <div class="avdsr-card avdsr-card--full" style="margin-top:16px;">
        <div class="avdsr-card__head"><span class="avdsr-card__icon">🗺️</span><h2>Mapbox API Key <span style="font-size:.75rem;font-weight:400;color:#aaa;">(Optional)</span></h2></div>
        <div class="avdsr-card__body">
          <div class="avdsr-field">
            <label>Mapbox Access Token</label>
            <input type="text" name="mapbox_api_key" value="<?php echo esc_attr($s['mapbox_api_key'] ?? ''); ?>" placeholder="pk.eyJ1Ijo…" class="avdsr-input avdsr-input--wide">
            <p class="avdsr-help">Required only if you choose <strong>Mapbox</strong> as the map provider in the <strong>Map Guide</strong> widget. Get a free token at <a href="https://account.mapbox.com/access-tokens/" target="_blank">account.mapbox.com/access-tokens</a>.</p>
          </div>
          <?php if ( ! empty($s['mapbox_api_key']) ) : ?>
            <div class="avdsr-api-status avdsr-api-status--ok">✓ Mapbox token is set</div>
          <?php else : ?>
            <div class="avdsr-api-status" style="background:#f0f8ff;border:1px solid #bcd;color:#356;padding:.5rem 1rem;border-radius:6px;font-size:.82rem;">ℹ Not required — Map Guide can use Google Maps instead</div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Plugin Cache Management -->
      <div class="avdsr-card avdsr-card--full" style="margin-top:16px;">
        <div class="avdsr-card__head"><span class="avdsr-card__icon">🧹</span><h2>Plugin Cache</h2></div>
        <div class="avdsr-card__body">
          <p style="font-size:.85rem;color:#555;line-height:1.7;margin-bottom:14px;">
            Use this if a widget isn't displaying properly after an update — especially if you see a stuck loading spinner
            or stale styling. This will clear all plugin-level transients (cached API responses for schools, businesses,
            walk scores, demographics, map boundaries, POIs) and trigger any active third-party caching plugins
            (<em>LiteSpeed, WP Rocket, W3 Total Cache, Autoptimize, SG Optimizer, Cache Enabler, Breeze, WP Super Cache</em>)
            to flush their caches.
          </p>
          <button type="button" id="avdsr-purge-btn"
                  data-action="<?php echo esc_url( admin_url('admin-post.php') ); ?>"
                  data-nonce="<?php echo esc_attr( wp_create_nonce('avdsr_purge_cache') ); ?>"
                  style="background:#fff;border:1.5px solid #d94343;color:#d94343;padding:8px 22px;border-radius:6px;font-weight:600;font-size:.85rem;cursor:pointer;letter-spacing:.03em;">
            🧹 Purge Plugin Cache
          </button>
          <script>
          (function(){
            var btn = document.getElementById('avdsr-purge-btn');
            if (!btn) return;
            btn.addEventListener('click', function(){
              // Build a standalone form OUTSIDE the settings form to avoid nesting
              var f = document.createElement('form');
              f.method = 'post';
              f.action = btn.getAttribute('data-action');
              f.style.display = 'none';
              f.innerHTML = '<input type="hidden" name="action" value="avdsr_purge_cache">' +
                            '<input type="hidden" name="_wpnonce" value="' + btn.getAttribute('data-nonce') + '">';
              document.body.appendChild(f);
              f.submit();
            });
          })();
          </script>
          <p style="font-size:.75rem;color:#888;margin-top:10px;">
            <strong>Note:</strong> After this update, the plugin uses file-based cache busting — so future updates should
            apply automatically without needing this button. Use only as a safety net.
          </p>
        </div>
      </div>

      <!-- Map Guide Troubleshooting -->
      <div class="avdsr-card avdsr-card--full" style="margin-top:16px;">
        <div class="avdsr-card__head"><span class="avdsr-card__icon">🔍</span><h2>Map Guide — Troubleshooting</h2></div>
        <div class="avdsr-card__body">
          <p style="font-size:.85rem;color:#555;line-height:1.7;margin-bottom:12px;">
            If the Map Guide widget shows an empty / grey area where the map should appear, the most likely causes are listed below. The widget v1.2.2+ now shows diagnostic messages to logged-in admins explaining exactly which one is happening.
          </p>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
            <div style="background:#fff5f0;border:1px solid #ffd5c0;border-left:3px solid #d94343;border-radius:6px;padding:12px 14px;font-size:.78rem;color:#333;line-height:1.65;">
              <strong style="display:block;margin-bottom:4px;color:#c0392b;">🔑 API key referrer restriction</strong>
              The Google Maps API key blocks this domain. Go to Google Cloud Console → Credentials → edit the key → add this domain to <em>HTTP referrers</em>, or set Application Restrictions to <strong>None</strong> + use API Restrictions instead.
            </div>
            <div style="background:#fff5f0;border:1px solid #ffd5c0;border-left:3px solid #d94343;border-radius:6px;padding:12px 14px;font-size:.78rem;color:#333;line-height:1.65;">
              <strong style="display:block;margin-bottom:4px;color:#c0392b;">📡 Map APIs not enabled</strong>
              Three Google APIs must be enabled: <strong>Maps JavaScript API</strong>, <strong>Places API</strong>, <strong>Geocoding API</strong>. Enable each in Google Cloud Console → APIs &amp; Services → Library.
            </div>
            <div style="background:#fff5f0;border:1px solid #ffd5c0;border-left:3px solid #d94343;border-radius:6px;padding:12px 14px;font-size:.78rem;color:#333;line-height:1.65;">
              <strong style="display:block;margin-bottom:4px;color:#c0392b;">💳 Billing not enabled</strong>
              Google Maps requires an active billing account, even for free-tier usage. Go to Google Cloud Console → Billing and link an account.
            </div>
            <div style="background:#fff5f0;border:1px solid #ffd5c0;border-left:3px solid #d94343;border-radius:6px;padding:12px 14px;font-size:.78rem;color:#333;line-height:1.65;">
              <strong style="display:block;margin-bottom:4px;color:#c0392b;">🛡️ CSP or Ad-Blocker</strong>
              A Content Security Policy or browser ad-blocker (uBlock Origin, etc.) is blocking <code>maps.googleapis.com</code>. Check the browser console for "Refused to load" errors.
            </div>
          </div>

          <p style="font-size:.8rem;color:#555;line-height:1.6;margin-top:14px;padding:10px 14px;background:#eff8ff;border:1px solid #bcd;border-radius:6px;">
            <strong>How to diagnose:</strong> Visit the page with the Map Guide widget while logged in as admin. If the map fails, you'll see a detailed error message right in the map area. You can also press <strong>F12</strong> → <strong>Console</strong> tab to see technical errors prefixed with <code>[AVDSR Map Guide]</code>.
          </p>
        </div>
      </div>

      <!-- Shortcode reference -->
      <div class="avdsr-card avdsr-card--full" style="margin-top:16px;">
        <div class="avdsr-card__head"><span class="avdsr-card__icon">📋</span><h2>Shortcode Reference</h2></div>
        <div class="avdsr-card__body">

          <div style="padding:1rem 1.25rem;background:#f0f0ff;border:1px solid #c8c8ee;border-radius:10px;font-size:.82rem;color:#333;line-height:1.9;margin-bottom:10px;">
            <strong style="display:block;margin-bottom:.4rem;font-size:.84rem;color:#302EB7;">🏫 Schools In The Area</strong>
            <code style="background:#fff;border:1px solid #ddd;padding:.15rem .5rem;border-radius:4px;font-size:.78rem;display:inline-block;margin:.2rem 0;">[avdsr_schools location="Dearborn, MI" limit="8"]</code><br>
            <span style="color:#888;font-size:.76rem;">Requires Google Maps API key. Results cached 24h.</span>
          </div>

          <div style="padding:1rem 1.25rem;background:#f0fdf4;border:1px solid #b8e6c8;border-radius:10px;font-size:.82rem;color:#333;line-height:1.9;margin-bottom:10px;">
            <strong style="display:block;margin-bottom:.4rem;font-size:.84rem;color:#166534;">🎓 Educational Schools (K-12 only)</strong>
            <code style="background:#fff;border:1px solid #ddd;padding:.15rem .5rem;border-radius:4px;font-size:.78rem;display:inline-block;margin:.2rem 0;">[avdsr_edu_schools location="Westport, CT"]</code><br>
            <code style="background:#fff;border:1px solid #ddd;padding:.15rem .5rem;border-radius:4px;font-size:.78rem;display:inline-block;margin:.2rem 0;">[avdsr_edu_schools location="Westport, CT" layout="classic"]</code><br>
            <span style="color:#888;font-size:.76rem;">Public/Private × Elementary/Middle/High filter tabs. Excludes swim/dance/driving/music schools, universities, tutoring. Layouts: luxury, classic.</span>
          </div>

          <div style="padding:1rem 1.25rem;background:#fff5f0;border:1px solid #ffd5c0;border-radius:10px;font-size:.82rem;color:#333;line-height:1.9;margin-bottom:10px;">
            <strong style="display:block;margin-bottom:.4rem;font-size:.84rem;color:#c0392b;">🏛 Schools List (Luxury Style)</strong>
            <code style="background:#fff;border:1px solid #ddd;padding:.15rem .5rem;border-radius:4px;font-size:.78rem;display:inline-block;margin:.2rem 0;">[avdsr_schools_luxury location="Westport, CT" title="Schools in Westport, CT"]</code><br>
            <span style="color:#888;font-size:.76rem;">Pill-tab filter design. Requires Google Maps API key.</span>
          </div>

          <div style="padding:1rem 1.25rem;background:#f0fff4;border:1px solid #c0f0d0;border-radius:10px;font-size:.82rem;color:#333;line-height:1.9;margin-bottom:10px;">
            <strong style="display:block;margin-bottom:.4rem;font-size:.84rem;color:#166534;">🚶 Walk Score</strong>
            <code style="background:#fff;border:1px solid #ddd;padding:.15rem .5rem;border-radius:4px;font-size:.78rem;display:inline-block;margin:.2rem 0;">[avdsr_walkscore location="Norwalk, CT" title="Around Norwalk, CT"]</code><br>
            <span style="color:#888;font-size:.76rem;">Requires Walk Score API key. Results cached 7 days.</span>
          </div>

          <div style="padding:1rem 1.25rem;background:#fffbeb;border:1px solid #fcd34d;border-radius:10px;font-size:.82rem;color:#333;line-height:1.9;margin-bottom:10px;">
            <strong style="display:block;margin-bottom:.4rem;font-size:.84rem;color:#92400e;">📊 Demographics & Employment</strong>
            <code style="background:#fff;border:1px solid #ddd;padding:.15rem .5rem;border-radius:4px;font-size:.78rem;display:inline-block;margin:.2rem 0;">[avdsr_demographics location="Norwalk, CT"]</code><br>
            <span style="color:#888;font-size:.76rem;">US cities only. Uses Census ACS data. Cached 30 days.</span>
          </div>

          <div style="padding:1rem 1.25rem;background:#fff5f0;border:1px solid #ffd5c0;border-radius:10px;font-size:.82rem;color:#333;line-height:1.9;margin-bottom:10px;">
            <strong style="display:block;margin-bottom:.4rem;font-size:.84rem;color:#c0392b;">🍴 Around The Area (Business Slider)</strong>
            <code style="background:#fff;border:1px solid #ddd;padding:.15rem .5rem;border-radius:4px;font-size:.78rem;display:inline-block;margin:.2rem 0;">[avdsr_around location="Canton, MI" source="google"]</code><br>
            <span style="color:#888;font-size:.76rem;">Requires Google or Yelp API key. Cached 12h per category.</span>
          </div>

          <div style="padding:1rem 1.25rem;background:#eff8f6;border:1px solid #b8d8d0;border-radius:10px;font-size:.82rem;color:#333;line-height:1.9;">
            <strong style="display:block;margin-bottom:.4rem;font-size:.84rem;color:#0f6b5a;">🗺️ Map Guide (Area Boundary + POIs)</strong>
            <code style="background:#fff;border:1px solid #ddd;padding:.15rem .5rem;border-radius:4px;font-size:.78rem;display:inline-block;margin:.2rem 0;">[avdsr_map_guide location="Marin County, CA"]</code><br>
            <code style="background:#fff;border:1px solid #ddd;padding:.15rem .5rem;border-radius:4px;font-size:.78rem;display:inline-block;margin:.2rem 0;">[avdsr_map_guide location="Westport, CT" map_provider="mapbox" mapbox_style="light-v11"]</code><br>
            <span style="color:#888;font-size:.76rem;">5 toggleable POI categories (Hospitals, Schools, Parks, Transit, Supermarkets). Supports Google Maps and Mapbox. Cached 24h.</span>
          </div>

        </div>
      </div>
    </div>

    <!-- ════ TAB 2 — AROUND THE AREA STYLES ════════ -->
    <div class="avdsr-tab-panel avdsr-tab-panel--hidden" id="tab-around">

      <!-- Live Preview -->
      <div class="avdsr-card avdsr-card--full" style="margin-bottom:20px;">
        <div class="avdsr-card__head"><span class="avdsr-card__icon">👁️</span><h2>Live Preview</h2></div>
        <div class="avdsr-card__body" style="padding:0;overflow:hidden;border-radius:0 0 12px 12px;">
          <div id="avdsr-around-preview" style="background:<?php echo esc_attr($s['around_bg_color']); ?>;padding:32px 28px 24px;text-align:center;font-family:sans-serif;">
            <div id="avdsr-around-prev-title" style="font-family:'<?php echo esc_attr($s['around_title_font']); ?>',Georgia,serif;font-size:2rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:<?php echo esc_attr($s['around_text_color']); ?>;margin-bottom:8px;"><?php echo esc_html( $s['around_title_text'] ); ?></div>
            <div style="font-size:.85rem;color:<?php echo esc_attr($s['around_subtitle_color']); ?>;margin-bottom:20px;">Browse the top rated businesses this area has to offer!</div>
            <div style="display:flex;justify-content:center;gap:6px;margin-bottom:20px;flex-wrap:wrap;">
              <?php foreach(['🍴 DINE','🍸 DRINK','🛍️ SHOP','☕ PERK','💪 SWEAT'] as $ti => $tl): ?>
              <div style="padding:8px 14px;font-size:.65rem;font-weight:700;letter-spacing:.12em;color:<?php echo $ti===0 ? esc_attr($s['around_tab_active_color']) : esc_attr($s['around_tab_color']); ?>;border-bottom:<?php echo $ti===0 ? '2px solid '.esc_attr($s['around_tab_accent_color']) : 'none'; ?>;"><?php echo $tl; ?></div>
              <?php endforeach; ?>
            </div>
            <div style="display:flex;gap:8px;justify-content:center;">
              <?php for($ci=0;$ci<4;$ci++): ?>
              <div style="width:100px;height:130px;border-radius:6px;background:<?php echo esc_attr($s['around_card_bg']); ?>;position:relative;overflow:hidden;flex-shrink:0;">
                <div style="position:absolute;bottom:0;left:0;right:0;padding:8px 6px;background:linear-gradient(to top,rgba(0,0,0,.9),transparent);">
                  <div style="font-size:.55rem;font-weight:700;color:<?php echo esc_attr($s['around_card_name_color']); ?>;margin-bottom:3px;">SAMPLE BUSINESS</div>
                  <div style="display:flex;gap:2px;"><?php for($si=0;$si<5;$si++): ?><span style="font-size:.7rem;color:<?php echo esc_attr($s['around_star_color']); ?>;">★</span><?php endfor; ?></div>
                </div>
              </div>
              <?php endfor; ?>
              <div style="width:36px;height:36px;border-radius:50%;background:<?php echo esc_attr($s['around_nav_bg']); ?>;display:flex;align-items:center;justify-content:center;align-self:center;flex-shrink:0;font-size:1.2rem;color:<?php echo esc_attr($s['around_nav_color']); ?>;">›</div>
            </div>
          </div>
        </div>
      </div>

      <div class="avdsr-two-col">

        <div class="avdsr-card">
          <div class="avdsr-card__head"><span class="avdsr-card__icon">🎨</span><h2>Section Colors</h2></div>
          <div class="avdsr-card__body">
            <?php avdsr_color('around_bg_color',       'Background',     $s, 'Main section background'); ?>
            <?php avdsr_color('around_text_color',     'Title Color',    $s, 'Heading text color'); ?>
            <?php avdsr_color('around_subtitle_color', 'Subtitle Color', $s, 'Subtitle / description text'); ?>
          </div>
        </div>

        <div class="avdsr-card">
          <div class="avdsr-card__head"><span class="avdsr-card__icon">🗂️</span><h2>Category Tabs</h2></div>
          <div class="avdsr-card__body">
            <?php avdsr_color('around_tab_color',        'Inactive Tab',     $s, 'Color of unselected tabs'); ?>
            <?php avdsr_color('around_tab_active_color', 'Active Tab Label', $s, 'Selected tab label color'); ?>
            <?php avdsr_color('around_tab_accent_color', 'Active Underline', $s, 'Accent line + gold highlights'); ?>
          </div>
        </div>

        <div class="avdsr-card">
          <div class="avdsr-card__head"><span class="avdsr-card__icon">🃏</span><h2>Business Cards</h2></div>
          <div class="avdsr-card__body">
            <?php avdsr_color('around_card_bg',           'Card Background', $s, 'Background of photo cards'); ?>
            <?php avdsr_color('around_card_name_color',   'Business Name',   $s, 'Name text on each card'); ?>
            <?php avdsr_color('around_card_review_color', 'Review Count',    $s, 'Review count text color'); ?>
            <?php avdsr_color('around_star_color',        'Star Color',      $s, 'Rating star color'); ?>
          </div>
        </div>

        <div class="avdsr-card">
          <div class="avdsr-card__head"><span class="avdsr-card__icon">⬅️</span><h2>Navigation & Heading</h2></div>
          <div class="avdsr-card__body">
            <?php avdsr_color('around_nav_bg',    'Arrow Background', $s, 'Carousel prev/next button fill'); ?>
            <?php avdsr_color('around_nav_color', 'Arrow Icon Color', $s, 'Carousel arrow icon color'); ?>

            <div class="avdsr-field" style="margin-top:1rem;padding-top:1rem;border-top:1px solid #f0f0f0;">
              <label>Heading Text</label>
              <input type="text" name="around_title_text" id="around-title-text" value="<?php echo esc_attr($s['around_title_text']); ?>" placeholder="Around The Area" class="avdsr-input avdsr-input--wide">
              <p class="avdsr-help">Overrides the shortcode <code>title=""</code> attribute.</p>
            </div>

            <div class="avdsr-field">
              <label>Title Font</label>
              <select name="around_title_font" id="around-title-font" class="avdsr-input">
                <?php foreach( avdsr_fonts() as $font => $label ):
                  $sel = ( $s['around_title_font'] === $font ) ? ' selected' : '';
                ?>
                <option value="<?php echo esc_attr($font); ?>"<?php echo $sel; ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="avdsr-field">
              <label>Title Size</label>
              <div style="display:flex;align-items:center;gap:12px;">
                <input type="range" name="around_title_size" id="around-title-size" min="1.5" max="7" step="0.1" value="<?php echo esc_attr($s['around_title_size']); ?>" style="flex:1;accent-color:#302EB7;">
                <span id="around-title-size-val" style="min-width:40px;font-weight:700;font-size:.85rem;color:#302EB7;"><?php echo esc_html($s['around_title_size']); ?>rem</span>
              </div>
            </div>

            <div class="avdsr-font-preview" id="around-font-preview" style="font-family:'<?php echo esc_attr($s['around_title_font']); ?>',Georgia,serif;font-size:<?php echo esc_attr($s['around_title_size']); ?>rem;letter-spacing:.08em;text-transform:uppercase;line-height:1.1;overflow:hidden;"><?php echo esc_html($s['around_title_text']); ?></div>
          </div>
        </div>

      </div>
    </div>

    <div class="avdsr-save-bar">
      <button type="submit" class="avdsr-btn avdsr-btn--primary">💾 Save All Settings</button>
      <span class="avdsr-save-note">Changes apply immediately to all embeds.</span>
    </div>

  </form>

  <div class="avdsr-admin-footer">
    <span>AVD Schools and Reviews v1.3.1 &nbsp;&middot;&nbsp; Designed by <a href="https://agentviewdigital.com" target="_blank">Feroj Hossain</a> &mdash; <a href="https://agentviewdigital.com" target="_blank">Agent View Digital</a></span>
  </div>

</div>

<script>
document.querySelectorAll('.avdsr-tab').forEach(function(btn) {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.avdsr-tab').forEach(function(b) { b.classList.remove('avdsr-tab--active'); });
    document.querySelectorAll('.avdsr-tab-panel').forEach(function(p) { p.classList.add('avdsr-tab-panel--hidden'); });
    btn.classList.add('avdsr-tab--active');
    document.getElementById('tab-' + btn.dataset.tab).classList.remove('avdsr-tab-panel--hidden');
  });
});
document.getElementById('around-title-size') && document.getElementById('around-title-size').addEventListener('input', function() {
  document.getElementById('around-title-size-val').textContent = this.value + 'rem';
  var p = document.getElementById('around-font-preview');
  if (p) p.style.fontSize = this.value + 'rem';
});
document.getElementById('around-title-text') && document.getElementById('around-title-text').addEventListener('input', function() {
  var p = document.getElementById('around-font-preview');
  if (p) p.textContent = this.value;
  var t = document.getElementById('avdsr-around-prev-title');
  if (t) t.textContent = this.value;
});
</script>

<style>
.avdsr-tabs { display:flex;gap:.4rem;margin-bottom:1.5rem;flex-wrap:wrap;border-bottom:2px solid #e8e8f0;padding-bottom:.75rem; }
.avdsr-tab { padding:.5rem 1rem;border:1px solid #e0e0ee;border-radius:8px 8px 0 0;background:#f8f8fc;color:#666;font-size:.78rem;font-weight:600;cursor:pointer;transition:all .2s;position:relative;bottom:-2px; }
.avdsr-tab:hover { background:#efefff;color:#302EB7;border-color:#c0c0ee; }
.avdsr-tab--active { background:#fff;border-color:#302EB7;border-bottom-color:#fff;color:#302EB7;z-index:2; }
.avdsr-tab-panel--hidden { display:none !important; }
.avdsr-font-preview { margin-top:.6rem;padding:.65rem 1rem;background:#f0f0f8;border-radius:8px;font-size:1.35rem;font-weight:800;color:#0C0C30;line-height:1.2;border:1px solid #e0e0ee; }
</style>
