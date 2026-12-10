<?php
/**
 * Shortcode: [avdsr_demographics]
 * Fetches population, household and employment data from US Census Bureau ACS 5-year estimates.
 * No API key required (uses free DEMO_KEY for low volume; optional custom key in settings).
 * Results cached 30 days.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_Demographics_Shortcode' ) ) {

class AVDSR_Demographics_Shortcode {

    public static function init() {
        add_shortcode( 'avdsr_demographics', array( __CLASS__, 'render' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ) );
    }

    public static function maybe_enqueue() {
        if ( ! is_admin() ) self::enqueue_files();
    }

    public static function enqueue_files() {
        wp_enqueue_style(
            'avdsr-demographics',
            AVDSR_URL . 'public/css/demographics.css',
            array(),
            avdsr_asset_ver( 'public/css/demographics.css' )
        );
        wp_enqueue_script(
            'avdsr-demographics',
            AVDSR_URL . 'public/js/demographics.js',
            array(),
            avdsr_asset_ver( 'public/js/demographics.js' ),
            true
        );
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( array(
            'location' => '',   // "Norwalk, CT"
            'title'    => '',
        ), $atts, 'avdsr_demographics' );

        if ( empty( $atts['location'] ) ) {
            return '<div class="avdsr-dem-error">⚠ Add a location: <code>[avdsr_demographics location="Norwalk, CT"]</code></div>';
        }

        self::enqueue_files();

        $data = self::fetch_demographics( $atts['location'] );
        if ( ! $data ) {
            return '<div class="avdsr-dem-error">⚠ Could not load census data for "<strong>' . esc_html( $atts['location'] ) . '</strong>". This widget supports US cities only.</div>';
        }

        ob_start();
        include AVDSR_PATH . 'templates/demographics.php';
        return ob_get_clean();
    }

    // ── DATA FETCH ───────────────────────────────────────────────────────

    public static function fetch_demographics( $location ) {
        $cache_key = 'avdsr_dem_' . md5( $location );
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached;

        $census_key = AVDSR_Settings::get( 'census_api_key' ) ?: 'DEMO_KEY';

        // Step 1: Census Geocoder — city + state → state FIPS + place FIPS
        if ( ! preg_match( '/,\s*([A-Za-z\s]+)$/', $location, $m ) ) return null;
        $state_name = trim( $m[1] );
        $city_name  = trim( substr( $location, 0, strrpos( $location, ',' ) ) );
        $state_abbr = self::state_to_abbr( $state_name );
        if ( ! $state_abbr ) return null;

        $geo_url = 'https://geocoding.geo.census.gov/geocoder/geographies/onelineaddress?' . http_build_query( array(
            'address'   => $city_name . ', ' . $state_abbr,
            'benchmark' => 'Public_AR_Current',
            'vintage'   => 'Current_Current',
            'format'    => 'json',
        ) );

        $geo_resp = wp_remote_get( $geo_url, array( 'timeout' => 10, 'user-agent' => 'AVD-Schools-Plugin/1.0' ) );
        if ( is_wp_error( $geo_resp ) ) return null;

        $geo_data  = json_decode( wp_remote_retrieve_body( $geo_resp ), true );
        $geographies = $geo_data['result']['addressMatches'][0]['geographies'] ?? null;
        if ( ! $geographies ) return null;

        // Get state FIPS from "States" and place FIPS from "Incorporated Places" or "County Subdivisions"
        $state_fips = null;
        $place_fips = null;

        if ( ! empty( $geographies['States'] ) ) {
            $state_fips = $geographies['States'][0]['STATE'] ?? null;
        }
        if ( ! empty( $geographies['Incorporated Places'] ) ) {
            $place_fips = $geographies['Incorporated Places'][0]['PLACE'] ?? null;
        }
        if ( ! $place_fips && ! empty( $geographies['County Subdivisions'] ) ) {
            // Use county subdivision as fallback — but note different API endpoint
            return null;
        }

        if ( ! $state_fips || ! $place_fips ) return null;

        // Step 2: ACS 5-year Profile (DP05) — Population & Age & Sex
        $pop_data = self::fetch_acs(
            'acs5/profile',
            'DP05_0001E,DP05_0018E,DP05_0002PE,DP05_0003PE,' .
            'DP05_0005E,DP05_0006E,DP05_0007E,DP05_0008E,DP05_0009E,' .
            'DP05_0010E,DP05_0011E,DP05_0012E,DP05_0013E,DP05_0014E,' .
            'DP05_0015E,DP05_0016E,DP05_0017E',
            $state_fips, $place_fips, $census_key
        );

        // Step 3: ACS 5-year Subject (S1501) — Education
        $edu_data = self::fetch_acs(
            'acs5/subject',
            'S1501_C01_006E,S1501_C01_007E,S1501_C01_008E,' .
            'S1501_C01_009E,S1501_C01_010E,S1501_C01_011E,S1501_C01_012E',
            $state_fips, $place_fips, $census_key
        );

        // Step 4: ACS 5-year Subject (S2301) — Employment
        $emp_data = self::fetch_acs(
            'acs5/subject',
            'S2301_C01_001E,S2301_C03_001E,S2301_C04_001E',
            $state_fips, $place_fips, $census_key
        );

        // Step 5: ACS 5-year Detailed (B19013, B25077, B25001) — Households
        $hh_data = self::fetch_acs(
            'acs5',
            'B19013_001E,B25077_001E,B25001_001E,B25002_002E,B25002_003E',
            $state_fips, $place_fips, $census_key
        );

        if ( ! $pop_data ) return null;

        // Build result array
        $p = $pop_data;
        $e = $edu_data  ?? array();
        $j = $emp_data  ?? array();
        $h = $hh_data   ?? array();

        $total_pop   = (int) ( $p['DP05_0001E'] ?? 0 );
        $median_age  = (float) ( $p['DP05_0018E'] ?? 0 );
        $male_pct    = (float) ( $p['DP05_0002PE'] ?? 0 );
        $female_pct  = (float) ( $p['DP05_0003PE'] ?? 0 );

        // Age groups — combine into display buckets
        $age_groups = array(
            '0–9 Years'    => (int)( $p['DP05_0005E'] ?? 0 ) + (int)( $p['DP05_0006E'] ?? 0 ),
            '10–17 Years'  => (int)( $p['DP05_0007E'] ?? 0 ) + (int)( $p['DP05_0008E'] ?? 0 ),
            '18–24 Years'  => (int)( $p['DP05_0009E'] ?? 0 ),
            '25–64 Years'  => (int)( $p['DP05_0010E'] ?? 0 ) + (int)( $p['DP05_0011E'] ?? 0 ) + (int)( $p['DP05_0012E'] ?? 0 ) + (int)( $p['DP05_0013E'] ?? 0 ) + (int)( $p['DP05_0014E'] ?? 0 ),
            '65–74 Years'  => (int)( $p['DP05_0015E'] ?? 0 ),
            '75+ Years'    => (int)( $p['DP05_0016E'] ?? 0 ) + (int)( $p['DP05_0017E'] ?? 0 ),
        );

        // Education levels
        $edu_levels = array();
        if ( $e ) {
            $edu_raw = array(
                'Less Than 9th Grade'     => (int)( $e['S1501_C01_006E'] ?? 0 ),
                'High School Degree'      => (int)( $e['S1501_C01_008E'] ?? 0 ),
                'Associate Degree'        => (int)( $e['S1501_C01_010E'] ?? 0 ),
                'Bachelor Degree'         => (int)( $e['S1501_C01_011E'] ?? 0 ),
                'Graduate Degree'         => (int)( $e['S1501_C01_012E'] ?? 0 ),
            );
            $edu_total = array_sum( $edu_raw );
            foreach ( $edu_raw as $label => $val ) {
                if ( $edu_total > 0 ) {
                    $edu_levels[] = array(
                        'label' => $label,
                        'count' => $val,
                        'pct'   => round( ( $val / $edu_total ) * 100 ),
                    );
                }
            }
        }

        // Population density — rough estimate using total pop
        $density_label = self::density_label( $total_pop );

        $result = array(
            'location'        => $location,
            'total_pop'       => $total_pop,
            'median_age'      => $median_age,
            'male_pct'        => round( $male_pct, 2 ),
            'female_pct'      => round( $female_pct, 2 ),
            'density_label'   => $density_label,
            'age_groups'      => $age_groups,
            'education'       => $edu_levels,
            // Employment
            'labor_force'     => (int)( $j['S2301_C01_001E'] ?? 0 ),
            'employment_rate' => round( (float)( $j['S2301_C03_001E'] ?? 0 ), 1 ),
            'unemployment_rate'=> round( (float)( $j['S2301_C04_001E'] ?? 0 ), 1 ),
            // Households
            'median_income'   => (int)( $h['B19013_001E'] ?? 0 ),
            'median_home_val' => (int)( $h['B25077_001E'] ?? 0 ),
            'total_units'     => (int)( $h['B25001_001E'] ?? 0 ),
            'occupied_units'  => (int)( $h['B25002_002E'] ?? 0 ),
            'vacant_units'    => (int)( $h['B25002_003E'] ?? 0 ),
        );

        set_transient( $cache_key, $result, 30 * DAY_IN_SECONDS );
        return $result;
    }

    // ── HELPERS ──────────────────────────────────────────────────────────

    private static function fetch_acs( $dataset, $vars, $state_fips, $place_fips, $key ) {
        $url = 'https://api.census.gov/data/2022/' . $dataset . '?' . http_build_query( array(
            'get' => 'NAME,' . $vars,
            'for' => 'place:' . $place_fips,
            'in'  => 'state:' . $state_fips,
            'key' => $key,
        ) );

        $resp = wp_remote_get( $url, array( 'timeout' => 10, 'user-agent' => 'AVD-Schools-Plugin/1.0' ) );
        if ( is_wp_error( $resp ) ) return null;
        if ( wp_remote_retrieve_response_code( $resp ) !== 200 ) return null;

        $rows = json_decode( wp_remote_retrieve_body( $resp ), true );
        if ( empty( $rows ) || count( $rows ) < 2 ) return null;

        $headers = $rows[0];
        $values  = $rows[1];
        return array_combine( $headers, $values );
    }

    private static function density_label( $pop ) {
        if ( $pop >= 50000 ) return 'HIGH';
        if ( $pop >= 15000 ) return 'MEDIUM';
        return 'LOW';
    }

    private static function state_to_abbr( $name ) {
        $map = array(
            'Alabama'=>'AL','Alaska'=>'AK','Arizona'=>'AZ','Arkansas'=>'AR','California'=>'CA',
            'Colorado'=>'CO','Connecticut'=>'CT','Delaware'=>'DE','Florida'=>'FL','Georgia'=>'GA',
            'Hawaii'=>'HI','Idaho'=>'ID','Illinois'=>'IL','Indiana'=>'IN','Iowa'=>'IA',
            'Kansas'=>'KS','Kentucky'=>'KY','Louisiana'=>'LA','Maine'=>'ME','Maryland'=>'MD',
            'Massachusetts'=>'MA','Michigan'=>'MI','Minnesota'=>'MN','Mississippi'=>'MS',
            'Missouri'=>'MO','Montana'=>'MT','Nebraska'=>'NE','Nevada'=>'NV','New Hampshire'=>'NH',
            'New Jersey'=>'NJ','New Mexico'=>'NM','New York'=>'NY','North Carolina'=>'NC',
            'North Dakota'=>'ND','Ohio'=>'OH','Oklahoma'=>'OK','Oregon'=>'OR','Pennsylvania'=>'PA',
            'Rhode Island'=>'RI','South Carolina'=>'SC','South Dakota'=>'SD','Tennessee'=>'TN',
            'Texas'=>'TX','Utah'=>'UT','Vermont'=>'VT','Virginia'=>'VA','Washington'=>'WA',
            'West Virginia'=>'WV','Wisconsin'=>'WI','Wyoming'=>'WY','District of Columbia'=>'DC',
        );
        $n = trim( $name );
        if ( strlen( $n ) === 2 ) return strtoupper( $n ); // Already abbreviation
        return $map[ $n ] ?? null;
    }
}

} // end class_exists
