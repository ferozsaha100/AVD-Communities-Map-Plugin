<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_Around_Shortcode' ) ) {

/**
 * Shortcode: [avdsr_around]
 *
 * "Around The Area" — business carousel powered by Yelp OR Google Places.
 * Auto-detects which API key is available. If both are set, Google Places
 * is used by default (more reliable). Override with source="yelp".
 *
 * Usage:
 *   [avdsr_around location="Canton, MI"]
 *   [avdsr_around location="Canton, MI" source="google"]
 *   [avdsr_around location="Canton, MI" source="yelp"]
 *   [avdsr_around location="Dearborn, Michigan" title="Around The Area" limit="10"]
 */
class AVDSR_Around_Shortcode {

    /**
     * Style overrides injected by the Elementor widget before calling render().
     * Null when rendering via normal shortcode — admin settings are used instead.
     *
     * @var array|null
     */
    public static $elementor_overrides = null;

    /**
     * Build wp_remote_get args with Referer + User-Agent for Google APIs.
     * Fixes "Host not in allowlist" when key has HTTP Referrer restrictions.
     */
    private static function google_request_args( $extra = array() ) {
        return array_merge( array(
            'timeout' => 10,
            'headers' => array(
                'Referer'    => get_site_url(),
                'User-Agent' => 'Mozilla/5.0 (compatible; WordPress/' . get_bloginfo('version') . '; ' . get_site_url() . ')',
            ),
        ), $extra );
    }

    // Category tabs — Yelp term + Google Places type
    const CATEGORIES = array(
        'dine'  => array( 'label' => 'DINE',  'icon' => '🍴', 'yelp' => 'restaurants',  'google' => 'restaurant' ),
        'drink' => array( 'label' => 'DRINK', 'icon' => '🍸', 'yelp' => 'bars',          'google' => 'bar' ),
        'shop'  => array( 'label' => 'SHOP',  'icon' => '🛍️', 'yelp' => 'shopping',      'google' => 'shopping_mall' ),
        'perk'  => array( 'label' => 'PERK',  'icon' => '☕', 'yelp' => 'coffee',        'google' => 'cafe' ),
        'sweat' => array( 'label' => 'SWEAT', 'icon' => '💪', 'yelp' => 'gyms',          'google' => 'gym' ),
        'groom' => array( 'label' => 'GROOM', 'icon' => '✂️', 'yelp' => 'hair salons',   'google' => 'hair_care' ),
        'wag'   => array( 'label' => 'WAG',   'icon' => '🐾', 'yelp' => 'pet services',  'google' => 'pet_store' ),
    );

    public static function init() {
        add_shortcode( 'avdsr_around', array( __CLASS__, 'render' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ) );
        add_action( 'wp_ajax_avdsr_around_fetch',        array( __CLASS__, 'ajax_fetch' ) );
        add_action( 'wp_ajax_nopriv_avdsr_around_fetch', array( __CLASS__, 'ajax_fetch' ) );
    }

    public static function maybe_enqueue() {
        if ( ! is_admin() ) self::enqueue_files();
    }

    public static function enqueue_files() {
        wp_enqueue_style(
            'avdsr-around',
            AVDSR_URL . 'public/css/around.css',
            array(),
            avdsr_asset_ver( 'public/css/around.css' )
        );
        wp_enqueue_script(
            'avdsr-around',
            AVDSR_URL . 'public/js/around.js',
            array(),
            avdsr_asset_ver( 'public/js/around.js' ),
            true
        );
    }

    /**
     * Public wrapper for resolve_source — used by the Around List shortcode.
     */
    public static function resolve_source_public( $requested = 'auto' ) {
        return self::resolve_source( $requested );
    }

