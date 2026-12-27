<?php

namespace Tangibledesign\MyHome\Widgets\General\Search;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait SearchFiltersControls
{
    use Control;

    protected function addShowSearchFiltersControl(): void
    {
        $this->add_control(
            'show_search_filters',
            [
                'label' => esc_html__('Display filter pills', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );
    }

    /**
     * @return bool
     */
    public function showSearchFilters(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_search_filters'));
    }

    protected function addSearchFilterStyleSection(): void
    {
        $this->startStyleControlsSection('search_filters_section', esc_html__('Search filters', 'myhome-core'));

        $this->add_responsive_control(
            'search_filters_gap',
            [
                'label' => esc_html__('Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-results__filters' => 'gap: {{VALUE}}px;',
                ]
            ]
        );

        $this->add_control(
            'search_filter_heading',
            [
                'label' => esc_html__('Search filter', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('search_filter_style_tabs');

        $this->start_controls_tab('search_filter_style_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'search_filter_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-filter' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'search_filter_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-filter' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('search_filter_style_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'search_filter_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-filter:hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'search_filter_hover_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-filter:hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'search_filter_typography',
                'selector' => '{{WRAPPER}} .myhome-search-filter',
            ]
        );

        $this->add_control(
            'search_filter_border_radius',
            [
                'label' => esc_html__('Border radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-filter' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ],
            ]
        );

        $this->add_control(
            'search_filter_close_heading',
            [
                'label' => esc_html__('Close button', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'search_filter_close_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-filter__close path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'search_filter_close_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-filter__close' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->endControlsSection();
    }

}
