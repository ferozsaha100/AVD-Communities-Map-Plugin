<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_Admin' ) ) {

class AVDSR_Admin {

    public static function init() {
        add_action( 'admin_menu',            array( __CLASS__, 'register_menu' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
        add_action( 'admin_post_avdsr_save_settings', array( __CLASS__, 'handle_save_settings' ) );
        add_action( 'admin_post_avdsr_purge_cache',   array( __CLASS__, 'handle_purge_cache' ) );
    }

    public static function register_menu() {
        add_theme_page(
            'AVD Schools and Reviews',
            'AVD Schools & Reviews',
            'manage_options',
            'avdsr-settings',
            array( __CLASS__, 'page_settings' )
        );
    }

    public static function enqueue_assets( $hook ) {
        if ( $hook !== 'appearance_page_avdsr-settings' ) return;

        wp_enqueue_style(  'avdsr-admin',  AVDSR_URL . 'admin/css/admin.css',  array(), AVDSR_VERSION );
        wp_enqueue_script( 'avdsr-admin',  AVDSR_URL . 'admin/js/admin.js', array( 'jquery' ), AVDSR_VERSION, true );
        wp_enqueue_style(  'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );
    }

    public static function page_settings() {
        $s     = AVDSR_Settings::get();
        $saved = isset( $_GET['saved'] );
        include AVDSR_PATH . 'admin/views/settings.php';
    }

    /**
     * Purge all plugin-level caches:
     * 1. Plugin transients (POIs, boundaries, school lists, demographics, etc.)
     * 2. Triggers known third-party cache plugins to flush
     * 3. Clears WordPress object cache
     */
    public static function handle_purge_cache() {
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

        $nonce = $_REQUEST['_wpnonce'] ?? '';
        if ( ! wp_verify_nonce( $nonce, 'avdsr_purge_cache' ) ) {
            wp_safe_redirect( add_query_arg( 'avdsr_msg', 'expired', wp_get_referer() ?: admin_url() ) );
            exit;
        }

        global $wpdb;

        // 1. Delete every plugin transient (matches name and timeout rows)
        $wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_avdsr_%' OR option_name LIKE '_transient_timeout_avdsr_%'" );

        // 2. Flush WP object cache
        wp_cache_flush();

        // 3. Trigger popular caching plugins to clear their cache
        // LiteSpeed Cache
        do_action( 'litespeed_purge_all' );
        // WP Rocket
        if ( function_exists( 'rocket_clean_domain' ) )   rocket_clean_domain();
        if ( function_exists( 'rocket_clean_minify' ) )   rocket_clean_minify();
        // W3 Total Cache
        if ( function_exists( 'w3tc_pgcache_flush' ) )    w3tc_pgcache_flush();
        if ( function_exists( 'w3tc_minify_flush' ) )     w3tc_minify_flush();
        // WP Super Cache
        if ( function_exists( 'wp_cache_clear_cache' ) )  wp_cache_clear_cache();
        // Autoptimize
        if ( class_exists( 'autoptimizeCache' ) && method_exists( 'autoptimizeCache', 'clearall' ) ) {
            autoptimizeCache::clearall();
        }
        // Breeze (Cloudways)
        do_action( 'breeze_clear_all_cache' );
        // SG Optimizer (SiteGround)
        if ( function_exists( 'sg_cachepress_purge_cache' ) ) sg_cachepress_purge_cache();
        // Cache Enabler
        if ( class_exists( 'Cache_Enabler' ) && method_exists( 'Cache_Enabler', 'clear_total_cache' ) ) {
            Cache_Enabler::clear_total_cache();
        }

        wp_safe_redirect( add_query_arg( 'avdsr_msg', 'cache_purged', wp_get_referer() ?: admin_url() ) );
        exit;
    }

    public static function handle_save_settings() {
        // Capability check
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You do not have permission to do this.', 'avd-schools-reviews' ) );
        }

        // Nonce check — redirect back with error instead of wp_die (avoids "link expired" dead end)
        if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( $_POST['_wpnonce'], 'avdsr_save_settings' ) ) {
            wp_redirect( admin_url( 'themes.php?page=avdsr-settings&nonce_error=1' ) );
            exit;
        }

        AVDSR_Settings::save( $_POST );
        wp_redirect( admin_url( 'themes.php?page=avdsr-settings&saved=1' ) );
        exit;
    }
}

} // end class_exists guard
