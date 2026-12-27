<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait TermCardControls
{
    use Control;

    protected function addTermCardMaskStyleControl(string $controlKey): void
    {
        $this->add_control(
            $controlKey,
            [
                'label' => esc_html__('Mask Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'full' => esc_html__('Full overlay (default)', 'myhome-core'),
                    'bottom-fade' => esc_html__('Bottom fade', 'myhome-core'),
                ],
                'default' => 'full',
                'selectors_dictionary' => [
                    'full' => '',
                    'bottom-fade' => '--mh-term-card-mask-top: auto; --mh-term-card-mask-bottom: 0; --mh-term-card-mask-height: 40%; --mh-term-card-mask-bg: linear-gradient(to bottom, rgba(15, 23, 42, 0) 0%, rgba(15, 23, 42, 0.05) 20%, rgba(15, 23, 42, 0.15) 40%, rgba(15, 23, 42, 0.35) 70%, rgba(15, 23, 42, 0.55) 100%);',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-card' => '{{VALUE}}',
                ],
            ]
        );
    }

    protected function addTermCardBorderRadiusControl(string $controlKey): void
    {
        $this->add_responsive_control(
            $controlKey,
            [
                'label' => esc_html__('Tile Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-card' => '--mh-term-card-border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
    }

    protected function addTermCardHoverEffectsControls(
        string $headingControlKey,
        string $styleControlKey,
        string $shadowControlKey
    ): void
    {
        $this->add_control(
            $headingControlKey,
            [
                'label' => esc_html__('Hover Effects', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            $styleControlKey,
            [
                'label' => esc_html__('Hover Effect Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => esc_html__('None', 'myhome-core'),
                    'modern-lift' => esc_html__('Modern Lift Effect', 'myhome-core'),
                ],
                'default' => 'none',
                'selectors_dictionary' => [
                    'none' => '',
                    'modern-lift' => 'translateY(-4px)',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-card:hover' => '--mh-term-card-hover-transform: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            $shadowControlKey,
            [
                'type' => Controls_Manager::HIDDEN,
                'default' => 'var(--mh-shadow-card-hover-light)',
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-card:hover' => '--mh-term-card-hover-shadow: {{VALUE}};',
                ],
                'condition' => [
                    $styleControlKey => 'modern-lift',
                ],
            ]
        );
    }

    protected function addTermCardDisableImageZoomControl(string $controlKey): void
    {
        $this->add_control(
            $controlKey,
            [
                'label' => esc_html__('Disable Image Zoom on Hover', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-card .myhome-term-card__image img' => 'transform: scale(1) !important;',
                    '{{WRAPPER}} .myhome-term-card:hover .myhome-term-card__image img' => 'transform: scale(1) !important;',
                ],
            ]
        );
    }

    protected function addTermCardImageSizeControl(string $controlKey = 'term_image_size', string $default = 'myhome_360_320'): void
    {
        $imageSizeOptions = ['full' => esc_html__('Full', 'myhome-core')] + tdf_app('image_size_options');

        $this->add_control(
            $controlKey,
            [
                'label' => esc_html__('Image Size', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => $imageSizeOptions,
                'default' => $default,
            ]
        );
    }

    protected function getTermCardImageSizeSetting(string $controlKey = 'term_image_size', string $default = 'myhome_360_320'): string
    {
        $imageSize = $this->get_settings_for_display($controlKey);
        if (empty($imageSize)) {
            return $default;
        }

        return $imageSize;
    }
}
