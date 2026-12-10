<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="avdsr-sl-wrap avdsr-edu-wrap">

  <?php if ( $atts['title'] ) : ?>
  <h2 class="avdsr-sl-title"><?php echo esc_html( $atts['title'] ); ?></h2>
  <?php endif; ?>

  <!-- Filter tabs -->
  <div class="avdsr-sl-tabs avdsr-edu-tabs" role="tablist">
    <?php $first = true; foreach ( $tabs as $key => $tab ) : ?>
    <button
      class="avdsr-sl-tab<?php echo $first ? ' avdsr-sl-tab--active' : ''; ?>"
      data-cat="<?php echo esc_attr( $key ); ?>"
      role="tab"
      aria-selected="<?php echo $first ? 'true' : 'false'; ?>"
      type="button"
    ><?php echo esc_html( $tab['label'] ); ?> (<?php echo (int) $tab['count']; ?>)</button>
    <?php $first = false; endforeach; ?>
  </div>

  <?php if ( $description ) : ?>
  <div class="avdsr-sl-description">
    <p><?php echo esc_html( $description ); ?></p>
    <?php if ( $atts['attribution'] ) : ?>
    <p class="avdsr-sl-attr"><?php echo esc_html( $atts['attribution'] ); ?></p>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <!-- Table header -->
  <div class="avdsr-sl-table-head">
    <div class="avdsr-sl-col-icon"></div>
    <div class="avdsr-sl-col-name">NAME</div>
    <div class="avdsr-sl-col-cat">TYPE</div>
    <div class="avdsr-sl-col-grades">GRADES</div>
    <div class="avdsr-sl-col-rating">SCHOOL RATING</div>
  </div>

  <!-- One panel per tab -->
  <?php foreach ( $tabs as $key => $tab ) : ?>
  <div
    class="avdsr-sl-panel<?php echo ( $key === 'all' ) ? ' avdsr-sl-panel--active' : ''; ?>"
    data-panel="<?php echo esc_attr( $key ); ?>"
    data-default="<?php echo esc_attr( $default_visible ); ?>"
    role="tabpanel"
  >
    <?php foreach ( $tab['items'] as $idx => $school ) :
      $maps_url = 'https://www.google.com/maps/search/?api=1&query=' . urlencode( $school['name'] ) . '&query_place_id=' . urlencode( $school['place_id'] );
      $hidden   = $idx >= $default_visible ? ' avdsr-sl-row--hidden' : '';
    ?>
    <div class="avdsr-sl-row<?php echo $hidden; ?>">
      <div class="avdsr-sl-col-icon">
        <span class="avdsr-sl-icon" aria-hidden="true">🏛</span>
      </div>
      <div class="avdsr-sl-col-name">
        <a class="avdsr-sl-name" href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener">
          <?php echo esc_html( $school['name'] ); ?>
          <svg class="avdsr-sl-arrow" width="12" height="12" viewBox="0 0 12 12" fill="none">
            <path d="M2 10L10 2M10 2H4M10 2v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <span class="avdsr-sl-address"><?php echo esc_html( $school['address'] ); ?></span>
      </div>
      <div class="avdsr-sl-col-cat">
        <span class="avdsr-sl-badge avdsr-edu-badge avdsr-edu-badge--<?php echo esc_attr( $school['sector'] ); ?>">
          <?php echo esc_html( strtoupper( $school['type_label'] ) ); ?>
        </span>
      </div>
      <div class="avdsr-sl-col-grades"><?php echo esc_html( $school['grade_label'] ); ?></div>
      <div class="avdsr-sl-col-rating">
        <?php if ( ! empty( $school['rating'] ) ) : ?>
          <span class="avdsr-sl-stars">
            <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
              <svg class="avdsr-sl-star<?php echo $i <= round( $school['rating'] ) ? ' avdsr-sl-star--full' : ''; ?>" width="14" height="14" viewBox="0 0 14 14" fill="none">
                <path d="M7 1l1.8 3.6 4 .6-2.9 2.8.7 4L7 10.1 3.4 12l.7-4L1.2 5.2l4-.6z" stroke="currentColor" stroke-width="1" stroke-linejoin="round"/>
              </svg>
            <?php endfor; ?>
          </span>
          <span class="avdsr-sl-rating-val"><?php echo number_format( $school['rating'], 1 ); ?>/5</span>
        <?php else : ?>
          <span class="avdsr-sl-no-rating">—</span>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <?php if ( count( $tab['items'] ) > $default_visible ) : ?>
    <div class="avdsr-sl-footer">
      <button class="avdsr-sl-showmore" type="button">SHOW MORE</button>
    </div>
    <?php endif; ?>

  </div>
  <?php endforeach; ?>

</div>
