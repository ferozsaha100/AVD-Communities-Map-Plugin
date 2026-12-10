<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="avdsr-ws-wrap">

  <?php if ( $atts['title'] ) : ?>
  <h2 class="avdsr-ws-title"><?php echo esc_html( $atts['title'] ); ?></h2>
  <?php endif; ?>

  <?php if ( $atts['subtitle'] ) : ?>
  <p class="avdsr-ws-subtitle"><?php echo esc_html( $atts['subtitle'] ); ?></p>
  <?php endif; ?>

  <div class="avdsr-ws-divider"></div>

  <div class="avdsr-ws-scores">

    <!-- Walk Score -->
    <div class="avdsr-ws-item">
      <div class="avdsr-ws-icon-wrap">
        <svg class="avdsr-ws-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="12" cy="4.5" r="1.5" fill="currentColor"/>
          <path d="M10 8.5l-2 3h2.5l1 5L9 20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M14 8.5l1.5 2.5-1.5 2 1 4 2 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M8 11.5h7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="avdsr-ws-circle-row">
      <div class="avdsr-ws-circle">
        <span class="avdsr-ws-num"><?php echo esc_html( $data['walk_score'] ); ?></span>
      </div>
      <div class="avdsr-ws-info">
        <div class="avdsr-ws-label"><?php echo esc_html( strtoupper( $data['walk_description'] ) ); ?></div>
        <div class="avdsr-ws-sub">
          WALKING SCORE
          <?php if ( $atts['show_link'] === '1' ) : ?>
          <a class="avdsr-ws-icon-link" href="<?php echo esc_url( $data['ws_link'] ); ?>" target="_blank" rel="noopener" aria-label="Walk Score details">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6.5" stroke="currentColor"/><path d="M5 7h4M7 5l2 2-2 2" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <?php endif; ?>
        </div>
      </div>
      </div><!-- /.avdsr-ws-circle-row -->
    </div>

    <div class="avdsr-ws-sep"></div>

    <!-- Bike Score -->
    <div class="avdsr-ws-item">
      <div class="avdsr-ws-icon-wrap">
        <svg class="avdsr-ws-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="6" cy="16" r="3" stroke="currentColor" stroke-width="1.5"/>
          <circle cx="18" cy="16" r="3" stroke="currentColor" stroke-width="1.5"/>
          <circle cx="16" cy="5" r="1" fill="currentColor"/>
          <path d="M6 16l4-7h4l4 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M14 9l-2 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="avdsr-ws-circle-row">
      <div class="avdsr-ws-circle">
        <span class="avdsr-ws-num"><?php echo esc_html( $data['bike_score'] ); ?></span>
      </div>
      <div class="avdsr-ws-info">
        <div class="avdsr-ws-label"><?php echo esc_html( strtoupper( $data['bike_description'] ) ); ?></div>
        <div class="avdsr-ws-sub">
          BIKE SCORE
          <?php if ( $atts['show_link'] === '1' ) : ?>
          <a class="avdsr-ws-icon-link" href="<?php echo esc_url( $data['ws_link'] ); ?>" target="_blank" rel="noopener" aria-label="Bike Score details">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6.5" stroke="currentColor"/><path d="M5 7h4M7 5l2 2-2 2" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <?php endif; ?>
        </div>
      </div>
      </div><!-- /.avdsr-ws-circle-row -->
    </div>

    <div class="avdsr-ws-sep"></div>

    <!-- Transit Score -->
    <div class="avdsr-ws-item">
      <div class="avdsr-ws-icon-wrap">
        <svg class="avdsr-ws-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="4" y="3" width="16" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/>
          <path d="M4 10h16" stroke="currentColor" stroke-width="1.5"/>
          <path d="M8 16l-2 4M16 16l2 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
          <circle cx="8" cy="13" r="1" fill="currentColor"/>
          <circle cx="16" cy="13" r="1" fill="currentColor"/>
        </svg>
      </div>
      <div class="avdsr-ws-circle-row">
      <div class="avdsr-ws-circle">
        <span class="avdsr-ws-num"><?php echo esc_html( $data['transit_score'] ); ?></span>
      </div>
      <div class="avdsr-ws-info">
        <div class="avdsr-ws-label"><?php echo esc_html( strtoupper( $data['transit_description'] ) ); ?></div>
        <div class="avdsr-ws-sub">
          TRANSIT SCORE
          <?php if ( $atts['show_link'] === '1' ) : ?>
          <a class="avdsr-ws-icon-link" href="<?php echo esc_url( $data['ws_link'] ); ?>" target="_blank" rel="noopener" aria-label="Transit Score details">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6.5" stroke="currentColor"/><path d="M5 7h4M7 5l2 2-2 2" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <?php endif; ?>
        </div>
      </div>
      </div><!-- /.avdsr-ws-circle-row -->
    </div>

  </div><!-- /.avdsr-ws-scores -->

  <div class="avdsr-ws-divider"></div>

  <?php if ( $atts['show_link'] === '1' ) : ?>
  <p class="avdsr-ws-attribution">
    Walk Score data provided by <a href="<?php echo esc_url( $data['ws_link'] ); ?>" target="_blank" rel="noopener">Walk Score®</a>.
  </p>
  <?php endif; ?>

</div>
