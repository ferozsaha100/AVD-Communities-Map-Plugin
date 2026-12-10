<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AVDSR_Widget_Edu_Schools extends \Elementor\Widget_Base {
    public function get_name()       { return 'avdsr_edu_schools'; }
    public function get_title()      { return __( 'Educational Schools', 'avd-schools-reviews' ); }
    public function get_icon()       { return 'eicon-site-identity'; }
    public function get_categories() { return array( 'avd-widgets' ); }
    public function get_keywords()   { return array( 'schools', 'k-12', 'education', 'public', 'private', 'elementary', 'middle', 'high', 'avd' ); }

    protected function register_controls() {

        // ── CONTENT: Location ────────────────────────────────────────────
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
            'label'       => __( 'Schools to Scan', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => 60,
            'min' => 20, 'max' => 60,
            'description' => __( 'Larger = more thorough K-12 filtering (up to 60). Non-academic results are excluded automatically.', 'avd-schools-reviews' ),
        ) );
        $this->end_controls_section();

        // ── CONTENT: Layout ──────────────────────────────────────────────
        $this->start_controls_section( 'section_layout', array(
            'label' => __( '🎚️ Layout', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'layout', array(
            'label'   => __( 'Display Style', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'default' => 'luxury',
            'options' => array(
                'luxury'  => array( 'title' => __( 'Luxury (table + pill tabs)', 'avd-schools-reviews' ), 'icon' => 'eicon-table' ),
                'classic' => array( 'title' => __( 'Classic (rows + dropdown)', 'avd-schools-reviews' ), 'icon' => 'eicon-post-list' ),
            ),
            'toggle' => false,
        ) );
        $this->add_control( 'default_visible', array(
            'label'     => __( 'Default Visible (Luxury only)', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::NUMBER,
            'default'   => 8,
            'min' => 1, 'max' => 30,
            'condition' => array( 'layout' => 'luxury' ),
        ) );
        $this->end_controls_section();

        // ── CONTENT: Filtering ───────────────────────────────────────────
        $this->start_controls_section( 'section_filter', array(
            'label' => __( '🎓 K-12 Filtering', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'use_nces', array(
            'label'        => __( 'Cross-check with NCES data', 'avd-schools-reviews' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
            'description'  => __( 'More accurate public/private classification, slightly slower first load.', 'avd-schools-reviews' ),
        ) );
        $this->add_control( 'ambiguous', array(
            'label'   => __( 'Unclassifiable Schools', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'public',
            'options' => array(
                'public'   => __( 'Show as Public (default)', 'avd-schools-reviews' ),
                'all_only' => __( 'Show under "All" only', 'avd-schools-reviews' ),
                'exclude'  => __( 'Exclude entirely', 'avd-schools-reviews' ),
            ),
            'description' => __( 'What to do when a school can\'t be confidently classified as public or private.', 'avd-schools-reviews' ),
        ) );
        $this->end_controls_section();

        // ── CONTENT: Text ────────────────────────────────────────────────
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
        $this->add_control( 'subtitle', array(
            'label'     => __( 'Subtitle (Classic)', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::TEXTAREA,
            'default'   => 'Browse local public and private K-12 schools, with ratings and details.',
            'label_block' => true, 'rows' => 2,
            'condition' => array( 'layout' => 'classic' ),
        ) );
        $this->add_control( 'description', array(
            'label'     => __( 'Description (Luxury)', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::TEXTAREA,
            'default'   => 'The following K-12 schools are within or nearby {location}. Ratings and details can serve as a starting point when comparing schools for your family.',
            'label_block' => true, 'rows' => 3,
            'condition' => array( 'layout' => 'luxury' ),
        ) );
        $this->add_control( 'attribution', array(
            'label'     => __( 'Attribution (Luxury)', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::TEXT,
            'default'   => 'Data provided by Google Places.',
            'label_block' => true,
            'condition' => array( 'layout' => 'luxury' ),
        ) );
        $this->end_controls_section();

        // ══ STYLE: SECTION BACKGROUND ════════════════════════════════════
        $this->start_controls_section( 'style_section', array(
            'label' => __( '🎨 Section Background', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_group_control( \Elementor\Group_Control_Background::get_type(), array(
            'name'     => 'section_bg',
            'label'    => __( 'Background', 'avd-schools-reviews' ),
            'types'    => array( 'classic', 'gradient' ),
            'selector' => '{{WRAPPER}} .avdsr-edu-wrap, {{WRAPPER}} .avdsr-edu-classic',
        ) );
        $this->add_responsive_control( 'section_padding', array(
            'label'      => __( 'Padding', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-edu-wrap'    => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .avdsr-edu-classic' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
        ) );
        $this->add_responsive_control( 'section_radius', array(
            'label'      => __( 'Border Radius', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-edu-wrap'    => 'border-radius: {{SIZE}}{{UNIT}}; overflow: hidden;',
                '{{WRAPPER}} .avdsr-edu-classic' => 'border-radius: {{SIZE}}{{UNIT}}; overflow: hidden;',
            ),
        ) );
        $this->end_controls_section();

        // ══ STYLE: LUXURY ════════════════════════════════════════════════
        $this->start_controls_section( 'style_title', array(
            'label' => __( '🔤 Title', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'title_color', array(
            'label'     => __( 'Title Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sl-title'    => 'color: {{VALUE}};',
                '{{WRAPPER}} .avdsr-sch-heading' => 'color: {{VALUE}};',
            ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'title_typo',
            'selector' => '{{WRAPPER}} .avdsr-sl-title, {{WRAPPER}} .avdsr-sch-heading',
        ) );
        $this->end_controls_section();

        // Filter tabs (luxury)
        $this->start_controls_section( 'style_tabs', array(
            'label' => __( '🔘 Filter Tabs (Luxury)', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => array( 'layout' => 'luxury' ),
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
        $this->add_control( 'tab_color', array(
            'label'     => __( 'Inactive Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-tab' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_border_color', array(
            'label'     => __( 'Inactive Border', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-tab' => 'border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'tab_radius', array(
            'label'      => __( 'Border Radius', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
            'selectors'  => array( '{{WRAPPER}} .avdsr-sl-tab' => 'border-radius: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        // Sector badges
        $this->start_controls_section( 'style_badges', array(
            'label' => __( '🏷️ Sector Badges', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'public_badge_color', array(
            'label'     => __( 'Public Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-edu-badge--public' => 'color: {{VALUE}}; border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'public_badge_bg', array(
            'label'     => __( 'Public Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-edu-badge--public' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'private_badge_color', array(
            'label'     => __( 'Private Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-edu-badge--private' => 'color: {{VALUE}}; border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'private_badge_bg', array(
            'label'     => __( 'Private Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-edu-badge--private' => 'background: {{VALUE}};' ),
        ) );
        $this->end_controls_section();

        // Rows (luxury)
        $this->start_controls_section( 'style_rows', array(
            'label' => __( '📋 Rows (Luxury)', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => array( 'layout' => 'luxury' ),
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
        $this->add_control( 'star_color', array(
            'label'     => __( 'Star Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-star--full path' => 'fill: {{VALUE}}; stroke: {{VALUE}};' ),
        ) );
        $this->add_control( 'showmore_bg', array(
            'label'     => __( 'Show More Button Bg', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-showmore' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'showmore_color', array(
            'label'     => __( 'Show More Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sl-showmore' => 'color: {{VALUE}};' ),
        ) );
        $this->end_controls_section();

        // ══ STYLE: CLASSIC ═══════════════════════════════════════════════
        $this->start_controls_section( 'style_classic', array(
            'label' => __( '📃 Classic Layout', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => array( 'layout' => 'classic' ),
        ) );
        $this->add_control( 'c_row_bg', array(
            'label'     => __( 'Row Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sch-row' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'c_row_hover_bg', array(
            'label'     => __( 'Row Hover Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sch-row:hover' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'c_name_color', array(
            'label'     => __( 'School Name Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sch-name' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'c_filter_bg', array(
            'label'     => __( 'Filter Button Bg', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sch-filter-btn' => 'background: {{VALUE}};' ),
        ) );
        $this->add_control( 'c_filter_color', array(
            'label'     => __( 'Filter Button Text', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sch-filter-btn' => 'color: {{VALUE}};' ),
        ) );
        $this->add_control( 'c_star_color', array(
            'label'     => __( 'Star Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .avdsr-sch-star.full, {{WRAPPER}} .avdsr-sch-star.half' => 'color: {{VALUE}};' ),
        ) );
        $this->end_controls_section();
    }

    protected function render() {
        $s    = $this->get_settings_for_display();
        $area = trim( $s['area_name'] ?? '' );
        $st   = trim( $s['state'] ?? '' );
        $loc  = $area . ( $st ? ', ' . $st : '' );
        if ( ! $loc ) {
            echo '<div class="avdsr-edu-error">⚠ Set an Area Name.</div>';
            return;
        }
        $atts = array(
            'location'        => $loc,
            'layout'          => $s['layout']          ?? 'luxury',
            'limit'           => $s['limit']           ?? 60,
            'default_visible' => $s['default_visible'] ?? 8,
            'title'           => $s['title']           ?? '',
            'subtitle'        => $s['subtitle']        ?? '',
            'description'     => $s['description']     ?? '',
            'attribution'     => $s['attribution']     ?? '',
            'use_nces'        => ( $s['use_nces'] ?? 'yes' ) === 'yes' ? '1' : '0',
            'ambiguous'       => $s['ambiguous']       ?? 'public',
        );
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo AVDSR_Edu_Schools_Shortcode::render( $atts );
    }

    protected function content_template() { ?>
        <# var area = settings.area_name || 'Westport'; var st = settings.state || 'CT'; var lay = settings.layout || 'luxury'; #>
        <div style="padding:28px;border-radius:12px;text-align:center;border:2px dashed #ddd;">
          <div style="font-size:2rem;margin-bottom:8px;">🎓</div>
          <strong style="font-size:.9rem;">K-12 Schools in {{ area }}, {{ st }}</strong>
          <p style="font-size:.75rem;color:#aaa;margin-top:8px;">{{ lay }} layout · Public &amp; Private · Elementary/Middle/High · renders on the frontend.</p>
        </div>
    <?php }
}
