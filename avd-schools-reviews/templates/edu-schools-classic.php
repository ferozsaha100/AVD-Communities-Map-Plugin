<?php
/**
 * Template: Educational Schools — Classic layout
 * Reuses .avdsr-sch-* styles from schools.css but with the 7-way
 * public/private × grade filter instead of the original dropdown.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="avdsr-sch-wrap avdsr-edu-classic">

  <div class="avdsr-sch-header">
    <div class="avdsr-sch-header-text">
      <?php if ( $atts['title'] ) : ?>
      <h2 class="avdsr-sch-heading"><?php echo esc_html( $atts['title'] ); ?></h2>
      <?php endif; ?>
      <?php if ( $atts['subtitle'] ) : ?>
        <p class="avdsr-sch-subheading"><?php echo esc_html( $atts['subtitle'] ); ?></p>
      <?php endif; ?>
    </div>
    <div class="avdsr-sch-filter">
      <button class="avdsr-sch-filter-btn" type="button">
        <span class="avdsr-sch-filter-label">ALL SCHOOLS</span>
        <span class="avdsr-sch-arrow">&#8964;</span>
      </button>
      <div class="avdsr-sch-dropdown">
        <?php foreach ( $tabs as $key => $tab ) : ?>
        <div class="avdsr-sch-dropdown-item<?php echo $key === 'all' ? ' avdsr-sch-dropdown-item--top-rated' : ''; ?>"
             data-filter="<?php echo esc_attr( $key ); ?>">
          <?php echo esc_html( $tab['label'] ); ?> (<?php echo (int) $tab['count']; ?>)
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="avdsr-sch-list">
    <?php foreach ( $data['all'] as $school ) :
      $stars = AVDSR_Schools_Shortcode::star_html( $school['rating'] );
      // Data-filter carries the specific bucket for exact filtering
      $filter_val = $school['filter_key'] === 'all_only' ? 'all' : $school['filter_key'];
    ?>
    <div class="avdsr-sch-row"
         data-place-id="<?php echo esc_attr( $school['place_id'] ); ?>"
         data-filter="<?php echo esc_attr( $filter_val ); ?>"
         data-name="<?php echo esc_attr( $school['name'] ); ?>"
         data-address="<?php echo esc_attr( $school['address'] ); ?>"
         data-lat="<?php echo esc_attr( $school['lat'] ?? '' ); ?>"
         data-lng="<?php echo esc_attr( $school['lng'] ?? '' ); ?>"
         data-rating="<?php echo esc_attr( $school['rating'] ); ?>">
      <div class="avdsr-sch-name"><?php echo esc_html( $school['name'] ); ?></div>
      <div class="avdsr-sch-meta">
        <span class="avdsr-sch-phone">—</span>
        <span class="avdsr-sch-type"><?php echo esc_html( $school['sector_label'] ); ?></span>
        <span class="avdsr-sch-grade"><?php echo esc_html( $school['grade_label'] ); ?></span>
        <span class="avdsr-sch-stars"><?php echo $stars; // phpcs:ignore ?></span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

</div>
