<?php
/**
 * Shortcode: [avdsr_schools_luxury]
 * Luxury-presence-style school list with pill filter tabs and address rows.
 * Reuses the same Google Places data as [avdsr_schools].
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_Schools_Luxury_Shortcode' ) ) {

class AVDSR_Schools_Luxury_Shortcode {

    public static function init() {
        add_shortcode( 'avdsr_schools_luxury', array( __CLASS__, 'render' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ) );
    }

    public static function maybe_enqueue() {
        if ( ! is_admin() ) self::enqueue_files();
    }

    public static function enqueue_files() {
        wp_enqueue_style(
            'avdsr-schools-luxury',
            AVDSR_URL . 'public/css/schools-luxury.css',
            array(),
            avdsr_asset_ver( 'public/css/schools-luxury.css' )
        );
        wp_enqueue_script(
            'avdsr-schools-luxury',
            AVDSR_URL . 'public/js/schools-luxury.js',
            array(),
            avdsr_asset_ver( 'public/js/schools-luxury.js' ),
            true
        );
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( array(
            'location'        => '',
            'limit'           => 12,
            'default_visible' => 8,
            'title'           => '',
            'description'     => 'The following schools are within or nearby {location}. The rating and statistics can serve as a starting point to make baseline comparisons on the right schools for your family.',
            'attribution'     => 'Data provided by Google Places.',
        ), $atts, 'avdsr_schools_luxury' );

        if ( empty( $atts['location'] ) ) {
            return '<div class="avdsr-sl-error">⚠ Add a location: <code>[avdsr_schools_luxury location="Westport, CT"]</code></div>';
        }

        $api_key = AVDSR_Settings::get( 'api_key' );
        if ( empty( $api_key ) ) {
            return '<div class="avdsr-sl-error">⚠ Google API key not set.</div>';
        }

        self::enqueue_files();

        // Reuse the existing schools data fetch
        $schools = AVDSR_Schools_Shortcode::get_schools( $atts['location'], (int) $atts['limit'], $api_key );

        if ( empty( $schools ) ) {
            return '<div class="avdsr-sl-error">No schools found for "<strong>' . esc_html( $atts['location'] ) . '</strong>".</div>';
        }

        // Build category counts
        $cats = array(
            'all'         => array( 'label' => 'All Schools',        'count' => 0, 'items' => array() ),
            'elementary'  => array( 'label' => 'Elementary Schools', 'count' => 0, 'items' => array() ),
            'middle'      => array( 'label' => 'Middle Schools',     'count' => 0, 'items' => array() ),
            'high'        => array( 'label' => 'High Schools',       'count' => 0, 'items' => array() ),
            'other'       => array( 'label' => 'Mixed Schools',      'count' => 0, 'items' => array() ),
        );

        foreach ( $schools as &$school ) {
            $filter = AVDSR_Schools_Shortcode::grade_filter( $school['name'], $school['types'] );
            // Map filter → category bucket
            $bucket = in_array( $filter, array( 'preschool', 'elementary' ) ) ? 'elementary'
                    : ( $filter === 'middle' ? 'middle'
                    : ( $filter === 'high'   ? 'high'
                    : 'other' ) );

            $school['filter_cat'] = $bucket;
            $school['grade']      = AVDSR_Schools_Shortcode::grade_range( $school['name'], $school['types'] );
            $school['type_label'] = AVDSR_Schools_Shortcode::school_type( $school['types'] );

            $cats['all']['items'][]      = $school;
            $cats['all']['count']++;
            $cats[ $bucket ]['items'][]  = $school;
            $cats[ $bucket ]['count']++;
        }
        unset( $school );

        // Only show tabs that have results, always include All
        $tabs = array( 'all' => $cats['all'] );
        foreach ( array( 'elementary', 'middle', 'high', 'other' ) as $k ) {
            if ( $cats[ $k ]['count'] > 0 ) $tabs[ $k ] = $cats[ $k ];
        }

        $description = str_replace( '{location}', $atts['location'], $atts['description'] );

        ob_start();
        include AVDSR_PATH . 'templates/schools-luxury.php';
        return ob_get_clean();
    }
}

} // end class_exists
