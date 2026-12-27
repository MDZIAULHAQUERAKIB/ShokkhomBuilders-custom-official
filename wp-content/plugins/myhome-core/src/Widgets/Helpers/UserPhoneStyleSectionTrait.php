<?php

namespace Tangibledesign\MyHome\Widgets\Helpers;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait UserPhoneStyleSectionTrait
{
    use Control;

    protected function addPhoneStyleSection(): void
    {
        $this->startStyleControlsSection('phone_style', esc_html__('Phone', 'myhome-core'));

        $this->add_responsive_control(
            'phone_min_height',
            [
                'label' => esc_html__('Min Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-link' => 'min-height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-reveal' => 'min-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'phone_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-link' => 'width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-reveal' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'phone_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-link' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-reveal' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'phone_border_width',
            [
                'label' => esc_html__('Border Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-link' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-reveal' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
                ],
            ]
        );

        $this->start_controls_tabs('phone_style_tabs');

        $this->start_controls_tab('phone_normal_tab', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'phone_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-link' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-reveal' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'phone_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-link' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-reveal' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('phone_hover_tab', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'phone_bg_hover',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-link:hover' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-reveal:hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'phone_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-link:hover' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-reveal:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'phone_label_heading',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'phone_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'phone_icon_heading',
            [
                'label' => esc_html__('Phone Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'phone_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-icon path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'phone_icon_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-icon' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'phone_icon_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-icon' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'phone_number_heading',
            [
                'label' => esc_html__('Number', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'phone_number_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-number' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-placeholder' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'phone_number_hover_color',
            [
                'label' => esc_html__('Hover Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-link:hover .myhome-contact-user-box__phone-number' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-link:focus .myhome-contact-user-box__phone-number' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'phone_number_star_color',
            [
                'label' => esc_html__('Star Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-number span' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-contact-user-box__phone-placeholder span' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'phone_number_typo',
                'selector' => '{{WRAPPER}} .myhome-contact-user-box__phone-number, {{WRAPPER}} .myhome-contact-user-box__phone-placeholder',
            ]
        );

        $this->add_control(
            'phone_eye_icon_heading',
            [
                'label' => esc_html__('Eye Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'phone_eye_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-icon path' => 'fill: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'phone_eye_icon_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-icon' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'phone_eye_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__phone-icon' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->endControlsSection();
    }
}
