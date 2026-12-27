<?php

namespace Tangibledesign\MyHome\Widgets\General\Search;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait ViewSelectorStyleSection
{
    use Control;

    protected function addViewSelectorStyleSection(): void
    {
        $this->startStyleControlsSection('view_selector_style', esc_html__('View selector', 'myhome-core'));

        // === CONTAINER CONTROLS ===
        $this->add_control(
            'view_selector_container_heading',
            [
                'label' => esc_html__('Container', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'view_selector_container_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 80,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector-group' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'view_selector_container_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector-group' => 'padding-left: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'view_selector_container_border_radius',
            [
                'label' => esc_html__('Border radius', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector-group' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'view_selector_container_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector-group' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'view_selector_container_border_color',
            [
                'label' => esc_html__('Border color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector-group' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        // === BUTTON CONTROLS ===
        $this->add_control(
            'view_selector_button_heading',
            [
                'label' => esc_html__('Buttons', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'view_selector_button_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 60,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'view_selector_button_border_radius',
            [
                'label' => esc_html__('Border radius', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'view_selector_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector-group' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'view_selector_active_background',
            [
                'label' => esc_html__('Active background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector.myhome-view-selector--active' => 'background: {{VALUE}};',
                ],
            ]
        );

        // === ICON CONTROLS ===
        $this->add_control(
            'view_selector_icon_heading',
            [
                'label' => esc_html__('Icons', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'view_selector_icon_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 30,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'view_selector_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector:not(.myhome-view-selector--active)' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'view_selector_hover_color',
            [
                'label' => esc_html__('Hover color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector:not(.myhome-view-selector--active):hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'view_selector_active_color',
            [
                'label' => esc_html__('Active color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-view-selector.myhome-view-selector--active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-view-selector.myhome-view-selector--active:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

}
