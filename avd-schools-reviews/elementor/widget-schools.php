<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AVDSR_Widget_Schools extends \Elementor\Widget_Base {

    public function get_name()       { return 'avdsr_schools'; }
    public function get_title()      { return __( 'Schools In The Area', 'avd-schools-reviews' ); }
    public function get_icon()       { return 'eicon-library-open'; }
    public function get_categories() { return array( 'avd-widgets' ); }
    public function get_keywords()   { return array( 'schools', 'education', 'avd', 'real estate' ); }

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
            'description' => __( 'City, neighborhood, or ZIP code.', 'avd-schools-reviews' ),
            'label_block' => true,
        ) );

        $this->add_control( 'state', array(
            'label'       => __( 'State', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'MI',
            'placeholder' => 'e.g. MI  or  Michigan',
            'description' => __( 'State abbreviation or full name.', 'avd-schools-reviews' ),
            'label_block' => true,
        ) );

        $this->add_control( 'limit', array(
            'label'   => __( 'Number of Schools', 'avd-schools-reviews' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 8,
            'min'     => 1,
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
            'default'     => 'Schools In The Area',
            'label_block' => true,
        ) );

        $this->add_control( 'subtitle', array(
            'label'       => __( 'Section Subtitle', 'avd-schools-reviews' ),
            'type'        => \Elementor\Controls_Manager::TEXTAREA,
            'default'     => 'Browse local schools, complete with ratings and contact info.',
            'label_block' => true,
            'rows'        => 2,
        ) );

        $this->end_controls_section();

        /* ════════════════════════════════════════
           STYLE TAB
        ════════════════════════════════════════ */

        // ── Section Heading ────────────────────
        $this->start_controls_section( 'style_heading', array(
            'label' => __( '🔤 Section Heading', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'title_color', array(
            'label'     => __( 'Title Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-heading' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'title_typography',
            'label'    => __( 'Title Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-sch-heading',
        ) );

        $this->add_control( 'subtitle_color', array(
            'label'     => __( 'Subtitle Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-subheading' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'subtitle_typography',
            'label'    => __( 'Subtitle Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-sch-subheading',
        ) );

        $this->end_controls_section();

        // ── Filter Button ──────────────────────
        $this->start_controls_section( 'style_filter', array(
            'label' => __( '🔽 Filter Dropdown', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'filter_bg', array(
            'label'     => __( 'Button Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-filter-btn' => 'background: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'filter_color', array(
            'label'     => __( 'Button Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-filter-btn' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'filter_border_color', array(
            'label'     => __( 'Border Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-filter-btn' => 'border-color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'filter_radius', array(
            'label'      => __( 'Border Radius', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', 'em' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-sch-filter-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->add_control( 'filter_hover_bg', array(
            'label'     => __( 'Hover Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-filter-btn:hover' => 'background: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'filter_hover_color', array(
            'label'     => __( 'Hover Text Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-filter-btn:hover' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'dropdown_bg', array(
            'label'     => __( 'Dropdown Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-dropdown' => 'background: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'dropdown_item_color', array(
            'label'     => __( 'Dropdown Item Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-dropdown-item' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'dropdown_item_hover_bg', array(
            'label'     => __( 'Dropdown Item Hover Bg', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-dropdown-item:hover' => 'background: {{VALUE}};',
            ),
        ) );

        $this->end_controls_section();

        // ── School Rows ────────────────────────
        $this->start_controls_section( 'style_rows', array(
            'label' => __( '📋 School Rows', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'row_bg', array(
            'label'     => __( 'Row Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-row' => 'background: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'row_hover_bg', array(
            'label'     => __( 'Row Hover Background', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-row:hover' => 'background: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'row_border_color', array(
            'label'     => __( 'Row Hover Border', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-row:hover' => 'border-color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'row_radius', array(
            'label'      => __( 'Row Border Radius', 'avd-schools-reviews' ),
            'size_units' => array( 'px' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 30 ) ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-sch-row' => 'border-radius: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->add_responsive_control( 'row_padding', array(
            'label'      => __( 'Row Padding', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em' ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-sch-row' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
        ) );

        $this->add_control( 'row_gap', array(
            'label'      => __( 'Gap Between Rows', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ),
            'range'      => array( 'px' => array( 'min' => 0, 'max' => 30 ) ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-sch-list' => 'gap: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();

        // ── School Name & Meta ─────────────────
        $this->start_controls_section( 'style_name', array(
            'label' => __( '🏫 School Name & Meta', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_control( 'name_color', array(
            'label'     => __( 'School Name Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-name' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'name_typography',
            'label'    => __( 'School Name Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-sch-name',
        ) );

        $this->add_control( 'type_color', array(
            'label'     => __( 'Type Label Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-type' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name'     => 'type_typography',
            'label'    => __( 'Type Label Typography', 'avd-schools-reviews' ),
            'selector' => '{{WRAPPER}} .avdsr-sch-type, {{WRAPPER}} .avdsr-sch-grade',
        ) );

        $this->add_control( 'grade_color', array(
            'label'     => __( 'Grade Label Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-grade' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'star_color', array(
            'label'     => __( 'Star Color', 'avd-schools-reviews' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array(
                '{{WRAPPER}} .avdsr-sch-star.full, {{WRAPPER}} .avdsr-sch-star.half' => 'color: {{VALUE}};',
            ),
        ) );

        $this->add_control( 'star_size', array(
            'label'      => __( 'Star Size', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', 'rem' ),
            'default'    => array( 'unit' => 'px' ),
            'range'      => array(
                'px'  => array( 'min' => 8,   'max' => 36,  'step' => 1   ),
                'rem' => array( 'min' => 0.5, 'max' => 2.5, 'step' => 0.1 ),
            ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-sch-stars' => 'font-size: {{SIZE}}{{UNIT}};',
            ),
        ) );

        $this->end_controls_section();

        // ── Section Background ─────────────────
        $this->start_controls_section( 'style_section', array(
            'label' => __( '🎨 Section Background', 'avd-schools-reviews' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ) );

        $this->add_group_control( \Elementor\Group_Control_Background::get_type(), array(
            'name'     => 'section_background',
            'label'    => __( 'Background', 'avd-schools-reviews' ),
            'types'    => array( 'classic', 'gradient' ),
            'selector' => '{{WRAPPER}} .avdsr-sch-wrap',
        ) );

        $this->add_responsive_control( 'section_padding', array(
            'label'      => __( 'Section Padding', 'avd-schools-reviews' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ),
            'selectors'  => array(
                '{{WRAPPER}} .avdsr-sch-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ),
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
            echo '<div class="avdsr-sch-error">⚠ Please set an Area Name in the widget settings.</div>';
            return;
        }

        $atts = array(
            'location' => $loc,
            'limit'    => $s['limit']    ?? 8,
            'title'    => $s['title']    ?? 'Schools In The Area',
            'subtitle' => $s['subtitle'] ?? 'Browse local schools, complete with ratings and contact info.',
        );

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo AVDSR_Schools_Shortcode::render( $atts );
    }

    protected function content_template() {
        // Live preview placeholder in Elementor editor
        ?>
        <# var area = settings.area_name || 'Canton'; var state = settings.state || 'MI'; #>
        <div style="padding:24px;background:#f8f8fb;border-radius:12px;text-align:center;border:2px dashed #ddd;">
            <div style="font-size:2rem;margin-bottom:8px;">🏫</div>
            <strong style="font-size:1rem;color:#111;">{{ settings.title || 'Schools In The Area' }}</strong>
            <p style="font-size:.8rem;color:#888;margin-top:4px;">{{ settings.subtitle }}</p>
            <p style="font-size:.75rem;color:#aaa;margin-top:12px;">Displaying schools near <strong>{{ area }}, {{ state }}</strong> — preview renders on the frontend.</p>
        </div>
        <?php
    }
}
