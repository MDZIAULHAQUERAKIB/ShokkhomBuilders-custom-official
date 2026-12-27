<?php

namespace Tangibledesign\MyHome\Widgets\Helpers;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait SocialIconStyleSectionTrait
{
    use Control;

    protected function addSocialIconsStyleSection(): void
    {
        $this->startStyleControlsSection('social_icons_style_section', esc_html__('Social Icons', 'myhome-core'));

        $this->add_control(
            'social_icons_spacing',
            [
                'label' => esc_html__('Spacing', 'myhome-core'),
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
                    '{{WRAPPER}} .myhome-social-icons' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'social_icons_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'social_icons_icon_size',
            [
                'label' => esc_html__('Icon Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-social-icon svg' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'social_icons_heading',
            [
                'label' => esc_html__('Icons', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->start_controls_tabs('social_icons_style_tabs');

        $this->start_controls_tab(
            'social_icons_style_tab_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core')
            ]
        );

        $this->add_control(
            'social_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icon i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icon path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'social_icon_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'social_border_color',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'social_icons_style_tab_hover',
            [
                'label' => esc_html__('Hover', 'myhome-core')
            ]
        );

        $this->add_control(
            'social_icon_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icon:hover i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icon:hover path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'social_icon_hover_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon:hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'social_border_hover_color',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon:hover' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }
}