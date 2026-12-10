<?php
/**
 * Template: Schools Section
 * NOTE: Overlay/popup are NOT here — they are injected via wp_footer hook
 * in the shortcode class to avoid conflicts with Elementor editor.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="avdsr-sch-wrap">

  <div class="avdsr-sch-header">
    <div class="avdsr-sch-header-text">
      <h2 class="avdsr-sch-heading"><?php echo esc_html( $atts['title'] ); ?></h2>
      <?php if ( $atts['subtitle'] ) : ?>
        <p class="avdsr-sch-subheading"><?php echo esc_html( $atts['subtitle'] ); ?></p>
      <?php endif; ?>
    </div>
    <div class="avdsr-sch-filter">
      <button class="avdsr-sch-filter-btn" type="button">
        <span class="avdsr-sch-filter-label">TOP RATED</span>
        <span class="avdsr-sch-arrow">&#8964;</span>
      </button>
      <div class="avdsr-sch-dropdown">
        <div class="avdsr-sch-dropdown-item avdsr-sch-dropdown-item--top-rated" data-filter="all">Top Rated</div>
        <div class="avdsr-sch-dropdown-item" data-filter="preschool">Preschool</div>
        <div class="avdsr-sch-dropdown-item" data-filter="elementary">Elementary School</div>
        <div class="avdsr-sch-dropdown-item" data-filter="middle">Middle School</div>
        <div class="avdsr-sch-dropdown-item" data-filter="high">High School</div>
      </div>
    </div>
  </div>

  <div class="avdsr-sch-list">
    <?php foreach ( $schools as $school ) :
      $grade      = AVDSR_Schools_Shortcode::grade_range( $school['name'], $school['types'] );
      $type       = AVDSR_Schools_Shortcode::school_type( $school['types'] );
      $filter_cat = AVDSR_Schools_Shortcode::grade_filter( $school['name'], $school['types'] );
      $stars      = AVDSR_Schools_Shortcode::star_html( $school['rating'] );
    ?>
    <div class="avdsr-sch-row"
         data-place-id="<?php echo esc_attr( $school['place_id'] ); ?>"
         data-filter="<?php echo esc_attr( $filter_cat ); ?>"
         data-name="<?php echo esc_attr( $school['name'] ); ?>"
         data-address="<?php echo esc_attr( $school['address'] ); ?>"
         data-lat="<?php echo esc_attr( $school['lat'] ); ?>"
         data-lng="<?php echo esc_attr( $school['lng'] ); ?>"
         data-rating="<?php echo esc_attr( $school['rating'] ); ?>">
      <div class="avdsr-sch-name"><?php echo esc_html( $school['name'] ); ?></div>
      <div class="avdsr-sch-meta">
        <span class="avdsr-sch-phone">—</span>
        <span class="avdsr-sch-type"><?php echo esc_html( $type ); ?></span>
        <span class="avdsr-sch-grade"><?php echo esc_html( $grade ); ?></span>
        <span class="avdsr-sch-stars"><?php echo $stars; ?></span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

</div>
