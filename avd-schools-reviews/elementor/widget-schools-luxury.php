<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AVDSR_Widget_Schools_Luxury extends \Elementor\Widget_Base {
    public function get_name()       { return 'avdsr_schools_luxury'; }
    public function get_title()      { return __( 'Schools List (Luxury)', 'avd-schools-reviews' ); }
    public function get_icon()       { return 'eicon-bullet-list'; }
    public function get_categories() { return array( 'avd-widgets' ); }
    public function get_keywords()   { return array( 'schools', 'luxury', 'list', 'avd', 'real estate' ); }

    protected function register_controls() {

        // ── CONTENT ──────────────────────────────────────────────────────
        $this->start_controls_section( 'section_location', array(
            'label' => __( '📍 Location', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'area_name', array(
            'label'   => __( 'City / Area Name', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Westport',
            'label_block' => true,
        ) );
        $this->add_control( 'state', array(
            'label'   => __( 'State', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'CT',
            'label_block' => true,
        ) );
        $this->add_control( 'limit', array(
            'label'   => __( 'Max Schools to Load', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 12,
            'min' => 3, 'max' => 24,
        ) );

        $this->add_control( 'default_visible', array(
            'label'       => __( 'Default Visible (before Show More)', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => 8,
            'min'         => 1,
            'max'         => 24,
            'description' => __( 'Number of schools shown before the "Show More" button appears.', 'avd-schools-reviews' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_text', array(
            'label' => __( '✏️ Text', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'title', array(
            'label'   => __( 'Section Title', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '',
            'placeholder' => 'e.g. Schools in Westport, CT',
            'label_block' => true,
        ) );
        $this->add_control( 'description', array(
            'label'   => __( 'Description', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'The following schools are within or nearby {location}. The rating and statistics can serve as a starting point to make baseline comparisons on the right schools for your family.',
            'label_block' => true,
            'rows' => 3,
        ) );
        $this->add_control( 'attribution', array(
            'label'   => __( 'Data Attribution', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Data provided by Google Places.',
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
            'selector' => '{{WRAPPER}} .avdsr-sl-wrap',
        ) );
        $this->add_responsive_control( 'section_padding', array(
            'label'      => __( 'Padding', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-sl-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_title', array(
            'label' => __( '🔤 Title', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'title_color', array(
            'label'     => __( 'Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-title' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'title_typo',
            'selector' => '{{WRAPPER}} .avdsr-sl-title',
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_tabs', array(
            'label' => __( '🔘 Filter Tabs', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'tab_inactive_bg', array(
            'label'     => __( 'Inactive Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-tab:not(.avdsr-sl-tab--active)' => 'background: {{VALUE}};' ),
        ) );

        $this->add_control( 'tab_active_bg', array(
            'label'     => __( 'Active Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-tab--active' => 'background: {{VALUE}}; border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_active_color', array(
            'label'     => __( 'Active Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-tab--active' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_border_color', array(
            'label'     => __( 'Inactive Border Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-tab' => 'border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_color', array(
            'label'     => __( 'Inactive Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-tab' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_radius', array(
            'label'      => __( 'Border Radius', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-sl-tab' => 'border-radius: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'tab_typo',
            'label'    => __( 'Tab Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-sl-tab',
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_rows', array(
            'label' => __( '📋 School Rows', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'row_border_color', array(
            'label'     => __( 'Row Border Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sl-row'        => 'border-color: {{VALUE}};',
                '{{WRAPPER}} .avdsr-sl-table-head' => 'border-color: {{VALUE}};',
            ),
        ) );
        $this->add_control( 'row_hover_bg', array(
            'label'     => __( 'Row Hover Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-row:hover' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'name_color', array(
            'label'     => __( 'School Name Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-name' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'name_typo',
            'label'    => __( 'School Name Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-sl-name',
        ) );
        $this->add_control( 'address_color', array(
            'label'     => __( 'Address Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-address' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'badge_color', array(
            'label'     => __( 'Badge Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-badge' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'badge_border_color', array(
            'label'     => __( 'Badge Border Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-badge' => 'border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'star_color', array(
            'label'     => __( 'Star Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-star--full path' => 'fill: {{VALUE}}; stroke: {{VALUE}};' ),
        ) );
        $this->add_control( 'icon_bg', array(
            'label'     => __( 'Icon Circle Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-icon' => 'background: {{VALUE}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_showmore', array(
            'label' => __( '🔽 Show More Button', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'showmore_bg', array(
            'label'     => __( 'Button Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-showmore' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'showmore_color', array(
            'label'     => __( 'Button Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-showmore' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'showmore_radius', array(
            'label'      => __( 'Border Radius', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-sl-showmore' => 'border-radius: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'showmore_typo',
            'label'    => __( 'Button Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-sl-showmore',
        ) );
        $this->end_controls_section();
    }

    protected function render() {
        $s    = $this->get_settings_for_display();
        $area = trim( $s['area_name'] ?? '' );
        $state = trim( $s['state'] ?? '' );
        $loc  = $area . ( $state ? ', ' . $state : '' );
        if ( ! $loc ) {
            echo '<div class="avdsr-sl-error">⚠ Set an Area Name.</div>';
            return;
        }
        $atts = array(
            'location'        => $loc,
            'limit'           => $s['limit']            ?? 12,
            'default_visible' => $s['default_visible']  ?? 8,
            'title'           => $s['title']            ?? '',
            'description'     => $s['description']      ?? '',
            'attribution'     => $s['attribution']      ?? '',
        );
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo AVDSR_Schools_Luxury_Shortcode::render( $atts );
    }

    protected function content_template() { ?>
        <# var area = settings.area_name || 'Westport'; var st = settings.state || 'CT'; #>
        <div style="padding:28px;border-radius:12px;text-align:center;border:2px dashed #ddd;">
          <div style="font-size:2rem;margin-bottom:8px;">🏛</div>
          <strong style="font-size:.9rem;">Schools in {{ area }}, {{ st }}</strong>
          <p style="font-size:.75rem;color:#aaa;margin-top:8px;">Luxury school list renders on the frontend.</p>
        </div>
    <?php }
}
