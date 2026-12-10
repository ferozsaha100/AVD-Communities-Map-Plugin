<?php
/**
 * Shortcode: [avdsr_map_guide]
 * Renders a Y-Realty-style area guide map with welcome banner, boundary polygon
 * mask, and toggleable POI category tabs (Hospitals, Schools, Parks, Transit,
 * Supermarkets). Supports both Google Maps and Mapbox GL JS.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_Map_Guide_Shortcode' ) ) {

class AVDSR_Map_Guide_Shortcode {

    // Category definitions — slug => label, Google Places type, marker color, icon path
    const CATEGORIES = array(
        'hospital'   => array(
            'label' => 'Hospitals',
            'gtype' => 'hospital',
            'color' => '#dc2626',
        ),
        'school'     => array(
            'label' => 'Schools',
            'gtype' => 'school',
            'color' => '#ec4899',
        ),
        'park'       => array(
            'label' => 'Parks',
            'gtype' => 'park',
            'color' => '#16a34a',
        ),
        'transit'    => array(
            'label' => 'Transit Stations',
            'gtype' => 'transit_station',
            'color' => '#0891b2',
        ),
        'supermarket'=> array(
            'label' => 'Supermarkets',
            'gtype' => 'supermarket',
            'color' => '#ea580c',
        ),
    );

    /**
     * Server-side headers helper for Google API calls.
     * Fixes "Host not in allowlist" when key has Referrer restrictions.
     */
    private static function google_request_args( $extra = array() ) {
        return array_merge( array(
            'timeout' => 12,
            'headers' => array(
                'Referer'    => get_site_url(),
                'User-Agent' => 'Mozilla/5.0 (compatible; WordPress/' . get_bloginfo('version') . '; ' . get_site_url() . ')',
            ),
        ), $extra );
    }

    public static function init() {
        add_shortcode( 'avdsr_map_guide', array( __CLASS__, 'render' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ) );
    }

    public static function maybe_enqueue() {
        if ( ! is_admin() ) self::enqueue_files();
    }

    public static function enqueue_files() {
        wp_enqueue_style(
            'avdsr-map-guide',
            AVDSR_URL . 'public/css/map-guide.css',
            array(),
            avdsr_asset_ver( 'public/css/map-guide.css' )
        );
        wp_enqueue_script(
            'avdsr-map-guide',
            AVDSR_URL . 'public/js/map-guide.js',
            array(),
            avdsr_asset_ver( 'public/js/map-guide.js' ),
            true
        );
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( array(
            'location'      => '',
            'welcome_text'  => 'WELCOME TO',
            'area_name'     => '',          // optional override; else uses location
            'map_provider'  => 'google',    // google | mapbox
            'mapbox_style'  => 'streets-v12',
            'height'        => '640px',
            'zoom'          => '',          // empty = auto-fit
            'mask_color'    => '#3b8aab',   // overlay outside boundary
            'mask_opacity'  => '0.55',
            'stroke_color' => '#2a6177',
            'stroke_width' => '1.5',
        ), $atts, 'avdsr_map_guide' );

        if ( empty( $atts['location'] ) ) {
            return '<div class="avdsr-mg-error">⚠ Add a location: <code>[avdsr_map_guide location="Marin County, CA"]</code></div>';
        }

        self::enqueue_files();

        $area_data = self::fetch_area_data( $atts['location'] );
        if ( ! $area_data || empty( $area_data['center'] ) ) {
            return '<div class="avdsr-mg-error">⚠ Could not find geographic data for "<strong>' . esc_html( $atts['location'] ) . '</strong>". Try a more specific search (e.g. "Marin County, CA").</div>';
        }

        // Inject map provider key into config
        $api_key    = AVDSR_Settings::get( 'api_key' );
        $mapbox_key = AVDSR_Settings::get( 'mapbox_api_key' );

        if ( $atts['map_provider'] === 'mapbox' && empty( $mapbox_key ) ) {
            return '<div class="avdsr-mg-error">⚠ Mapbox API key not set. Add it under <strong>Appearance → AVD Schools &amp; Reviews → API Keys</strong>, or change <code>map_provider</code> to <code>google</code>.</div>';
        }
        if ( $atts['map_provider'] === 'google' && empty( $api_key ) ) {
            return '<div class="avdsr-mg-error">⚠ Google Maps API key not set.</div>';
        }

        $area_name = $atts['area_name'] ?: $area_data['display_name'];

        // For "Welcome To | Marin County, CA" display, split at comma
        $area_parts = self::split_area_name( $area_name );

        $config = array(
            'provider'      => $atts['map_provider'],
            'gKey'          => ( $atts['map_provider'] === 'google' ) ? $api_key : '',
            'mbKey'         => ( $atts['map_provider'] === 'mapbox' ) ? $mapbox_key : '',
            'mbStyle'       => $atts['mapbox_style'],
            'center'        => $area_data['center'],
            'bbox'          => $area_data['bbox'],
            'boundary'      => $area_data['boundary'],
            'pois'          => $area_data['pois'],
            'categories'    => array_map( function( $k, $v ) {
                $v['slug'] = $k;
                return $v;
            }, array_keys( self::CATEGORIES ), self::CATEGORIES ),
            'zoom'          => $atts['zoom'],
            'maskColor'     => $atts['mask_color'],
            'maskOpacity'   => (float) $atts['mask_opacity'],
            'strokeColor'   => $atts['stroke_color'],
            'strokeWidth'   => (float) $atts['stroke_width'],
        );

        ob_start();
        include AVDSR_PATH . 'templates/map-guide.php';
        return ob_get_clean();
    }

    // ── DATA FETCH ───────────────────────────────────────────────────────

    /**
     * Fetches boundary GeoJSON (from Nominatim) and POIs (from Google Places)
     * for a given location. Cached separately.
     */
    public static function fetch_area_data( $location ) {
        $cache_key = 'avdsr_mg_' . md5( $location );
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        // Step 1 — Get boundary + bounding box via Nominatim (free, no key)
        $boundary_data = self::fetch_boundary( $location );
        if ( ! $boundary_data ) return null;

        // Step 2 — Fetch POIs for each category using Google Places API
        $api_key = AVDSR_Settings::get( 'api_key' );
        $pois = array();
        if ( $api_key ) {
            foreach ( self::CATEGORIES as $cat_slug => $cat ) {
                $pois[ $cat_slug ] = self::fetch_pois(
                    $boundary_data['center']['lat'],
                    $boundary_data['center']['lng'],
                    $cat['gtype'],
                    $boundary_data['radius_m'],
                    $api_key
                );
            }
        }

        $result = array_merge( $boundary_data, array( 'pois' => $pois ) );

        // Cache 24 hours
        set_transient( $cache_key, $result, DAY_IN_SECONDS );
        return $result;
    }

    /**
     * Fetch boundary polygon GeoJSON + center + bounding box from Nominatim.
     */
    private static function fetch_boundary( $location ) {
        $url = 'https://nominatim.openstreetmap.org/search?' . http_build_query( array(
            'q'               => $location,
            'format'          => 'json',
            'polygon_geojson' => 1,
            'limit'           => 1,
            'addressdetails'  => 0,
        ) );

        $resp = wp_remote_get( $url, array(
            'timeout'    => 12,
            'user-agent' => 'AVD-Schools-Plugin/1.0 (+' . get_site_url() . ')',
            'headers'    => array( 'Accept' => 'application/json' ),
        ) );

        if ( is_wp_error( $resp ) ) return null;
        $data = json_decode( wp_remote_retrieve_body( $resp ), true );
        if ( empty( $data[0] ) ) return null;

        $place = $data[0];
        $lat   = (float) $place['lat'];
        $lng   = (float) $place['lon'];

        // bounding box: [south_lat, north_lat, west_lng, east_lng]
        $bbox = $place['boundingbox'] ?? null;
        $south = $bbox ? (float) $bbox[0] : $lat - 0.05;
        $north = $bbox ? (float) $bbox[1] : $lat + 0.05;
        $west  = $bbox ? (float) $bbox[2] : $lng - 0.05;
        $east  = $bbox ? (float) $bbox[3] : $lng + 0.05;

        // Approximate search radius — half the diagonal in meters, capped at 25km
        $lat_diff_m = ( $north - $south ) * 111000;
        $lng_diff_m = ( $east  - $west )  * 111000 * cos( deg2rad( $lat ) );
        $radius_m   = (int) min( 25000, max( 3000, sqrt( ( $lat_diff_m * $lat_diff_m + $lng_diff_m * $lng_diff_m ) / 4 ) ) );

        $boundary = $place['geojson'] ?? null;

        return array(
            'display_name' => $place['display_name'] ?? $location,
            'center'       => array( 'lat' => $lat, 'lng' => $lng ),
            'bbox'         => array(
                'south' => $south, 'north' => $north,
                'west'  => $west,  'east'  => $east,
            ),
            'boundary'     => $boundary, // may be null for very specific addresses
            'radius_m'     => $radius_m,
        );
    }

    /**
     * Fetch nearby POIs of a given Google Place type.
     */
    private static function fetch_pois( $lat, $lng, $type, $radius_m, $api_key ) {
        $url = 'https://maps.googleapis.com/maps/api/place/nearbysearch/json?' . http_build_query( array(
            'location' => $lat . ',' . $lng,
            'radius'   => min( 50000, $radius_m ),
            'type'     => $type,
            'rankby'   => 'prominence',
            'key'      => $api_key,
        ) );

        $resp = wp_remote_get( $url, self::google_request_args() );
        if ( is_wp_error( $resp ) ) return array();

        $body = json_decode( wp_remote_retrieve_body( $resp ), true );
        if ( empty( $body['results'] ) ) return array();

        $items = array();
        foreach ( array_slice( $body['results'], 0, 30 ) as $r ) {
            $items[] = array(
                'name'    => $r['name'] ?? '',
                'lat'     => $r['geometry']['location']['lat'] ?? null,
                'lng'     => $r['geometry']['location']['lng'] ?? null,
                'rating'  => $r['rating'] ?? null,
                'address' => $r['vicinity'] ?? '',
            );
        }
        return $items;
    }

    /**
     * Split "Marin County, CA" into ["Marin County", "CA"] for two-line display.
     */
    private static function split_area_name( $name ) {
        if ( strpos( $name, ',' ) !== false ) {
            $parts = array_map( 'trim', explode( ',', $name, 2 ) );
            return array(
                'line1' => $parts[0],
                'line2' => $parts[1] ?? '',
                'combined' => $name,
            );
        }
        return array( 'line1' => $name, 'line2' => '', 'combined' => $name );
    }
}

} // end class_exists
