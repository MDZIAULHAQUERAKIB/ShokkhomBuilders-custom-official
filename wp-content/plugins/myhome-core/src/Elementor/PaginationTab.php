<?php

namespace Tangibledesign\MyHome\Elementor;

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

class PaginationTab extends Tab_Base
{
    /**
     * @return string
     */
    public function get_id(): string
    {
        return 'myhome-pagination';
    }

    /**
     * @return string
     */
    public function get_title(): string
    {
        return esc_html__('Pagination', 'myhome-core');
    }

    /**
     * @return string
     */
    public function get_group(): string
    {
        return 'theme-style';
    }

    /**
     * @return string
     */
    public function get_icon(): string
    {
        return 'fas fa-paint-brush';
    }

    protected function register_tab_controls(): void
    {
        $this->start_controls_section(
            'myhome_pagination',
            [
                'label' => esc_html__('MyHome Pagination', 'myhome-core'),
                'tab' => $this->get_id(),
            ]
        );

        $this->addTextControls();

        $this->addItemsControls();

        $this->end_controls_section();
    }

    private function addTextControls(): void
    {
        $this->add_control(
            'pagination_results_text_heading',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'pagination_results_text_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__info' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'pagination_results_text_typography',
                'selector' => '{{WRAPPER}} .myhome-pagination__info',
            ]
        );

        $this->add_control(
            'pagination_bold_results_text_heading',
            [
                'label' => esc_html__('Numbers', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'pagination_bold_results_text_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__info span' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'pagination_bold_results_text_typography',
                'selector' => '{{WRAPPER}} .myhome-pagination__info span',
            ]
        );
    }

    private function addItemsControls(): void
    {
        $this->add_control(
            'pagination_item_heading',
            [
                'label' => esc_html__('Pagination Items', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('pagination_items_tabs');

        // Normal State Tab
        $this->start_controls_tab(
            'pagination_normal_tab',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'pagination_item_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active)' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active) path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active) polyline' => 'stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'pagination_item_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active)' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'pagination_item_border',
                'label' => esc_html__('Border', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active)',
            ]
        );

        // Legacy border radius control (preserved for backward compatibility)
        $this->add_control(
            'pagination_item_border_radius',
            [
                'label' => esc_html__('Border radius (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item' => 'border-radius: {{VALUE}}px;'
                ]
            ]
        );

        $this->add_control(
            'pagination_item_border_radius_advanced',
            [
                'label' => esc_html__('Border Radius (Advanced)', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'pagination_item_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'pagination_item_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-pagination__item',
            ]
        );

        $this->end_controls_tab();

        // Hover State Tab
        $this->start_controls_tab(
            'pagination_hover_tab',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'pagination_item_hover_color',
            [
                'label' => esc_html__('Hover Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active):hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active):hover path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active):hover polyline' => 'stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'pagination_item_hover_background',
            [
                'label' => esc_html__('Hover Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active):hover' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'pagination_item_hover_border',
                'label' => esc_html__('Hover Border', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active):hover',
            ]
        );

        $this->add_control(
            'pagination_item_hover_border_radius',
            [
                'label' => esc_html__('Hover Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item:not(.myhome-pagination__item--active):hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );


        $this->end_controls_tab();

        // Active State Tab
        $this->start_controls_tab(
            'pagination_active_tab',
            [
                'label' => esc_html__('Active', 'myhome-core'),
            ]
        );

        $this->add_control(
            'pagination_item_active_color',
            [
                'label' => esc_html__('Active Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--active path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--active polyline' => 'stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--active:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--active:hover path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--active:hover polyline' => 'stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'pagination_item_active_background',
            [
                'label' => esc_html__('Active Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--active' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--active:hover' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'pagination_item_active_border',
                'label' => esc_html__('Active Border', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--active',
            ]
        );

        $this->add_control(
            'pagination_item_active_border_radius',
            [
                'label' => esc_html__('Active Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--active' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->end_controls_tab();

        // Disabled State Tab
        $this->start_controls_tab(
            'pagination_disabled_tab',
            [
                'label' => esc_html__('Disabled', 'myhome-core'),
            ]
        );

        $this->add_control(
            'pagination_item_disabled_color',
            [
                'label' => esc_html__('Disabled Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--disabled' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--disabled path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--disabled polyline' => 'stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--disabled:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--disabled:hover path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--disabled:hover polyline' => 'stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'pagination_item_disabled_background',
            [
                'label' => esc_html__('Disabled Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--disabled' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--disabled:hover' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'pagination_item_disabled_opacity',
            [
                'label' => esc_html__('Disabled Opacity', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--disabled' => 'opacity: {{SIZE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        // Separator State Tab
        $this->start_controls_tab(
            'pagination_separator_tab',
            [
                'label' => esc_html__('Separator', 'myhome-core'),
            ]
        );

        $this->add_control(
            'pagination_item_separator_color',
            [
                'label' => esc_html__('Separator Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--separator' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--separator path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--separator polyline' => 'stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--separator:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--separator:hover path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--separator:hover polyline' => 'stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'pagination_item_separator_background',
            [
                'label' => esc_html__('Separator Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--separator' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .myhome-pagination__item.myhome-pagination__item--separator:hover' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        // Additional Layout Controls
        $this->add_control(
            'pagination_spacing_heading',
            [
                'label' => esc_html__('Layout', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'pagination_items_spacing',
            [
                'label' => esc_html__('Items Spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-pagination__item:last-child' => 'margin-right: 0;',
                ]
            ]
        );

        $this->add_responsive_control(
            'pagination_items_size',
            [
                'label' => esc_html__('Items Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-pagination__item' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );
    }

}