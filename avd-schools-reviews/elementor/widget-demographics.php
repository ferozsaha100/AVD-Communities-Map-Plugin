<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AVDSR_Widget_Demographics extends \Elementor\Widget_Base {
    public function get_name()       { return 'avdsr_demographics'; }
    public function get_title()      { return __( 'Demographics & Employment', 'avd-schools-reviews' ); }
    public function get_icon()       { return 'eicon-barcode'; }
    public function get_categories() { return array( 'avd-widgets' ); }
    public function get_keywords()   { return array( 'demographics', 'population', 'census', 'employment', 'avd' ); }

    protected function register_controls() {

        // ── CONTENT ──────────────────────────────────────────────────────
        $this->start_controls_section( 'section_location', array(
            'label' => __( '📍 Location', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'area_name', array(
            'label'   => __( 'City / Area', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Norwalk',
            'label_block' => true,
        ) );
        $this->add_control( 'state', array(
            'label'   => __( 'State', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'CT',
            'description' => __( 'US state abbreviation (CT, MI, TX…) or full name', 'avd-schools-reviews' ),
            'label_block' => true,
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_text', array(
            'label' => __( '✏️ Text', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'title', array(
            'label'   => __( 'Title Override', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '',
            'placeholder' => 'Auto-generated if blank',
            'label_block' => true,
        ) );
        $this->end_controls_section();

        // ── STYLE ────────────────────────────────────────────────────────
        $this->start_controls_section( 'style_section', array(
            'label' => __( '🎨 Section', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_group_control( \Elementor\Group_Control_Background::get_type(), array(
            'name'     => 'section_bg',
            'types'    => array( 'classic', 'gradient' ),
            'selector' => '{{WRAPPER}} .avdsr-dem-wrap',
        ) );
        $this->add_responsive_control( 'section_padding', array(
            'label'      => __( 'Padding', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-dem-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_title', array(
            'label' => __( '🔤 Title', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'title_color', array(
            'label'     => __( 'Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-dem-title' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'title_typo',
            'selector' => '{{WRAPPER}} .avdsr-dem-title',
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_tabs', array(
            'label' => __( '🔘 Tabs', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'tab_active_bg', array(
            'label'     => __( 'Active Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-dem-tab--active' => 'background: {{VALUE}}; border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_active_color', array(
            'label'     => __( 'Active Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-dem-tab--active' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_color', array(
            'label'     => __( 'Inactive Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-dem-tab' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_border_color', array(
            'label'     => __( 'Border Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-dem-tab' => 'border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_radius', array(
            'label'      => __( 'Border Radius', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 50 ) ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-dem-tab' => 'border-radius: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_stats', array(
            'label' => __( '📊 Stats', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'stat_val_color', array(
            'label'     => __( 'Value Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-dem-stat-val' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'stat_val_typo',
            'label'    => __( 'Value Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-dem-stat-val',
        ) );
        $this->add_control( 'stat_label_color', array(
            'label'     => __( 'Label Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-dem-stat-label' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'divider_color', array(
            'label'     => __( 'Divider Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-dem-divider'  => 'background: {{VALUE}};',
                '{{WRAPPER}} .avdsr-dem-stat-sep' => 'background: {{VALUE}};',
            ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_bars', array(
            'label' => __( '📈 Chart Bars', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'bar_fill_color', array(
            'label'     => __( 'Bar Fill Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-dem-bar-fill' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'bar_bg_color', array(
            'label'     => __( 'Bar Track Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-dem-bar-track' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'bar_label_color', array(
            'label'     => __( 'Bar Label Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-dem-bar-label' => 'color: {{VALUE}};' ),
        ) );
        $this->end_controls_section();
    }

    protected function render() {
        $s     = $this->get_settings_for_display();
        $area  = trim( $s['area_name'] ?? '' );
        $state = trim( $s['state']     ?? '' );
        $loc   = $area . ( $state ? ', ' . $state : '' );
        if ( ! $loc ) {
            echo '<div class="avdsr-dem-error">⚠ Set an Area Name.</div>';
            return;
        }
        $atts = array(
            'location' => $loc,
            'title'    => $s['title'] ?? '',
        );
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo AVDSR_Demographics_Shortcode::render( $atts );
    }

    protected function content_template() { ?>
        <# var area = settings.area_name || 'Norwalk'; var st = settings.state || 'CT'; #>
        <div style="padding:28px;border-radius:12px;text-align:center;border:2px dashed #ddd;">
          <div style="font-size:2rem;margin-bottom:8px;">📊</div>
          <strong style="font-size:.9rem;">Demographics — {{ area }}, {{ st }}</strong>
          <p style="font-size:.75rem;color:#aaa;margin-top:8px;">Census data renders on the frontend.</p>
        </div>
    <?php }
}
