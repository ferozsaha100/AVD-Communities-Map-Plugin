<?php if ( ! defined( 'ABSPATH' ) ) exit;

$uid = 'avdsr-mg-' . uniqid();

// Encode boundary GeoJSON and POI data for JS
$config_json = wp_json_encode( $config );

// Category tab SVG icons — inline so they can be styled with currentColor
$icons = array(
    'hospital'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9"/><path d="M9 8v8M15 8v8M9 12h6"/></svg>',
    'school'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><path d="M22 10L12 4 2 10l10 6 10-6z"/><path d="M6 12v5c3.3 1.7 8.7 1.7 12 0v-5"/></svg>',
    'park'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><path d="M4 21h16"/><path d="M6 21v-7"/><path d="M18 21v-7"/><path d="M6 14h12"/><path d="M9 14V8l3-3 3 3v6"/><circle cx="12" cy="8.5" r=".5" fill="currentColor"/></svg>',
    'transit'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><rect x="4" y="3" width="16" height="14" rx="2"/><path d="M4 10h16"/><circle cx="8" cy="14" r="1" fill="currentColor"/><circle cx="16" cy="14" r="1" fill="currentColor"/><path d="M8 17l-2 4M16 17l2 4"/></svg>',
    'supermarket' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M3 4h2l2.5 12h11l1.5-8H6"/></svg>',
);
?>
<div class="avdsr-mg-wrap" id="<?php echo esc_attr( $uid ); ?>" data-config="<?php echo esc_attr( $config_json ); ?>">

  <div class="avdsr-mg-map" style="height:<?php echo esc_attr( $atts['height'] ); ?>"></div>

  <!-- Welcome banner (centered overlay) -->
  <div class="avdsr-mg-welcome" data-welcome>
    <div class="avdsr-mg-welcome-inner">
      <div class="avdsr-mg-welcome-eyebrow"><?php echo esc_html( $atts['welcome_text'] ); ?></div>
      <div class="avdsr-mg-welcome-name">
        <?php echo esc_html( $area_parts['line1'] ); ?><?php if ( $area_parts['line2'] ) : ?>, <?php echo esc_html( $area_parts['line2'] ); ?><?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Category tabs at bottom -->
  <div class="avdsr-mg-tabs">
    <?php foreach ( self::CATEGORIES as $slug => $cat ) : ?>
    <button
      class="avdsr-mg-tab"
      data-cat="<?php echo esc_attr( $slug ); ?>"
      data-color="<?php echo esc_attr( $cat['color'] ); ?>"
      type="button"
      title="<?php echo esc_attr( $cat['label'] ); ?>"
      aria-label="<?php echo esc_attr( $cat['label'] ); ?>"
      aria-pressed="false"
    >
      <span class="avdsr-mg-tab-icon"><?php echo $icons[ $slug ] ?? ''; // phpcs:ignore ?></span>
      <span class="avdsr-mg-tab-tip"><?php echo esc_html( $cat['label'] ); ?></span>
    </button>
    <?php endforeach; ?>
  </div>

  <!-- Loading indicator -->
  <div class="avdsr-mg-loading" data-loading>
    <div class="avdsr-mg-spinner"></div>
  </div>

</div>