    /**
     * Determine which API source to use.
     * Returns 'google', 'yelp', or false if neither key is set.
     */
    private static function resolve_source( $requested = 'auto' ) {
        $yelp_key   = AVDSR_Settings::get( 'yelp_api_key' );
        $google_key = AVDSR_Settings::get( 'api_key' );

        if ( $requested === 'yelp' ) {
            return $yelp_key ? 'yelp' : false;
        }
        if ( $requested === 'google' ) {
            return $google_key ? 'google' : false;
        }
        // Auto: prefer Google if available, fall back to Yelp
        if ( $google_key ) return 'google';
        if ( $yelp_key )   return 'yelp';
        return false;
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( array(
            'location' => '',
            'title'    => 'Around The Area',
            'subtitle' => 'Browse the top rated businesses this area has to offer!',
            'limit'    => 10,
            'dark'     => '1',
            'source'   => 'auto',   // 'auto' | 'google' | 'yelp'
        ), $atts, 'avdsr_around' );

        if ( empty( $atts['location'] ) ) {
            return '<div class="avdsr-around-error">⚠ Add a location: <code>[avdsr_around location="Canton, MI"]</code></div>';
        }

        $source = self::resolve_source( $atts['source'] );
        if ( ! $source ) {
            return '<div class="avdsr-around-error">⚠ No API key found. Add a <strong>Google Maps API key</strong> or <strong>Yelp API key</strong> in <strong>Appearance → AVD Schools and Reviews → Settings</strong>.</div>';
        }

        self::enqueue_files();

        // Pre-fetch first tab (DINE) so page loads with content
        $first_cat  = 'dine';
        $cat_data   = self::CATEGORIES[ $first_cat ];
        $initial    = self::fetch_businesses( $atts['location'], $first_cat, $cat_data, (int) $atts['limit'], $source );
        $dark_class = $atts['dark'] === '1' ? ' avdsr-around--dark' : '';

        $js_config = wp_json_encode( array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'avdsr_around' ),
            'location' => $atts['location'],
            'limit'    => (int) $atts['limit'],
            'source'   => $source,
        ) );

        // Admin global heading text overrides shortcode title attr,
        // UNLESS we are rendering from the Elementor widget (which passes its own title).
        if ( ! self::$elementor_overrides ) {
            $saved_title = AVDSR_Settings::get( 'around_title_text' );
            if ( ! empty( $saved_title ) ) {
                $atts['title'] = $saved_title;
            }
        } elseif ( ! empty( self::$elementor_overrides['around_title_text'] ) ) {
            $atts['title'] = self::$elementor_overrides['around_title_text'];
        }

        ob_start();
        echo '<style>' . self::build_css_vars() . '</style>' . "\n";
        echo '<script>window.avdsrAroundConfig = ' . $js_config . ';</script>' . "\n";
        include AVDSR_PATH . 'templates/around.php';
        return ob_get_clean();
    }

    /**
     * AJAX handler — called when switching tabs
     */
    public static function ajax_fetch() {
        check_ajax_referer( 'avdsr_around', 'nonce' );

        $location = sanitize_text_field( $_POST['location'] ?? '' );
        $category = sanitize_key( $_POST['category'] ?? 'dine' );
        $limit    = (int) ( $_POST['limit'] ?? 10 );
        $source   = sanitize_key( $_POST['source'] ?? 'auto' );

        if ( ! $location ) wp_send_json_error( 'Missing location' );

        $resolved = self::resolve_source( $source );
        if ( ! $resolved ) wp_send_json_error( 'No API key configured' );

        $cat_data = self::CATEGORIES[ $category ] ?? self::CATEGORIES['dine'];
        $results  = self::fetch_businesses( $location, $category, $cat_data, $limit, $resolved );

        wp_send_json_success( array(
            'businesses' => $results,
            'source'     => $resolved,
        ) );
    }

    /**
     * Master fetch dispatcher — routes to Yelp or Google
     */
    public static function fetch_businesses( $location, $cat_key, $cat_data, $limit, $source ) {
        $cache_key = 'avdsr_around_' . $source . '_' . md5( $location . $cat_key . $limit );
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        if ( $source === 'google' ) {
            $results = self::fetch_google( $location, $cat_data['google'], $limit );
        } else {
            $results = self::fetch_yelp( $location, $cat_data['yelp'], $limit );
        }

        if ( ! empty( $results ) ) {
            set_transient( $cache_key, $results, 12 * HOUR_IN_SECONDS );
        }
        return $results;
    }

    /* ── GOOGLE PLACES FETCH ─────────────────────────
     * Step 1: Geocode location → lat/lng
     * Step 2: Nearby search by type → business list
     * Step 3: Normalize to shared schema
     */
    private static function fetch_google( $location, $place_type, $limit ) {
        $api_key = AVDSR_Settings::get( 'api_key' );
        if ( ! $api_key ) return array();

        // Step 1: Geocode
        $geo = wp_remote_get(
            'https://maps.googleapis.com/maps/api/geocode/json?' . http_build_query( array(
                'address' => $location,
                'key'     => $api_key,
            ) ),
            self::google_request_args()
        );
        if ( is_wp_error( $geo ) ) return array();
        $geo_data = json_decode( wp_remote_retrieve_body( $geo ), true );
        if ( empty( $geo_data['results'][0]['geometry']['location'] ) ) return array();

        $lat = $geo_data['results'][0]['geometry']['location']['lat'];
        $lng = $geo_data['results'][0]['geometry']['location']['lng'];

        // Step 2: Nearby search
        $nearby = wp_remote_get(
            'https://maps.googleapis.com/maps/api/place/nearbysearch/json?' . http_build_query( array(
                'location' => $lat . ',' . $lng,
                'radius'   => 5000,
                'type'     => $place_type,
                'rankby'   => 'prominence',
                'key'      => $api_key,
            ) ),
            self::google_request_args()
        );
        if ( is_wp_error( $nearby ) ) return array();
        $nearby_data = json_decode( wp_remote_retrieve_body( $nearby ), true );
        if ( empty( $nearby_data['results'] ) ) return array();

        // Sort by rating, take top $limit
        $places = $nearby_data['results'];
        usort( $places, function( $a, $b ) {
            return ( $b['rating'] ?? 0 ) <=> ( $a['rating'] ?? 0 );
        } );
        $places = array_slice( $places, 0, min( $limit, 20 ) );

        // Step 3: Normalize
        $businesses = array();
        foreach ( $places as $p ) {
            // Build photo URL if available
            $image = '';
            if ( ! empty( $p['photos'][0]['photo_reference'] ) ) {
                $image = 'https://maps.googleapis.com/maps/api/place/photo?'
                       . http_build_query( array(
                           'maxwidth'        => 400,
                           'photo_reference' => $p['photos'][0]['photo_reference'],
                           'key'             => $api_key,
                       ) );
            }

            $businesses[] = array(
                'id'           => $p['place_id'],
                'name'         => $p['name'],
                'image'        => $image,
                'rating'       => $p['rating']            ?? 0,
                'review_count' => $p['user_ratings_total'] ?? 0,
                'address'      => $p['vicinity']          ?? '',
                'phone'        => '',
                'url'          => 'https://www.google.com/maps/place/?q=place_id:' . $p['place_id'],
                'price'        => isset( $p['price_level'] ) ? str_repeat( '$', $p['price_level'] ) : '',
                'is_closed'    => isset( $p['opening_hours']['open_now'] ) ? ! $p['opening_hours']['open_now'] : false,
                'source'       => 'google',
            );
        }

        return $businesses;
    }

    /* ── YELP FUSION FETCH ───────────────────────────
     * Normalize to same schema as Google fetch above
     */
    private static function fetch_yelp( $location, $term, $limit ) {
        $yelp_key = AVDSR_Settings::get( 'yelp_api_key' );
        if ( ! $yelp_key ) return array();

        $response = wp_remote_get(
            'https://api.yelp.com/v3/businesses/search?' . http_build_query( array(
                'location' => $location,
                'term'     => $term,
                'limit'    => min( $limit, 20 ),
                'sort_by'  => 'rating',
            ) ),
            array(
                'timeout' => 12,
                'headers' => array(
                    'Authorization' => 'Bearer ' . $yelp_key,
                    'Accept'        => 'application/json',
                ),
            )
        );

        if ( is_wp_error( $response ) ) return array();
        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        if ( empty( $body['businesses'] ) ) return array();

        $businesses = array();
        foreach ( $body['businesses'] as $b ) {
            $businesses[] = array(
                'id'           => $b['id'],
                'name'         => $b['name'],
                'image'        => $b['image_url']    ?? '',
                'rating'       => $b['rating']       ?? 0,
                'review_count' => $b['review_count'] ?? 0,
                'address'      => implode( ', ', $b['location']['display_address'] ?? array() ),
                'phone'        => $b['display_phone'] ?? '',
                'url'          => $b['url']           ?? '',
                'price'        => $b['price']         ?? '',
                'is_closed'    => $b['is_closed']     ?? false,
                'source'       => 'yelp',
            );
        }

        return $businesses;
    }

    /**
     * CSS variables from admin settings
     */
    private static function build_css_vars() {
        // Use Elementor overrides if set, otherwise fall back to admin settings
        $s = AVDSR_Settings::get();
        $o = self::$elementor_overrides ?? array();

        // Helper: use override value if set and non-empty, else admin setting, else default
        $v = function( $key, $default ) use ( $s, $o ) {
            if ( ! empty( $o[ $key ] ) ) return $o[ $key ];
            return $s[ $key ] ?? $default;
        };

        // Title size: Elementor passes pre-built string e.g. "3rem"; admin passes numeric
        $title_size_raw = $o['around_title_size'] ?? null;
        if ( ! $title_size_raw ) {
            $title_size_raw = ( $s['around_title_size'] ?? '4' ) . 'rem';
        }

        // Tab radius: Elementor passes pre-built string e.g. "8px"; admin has no radius setting
        $tab_radius_raw = $o['around_tab_radius'] ?? '0px';

        $map = array(
            '--aa-bg'           => $v( 'around_bg_color',          '#2b2b2b' ),
            '--aa-text'         => $v( 'around_text_color',        '#ffffff' ),
            '--aa-sub'          => $v( 'around_subtitle_color',    'rgba(255,255,255,0.55)' ),
            '--aa-tab-bg'       => $v( 'around_tab_bg',            'transparent' ),
            '--aa-tab-hover-bg' => $v( 'around_tab_hover_bg',      'rgba(255,255,255,0.06)' ),
            '--aa-tab-radius'   => $tab_radius_raw,
            '--aa-tab'          => $v( 'around_tab_color',         'rgba(255,255,255,0.45)' ),
            '--aa-tab-active'   => $v( 'around_tab_active_color',  '#ffffff' ),
            '--aa-accent'       => $v( 'around_tab_accent_color',  '#c9a84c' ),
            '--aa-nav-bg'       => $v( 'around_nav_bg',            '#c9a84c' ),
            '--aa-nav-color'    => $v( 'around_nav_color',         '#ffffff' ),
            '--aa-card-bg'      => $v( 'around_card_bg',           '#1a1a1a' ),
            '--aa-card-name'    => $v( 'around_card_name_color',   '#ffffff' ),
            '--aa-card-review'  => $v( 'around_card_review_color', 'rgba(255,255,255,0.6)' ),
            '--aa-star'         => $v( 'around_star_color',        '#f5a623' ),
            '--aa-font'         => $v( 'around_title_font',        'Cormorant Garamond' ),
            '--aa-title-size'   => $title_size_raw,
        );
        $vars = '.avdsr-around{';
        foreach ( $map as $var => $val ) {
            $vars .= $var . ':' . esc_attr( $val ) . ';';
        }
        return $vars . '}';
    }

    /**
     * Star rating HTML
     */
    public static function star_html( $rating ) {
        $full  = (int) floor( $rating );
        $half  = ( $rating - $full ) >= 0.3 ? 1 : 0;
        $empty = 5 - $full - $half;
        $html  = '<span class="avdsr-around-stars">';
        for ( $i = 0; $i < $full;  $i++ ) $html .= '<span class="avdsr-around-star full">★</span>';
        if ( $half )                         $html .= '<span class="avdsr-around-star half">★</span>';
        for ( $i = 0; $i < $empty; $i++ ) $html .= '<span class="avdsr-around-star">★</span>';
        return $html . '</span>';
    }
}

} // end class_exists guard
