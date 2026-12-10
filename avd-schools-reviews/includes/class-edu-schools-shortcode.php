<?php
/**
 * Shortcode: [avdsr_edu_schools]
 * K-12 academic schools only (public + private elementary/middle/high).
 * Filters out non-academic schools (swim/dance/driving/music/university/etc).
 * Two layouts: 'classic' (rows) and 'luxury' (pill-tab table).
 * Filter tabs: All + Public/Private × Elementary/Middle/High.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_Edu_Schools_Shortcode' ) ) {

class AVDSR_Edu_Schools_Shortcode {

    public static function init() {
        add_shortcode( 'avdsr_edu_schools', array( __CLASS__, 'render' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ) );
    }

    public static function maybe_enqueue() {
        if ( ! is_admin() ) self::enqueue_files();
    }

    public static function enqueue_files() {
        // Reuse both existing layouts' styles + a small dedicated stylesheet
        wp_enqueue_style( 'avdsr-schools',        AVDSR_URL . 'public/css/schools.css',        array(), avdsr_asset_ver( 'public/css/schools.css' ) );
        wp_enqueue_style( 'avdsr-schools-luxury', AVDSR_URL . 'public/css/schools-luxury.css', array(), avdsr_asset_ver( 'public/css/schools-luxury.css' ) );
        wp_enqueue_style( 'avdsr-edu-schools',    AVDSR_URL . 'public/css/edu-schools.css',    array( 'avdsr-schools-luxury' ), avdsr_asset_ver( 'public/css/edu-schools.css' ) );
        wp_enqueue_script('avdsr-edu-schools',    AVDSR_URL . 'public/js/edu-schools.js',      array(), avdsr_asset_ver( 'public/js/edu-schools.js' ), true );
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( array(
            'location'        => '',
            'layout'          => 'luxury',      // luxury | classic
            'limit'           => 60,            // fetch pool (before filtering)
            'default_visible' => 8,
            'title'           => '',
            'subtitle'        => 'Browse local public and private K-12 schools, with ratings and details.',
            'description'     => 'The following K-12 schools are within or nearby {location}. Ratings and details can serve as a starting point when comparing schools for your family.',
            'attribution'     => 'Data provided by Google Places.',
            'use_nces'        => '1',           // cross-check ambiguous sector with NCES
            'ambiguous'       => 'public',      // public | all_only | exclude
        ), $atts, 'avdsr_edu_schools' );

        if ( empty( $atts['location'] ) ) {
            return '<div class="avdsr-edu-error">⚠ Add a location: <code>[avdsr_edu_schools location="Westport, CT"]</code></div>';
        }

        $api_key = AVDSR_Settings::get( 'api_key' );
        if ( empty( $api_key ) ) {
            return '<div class="avdsr-edu-error">⚠ Google Maps API key not set.</div>';
        }

        self::enqueue_files();

        // Fetch classified + bucketed schools (cached)
        $data = self::get_classified_schools(
            $atts['location'],
            (int) $atts['limit'],
            $api_key,
            $atts['use_nces'] === '1',
            $atts['ambiguous']
        );

        if ( empty( $data['all'] ) ) {
            return '<div class="avdsr-edu-error">No K-12 schools found for "<strong>' . esc_html( $atts['location'] ) . '</strong>". Try a broader location.</div>';
        }

        // Build tabs — only include categories that have results, always keep All
        $cat_defs = AVDSR_School_Classifier::filter_categories();
        $tabs = array();
        foreach ( $cat_defs as $slug => $label ) {
            if ( $slug === 'all' ) {
                $tabs['all'] = array( 'label' => $label, 'items' => $data['all'], 'count' => count( $data['all'] ) );
            } elseif ( ! empty( $data['buckets'][ $slug ] ) ) {
                $tabs[ $slug ] = array( 'label' => $label, 'items' => $data['buckets'][ $slug ], 'count' => count( $data['buckets'][ $slug ] ) );
            }
        }

        $description     = str_replace( '{location}', $atts['location'], $atts['description'] );
        $default_visible = (int) $atts['default_visible'];
        $layout          = ( $atts['layout'] === 'classic' ) ? 'classic' : 'luxury';

        ob_start();
        if ( $layout === 'classic' ) {
            include AVDSR_PATH . 'templates/edu-schools-classic.php';
        } else {
            include AVDSR_PATH . 'templates/edu-schools-luxury.php';
        }
        return ob_get_clean();
    }

    /**
     * Fetch schools, classify each, bucket by filter category. Cached 24h.
     */
    public static function get_classified_schools( $location, $limit, $api_key, $use_nces, $ambiguous ) {
        $cache_key = 'avdsr_edu_' . md5( $location . $limit . ( $use_nces ? '1' : '0' ) . $ambiguous );
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        // Reuse the existing multi-page school fetcher for a larger pool
        $raw = self::fetch_school_pool( $location, $limit, $api_key );

        $all     = array();
        $buckets = array();

        foreach ( $raw as $school ) {
            $classified = AVDSR_School_Classifier::classify( $school, $use_nces, $ambiguous );
            if ( $classified === null ) continue; // excluded (non-K12)

            $all[] = $classified;

            $key = $classified['filter_key'];
            if ( $key !== 'all_only' ) {
                if ( ! isset( $buckets[ $key ] ) ) $buckets[ $key ] = array();
                $buckets[ $key ][] = $classified;
            }
        }

        // Sort each list by rating desc then name
        $sorter = function( $a, $b ) {
            $ra = $a['rating'] ?? 0; $rb = $b['rating'] ?? 0;
            if ( $ra != $rb ) return $rb <=> $ra;
            return strcmp( $a['name'] ?? '', $b['name'] ?? '' );
        };
        usort( $all, $sorter );
        foreach ( $buckets as &$b ) usort( $b, $sorter );
        unset( $b );

        $result = array( 'all' => $all, 'buckets' => $buckets );
        set_transient( $cache_key, $result, DAY_IN_SECONDS );
        return $result;
    }

    /**
     * Fetch a larger pool of schools than the standard widget by paginating
     * Google Places Nearby Search (up to 3 pages / 60 results).
     */
    private static function fetch_school_pool( $location, $limit, $api_key ) {
        // Geocode
        $geo_url = 'https://maps.googleapis.com/maps/api/geocode/json?' . http_build_query( array(
            'address' => $location,
            'key'     => $api_key,
        ) );
        $geo = wp_remote_get( $geo_url, self::google_args() );
        if ( is_wp_error( $geo ) ) return array();
        $gd = json_decode( wp_remote_retrieve_body( $geo ), true );
        if ( empty( $gd['results'][0]['geometry']['location'] ) ) return array();

        $lat = $gd['results'][0]['geometry']['location']['lat'];
        $lng = $gd['results'][0]['geometry']['location']['lng'];

        $all_places = array();
        $page_token = null;
        $pages      = 0;

        do {
            $params = array(
                'location' => "{$lat},{$lng}",
                'radius'   => 8000,
                'type'     => 'school',
                'key'      => $api_key,
            );
            if ( $page_token ) {
                $params = array( 'pagetoken' => $page_token, 'key' => $api_key );
                // Google requires a short delay before next_page_token is valid
                sleep( 2 );
            }

            $url  = 'https://maps.googleapis.com/maps/api/place/nearbysearch/json?' . http_build_query( $params );
            $resp = wp_remote_get( $url, self::google_args() );
            if ( is_wp_error( $resp ) ) break;

            $body = json_decode( wp_remote_retrieve_body( $resp ), true );
            if ( empty( $body['results'] ) ) break;

            foreach ( $body['results'] as $place ) {
                $all_places[] = array(
                    'place_id'      => $place['place_id'] ?? '',
                    'name'          => $place['name'] ?? '',
                    'rating'        => $place['rating'] ?? 0,
                    'total_ratings' => $place['user_ratings_total'] ?? 0,
                    'address'       => $place['vicinity'] ?? '',
                    'types'         => $place['types'] ?? array(),
                    'lat'           => $place['geometry']['location']['lat'] ?? null,
                    'lng'           => $place['geometry']['location']['lng'] ?? null,
                );
            }

            $page_token = $body['next_page_token'] ?? null;
            $pages++;
        } while ( $page_token && $pages < 2 && count( $all_places ) < $limit );

        return array_slice( $all_places, 0, $limit );
    }

    private static function google_args() {
        return array(
            'timeout' => 12,
            'headers' => array(
                'Referer'    => get_site_url(),
                'User-Agent' => 'Mozilla/5.0 (compatible; WordPress/' . get_bloginfo('version') . '; ' . get_site_url() . ')',
            ),
        );
    }
}

} // end class_exists
