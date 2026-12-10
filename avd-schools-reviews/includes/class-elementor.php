<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_Elementor' ) ) {

class AVDSR_Elementor {

    public static function init() {
        /*
         * Hook directly onto elementor/init — this fires reliably after
         * Elementor bootstraps itself, regardless of plugin load order.
         * We do NOT use 'elementor/loaded' because by the time plugins_loaded
         * runs our boot function, that action has already fired.
         */
        add_action( 'elementor/init', array( __CLASS__, 'setup' ) );
    }

    public static function setup() {
        // Register custom widget category
        add_action(
            'elementor/elements/categories_registered',
            array( __CLASS__, 'register_category' )
        );

        // Support Elementor 3.5+ (register) and older (<3.5, widgets_registered)
        add_action( 'elementor/widgets/register',          array( __CLASS__, 'register_widgets' ) );
        add_action( 'elementor/widgets/widgets_registered', array( __CLASS__, 'register_widgets_legacy' ) );
    }

    public static function register_category( $elements_manager ) {
        $elements_manager->add_category(
            'avd-widgets',
            array(
                'title' => __( 'AVD Schools & Reviews', 'avd-schools-reviews' ),
                'icon'  => 'fa fa-graduation-cap',
            )
        );
    }

    /**
     * Elementor >= 3.5 — receives $widgets_manager as argument.
     */
    public static function register_widgets( $widgets_manager ) {
        self::load_widget_files();
        $widgets_manager->register( new AVDSR_Widget_Schools() );
        $widgets_manager->register( new AVDSR_Widget_Around() );
        $widgets_manager->register( new AVDSR_Widget_WalkScore() );
        $widgets_manager->register( new AVDSR_Widget_Schools_Luxury() );
        $widgets_manager->register( new AVDSR_Widget_Demographics() );
        $widgets_manager->register( new AVDSR_Widget_Around_List() );
        $widgets_manager->register( new AVDSR_Widget_Map_Guide() );
        $widgets_manager->register( new AVDSR_Widget_Edu_Schools() );
    }

    /**
     * Elementor < 3.5 — uses global Plugin instance.
     * Guard prevents double-registration when both hooks fire.
     */
    public static function register_widgets_legacy() {
        // Only run if the modern hook did NOT already run
        if ( did_action( 'elementor/widgets/register' ) ) {
            return;
        }
        self::load_widget_files();
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new AVDSR_Widget_Schools() );
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new AVDSR_Widget_Around() );
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new AVDSR_Widget_WalkScore() );
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new AVDSR_Widget_Schools_Luxury() );
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new AVDSR_Widget_Demographics() );
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new AVDSR_Widget_Around_List() );
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new AVDSR_Widget_Map_Guide() );
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new AVDSR_Widget_Edu_Schools() );
    }

    private static function load_widget_files() {
        static $loaded = false;
        if ( $loaded ) return;
        $loaded = true;
        require_once AVDSR_PATH . 'elementor/widget-schools.php';
        require_once AVDSR_PATH . 'elementor/widget-around.php';
        require_once AVDSR_PATH . 'elementor/widget-walkscore.php';
        require_once AVDSR_PATH . 'elementor/widget-schools-luxury.php';
        require_once AVDSR_PATH . 'elementor/widget-demographics.php';
        require_once AVDSR_PATH . 'elementor/widget-around-list.php';
        require_once AVDSR_PATH . 'elementor/widget-map-guide.php';
        require_once AVDSR_PATH . 'elementor/widget-edu-schools.php';
    }
}

} // end class_exists guard
