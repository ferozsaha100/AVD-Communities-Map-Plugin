<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_Settings' ) ) {

class AVDSR_Settings {

    const OPTION_KEY = 'avdsr_settings';

    public static function defaults() {
        return array(
            // ── API Keys ──────────────────────────────────────────────────
            'api_key'                  => '',
            'yelp_api_key'             => '',
            'walk_score_api_key'       => '',
            'census_api_key'           => '',  // Free from api.census.gov/data/key_signup.html
            'mapbox_api_key'           => '',  // Optional, for Map Guide widget when using Mapbox provider
            'mapbox_style'             => 'streets-v12',

            // ── Around The Area Styles ────────────────────────────────────
            'around_bg_color'          => '#2b2b2b',
            'around_text_color'        => '#ffffff',
            'around_subtitle_color'    => 'rgba(255,255,255,0.55)',
            'around_tab_color'         => 'rgba(255,255,255,0.45)',
            'around_tab_active_color'  => '#ffffff',
            'around_tab_accent_color'  => '#c9a84c',
            'around_nav_bg'            => '#c9a84c',
            'around_nav_color'         => '#ffffff',
            'around_card_bg'           => '#1a1a1a',
            'around_card_name_color'   => '#ffffff',
            'around_card_review_color' => 'rgba(255,255,255,0.6)',
            'around_star_color'        => '#f5a623',
            'around_title_font'        => 'Cormorant Garamond',
            'around_title_text'        => 'Around The Area',
            'around_title_size'        => '4',
        );
    }

    public static function get( $key = null ) {
        $saved    = get_option( self::OPTION_KEY, array() );
        $settings = wp_parse_args( $saved, self::defaults() );
        return $key ? ( isset( $settings[ $key ] ) ? $settings[ $key ] : null ) : $settings;
    }

    public static function save( $data ) {
        $clean    = array();
        $defaults = self::defaults();
        foreach ( $defaults as $k => $v ) {
            if ( isset( $data[ $k ] ) ) {
                $clean[ $k ] = sanitize_text_field( $data[ $k ] );
            }
        }
        update_option( self::OPTION_KEY, $clean );
    }
}

} // end class_exists guard
