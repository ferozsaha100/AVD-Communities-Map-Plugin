<?php
/**
 * Plugin Name:       AVD Schools and Reviews
 * Plugin URI:        https://agentviewdigital.com
 * Description:       Schools In The Area listing and Google/Yelp business review slider. Drop shortcodes on any page to display live school data and local business carousels.
 * Version:           1.3.1
 * Author:            Feroj Hossain — Agent View Digital
 * Author URI:        https://agentviewdigital.com
 * License:           GPL-2.0+
 * Text Domain:       avd-schools-reviews
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'AVDSR_VERSION', '1.3.1' );
define( 'AVDSR_PATH',    plugin_dir_path( __FILE__ ) );
define( 'AVDSR_URL',     plugin_dir_url( __FILE__ ) );

/**
 * Cache-busting helper — returns a version string that changes whenever the
 * file actually changes on disk. This makes browser/CDN caches honor updates
 * without manual purges. Falls back to AVDSR_VERSION if file missing.
 */
if ( ! function_exists( 'avdsr_asset_ver' ) ) {
    function avdsr_asset_ver( $rel_path ) {
        $abs = AVDSR_PATH . ltrim( $rel_path, '/' );
        if ( file_exists( $abs ) ) {
            return AVDSR_VERSION . '.' . filemtime( $abs );
        }
        return AVDSR_VERSION;
    }
}

require_once AVDSR_PATH . 'includes/class-settings.php';
require_once AVDSR_PATH . 'includes/class-schools-shortcode.php';
require_once AVDSR_PATH . 'includes/class-school-classifier.php';
require_once AVDSR_PATH . 'includes/class-edu-schools-shortcode.php';
require_once AVDSR_PATH . 'includes/class-around-shortcode.php';
require_once AVDSR_PATH . 'includes/class-around-list-shortcode.php';
require_once AVDSR_PATH . 'includes/class-map-guide-shortcode.php';
require_once AVDSR_PATH . 'includes/class-walkscore-shortcode.php';
require_once AVDSR_PATH . 'includes/class-schools-luxury-shortcode.php';
require_once AVDSR_PATH . 'includes/class-demographics-shortcode.php';
require_once AVDSR_PATH . 'includes/class-admin.php';
require_once AVDSR_PATH . 'includes/class-elementor.php';

add_action( 'plugins_loaded', 'avdsr_boot' );
if ( ! function_exists( 'avdsr_boot' ) ) {
    function avdsr_boot() {
        AVDSR_Admin::init();
        AVDSR_Schools_Shortcode::init();
        AVDSR_Edu_Schools_Shortcode::init();
        AVDSR_Around_Shortcode::init();
        AVDSR_Around_List_Shortcode::init();
        AVDSR_Map_Guide_Shortcode::init();
        AVDSR_WalkScore_Shortcode::init();
        AVDSR_Schools_Luxury_Shortcode::init();
        AVDSR_Demographics_Shortcode::init();
        AVDSR_Elementor::init();
    }
}
