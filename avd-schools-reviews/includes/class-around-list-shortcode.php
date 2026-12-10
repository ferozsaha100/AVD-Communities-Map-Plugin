<?php
/**
 * Shortcode: [avdsr_around_list]
 * Luxury-list-style Around The Area — same data as [avdsr_around] but
 * displayed as a table with photo, name, address, category, reviews & rating.
 * Filter tabs: All + per-category. Show More / Less (default 8 visible).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_Around_List_Shortcode' ) ) {

class AVDSR_Around_List_Shortcode {

    // Category definitions (mirrors the carousel widget)
    const CATS = array(
        'all'   => array( 'label' => 'All',         'key' => '' ),
        'dine'  => array( 'label' => 'Restaurants', 'key' => 'dine' ),
        'shop'  => array( 'label' => 'Shopping',    'key' => 'shop' ),
        'sweat' => array( 'label' => 'Active',       'key' => 'sweat' ),
        'perk'  => array( 'label' => 'Beauty',       'key' => 'perk' ),
        'drink' => array( 'label' => 'Nightlife',    'key' => 'drink' ),
    );

    public static function init() {
        add_shortcode( 'avdsr_around_list', array( __CLASS__, 'render' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ) );
    }

    public static function maybe_enqueue() {
        if ( ! is_admin() ) self::enqueue_files();
    }

    public static function enqueue_files() {
        wp_enqueue_style(
            'avdsr-around-list',
            AVDSR_URL . 'public/css/around-list.css',
            array(),
            avdsr_asset_ver( 'public/css/around-list.css' )
        );
        wp_enqueue_script(
            'avdsr-around-list',
            AVDSR_URL . 'public/js/around-list.js',
            array(),
            avdsr_asset_ver( 'public/js/around-list.js' ),
            true
        );
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( array(
            'location'        => '',
            'title'           => '',
            'description'     => '',
            'source'          => 'auto',
            'limit'           => 20,
            'default_visible' => 8,
            'show_distance'   => '1',
            'show_image'      => '1',
        ), $atts, 'avdsr_around_list' );

        if ( empty( $atts['location'] ) ) {
            return '<div class="avdsr-al-error">⚠ Add a location: <code>[avdsr_around_list location="Westport, CT"]</code></div>';
        }

        // Resolve source using the existing Around shortcode logic
        $source = AVDSR_Around_Shortcode::resolve_source_public( $atts['source'] );
        if ( ! $source ) {
            return '<div class="avdsr-al-error">⚠ No API key set. Add a Google Maps or Yelp API key in <strong>Appearance → AVD Schools &amp; Reviews → API Keys</strong>.</div>';
        }

        self::enqueue_files();

        $limit = (int) $atts['limit'];

        // Fetch all categories
        $all_items  = array();
        $cat_groups = array();

        foreach ( self::CATS as $cat_key => $cat ) {
            if ( $cat_key === 'all' ) continue;

            $cat_data = AVDSR_Around_Shortcode::CATEGORIES[ $cat['key'] ] ?? null;
            if ( ! $cat_data ) continue;

            $items = AVDSR_Around_Shortcode::fetch_businesses(
                $atts['location'], $cat['key'], $cat_data, $limit, $source
            );

            if ( ! empty( $items ) ) {
                foreach ( $items as &$item ) {
                    $item['_cat_key']   = $cat_key;
                    $item['_cat_label'] = $cat['label'];
                }
                unset( $item );
                $cat_groups[ $cat_key ] = $items;
                $all_items = array_merge( $all_items, $items );
            }
        }

        if ( empty( $all_items ) ) {
            return '<div class="avdsr-al-error">No businesses found for "<strong>' . esc_html( $atts['location'] ) . '</strong>".</div>';
        }

        // Deduplicate All list by business ID
        $seen      = array();
        $all_dedup = array();
        foreach ( $all_items as $item ) {
            $id = $item['id'];
            if ( ! isset( $seen[ $id ] ) ) {
                $seen[ $id ]  = true;
                $all_dedup[]  = $item;
            }
        }

        // Only include category tabs that have results
        $tabs = array( 'all' => array( 'label' => 'All', 'items' => $all_dedup ) );
        foreach ( self::CATS as $cat_key => $cat ) {
            if ( $cat_key === 'all' ) continue;
            if ( ! empty( $cat_groups[ $cat_key ] ) ) {
                $tabs[ $cat_key ] = array( 'label' => $cat['label'], 'items' => $cat_groups[ $cat_key ] );
            }
        }

        $default_visible = (int) $atts['default_visible'];

        ob_start();
        include AVDSR_PATH . 'templates/around-list.php';
        return ob_get_clean();
    }
}

} // end class_exists
