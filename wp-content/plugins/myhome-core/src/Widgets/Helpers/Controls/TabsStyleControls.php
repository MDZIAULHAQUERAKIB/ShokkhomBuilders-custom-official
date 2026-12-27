<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Group_Control_Typography;
use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait TabsStyleControls
{
    use Control;

    protected function addTabsStyleSection(): void
    {
        $this->startStyleControlsSection('lst_tabs_style', esc_html__('Tabs', 'myhome-core'));

        $this->add_responsive_control(
            'tab_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_gap',
            [
                'label' => esc_html__('Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 60,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-tabs__tab' => 'margin-left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-tabs__tab:first-child' => 'margin-left: 0;',
                    '{{WRAPPER}} .myhome-listing-carousel-with-tabs__tab' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-listing-carousel-with-tabs__tab:last-child' => 'margin-right: 0;',
                    '{{WRAPPER}} .myhome-user-listings__tabs' => 'gap: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'tab_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tab_typography',
                'selector' => '{{WRAPPER}} .myhome-tab-v2',
                'label' => esc_html__('Typography', 'myhome-core'),
            ]
        );

        $this->add_responsive_control(
            'tab_border_width',
            [
                'label' => esc_html__('Border width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
                ],
            ]
        );

        $this->start_controls_tabs('tab_style_tabs');

        $this->start_controls_tab('tab_style_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'tab_color',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2:not(.myhome-tab-v2--active)' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'tab_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2:not(.myhome-tab-v2--active)' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'tab_border_color',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2:not(.myhome-tab-v2--active)' => 'border-color: {{VALUE}};'
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('tab_style_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'tab_hover_color',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2:not(.myhome-tab-v2--active):hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'tab_hover_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2:not(.myhome-tab-v2--active):hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'tab_hover_border',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2:not(.myhome-tab-v2--active):hover' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('tab_style_active', ['label' => esc_html__('Active', 'myhome-core')]);

        $this->add_control(
            'active_tab_color',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2--active' => 'color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->add_control(
            'active_tab_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2--active' => 'background: {{VALUE}} !important;',
                ]
            ]
        );

        $this->add_control(
            'active_tab_border',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-tab-v2--active' => 'border-color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

}
