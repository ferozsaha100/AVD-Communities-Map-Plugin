<?php
/**
 * Template: Around The Area
 * Variables: $atts, $initial (businesses array), $first_cat, $dark_class, $source
 */
if ( ! defined( 'ABSPATH' ) ) exit;
$cats = AVDSR_Around_Shortcode::CATEGORIES;
?>
<section class="avdsr-around<?php echo esc_attr( $dark_class ); ?>">

  <div class="avdsr-around-header">
    <h2 class="avdsr-around-title"><?php echo esc_html( $atts['title'] ); ?></h2>
    <?php if ( $atts['subtitle'] ) : ?>
      <p class="avdsr-around-subtitle"><?php echo esc_html( $atts['subtitle'] ); ?></p>
    <?php endif; ?>
  </div>

  <div class="avdsr-around-tabs" role="tablist">
    <?php foreach ( $cats as $key => $cat ) : ?>
    <button class="avdsr-around-tab<?php echo $key === $first_cat ? ' avdsr-active' : ''; ?>"
            data-category="<?php echo esc_attr( $key ); ?>"
            role="tab"
            aria-selected="<?php echo $key === $first_cat ? 'true' : 'false'; ?>">
      <span class="avdsr-around-tab-icon"><?php echo $cat['icon']; ?></span>
      <span class="avdsr-around-tab-label"><?php echo esc_html( $cat['label'] ); ?></span>
    </button>
    <?php endforeach; ?>
  </div>

  <div class="avdsr-around-carousel-wrap">
    <button class="avdsr-around-nav avdsr-around-nav--prev" aria-label="Previous">&#8249;</button>

    <div class="avdsr-around-track-outer">
      <div class="avdsr-around-track" id="avdsr-around-track">

        <?php if ( ! empty( $initial ) ) :
          foreach ( $initial as $biz ) : ?>
        <div class="avdsr-around-card">
          <div class="avdsr-around-card-img<?php echo empty($biz['image']) ? ' avdsr-around-card-img--empty' : ''; ?>"
               <?php if ( $biz['image'] ) echo 'style="background-image:url(\'' . esc_url($biz['image']) . '\')"'; ?>></div>
          <div class="avdsr-around-card-save">♥ SAVE</div>
          <div class="avdsr-around-card-body">
            <div class="avdsr-around-card-name"><?php echo esc_html( strtoupper( $biz['name'] ) ); ?></div>
            <div class="avdsr-around-card-meta">
              <?php echo AVDSR_Around_Shortcode::star_html( $biz['rating'] ); ?>
              <span class="avdsr-around-card-reviews"><?php echo number_format( $biz['review_count'] ); ?> Reviews</span>
            </div>
            <div class="avdsr-around-card-badge">
              <?php if ( ($biz['source'] ?? $source) === 'yelp' ) : ?>
                <span class="avdsr-around-yelp-logo">yelp<span>*</span></span>
              <?php else : ?>
                <span class="avdsr-around-google-logo">G</span>
              <?php endif; ?>
            </div>
          </div>
          <?php if ( $biz['url'] ) : ?>
          <a class="avdsr-around-card-link"
             href="<?php echo esc_url( $biz['url'] ); ?>"
             target="_blank" rel="noopener"
             aria-label="View <?php echo esc_attr( $biz['name'] ); ?>"></a>
          <?php endif; ?>
        </div>
          <?php endforeach;
        else : ?>
          <div class="avdsr-around-empty">No results found. Try a different location name.</div>
        <?php endif; ?>

      </div>
    </div>

    <button class="avdsr-around-nav avdsr-around-nav--next" aria-label="Next">&#8250;</button>
  </div>

  <p class="avdsr-around-attribution">
    <?php if ( $source === 'yelp' ) : ?>
      Powered by <strong>Yelp</strong>
    <?php else : ?>
      Powered by <strong>Google Places</strong>
    <?php endif; ?>
  </p>

</section>
