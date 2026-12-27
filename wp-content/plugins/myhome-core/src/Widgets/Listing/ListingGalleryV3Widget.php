<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;

class ListingGalleryV3Widget extends ListingGalleryWidget
{
    public function getKey(): string
    {
        return 'listing_gallery_v3';
    }

    public function getName(): string
    {
        return esc_html__('Listing Gallery V3', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->addNavigationStyleControls();

        $this->addZoomStyleControls();

        $this->endControlsSection();

        $this->addVisibilitySection();
    }


    private function addNavigationStyleControls(): void
    {
        $this->add_control(
            'navigation_heading',
            [
                'label' => esc_html__('Navigation', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'navigation_container_width',
            [
                'label' => esc_html__('Container Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 2000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__arrows' => 'max-width: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'navigation_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 44,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__arrow' => 'box-sizing: border-box; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'navigation_icon_size',
            [
                'label' => esc_html__('Icon Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__arrow svg' => 'height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->start_controls_tabs('navigation_style_tabs');

        $this->start_controls_tab('navigation_style_tab_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'navigation_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__arrow path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__arrow' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__arrow' => 'border: 1px solid {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('navigation_style_tab_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'navigation_color_hover',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__arrow:hover path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_background_hover',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__arrow:hover' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__arrow:hover' => 'border: 1px solid {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function addZoomStyleControls(): void
    {
        $this->add_control(
            'zoom_heading',
            [
                'label' => esc_html__('Zoom button', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('zoom_style');

        // Normal tab (reuse existing keys for compatibility)
        $this->start_controls_tab('zoom_style_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'zoom_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__zoom path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'zoom_background',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__zoom' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'zoom_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__zoom' => 'border: 1px solid {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        // Hover tab
        $this->start_controls_tab('zoom_style_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'zoom_color_hover',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__zoom:hover path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'zoom_background_hover',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__zoom:hover' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'zoom_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v3__zoom:hover' => 'border: 1px solid {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }
}
