<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AVDSR_Widget_Around extends \Elementor\Widget_Base {

    public function get_name()       { return 'avdsr_around'; }
    public function get_title()      { return __( 'Around The Area', 'avd-schools-reviews' ); }
    public function get_icon()       { return 'eicon-map-pin'; }
    public function get_categories() { return array( 'avd-widgets' ); }
    public function get_keywords()   { return array( 'around', 'business', 'reviews', 'yelp', 'avd', 'real estate' ); }

    // ── CONTROLS ─────────────────────────────────────────────────────────

    protected function register_controls() {

        /* ════════════════════════════════════════
           CONTENT TAB
        ════════════════════════════════════════ */

        // ── Location ──────────────────────────
        $this->start_controls_section( 'section_location', array(
            'label' => __( '📍 Location', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );

        $this->add_control( 'area_name', array(
            'label'       => __( 'Area / City Name', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'Canton',
            'placeholder' => 'e.g. Canton',
            'label_block' => true,
        ) );

        $this->add_control( 'state', array(
            'label'       => __( 'State', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'MI',
            'placeholder' => 'e.g. MI  or  Michigan',
            'label_block' => true,
        ) );

        $this->add_control( 'source', array(
            'label'   => __( 'Data Source', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'auto',
            'options' => array(
                'auto'   => __( 'Auto (Google → Yelp fallback)', 'avd-schools-reviews' ),
                'google' => __( 'Google Places only', 'avd-schools-reviews' ),
                'yelp'   => __( 'Yelp Fusion only', 'avd-schools-reviews' ),
            ),
        ) );

        $this->add_control( 'limit', array(
            'label'   => __( 'Results Per Category', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 10,
            'min'     => 3,
            'max'     => 20,
        ) );

        $this->end_controls_section();

        // ── Section Text ───────────────────────
        $this->start_controls_section( 'section_text', array(
            'label' => __( '✏️ Section Text', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );

        $this->add_control( 'title', array(
            'label'       => __( 'Section Title', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'Around The Area',
            'label_block' => true,
        ) );

        $this->add_control( 'subtitle', array(
            'label'       => __( 'Section Subtitle', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::TEXTAREA,
            'default'     => 'Browse the top rated businesses this area has to offer!',
            'label_block' => true,
            'rows'        => 2,
        ) );

        $this->end_controls_section();

        /* ════════════════════════════════════════
           STYLE TAB
        ════════════════════════════════════════ */

        // ── Section ───────────────────────────
        $this->start_controls_section( 'style_section', array(
            'label' => __( '🎨 Section', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'around_bg_color', array(
            'label'   => __( 'Section Background', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#2b2b2b',
        ) );

        $this->add_responsive_control( 'section_padding', array(
            'label'      => __( 'Section Padding', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-around' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();

        // ── Title ─────────────────────────────
        $this->start_controls_section( 'style_title', array(
            'label' => __( '🔤 Title', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'around_text_color', array(
            'label'   => __( 'Title Color', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
        ) );

        $this->add_control( 'around_subtitle_color', array(
            'label'   => __( 'Subtitle Color', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => 'rgba(255,255,255,0.55)',
        ) );

        $this->add_control( 'around_title_font', array(
            'label'   => __( 'Title Font Family', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::FONT,
            'default' => 'Cormorant Garamond',
        ) );

        $this->add_control( 'around_title_size', array(
            'label'      => __( 'Title Size', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'rem', 'px' ),
            'default'    => array( 'size' => 4, 'unit' => 'rem' ),
            'range'      => array(
                'rem' => array( 'min' => 1.5, 'max' => 9,   'step' => 0.1 ),
                'px'  => array( 'min' => 16,  'max' => 120, 'step' => 1   ),
            ),
        ) );

        $this->end_controls_section();

        // ── Category Tabs ──────────────────────
        $this->start_controls_section( 'style_tabs', array(
            'label' => __( '🗂️ Category Tabs', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'around_tab_bg', array(
            'label'   => __( 'Tab Background', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '',
            'description' => __( 'Default: transparent', 'avd-schools-reviews' ),
        ) );

        $this->add_control( 'around_tab_hover_bg', array(
            'label'   => __( 'Tab Hover Background', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '',
            'description' => __( 'Background when hovering a tab', 'avd-schools-reviews' ),
        ) );

        $this->add_control( 'around_tab_radius', array(
            'label'      => __( 'Tab Border Radius', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', 'em' ),
            'default'    => array( 'size' => 0, 'unit' => 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 50 ) ),
        ) );

        $this->add_control( 'around_tab_color', array(
            'label'     => __( 'Inactive Tab Label Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(255,255,255,0.45)',
            'separator' => 'before',
        ) );

        $this->add_control( 'around_tab_active_color', array(
            'label'   => __( 'Active Tab Label Color', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
        ) );

        $this->add_control( 'around_tab_accent_color', array(
            'label'   => __( 'Active Underline / Accent Color', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#c9a84c',
        ) );

        $this->end_controls_section();

        // ── Business Cards ─────────────────────
        $this->start_controls_section( 'style_cards', array(
            'label' => __( '🃏 Business Cards', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'around_card_bg', array(
            'label'   => __( 'Card Background', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#1a1a1a',
        ) );

        $this->add_control( 'around_card_name_color', array(
            'label'   => __( 'Business Name Color', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
        ) );

        $this->add_control( 'around_card_review_color', array(
            'label'   => __( 'Review Count Color', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => 'rgba(255,255,255,0.6)',
        ) );

        $this->add_control( 'around_star_color', array(
            'label'   => __( 'Star Color', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#f5a623',
        ) );

        $this->end_controls_section();

        // ── Navigation Arrows ──────────────────
        $this->start_controls_section( 'style_nav', array(
            'label' => __( '⬅️ Navigation Arrows', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'around_nav_bg', array(
            'label'   => __( 'Arrow Background', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#c9a84c',
        ) );

        $this->add_control( 'around_nav_color', array(
            'label'   => __( 'Arrow Icon Color', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
        ) );

        $this->end_controls_section();
    }

    // ── RENDER ───────────────────────────────────────────────────────────

    protected function render() {
        $s = $this->get_settings_for_display();

        $area  = trim( $s['area_name'] ?? '' );
        $state = trim( $s['state']     ?? '' );
        $loc   = $area . ( $state ? ', ' . $state : '' );

        if ( ! $loc ) {
            echo '<div class="avdsr-around-error">⚠ Please set an Area Name in the widget settings.</div>';
            return;
        }

        // Build style overrides from Elementor controls
        $title_size = '';
        if ( ! empty( $s['around_title_size']['size'] ) ) {
            $title_size = $s['around_title_size']['size'] . ( $s['around_title_size']['unit'] ?? 'rem' );
        }

        // Tab radius: convert Elementor slider to CSS string e.g. "8px"
        $tab_radius = '';
        if ( isset( $s['around_tab_radius']['size'] ) && $s['around_tab_radius']['size'] > 0 ) {
            $tab_radius = $s['around_tab_radius']['size'] . ( $s['around_tab_radius']['unit'] ?? 'px' );
        }

        $style_overrides = array_filter( array(
            'around_bg_color'          => $s['around_bg_color']          ?? '',
            'around_text_color'        => $s['around_text_color']         ?? '',
            'around_subtitle_color'    => $s['around_subtitle_color']     ?? '',
            'around_tab_bg'            => $s['around_tab_bg']             ?? '',
            'around_tab_hover_bg'      => $s['around_tab_hover_bg']       ?? '',
            'around_tab_radius'        => $tab_radius,
            'around_tab_color'         => $s['around_tab_color']          ?? '',
            'around_tab_active_color'  => $s['around_tab_active_color']   ?? '',
            'around_tab_accent_color'  => $s['around_tab_accent_color']   ?? '',
            'around_nav_bg'            => $s['around_nav_bg']             ?? '',
            'around_nav_color'         => $s['around_nav_color']          ?? '',
            'around_card_bg'           => $s['around_card_bg']            ?? '',
            'around_card_name_color'   => $s['around_card_name_color']    ?? '',
            'around_card_review_color' => $s['around_card_review_color']  ?? '',
            'around_star_color'        => $s['around_star_color']         ?? '',
            'around_title_font'        => $s['around_title_font']         ?? '',
            'around_title_size'        => $title_size,
            'around_title_text'        => $s['title']                     ?? '',
        ) );

        // Pass overrides to the shortcode via a static property
        AVDSR_Around_Shortcode::$elementor_overrides = $style_overrides;

        $atts = array(
            'location' => $loc,
            'limit'    => $s['limit']   ?? 10,
            'source'   => $s['source']  ?? 'auto',
            'title'    => $s['title']   ?? 'Around The Area',
            'subtitle' => $s['subtitle'] ?? 'Browse the top rated businesses this area has to offer!',
        );

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo AVDSR_Around_Shortcode::render( $atts );

        // Reset after render
        AVDSR_Around_Shortcode::$elementor_overrides = null;
    }

    protected function content_template() {
        ?>
        <# var area = settings.area_name || 'Canton'; var state = settings.state || 'MI'; #>
        <div style="padding:40px 24px;background:#2b2b2b;border-radius:12px;text-align:center;">
            <div style="font-size:2rem;margin-bottom:8px;">🍴</div>
            <strong style="font-size:1rem;color:#fff;display:block;">{{ settings.title || 'Around The Area' }}</strong>
            <p style="font-size:.8rem;color:rgba(255,255,255,.5);margin-top:4px;">{{ settings.subtitle }}</p>
            <p style="font-size:.75rem;color:rgba(255,255,255,.3);margin-top:12px;">Showing businesses near <strong style="color:rgba(255,255,255,.5);">{{ area }}, {{ state }}</strong></p>
        </div>
        <?php
    }
}
