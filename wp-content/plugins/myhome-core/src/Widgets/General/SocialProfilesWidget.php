<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextAlignControl;

class SocialProfilesWidget extends BaseGeneralWidget
{
    use TextAlignControl;

    public function getKey(): string
    {
        return 'social_profiles';
    }

    public function getName(): string
    {
        return esc_html__('Social Profiles', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->addTextAlignControl('.' . tdf_prefix() . '-social-icons-wrapper');

        $this->addStyleControl();

        $this->endControlsSection();

        $this->addStyleControls();
    }

    protected function addStyleControl(): void
    {
        $this->add_control(
            'style',
            [
                'label' => esc_html__('Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'default' => 'v1',
                'options' => [
                    'v1' => esc_html__('V1', 'myhome-core'),
                    'v2' => esc_html__('V2', 'myhome-core'),
                ]
            ]
        );
    }

    public function getStyle(): string
    {
        $style = $this->get_settings_for_display('style');
        if (empty($style)) {
            return 'v1';
        }

        return (string)$style;
    }

    public function isStyleV2(): bool
    {
        return $this->getStyle() === 'v2';
    }

    private function addStyleControls(): void
    {
        $this->startStyleControlsSection('icon_styles', esc_html__('Icon Styles', 'myhome-core'));

        $this->add_responsive_control(
            'icon_container_size',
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
                    '{{WRAPPER}} .myhome-social-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_font_size',
            [
                'label' => esc_html__('Icon Font Size', 'myhome-core'),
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
                    '{{WRAPPER}} .myhome-social-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-social-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_colors_heading',
            [
                'label' => esc_html__('Icon Colors', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->start_controls_tabs('icon_style_tabs');

        // Normal state tab
        $this->start_controls_tab(
            'icon_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icon svg path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        // Hover state tab
        $this->start_controls_tab(
            'icon_hover',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'icon_hover_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon:hover i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icon:hover svg path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'background_hover_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon:hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'border_hover_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon:hover' => 'border-color: {{VALUE}};'
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }
}