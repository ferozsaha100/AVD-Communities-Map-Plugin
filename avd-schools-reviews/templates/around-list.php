<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="avdsr-al-wrap">

  <?php if ( $atts['title'] ) : ?>
  <h2 class="avdsr-al-title"><?php echo esc_html( $atts['title'] ); ?></h2>
  <?php endif; ?>

  <?php if ( $atts['description'] ) : ?>
  <p class="avdsr-al-description"><?php echo esc_html( $atts['description'] ); ?></p>
  <?php endif; ?>

  <!-- Filter tabs -->
  <div class="avdsr-al-tabs" role="tablist">
    <?php $first = true; foreach ( $tabs as $key => $tab ) : ?>
    <button
      class="avdsr-al-tab<?php echo $first ? ' avdsr-al-tab--active' : ''; ?>"
      data-cat="<?php echo esc_attr( $key ); ?>"
      role="tab"
      aria-selected="<?php echo $first ? 'true' : 'false'; ?>"
      type="button"
    ><?php echo esc_html( $tab['label'] ); ?></button>
    <?php $first = false; endforeach; ?>
  </div>

  <!-- Table header -->
  <div class="avdsr-al-table-head">
    <div class="avdsr-al-col-img"></div>
    <div class="avdsr-al-col-name">NAME</div>
    <div class="avdsr-al-col-cat">CATEGORY</div>
    <?php if ( $atts['show_distance'] === '1' ) : ?>
    <div class="avdsr-al-col-dist">DISTANCE</div>
    <?php endif; ?>
    <div class="avdsr-al-col-reviews">REVIEWS</div>
    <div class="avdsr-al-col-rating">
      RATINGS BY
      <?php if ( $source === 'yelp' ) : ?>
      <svg class="avdsr-al-yelp-logo" viewBox="0 0 48 48" width="28" height="28" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="48" height="48" rx="8" fill="#D32323"/>
        <path d="M20.5 28.5l-6.5 2 6.5 9 2-3.5-2-7.5zm7.5-1.5l7 3.5-1 4-6-7.5zm-8-6l-6.5-4 2-3.5 6.5 7.5H20zm8-3l6.5-3.5-1-3.5-6 7h.5zm-2 5h7.5l-1.5 4-6-4z" fill="white"/>
      </svg>
      <?php else : ?>
      <svg class="avdsr-al-google-logo" viewBox="0 0 24 24" width="18" height="18" xmlns="http://www.w3.org/2000/svg">
        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
      </svg>
      <?php endif; ?>
    </div>
  </div>

  <!-- Panels — one per tab -->
  <?php foreach ( $tabs as $key => $tab ) : ?>
  <div
    class="avdsr-al-panel<?php echo ( $key === 'all' ) ? ' avdsr-al-panel--active' : ''; ?>"
    data-panel="<?php echo esc_attr( $key ); ?>"
    data-default="<?php echo esc_attr( $default_visible ); ?>"
    role="tabpanel"
  >
    <?php foreach ( $tab['items'] as $idx => $biz ) :
      $hidden_cls = $idx >= $default_visible ? ' avdsr-al-row--hidden' : '';
      $cat_label  = $biz['_cat_label'] ?? '';
    ?>
    <div class="avdsr-al-row<?php echo $hidden_cls; ?>">

      <!-- Photo -->
      <div class="avdsr-al-col-img">
        <?php if ( $atts['show_image'] === '1' && ! empty( $biz['image'] ) ) : ?>
        <div class="avdsr-al-img" style="background-image:url('<?php echo esc_url( $biz['image'] ); ?>')"></div>
        <?php else : ?>
        <div class="avdsr-al-img avdsr-al-img--placeholder">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke="#ccc" stroke-width="1.5"/></svg>
        </div>
        <?php endif; ?>
      </div>

      <!-- Name & address -->
      <div class="avdsr-al-col-name">
        <a class="avdsr-al-name" href="<?php echo esc_url( $biz['url'] ); ?>" target="_blank" rel="noopener">
          <?php echo esc_html( $biz['name'] ); ?>
          <svg class="avdsr-al-arrow" width="11" height="11" viewBox="0 0 12 12" fill="none">
            <path d="M2 10L10 2M10 2H4M10 2v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <?php if ( $biz['address'] ) : ?>
        <span class="avdsr-al-address"><?php echo esc_html( $biz['address'] ); ?></span>
        <?php endif; ?>
      </div>

      <!-- Category badge -->
      <div class="avdsr-al-col-cat">
        <span class="avdsr-al-badge"><?php echo esc_html( strtoupper( $cat_label ) ); ?></span>
      </div>

      <!-- Distance (placeholder — Walk Score API has this; Google/Yelp don't directly) -->
      <?php if ( $atts['show_distance'] === '1' ) : ?>
      <div class="avdsr-al-col-dist avdsr-al-distance">—</div>
      <?php endif; ?>

      <!-- Review count -->
      <div class="avdsr-al-col-reviews">
        <?php echo $biz['review_count'] > 0
            ? esc_html( number_format( $biz['review_count'] ) ) . ' reviews'
            : '—'; ?>
      </div>

      <!-- Star rating -->
      <div class="avdsr-al-col-rating">
        <?php if ( $biz['rating'] > 0 ) : ?>
        <span class="avdsr-al-stars">
          <?php for ( $i = 1; $i <= 5; $i++ ) :
            $cls = $i <= floor( $biz['rating'] ) ? 'full'
                 : ( $i == ceil( $biz['rating'] ) && $biz['rating'] != floor( $biz['rating'] ) ? 'half' : '' );
          ?>
          <svg class="avdsr-al-star<?php echo $cls ? ' avdsr-al-star--' . $cls : ''; ?>" width="14" height="14" viewBox="0 0 14 14" fill="none">
            <path d="M7 1l1.8 3.6 4 .6-2.9 2.8.7 4L7 10.1 3.4 12l.7-4L1.2 5.2l4-.6z" stroke="currentColor" stroke-width="1" stroke-linejoin="round"/>
          </svg>
          <?php endfor; ?>
        </span>
        <span class="avdsr-al-rating-val"><?php echo number_format( $biz['rating'], 1 ); ?>/5</span>
        <?php else : ?>
        <span class="avdsr-al-no-rating">—</span>
        <?php endif; ?>
      </div>

    </div><!-- /.avdsr-al-row -->
    <?php endforeach; ?>

    <!-- Show More / Less -->
    <?php if ( count( $tab['items'] ) > $default_visible ) : ?>
    <div class="avdsr-al-footer">
      <button class="avdsr-al-showmore" type="button">SHOW MORE</button>
    </div>
    <?php endif; ?>

  </div><!-- /.avdsr-al-panel -->
  <?php endforeach; ?>

</div><!-- /.avdsr-al-wrap -->
