<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AVDSR_Widget_Around_List extends \Elementor\Widget_Base {
    public function get_name()       { return 'avdsr_around_list'; }
    public function get_title()      { return __( 'Around The Area (List)', 'avd-schools-reviews' ); }
    public function get_icon()       { return 'eicon-post-list'; }
    public function get_categories() { return array( 'avd-widgets' ); }
    public function get_keywords()   { return array( 'around', 'list', 'business', 'reviews', 'avd', 'points of interest' ); }

    protected function register_controls() {

        // ── CONTENT ──────────────────────────────────────────────────────
        $this->start_controls_section( 'section_location', array(
            'label' => __( '📍 Location', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'area_name', array(
            'label'   => __( 'Area / City Name', 'avd-schools-reviews' ),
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
            'label'   => __( 'Max per Category', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 20,
            'min' => 5, 'max' => 50,
        ) );
        $this->add_control( 'default_visible', array(
            'label'   => __( 'Default Visible (before Show More)', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 8,
            'min' => 1, 'max' => 30,
        ) );
        $this->add_control( 'show_image', array(
            'label'        => __( 'Show Business Photos', 'avd-schools-reviews' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_text', array(
            'label' => __( '✏️ Text', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'title', array(
            'label'   => __( 'Section Title', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Points of Interest',
            'label_block' => true,
        ) );
        $this->add_control( 'description', array(
            'label'   => __( 'Description', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => '',
            'label_block' => true,
            'rows' => 2,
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
            'selector' => '{{WRAPPER}} .avdsr-al-wrap',
        ) );
        $this->add_responsive_control( 'section_padding', array(
            'label'      => __( 'Padding', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-al-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_title', array(
            'label' => __( '🔤 Title', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'title_color', array(
            'label'     => __( 'Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-title' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'title_typo',
            'selector' => '{{WRAPPER}} .avdsr-al-title',
        ) );
        $this->add_control( 'desc_color', array(
            'label'     => __( 'Description Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-description' => 'color: {{VALUE}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_tabs', array(
            'label' => __( '🔘 Filter Tabs', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'tab_inactive_bg', array(
            'label'     => __( 'Inactive Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-tab:not(.avdsr-al-tab--active)' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_active_bg', array(
            'label'     => __( 'Active Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-tab--active' => 'background: {{VALUE}}; border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_active_color', array(
            'label'     => __( 'Active Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-tab--active' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_color', array(
            'label'     => __( 'Inactive Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-tab' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_border_color', array(
            'label'     => __( 'Inactive Border Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-tab' => 'border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_radius', array(
            'label'      => __( 'Border Radius', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-al-tab' => 'border-radius: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'tab_typo',
            'selector' => '{{WRAPPER}} .avdsr-al-tab',
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_rows', array(
            'label' => __( '📋 List Rows', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'row_border_color', array(
            'label'     => __( 'Row Border Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-al-row'        => 'border-color: {{VALUE}};',
                '{{WRAPPER}} .avdsr-al-table-head' => 'border-color: {{VALUE}};',
            ),
        ) );
        $this->add_control( 'row_hover_bg', array(
            'label'     => __( 'Row Hover Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-row:hover' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'name_color', array(
            'label'     => __( 'Business Name Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-name' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'name_typo',
            'selector' => '{{WRAPPER}} .avdsr-al-name',
        ) );
        $this->add_control( 'badge_color', array(
            'label'     => __( 'Badge Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-badge' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'badge_bg', array(
            'label'     => __( 'Badge Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-badge' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'star_color', array(
            'label'     => __( 'Star Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-star--full path, {{WRAPPER}} .avdsr-al-star--half path' => 'fill: {{VALUE}}; stroke: {{VALUE}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_showmore', array(
            'label' => __( '🔽 Show More Button', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'showmore_bg', array(
            'label'     => __( 'Button Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-showmore' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'showmore_color', array(
            'label'     => __( 'Button Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-al-showmore' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'showmore_radius', array(
            'label'      => __( 'Border Radius', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-al-showmore' => 'border-radius: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'showmore_typo',
            'selector' => '{{WRAPPER}} .avdsr-al-showmore',
        ) );
        $this->end_controls_section();
    }

    protected function render() {
        $s     = $this->get_settings_for_display();
        $area  = trim( $s['area_name'] ?? '' );
        $state = trim( $s['state']     ?? '' );
        $loc   = $area . ( $state ? ', ' . $state : '' );
        if ( ! $loc ) {
            echo '<div class="avdsr-al-error">⚠ Set an Area Name.</div>';
            return;
        }
        $atts = array(
            'location'        => $loc,
            'title'           => $s['title']           ?? 'Points of Interest',
            'description'     => $s['description']     ?? '',
            'source'          => $s['source']          ?? 'auto',
            'limit'           => $s['limit']           ?? 20,
            'default_visible' => $s['default_visible'] ?? 8,
            'show_image'      => ( $s['show_image'] ?? 'yes' ) === 'yes' ? '1' : '0',
        );
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo AVDSR_Around_List_Shortcode::render( $atts );
    }

    protected function content_template() { ?>
        <# var area = settings.area_name || 'Westport'; var st = settings.state || 'CT'; #>
        <div style="padding:28px;border-radius:12px;text-align:center;border:2px dashed #ddd;">
          <div style="font-size:2rem;margin-bottom:8px;">📍</div>
          <strong style="font-size:.9rem;">{{ settings.title || 'Points of Interest' }}</strong>
          <p style="font-size:.75rem;color:#aaa;margin-top:8px;">Around {{ area }}, {{ st }} — list renders on the frontend.</p>
        </div>
    <?php }
}
