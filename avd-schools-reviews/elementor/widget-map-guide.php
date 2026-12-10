<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AVDSR_Widget_Map_Guide extends \Elementor\Widget_Base {
    public function get_name()       { return 'avdsr_map_guide'; }
    public function get_title()      { return __( 'Map Guide', 'avd-schools-reviews' ); }
    public function get_icon()       { return 'eicon-google-maps'; }
    public function get_categories() { return array( 'avd-widgets' ); }
    public function get_keywords()   { return array( 'map', 'guide', 'community', 'area', 'avd', 'mapbox' ); }

    protected function register_controls() {

        // ── CONTENT TAB ──────────────────────────────────────────────────
        $this->start_controls_section( 'section_location', array(
            'label' => __( '📍 Location', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );

        $this->add_control( 'location', array(
            'label'       => __( 'Location', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'Marin County, CA',
            'placeholder' => 'e.g. Marin County, CA',
            'description' => __( 'County, city, or neighborhood. More specific = better boundary match.', 'avd-schools-reviews' ),
            'label_block' => true,
        ) );

        $this->add_control( 'area_name', array(
            'label'       => __( 'Display Name Override', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => '',
            'placeholder' => 'Auto-generated from location',
            'description' => __( 'Optional. If blank, shown name auto-derives from the location.', 'avd-schools-reviews' ),
            'label_block' => true,
        ) );

        $this->add_control( 'welcome_text', array(
            'label'   => __( 'Welcome Eyebrow Text', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'WELCOME TO',
            'label_block' => true,
        ) );

        $this->end_controls_section();

        // ── Map Settings ─────────────────────────────────────────────────
        $this->start_controls_section( 'section_map', array(
            'label' => __( '🗺️ Map Settings', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );

        $this->add_control( 'map_provider', array(
            'label'   => __( 'Map Provider', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'google',
            'options' => array(
                'google' => __( 'Google Maps', 'avd-schools-reviews' ),
                'mapbox' => __( 'Mapbox', 'avd-schools-reviews' ),
            ),
        ) );

        $this->add_control( 'mapbox_style', array(
            'label'   => __( 'Mapbox Style', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'streets-v12',
            'options' => array(
                'streets-v12'           => 'Streets',
                'outdoors-v12'          => 'Outdoors',
                'light-v11'             => 'Light',
                'dark-v11'              => 'Dark',
                'satellite-v9'          => 'Satellite',
                'satellite-streets-v12' => 'Satellite Streets',
            ),
            'condition' => array( 'map_provider' => 'mapbox' ),
        ) );

        $this->add_responsive_control( 'map_height', array(
            'label'      => __( 'Map Height', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', 'vh' ),
            'default'    => array( 'size' => 640, 'unit' => 'px' ),
            'range'      => array(
                'px' => array( 'min' => 300, 'max' => 1000 ),
                'vh' => array( 'min' => 30,  'max' => 100 ),
            ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-mg-map' => 'height: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->add_control( 'zoom', array(
            'label'       => __( 'Map Zoom (optional)', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'placeholder' => 'Auto-fit',
            'min' => 4, 'max' => 18,
        ) );

        $this->end_controls_section();

        // ── STYLE TAB: Section ───────────────────────────────────────────
        $this->start_controls_section( 'style_section', array(
            'label' => __( '🎨 Section', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_responsive_control( 'section_padding', array(
            'label'      => __( 'Padding', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-mg-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();

        // ── STYLE: Mask & Boundary ───────────────────────────────────────
        $this->start_controls_section( 'style_mask', array(
            'label' => __( '🌊 Boundary & Mask', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'mask_color', array(
            'label'   => __( 'Mask Color (outside boundary)', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#3b8aab',
        ) );

        $this->add_control( 'mask_opacity', array(
            'label'      => __( 'Mask Opacity', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'default'    => array( 'size' => 0.55 ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
        ) );

        $this->add_control( 'stroke_color', array(
            'label'   => __( 'Boundary Outline Color', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::COLOR,
            'default' => '#2a6177',
        ) );

        $this->add_control( 'stroke_width', array(
            'label'      => __( 'Boundary Outline Width', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'default'    => array( 'size' => 1.5 ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 6, 'step' => 0.5 ) ),
        ) );

        $this->end_controls_section();

        // ── STYLE: Welcome Banner ────────────────────────────────────────
        $this->start_controls_section( 'style_welcome', array(
            'label' => __( '📣 Welcome Banner', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'welcome_bg', array(
            'label'     => __( 'Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(20,20,20,0.78)',
            'selectors' => array( '{{WRAPPER}} .avdsr-mg-welcome' => 'background: {{VALUE}};' ),
        ) );

        $this->add_control( 'welcome_text_color', array(
            'label'     => __( 'Title Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-mg-welcome-name' => 'color: {{VALUE}};' ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'welcome_name_typo',
            'label'    => __( 'Title Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-mg-welcome-name',
        ) );

        $this->add_control( 'welcome_eyebrow_color', array(
            'label'     => __( 'Eyebrow Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-mg-welcome-eyebrow' => 'color: {{VALUE}};' ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'welcome_eyebrow_typo',
            'label'    => __( 'Eyebrow Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-mg-welcome-eyebrow',
        ) );

        $this->add_responsive_control( 'welcome_padding', array(
            'label'      => __( 'Padding', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em' ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-mg-welcome' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
        ) );

        $this->add_control( 'welcome_min_width', array(
            'label'      => __( 'Min Width', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'default'    => array( 'size' => 320, 'unit' => 'px' ),
            'range'      => array( 'px' => array( 'min' => 200, 'max' => 600 ) ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-mg-welcome' => 'min-width: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();

        // ── STYLE: Category Tabs ─────────────────────────────────────────
        $this->start_controls_section( 'style_tabs', array(
            'label' => __( '🔘 Category Tabs', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'tab_bg', array(
            'label'     => __( 'Inactive Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#111111',
            'selectors' => array( '{{WRAPPER}} .avdsr-mg-tab' => 'background: {{VALUE}};' ),
        ) );

        $this->add_control( 'tab_color', array(
            'label'     => __( 'Inactive Icon Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => array( '{{WRAPPER}} .avdsr-mg-tab' => 'color: {{VALUE}};' ),
        ) );

        $this->add_control( 'tab_active_bg', array(
            'label'     => __( 'Active Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => array( '{{WRAPPER}} .avdsr-mg-tab[aria-pressed="true"]' => 'background: {{VALUE}};' ),
        ) );

        $this->add_control( 'tab_active_color', array(
            'label'     => __( 'Active Icon Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#111111',
            'selectors' => array( '{{WRAPPER}} .avdsr-mg-tab[aria-pressed="true"]' => 'color: {{VALUE}};' ),
        ) );

        $this->add_control( 'tab_size', array(
            'label'      => __( 'Tab Size', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'default'    => array( 'size' => 52, 'unit' => 'px' ),
            'range'      => array( 'px' => array( 'min' => 36, 'max' => 80 ) ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-mg-tab' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->add_control( 'tab_gap', array(
            'label'      => __( 'Spacing Between Tabs', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'default'    => array( 'size' => 14, 'unit' => 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-mg-tabs' => 'gap: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->add_control( 'tab_bottom_offset', array(
            'label'      => __( 'Distance From Bottom', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'default'    => array( 'size' => 28, 'unit' => 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-mg-tabs' => 'bottom: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $loc = trim( $s['location'] ?? '' );
        if ( ! $loc ) {
            echo '<div class="avdsr-mg-error">⚠ Set a location.</div>';
            return;
        }

        $height = '640px';
        if ( ! empty( $s['map_height']['size'] ) ) {
            $height = $s['map_height']['size'] . ( $s['map_height']['unit'] ?? 'px' );
        }

        $atts = array(
            'location'     => $loc,
            'area_name'    => $s['area_name']    ?? '',
            'welcome_text' => $s['welcome_text'] ?? 'WELCOME TO',
            'map_provider' => $s['map_provider'] ?? 'google',
            'mapbox_style' => $s['mapbox_style'] ?? 'streets-v12',
            'height'       => $height,
            'zoom'         => $s['zoom']         ?? '',
            'mask_color'   => $s['mask_color']   ?? '#3b8aab',
            'mask_opacity' => $s['mask_opacity']['size'] ?? '0.55',
            'stroke_color' => $s['stroke_color'] ?? '#2a6177',
            'stroke_width' => $s['stroke_width']['size'] ?? '1.5',
        );

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo AVDSR_Map_Guide_Shortcode::render( $atts );
    }

    protected function content_template() { ?>
        <# var loc = settings.location || 'Marin County, CA'; var name = settings.area_name || loc; #>
        <div style="padding:32px;background:#f0f4f7;border-radius:12px;text-align:center;border:2px dashed #b8c9c2;min-height:200px;display:flex;flex-direction:column;align-items:center;justify-content:center;">
          <div style="font-size:2.4rem;margin-bottom:10px;">🗺️</div>
          <div style="font-size:.7rem;font-weight:700;letter-spacing:.2em;color:rgba(0,0,0,.5);margin-bottom:6px;">{{ settings.welcome_text || 'WELCOME TO' }}</div>
          <strong style="font-family:Georgia,serif;font-size:1.6rem;letter-spacing:.06em;text-transform:uppercase;color:#111;">{{ name }}</strong>
          <p style="font-size:.75rem;color:#888;margin-top:12px;">Interactive map guide renders on the frontend ({{ settings.map_provider || 'google' }})</p>
        </div>
    <?php }
}
