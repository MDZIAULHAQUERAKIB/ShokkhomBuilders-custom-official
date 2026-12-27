<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\ListingAttributesControl;

class ListingAttributesV3Widget extends BaseModelSingleWidget
{
    use ListingAttributesControl;

    public function getKey(): string
    {
        return 'listing_attributes_v3';
    }

    public function getName(): string
    {
        return esc_html__('Listing Attributes V3', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addAttributesStyleSection();

        $this->addAttributeStyleSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addFieldsControl();

        $this->endControlsSection();
    }

    private function addAttributesStyleSection(): void
    {
        $this->startStyleControlsSection('attributes_style', esc_html__('Attributes', 'myhome-core'));

        $this->add_responsive_control(
            'attributes_gap_column',
            [
                'label' => esc_html__('Gap Column', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes-v3' => 'column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'attributes_gap_row',
            [
                'label' => esc_html__('Gap Row', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes-v3' => 'row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addAttributeStyleSection(): void
    {
        $this->startStyleControlsSection('attribute_style', esc_html__('Attribute', 'myhome-core'));

        $this->add_control(
            'attribute_icon_heading',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'attribute_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v3 .myhome-listing-attribute-v3__icon path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-attribute-v3 .myhome-listing-attribute-v3__icon i' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'attribute_icon_height',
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
                    '{{WRAPPER}} .myhome-listing-attribute-v3 .myhome-listing-attribute-v3__icon svg' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-listing-attribute-v3 .myhome-listing-attribute-v3__icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'attribute_icon_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v3 .myhome-listing-attribute-v3__icon' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'attribute_heading',
            [
                'label' => esc_html__('Attribute', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'attribute_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v3' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-attribute-v3 path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'attribute_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v3' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'attribute_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-attribute-v3',
            ]
        );

        $this->add_responsive_control(
            'attribute_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v3' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'attribute_border_heading',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'attribute_border_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v3' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'attribute_border_type',
            [
                'label' => esc_html__('Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'solid' => esc_html__('Solid', 'myhome-core'),
                    'dashed' => esc_html__('Dashed', 'myhome-core'),
                    'dotted' => esc_html__('Dotted', 'myhome-core'),
                    'double' => esc_html__('Double', 'myhome-core'),
                    'groove' => esc_html__('Groove', 'myhome-core'),
                    'ridge' => esc_html__('Ridge', 'myhome-core'),
                    'inset' => esc_html__('Inset', 'myhome-core'),
                    'outset' => esc_html__('Outset', 'myhome-core'),
                    'none' => esc_html__('None', 'myhome-core'),
                ],
                'default' => 'solid',
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v3' => 'border-style: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'attribute_border_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v3' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'attribute_border_radius',
            [
                'label' => esc_html__('Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v3' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }
}