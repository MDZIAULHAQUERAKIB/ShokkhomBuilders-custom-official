<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait ShareIconsStyleSection
{
    use Control;

    protected function addSocialShareIconsControls(): void
    {
        $this->add_responsive_control(
            'share_icons_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 6,
                    ],
                    'rem' => [
                        'min' => 0,
                        'max' => 6,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('social_share_icons_style_tabs');

        $this->start_controls_tab(
            'social_share_icons_style_tab_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core')
            ]
        );

        $this->add_control(
            'share_icon_color',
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
            'share_border_color',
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
            'social_share_icons_style_tab_hover',
            [
                'label' => esc_html__('Hover', 'myhome-core')
            ]
        );

        $this->add_control(
            'share_icon_hover_color',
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
            'share_border_hover_color',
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
    }

    protected function addSocialShareIconsStyleSection(): void
    {
        $this->startStyleControlsSection('social_share_icons_style', esc_html__('Share icons', 'myhome-core'));

        $this->addSocialShareIconsControls();

        $this->endControlsSection();
    }
}
