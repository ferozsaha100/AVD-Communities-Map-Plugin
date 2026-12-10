<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AVDSR_Widget_WalkScore extends \Elementor\Widget_Base {
    public function get_name()       { return 'avdsr_walkscore'; }
    public function get_title()      { return __( 'Walk Score', 'avd-schools-reviews' ); }
    public function get_icon()       { return 'eicon-walk'; }
    public function get_categories() { return array( 'avd-widgets' ); }
    public function get_keywords()   { return array( 'walk score', 'walkability', 'transit', 'bike', 'avd' ); }

    protected function register_controls() {

        // ── CONTENT ──────────────────────────────────────────────────────
        $this->start_controls_section( 'section_location', array(
            'label' => __( '📍 Location', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'area_name', array(
            'label' => __( 'Area / City Name', 'avd-schools-reviews' ),
            'type'  => \Elementor\Controls_Manager::TEXT,
            'default' => 'Norwalk, CT',
            'placeholder' => 'e.g. Norwalk, CT',
            'label_block' => true,
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_text', array(
            'label' => __( '✏️ Text', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'title', array(
            'label'   => __( 'Title', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '',
            'placeholder' => 'e.g. Around Norwalk, CT',
            'label_block' => true,
        ) );
        $this->add_control( 'subtitle', array(
            'label'   => __( 'Subtitle / Description', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => '',
            'label_block' => true,
            'rows' => 2,
        ) );
        $this->add_control( 'show_link', array(
            'label'   => __( 'Show Walk Score Attribution Link', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'return_value' => 'yes',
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
            'selector' => '{{WRAPPER}} .avdsr-ws-wrap',
        ) );
        $this->add_responsive_control( 'section_padding', array(
            'label'      => __( 'Padding', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-ws-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_title', array(
            'label' => __( '🔤 Title', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'title_color', array(
            'label'     => __( 'Title Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-ws-title' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'title_typo',
            'selector' => '{{WRAPPER}} .avdsr-ws-title',
        ) );
        $this->add_control( 'subtitle_color', array(
            'label'     => __( 'Subtitle Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-ws-subtitle' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'subtitle_typo',
            'selector' => '{{WRAPPER}} .avdsr-ws-subtitle',
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_circle', array(
            'label' => __( '⭕ Score Circles', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'circle_size', array(
            'label'      => __( 'Circle Size', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'default'    => array( 'size' => 62, 'unit' => 'px' ),
            'range'      => array( 'px' => array( 'min' => 40, 'max' => 120 ) ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-ws-circle' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
            ),
        ) );
        $this->add_control( 'circle_border_color', array(
            'label'     => __( 'Circle Border Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-ws-circle' => 'border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'circle_border_width', array(
            'label'      => __( 'Circle Border Width', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 1, 'max' => 5 ) ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-ws-circle' => 'border-width: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_control( 'num_color', array(
            'label'     => __( 'Score Number Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-ws-num' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'num_typo',
            'label'    => __( 'Score Number Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-ws-num',
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_labels', array(
            'label' => __( '🏷️ Labels', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'label_color', array(
            'label'     => __( 'Description Label Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-ws-label' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'label_typo',
            'selector' => '{{WRAPPER}} .avdsr-ws-label',
        ) );
        $this->add_control( 'sub_color', array(
            'label'     => __( 'Sub-label Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-ws-sub' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'link_color', array(
            'label'     => __( 'Icon Link Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-ws-icon-link' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'divider_color', array(
            'label'     => __( 'Divider Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-ws-divider' => 'background: {{VALUE}};',
                '{{WRAPPER}} .avdsr-ws-sep'     => 'background: {{VALUE}};',
            ),
        ) );
        $this->end_controls_section();
    }

    protected function render() {
        $s    = $this->get_settings_for_display();
        $loc  = trim( $s['area_name'] ?? '' );
        if ( ! $loc ) {
            echo '<div class="avdsr-ws-error">⚠ Set an Area Name in the widget settings.</div>';
            return;
        }
        $atts = array(
            'location'  => $loc,
            'title'     => $s['title']    ?? '',
            'subtitle'  => $s['subtitle'] ?? '',
            'show_link' => ( $s['show_link'] ?? 'yes' ) === 'yes' ? '1' : '0',
        );
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo AVDSR_WalkScore_Shortcode::render( $atts );
    }

    protected function content_template() { ?>
        <# var loc = settings.area_name || 'Your City'; #>
        <div style="padding:28px;background:#fff;border-radius:12px;text-align:center;border:2px dashed #ddd;">
          <div style="font-size:2rem;margin-bottom:8px;">🚶</div>
          <strong style="font-size:.9rem;color:#111;">Walk Score — {{ loc }}</strong>
          <p style="font-size:.75rem;color:#aaa;margin-top:8px;">Walk, Transit &amp; Bike scores will load on the frontend.</p>
        </div>
    <?php }
}
