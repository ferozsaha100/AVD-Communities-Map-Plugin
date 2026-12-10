<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_Schools_Shortcode' ) ) {

/**
 * Shortcode: [avdsr_schools]
 *
 * Renders a dynamic school listing section using Google Places API.
 * Schools are fetched live, cached in WordPress transients for 24h.
 *
 * Usage:
 *   [avdsr_schools location="Dearborn"]
 *   [avdsr_schools location="Dearborn, Michigan" limit="6" title="Schools In The Area"]
 *
 * Attributes:
 *   location — city/area name to search (required)
 *   limit    — max schools to show (default: 8)
 *   title    — section heading (default: "Schools In The Area")
 *   subtitle — section subheading
 */
class AVDSR_Schools_Shortcode {

    /**
     * Build wp_remote_get args that include a Referer header matching the site URL.
     * This is required when Google API keys have HTTP Referrer restrictions —
     * server-side PHP requests send no Referer by default, causing "Host not in allowlist".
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

    public static function init() {
        add_shortcode( 'avdsr_schools', array( __CLASS__, 'render' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ) );
        // AJAX handler for school detail popup (works for both logged-in and guests)
        add_action( 'wp_ajax_avdsr_school_detail',        array( __CLASS__, 'ajax_school_detail' ) );
        add_action( 'wp_ajax_nopriv_avdsr_school_detail', array( __CLASS__, 'ajax_school_detail' ) );
        // Separate lightweight NCES endpoint — called async AFTER popup is already open
        add_action( 'wp_ajax_avdsr_school_nces',        array( __CLASS__, 'ajax_school_nces' ) );
        add_action( 'wp_ajax_nopriv_avdsr_school_nces', array( __CLASS__, 'ajax_school_nces' ) );
    }

    public static function maybe_enqueue() {
        // Always enqueue on frontend — page builders (Elementor, Divi, etc.)
        // store shortcodes inside widget data, not in $post->post_content,
        // so has_shortcode() returns false and the script never loads.
        // The assets are small and browser-cached after first load.
        if ( ! is_admin() ) {
            self::enqueue_files();
        }
    }

    public static function enqueue_files() {
        $api_key = AVDSR_Settings::get( 'api_key' );

        wp_enqueue_style(
            'avdsr-schools',
            AVDSR_URL . 'public/css/schools.css',
            array(),
            avdsr_asset_ver( 'public/css/schools.css' )
        );
        wp_enqueue_script(
            'avdsr-schools',
            AVDSR_URL . 'public/js/schools.js',
            array(),
            avdsr_asset_ver( 'public/js/schools.js' ),
            true
        );
        // Load Google Maps for the popup map
        if ( $api_key ) {
            /*
             * SHARED handle 'avd-google-maps-api' — same handle used by AVD Communities Map.
             * WordPress deduplicates by handle so only ONE <script> is ever output.
             * Callback avdGoogleMapsReady is a shared queue dispatcher.
             */
            wp_enqueue_script(
                'avd-google-maps-api',
                'https://maps.googleapis.com/maps/api/js?key=' . esc_attr( $api_key ) . '&callback=avdGoogleMapsReady&loading=async',
                array( 'avdsr-schools' ),
                null,
                true
            );
        }
        // NOTE: avdsrSchoolsConfig is NOT set here via wp_localize_script
        // because enqueue_files() can be called from render() which runs
        // after wp_head has already fired — making wp_localize_script a no-op.
        // The config is instead injected as an inline <script> in render().
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( array(
            'location' => '',
            'limit'    => 8,
            'title'    => 'Schools In The Area',
            'subtitle' => 'Browse local schools, complete with ratings and contact info.',
        ), $atts, 'avdsr_schools' );

        if ( empty( $atts['location'] ) ) {
            return '<div class="avdsr-sch-error">⚠ Please add a location: <code>[avdsr_schools location="Dearborn"]</code></div>';
        }

        $api_key = AVDSR_Settings::get( 'api_key' );
        if ( empty( $api_key ) ) {
            return '<div class="avdsr-sch-error">⚠ Google API key not set. Go to <strong>Appearance → AVD Schools and Reviews → Settings</strong>.</div>';
        }

        self::enqueue_files();

        $schools = self::get_schools( $atts['location'], (int) $atts['limit'], $api_key );

        if ( empty( $schools ) ) {
            return '<div class="avdsr-sch-error">No schools found for "<strong>' . esc_html( $atts['location'] ) . '</strong>". Try a broader location name.</div>';
        }

        $section_id = 'avdsr-sch-' . substr( md5( $atts['location'] ), 0, 8 );

        // Build the JS config as an inline <script> block.
        // We CANNOT use wp_localize_script() here because render() runs during
        // the_content — after wp_head has already output all scripts.
        // Writing it directly into the page HTML is the only reliable approach.
        $js_config = wp_json_encode( array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'avdsr_schools' ),
            'api_key'  => $api_key,
        ) );

        ob_start();
        // Inject config before the section HTML so JS can read it immediately
        // Inline JS config + push schools init into shared Google Maps queue.
        // avdGoogleMapsReady is shared with AVD Communities Map. Whichever plugin
        // outputs it last wins — queue ensures both init fns are always called.
        echo '<script>'
           . 'window.avdsrSchoolsConfig=' . $js_config . ';'
           . 'window.avdGoogleQueue=window.avdGoogleQueue||[];'
           . 'window.avdGoogleQueue.push(function(){'
           . 'if(typeof window.avdsrSchoolsReady==="function")window.avdsrSchoolsReady();'
           . '});'
           . 'window.avdGoogleMapsReady=function(){'
           . '(window.avdGoogleQueue||[]).forEach(function(fn){try{fn();}catch(e){}});'
           . '};'
           . '</script>' . "\n";
        include AVDSR_PATH . 'templates/schools.php';
        return ob_get_clean();
    }

    /**
     * Fetch schools from Google Places API.
     * Results cached 24 hours per location.
     */
    public static function get_schools( $location, $limit, $api_key ) {
        $cache_key = 'avdsr_schools_' . md5( $location . $limit );
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        // Step 1: Geocode the location to get coordinates
        $geo_url = 'https://maps.googleapis.com/maps/api/geocode/json?'
                 . http_build_query( array(
                     'address' => $location,
                     'key'     => $api_key,
                 ) );

        $geo_response = wp_remote_get( $geo_url, self::google_request_args() );
        if ( is_wp_error( $geo_response ) ) return array();

        $geo_data = json_decode( wp_remote_retrieve_body( $geo_response ), true );
        if ( empty( $geo_data['results'][0]['geometry']['location'] ) ) return array();

        $lat = $geo_data['results'][0]['geometry']['location']['lat'];
        $lng = $geo_data['results'][0]['geometry']['location']['lng'];

        // Step 2: Nearby search for schools
        $places_url = 'https://maps.googleapis.com/maps/api/place/nearbysearch/json?'
                    . http_build_query( array(
                        'location' => "{$lat},{$lng}",
                        'radius'   => 5000,
                        'type'     => 'school',
                        'key'      => $api_key,
                    ) );

        $places_response = wp_remote_get( $places_url, self::google_request_args() );
        if ( is_wp_error( $places_response ) ) return array();

        $places_data = json_decode( wp_remote_retrieve_body( $places_response ), true );
        if ( empty( $places_data['results'] ) ) return array();

        // Sort by rating descending, then slice
        $results = $places_data['results'];
        usort( $results, function( $a, $b ) {
            $ra = isset( $a['rating'] ) ? $a['rating'] : 0;
            $rb = isset( $b['rating'] ) ? $b['rating'] : 0;
            return $rb <=> $ra;
        } );
        $results = array_slice( $results, 0, $limit );

        // Build clean school objects
        $schools = array();
        foreach ( $results as $place ) {
            $schools[] = array(
                'place_id'     => $place['place_id'],
                'name'         => $place['name'],
                'rating'       => isset( $place['rating'] )       ? $place['rating']       : 0,
                'total_ratings'=> isset( $place['user_ratings_total'] ) ? $place['user_ratings_total'] : 0,
                'address'      => isset( $place['vicinity'] )     ? $place['vicinity']     : '',
                'phone'        => '',   // populated via detail fetch
                'types'        => isset( $place['types'] )        ? $place['types']        : array(),
                'open_now'     => isset( $place['opening_hours']['open_now'] ) ? $place['opening_hours']['open_now'] : null,
                'lat'          => $place['geometry']['location']['lat'],
                'lng'          => $place['geometry']['location']['lng'],
            );
        }

        set_transient( $cache_key, $schools, DAY_IN_SECONDS );
        return $schools;
    }

    /**
     * AJAX: Fetch full school details (Place Details API) for popup.
     */
    public static function ajax_school_detail() {
        check_ajax_referer( 'avdsr_schools', 'nonce' );

        $place_id = sanitize_text_field( $_POST['place_id'] ?? '' );
        if ( ! $place_id ) wp_send_json_error( 'No place ID' );

        $api_key   = AVDSR_Settings::get( 'api_key' );
        $cache_key = 'avdsr_school_detail_' . md5( $place_id );
        $cached    = get_transient( $cache_key );

        if ( $cached !== false ) {
            wp_send_json_success( $cached );
        }

        $fields = 'name,formatted_address,formatted_phone_number,rating,user_ratings_total,'
                . 'website,opening_hours,types,geometry,photos,url';

        $url = 'https://maps.googleapis.com/maps/api/place/details/json?'
             . http_build_query( array(
                 'place_id' => $place_id,
                 'fields'   => $fields,
                 'key'      => $api_key,
             ) );

        $response = wp_remote_get( $url, self::google_request_args() );
        if ( is_wp_error( $response ) ) wp_send_json_error( 'API error' );

        $data   = json_decode( wp_remote_retrieve_body( $response ), true );
        $result = $data['result'] ?? null;
        if ( ! $result ) wp_send_json_error( 'No result' );

        // Clean up for JS
        $detail = array(
            'name'           => $result['name'] ?? '',
            'address'        => $result['formatted_address'] ?? '',
            'phone'          => $result['formatted_phone_number'] ?? '',
            'rating'         => $result['rating'] ?? 0,
            'total_ratings'  => $result['user_ratings_total'] ?? 0,
            'website'        => $result['website'] ?? '',
            'types'          => $result['types'] ?? array(),
            'lat'            => $result['geometry']['location']['lat'] ?? 0,
            'lng'            => $result['geometry']['location']['lng'] ?? 0,
            'maps_url'       => $result['url'] ?? '',
            'photo_ref'      => ! empty( $result['photos'][0]['photo_reference'] )
                                    ? $result['photos'][0]['photo_reference'] : '',
            'api_key'        => $api_key,
        );

        set_transient( $cache_key, $detail, DAY_IN_SECONDS );
        wp_send_json_success( $detail );
    }

    /**
     * AJAX: Fetch NCES school statistics (called async after popup is open).
     * Accepts: name (school name), address (full Google address string).
     * Returns NCES stats or success:false if not found — never blocks popup.
     */
    public static function ajax_school_nces() {
        check_ajax_referer( 'avdsr_schools', 'nonce' );

        $name    = sanitize_text_field( $_POST['name']    ?? '' );
        $address = sanitize_text_field( $_POST['address'] ?? '' );

        if ( ! $name || ! $address ) {
            wp_send_json_error( 'Missing params' );
        }

        // Cache by name+address — 24 hours
        $cache_key = 'avdsr_nces_' . md5( $name . $address );
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) {
            wp_send_json_success( $cached );
        }

        $nces = self::fetch_nces_data( $name, $address );

        if ( ! $nces ) {
            wp_send_json_error( 'No NCES match' );
        }

        set_transient( $cache_key, $nces, DAY_IN_SECONDS );
        wp_send_json_success( $nces );
    }

    /**
     * Fetch school statistics from NCES Common Core of Data (CCD) via
     * Urban Institute Education Data API — free, no API key needed.
     * Tries multiple search variants and years for best match.
     */
    /**
     * Lightweight NCES public-school check for the classifier.
     * The NCES CCD directory lists PUBLIC schools only, so a confident match
     * means the school is public. Returns true if a strong public match found.
     *
     * @param string $school_name
     * @param string $address
     * @return bool
     */
    public static function nces_public_match( $school_name, $address ) {
        // Extract US state — non-US returns false (can't verify)
        if ( ! preg_match( '/,\s*([A-Z]{2})\s+\d{5}/', $address, $m ) ) {
            return false;
        }
        $state = $m[1];

        $stripped = preg_replace( '/\s+(school|academy|center|institute)$/i', '', $school_name );
        $variants = array_unique( array_filter( array( $school_name, $stripped ) ) );

        foreach ( array( '2022', '2021' ) as $year ) {
            foreach ( $variants as $q ) {
                if ( strlen( $q ) < 3 ) continue;
                $url = 'https://educationdata.urban.org/api/v1/schools/ccd/directory/'
                     . $year . '/?' . http_build_query( array(
                         'school_name' => $q,
                         'state_abbr'  => $state,
                         'limit'       => 5,
                     ) );
                $resp = wp_remote_get( $url, array(
                    'timeout'    => 8,
                    'user-agent' => 'AVD-Schools-Plugin/1.0',
                ) );
                if ( is_wp_error( $resp ) ) continue;
                if ( wp_remote_retrieve_response_code( $resp ) !== 200 ) continue;

                $body    = json_decode( wp_remote_retrieve_body( $resp ), true );
                $results = $body['results'] ?? array();
                $needle  = strtolower( $school_name );
                foreach ( $results as $row ) {
                    similar_text( $needle, strtolower( $row['school_name'] ?? '' ), $pct );
                    if ( $pct >= 55 ) return true; // strong public match
                }
            }
        }
        return false;
    }

    private static function fetch_nces_data( $school_name, $address ) {
        // Extract US state from Google address e.g. "Detroit, MI 48228, USA" → "MI"
        if ( ! preg_match( '/,\s*([A-Z]{2})\s+\d{5}/', $address, $m ) ) {
            return null; // Non-US — skip
        }
        $state = $m[1];

        // Build search variants
        $stop_words = array( 'school','academy','elementary','middle','high',
                             'junior','the','of','and','at','center','institute' );
        $words      = preg_split( '/\s+/', strtolower( $school_name ) );
        $sig        = array_values( array_filter( $words,
                        fn($w) => ! in_array( $w, $stop_words ) && strlen( $w ) > 1 ) );
        $short      = implode( ' ', array_slice( $sig, 0, 3 ) );
        $stripped   = preg_replace( '/\s+(school|academy|center|institute)$/i', '', $school_name );

        $variants = array_unique( array_filter( array(
            $school_name,
            $short,
            $stripped,
        ) ) );

        $years        = array( '2022', '2021', '2020' );
        $nces_result  = null;
        $best_score   = 0;

        foreach ( $years as $year ) {
            foreach ( $variants as $q ) {
                if ( strlen( $q ) < 3 ) continue;

                $url = 'https://educationdata.urban.org/api/v1/schools/ccd/directory/'
                     . $year . '/?' . http_build_query( array(
                         'school_name' => $q,
                         'state_abbr'  => $state,
                         'limit'       => 10,
                     ) );

                $resp = wp_remote_get( $url, array(
                    'timeout'    => 10,
                    'user-agent' => 'AVD-Schools-Plugin/1.0',
                ) );

                if ( is_wp_error( $resp ) ) continue;
                if ( wp_remote_retrieve_response_code( $resp ) !== 200 ) continue;

                $body    = json_decode( wp_remote_retrieve_body( $resp ), true );
                $results = $body['results'] ?? array();
                if ( empty( $results ) ) continue;

                $needle = strtolower( $school_name );
                foreach ( $results as $row ) {
                    similar_text( $needle, strtolower( $row['school_name'] ?? '' ), $pct );
                    if ( $pct > $best_score ) {
                        $best_score  = $pct;
                        $nces_result = $row;
                    }
                }
            }
            if ( $best_score >= 45 ) break;
        }

        if ( ! $nces_result || $best_score < 40 ) return null;

        // Parse fields
        $enrollment   = (int)   ( $nces_result['enrollment']    ?? 0 );
        $teachers_fte = (float) ( $nces_result['teachers_fte']  ?? 0 );
        $lunch_free   = (int)   ( $nces_result['free_or_reduced_price_lunch'] ?? 0 );

        $st_ratio = ( $teachers_fte > 0 && $enrollment > 0 )
            ? round( $enrollment / $teachers_fte, 1 ) . ':1' : '';

        $lunch = '';
        if ( $lunch_free > 0 ) {
            $lunch = number_format( $lunch_free ) . ' free/reduced';
        } elseif ( ! empty( $nces_result['lunch_program'] ) ) {
            $lunch = 'Available';
        }

        $charter_raw = $nces_result['charter_school'] ?? $nces_result['charter'] ?? null;
        $is_charter  = ( $charter_raw === 1 || $charter_raw === '1'
                         || strtolower( (string) $charter_raw ) === 'yes' )
            ? 'Yes' : ( $charter_raw !== null ? 'No' : '' );

        $magnet_raw = $nces_result['magnet'] ?? null;
        $is_magnet  = ( $magnet_raw === 1 || $magnet_raw === '1'
                        || strtolower( (string) $magnet_raw ) === 'yes' )
            ? 'Yes' : ( $magnet_raw !== null ? 'No' : '' );

        $title1_raw = $nces_result['title_i_status'] ?? $nces_result['title_i_status_code'] ?? null;
        $t1_map     = array( 1=>'Schoolwide',2=>'Targeted Assist',
                             3=>'Eligible (not served)',5=>'No',
                            '1'=>'Schoolwide','2'=>'Targeted Assist',
                            '3'=>'Eligible (not served)','5'=>'No' );
        $is_title1  = $title1_raw !== null
            ? ( $t1_map[ $title1_raw ] ?? ( $title1_raw ? 'Yes' : 'No' ) ) : '';

        return array(
            'district'   => $nces_result['lea_name'] ?? '',
            'students'   => $enrollment   > 0 ? number_format( $enrollment )      : '',
            'teachers'   => $teachers_fte > 0 ? number_format( $teachers_fte, 1 ) : '',
            'st_ratio'   => $st_ratio,
            'lunch'      => $lunch,
            'is_charter' => $is_charter,
            'is_magnet'  => $is_magnet,
            'is_title1'  => $is_title1,
        );
    }

    /**
     * Helper: render star rating HTML
     */
    public static function star_rating( $rating ) {
        $full  = floor( $rating );
        $half  = ( $rating - $full ) >= 0.5 ? 1 : 0;
        $empty = 5 - $full - $half;
        $html  = '<span class="avdsr-sch-stars" aria-label="' . esc_attr( $rating ) . ' out of 5">';
        for ( $i = 0; $i < $full;  $i++ ) $html .= '<span class="avdsr-sch-star avdsr-sch-star--full">★</span>';
        if ( $half )                         $html .= '<span class="avdsr-sch-star avdsr-sch-star--half">★</span>';
        for ( $i = 0; $i < $empty; $i++ ) $html .= '<span class="avdsr-sch-star avdsr-sch-star--empty">★</span>';
        $html .= '</span>';
        return $html;
    }

    /**
     * Helper: guess school type label from Google types array
     */
    public static function school_type( $types ) {
        if ( in_array( 'secondary_school', $types ) ) return 'Public';
        if ( in_array( 'primary_school',   $types ) ) return 'Public';
        if ( in_array( 'university',       $types ) ) return 'University';
        return 'Public';
    }

    /**
     * Helper: guess grade range from name/types
     */
    public static function grade_range( $name, $types ) {
        $n = strtolower( $name );
        if ( preg_match('/preschool|pre-school|nursery/', $n) ) return 'Pre-K';
        if ( preg_match('/middle|junior high/', $n) )            return '6-8';
        if ( preg_match('/high school|senior/', $n) )            return '9-12';
        if ( preg_match('/elementary|primary/', $n) )            return 'KG-6';
        if ( in_array( 'secondary_school', $types ) )            return '9-12';
        if ( in_array( 'primary_school',   $types ) )            return 'KG-6';
        return 'KG-12';
    }

    /**
     * Helper: return filter category string for JS data attribute
     */
    public static function grade_filter( $name, $types ) {
        $n = strtolower( $name );
        if ( preg_match('/preschool|pre-school|nursery/', $n) )  return 'preschool';
        if ( preg_match('/middle|junior high/', $n) )             return 'middle';
        if ( preg_match('/high school|senior/', $n) )             return 'high';
        if ( preg_match('/elementary|primary/', $n) )             return 'elementary';
        if ( in_array( 'secondary_school', $types ) )             return 'high';
        if ( in_array( 'primary_school',   $types ) )             return 'elementary';
        return 'all';
    }

    /**
     * Helper: render star rating HTML
     */
    public static function star_html( $rating ) {
        $full  = (int) floor( $rating );
        $half  = ( $rating - $full ) >= 0.5 ? 1 : 0;
        $empty = 5 - $full - $half;
        $html  = '';
        for ( $i = 0; $i < $full;  $i++ ) $html .= '<span class="avdsr-sch-star full">★</span>';
        if ( $half )                         $html .= '<span class="avdsr-sch-star half">★</span>';
        for ( $i = 0; $i < $empty; $i++ ) $html .= '<span class="avdsr-sch-star">★</span>';
        return $html;
    }
}

} // end class_exists guard
