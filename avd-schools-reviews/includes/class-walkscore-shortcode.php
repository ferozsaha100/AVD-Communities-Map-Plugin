<?php
/**
 * Shortcode: [avdsr_walkscore]
 * Fetches Walk Score, Transit Score, and Bike Score for a given location.
 * Uses Google Geocoding API to resolve city → lat/lng, then Walk Score API.
 * Results cached 7 days (scores update infrequently).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_WalkScore_Shortcode' ) ) {

class AVDSR_WalkScore_Shortcode {

    private static function google_request_args( $extra = array() ) {
        return array_merge( array(
            'timeout' => 8,
            'headers' => array(
                'Referer'    => get_site_url(),
                'User-Agent' => 'Mozilla/5.0 (compatible; WordPress/' . get_bloginfo('version') . '; ' . get_site_url() . ')',
            ),
        ), $extra );
    }

    public static function init() {
        add_shortcode( 'avdsr_walkscore', array( __CLASS__, 'render' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ) );
    }

    public static function maybe_enqueue() {
        if ( ! is_admin() ) self::enqueue_files();
    }

    public static function enqueue_files() {
        wp_enqueue_style(
            'avdsr-walkscore',
            AVDSR_URL . 'public/css/walkscore.css',
            array(),
            avdsr_asset_ver( 'public/css/walkscore.css' )
        );
        wp_enqueue_script(
            'avdsr-walkscore',
            AVDSR_URL . 'public/js/walkscore.js',
            array(),
            avdsr_asset_ver( 'public/js/walkscore.js' ),
            true
        );
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( array(
            'location'    => '',
            'title'       => '',
            'subtitle'    => '',
            'show_link'   => '1',
        ), $atts, 'avdsr_walkscore' );

        if ( empty( $atts['location'] ) ) {
            return '<div class="avdsr-ws-error">⚠ Add a location: <code>[avdsr_walkscore location="Norwalk, CT"]</code></div>';
        }

        $ws_key = AVDSR_Settings::get( 'walk_score_api_key' );
        if ( empty( $ws_key ) ) {
            return '<div class="avdsr-ws-error">⚠ Walk Score API key not set. Go to <strong>Appearance → AVD Schools &amp; Reviews → API Keys</strong>.</div>';
        }

        self::enqueue_files();

        $data = self::fetch_scores( $atts['location'] );
        if ( ! $data ) {
            return '<div class="avdsr-ws-error">⚠ Could not load Walk Score data for "<strong>' . esc_html( $atts['location'] ) . '</strong>". Check your API keys.</div>';
        }

        ob_start();
        include AVDSR_PATH . 'templates/walkscore.php';
        return ob_get_clean();
    }

    // ── DATA FETCH ───────────────────────────────────────────────────────

    public static function fetch_scores( $location ) {
        $cache_key = 'avdsr_ws_' . md5( $location );
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        $api_key = AVDSR_Settings::get( 'api_key' );
        $ws_key  = AVDSR_Settings::get( 'walk_score_api_key' );
        if ( ! $api_key || ! $ws_key ) return null;

        // Step 1 — Geocode location to lat/lng
        $geo_url = 'https://maps.googleapis.com/maps/api/geocode/json?' . http_build_query( array(
            'address' => $location,
            'key'     => $api_key,
        ) );
        $geo_resp = wp_remote_get( $geo_url, self::google_request_args() );
        if ( is_wp_error( $geo_resp ) ) return null;

        $geo_data = json_decode( wp_remote_retrieve_body( $geo_resp ), true );
        $geo_res  = $geo_data['results'][0]['geometry']['location'] ?? null;
        if ( ! $geo_res ) return null;

        $lat = $geo_res['lat'];
        $lng = $geo_res['lng'];

        // Step 2 — Walk Score API
        $ws_url = 'https://api.walkscore.com/score?' . http_build_query( array(
            'format'   => 'json',
            'address'  => $location,
            'lat'      => $lat,
            'lon'      => $lng,
            'transit'  => 1,
            'bike'     => 1,
            'wsapikey' => $ws_key,
        ) );
        $ws_resp = wp_remote_get( $ws_url, array( 'timeout' => 8 ) );
        if ( is_wp_error( $ws_resp ) ) return null;

        $ws = json_decode( wp_remote_retrieve_body( $ws_resp ), true );
        if ( empty( $ws['walkscore'] ) ) return null;

        $result = array(
            'walk_score'         => (int) ( $ws['walkscore']              ?? 0 ),
            'walk_description'   =>        $ws['description']             ?? 'Walk Score',
            'transit_score'      => (int) ( $ws['transit']['score']       ?? 0 ),
            'transit_description'=>        $ws['transit']['description']  ?? 'Transit Score',
            'bike_score'         => (int) ( $ws['bike']['score']          ?? 0 ),
            'bike_description'   =>        $ws['bike']['description']     ?? 'Bike Score',
            'ws_link'            =>        $ws['ws_link']                 ?? 'https://www.walkscore.com',
            'location'           => $location,
        );

        set_transient( $cache_key, $result, 7 * DAY_IN_SECONDS );
        return $result;
    }
}

} // end class_exists
